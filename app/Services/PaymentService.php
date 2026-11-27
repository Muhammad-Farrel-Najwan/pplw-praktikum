<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Enums\CancelledBy;
use App\Enums\PaymentStatus;
use App\Enums\PaymentType;
use App\Enums\RefundTrigger;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\Payments\PaymentGateway;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

class PaymentService
{
    public function __construct(
        private PaymentGateway $gateway,
        private RefundService $refunds,
        private NotificationService $notifications,
    ) {}

    public function createInitialPayment(Booking $booking, PaymentType $type): Payment
    {
        if (! $booking->isPendingPayment()) {
            throw ValidationException::withMessages(['payment' => 'Booking tidak menunggu pembayaran.']);
        }

        if ($booking->expires_at !== null && $booking->expires_at->isPast()) {
            throw ValidationException::withMessages(['payment' => 'Batas waktu pembayaran sudah lewat.']);
        }

        if ($type === PaymentType::Dp && ! $this->canUseDp($booking)) {
            throw ValidationException::withMessages([
                'payment_type' => 'DP hanya tersedia untuk booking lebih dari 2 jam sebelum jam mulai.',
            ]);
        }

        $booking->payments()
            ->where('status', PaymentStatus::Pending)
            ->update(['status' => PaymentStatus::Expired]);

        $amount = $type === PaymentType::Dp ? $booking->dpAmount() : $booking->total_price;
        $payment = $this->createPayment($booking, $type, $amount);

        return $this->startTransaction($booking, $payment);
    }

    public function createSettlementPayment(Booking $booking): Payment
    {
        if (! $booking->isConfirmed() || $booking->payment_type !== PaymentType::Dp) {
            throw ValidationException::withMessages(['payment' => 'Booking ini tidak memerlukan pelunasan.']);
        }

        if ($booking->isFullyPaid()) {
            throw ValidationException::withMessages(['payment' => 'Booking sudah lunas.']);
        }

        if (now()->greaterThanOrEqualTo($booking->settlementDeadline())) {
            throw ValidationException::withMessages(['payment' => 'Batas pelunasan sudah lewat.']);
        }

        $booking->payments()
            ->where('type', PaymentType::Settlement)
            ->where('status', PaymentStatus::Pending)
            ->update(['status' => PaymentStatus::Expired]);

        $payment = $this->createPayment($booking, PaymentType::Settlement, $booking->settlementAmount());

        return $this->startTransaction($booking, $payment);
    }

    public function canUseDp(Booking $booking): bool
    {
        return $booking->start_at->isAfter(
            now()->addHours((int) config('platform.booking.dp_minimum_hours_before_start'))
        );
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function handleNotification(array $payload): void
    {
        if (! $this->gateway->verifySignature($payload)) {
            throw ValidationException::withMessages(['signature' => 'Signature notifikasi tidak valid.']);
        }

        $payment = Payment::query()->where('order_id', $payload['order_id'] ?? '')->first();

        if ($payment === null) {
            throw ValidationException::withMessages(['order_id' => 'Pembayaran tidak ditemukan.']);
        }

        if ($payment->isSuccess()) {
            return;
        }

        $status = match ($payload['transaction_status'] ?? '') {
            'capture', 'settlement' => PaymentStatus::Success,
            'expire' => PaymentStatus::Expired,
            'deny', 'cancel', 'failure' => PaymentStatus::Failed,
            default => PaymentStatus::Pending,
        };

        if ($status === PaymentStatus::Success) {
            $this->markSuccess($payment, $payload);

            return;
        }

        DB::transaction(function () use ($payment, $status, $payload): void {
            $payment->refresh();

            if ($payment->isSuccess()) {
                return;
            }

            $payment->update([
                'status' => $status,
                'raw_response' => $payload,
            ]);

            if ($status === PaymentStatus::Expired && $payment->booking->isPendingPayment()) {
                $this->expireBooking($payment->booking);
            }
        });
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function markSuccess(Payment $payment, array $payload = []): void
    {
        DB::transaction(function () use ($payment, $payload): void {
            $lockedPayment = Payment::query()->whereKey($payment->id)->lockForUpdate()->firstOrFail();

            if ($lockedPayment->isSuccess()) {
                return;
            }

            $lockedPayment->update([
                'status' => PaymentStatus::Success,
                'paid_at' => now(),
                'raw_response' => $payload,
                'gateway_transaction_id' => $payload['transaction_id'] ?? $lockedPayment->gateway_transaction_id,
            ]);

            $booking = Booking::query()->whereKey($lockedPayment->booking_id)->lockForUpdate()->firstOrFail();

            if ($booking->isExpired() || $booking->isCancelled()) {
                $this->refunds->create(
                    $booking,
                    $lockedPayment,
                    $lockedPayment->amount,
                    RefundTrigger::LatePayment,
                    'Pembayaran masuk setelah booking kedaluwarsa atau dibatalkan.',
                );

                return;
            }

            $isDuplicateInitialPayment = $booking->isConfirmed()
                && $lockedPayment->type !== PaymentType::Settlement;

            $isDuplicateSettlement = $lockedPayment->type === PaymentType::Settlement
                && $booking->isFullyPaid();

            if ($isDuplicateInitialPayment || $isDuplicateSettlement) {
                $this->refunds->create(
                    $booking,
                    $lockedPayment,
                    $lockedPayment->amount,
                    RefundTrigger::LatePayment,
                    'Pembayaran duplikat setelah booking sudah dikonfirmasi atau lunas.',
                );

                return;
            }

            $booking->paid_amount += $lockedPayment->amount;

            if ($booking->isPendingPayment()) {
                $booking->status = BookingStatus::Confirmed;
                $booking->expires_at = null;
            }

            $booking->save();

            if ($lockedPayment->type === PaymentType::Settlement) {
                $this->notifications->send(
                    $booking->user,
                    'Pelunasan diterima',
                    'Pelunasan booking '.$booking->code.' telah diterima. Booking Anda sudah lunas.',
                    route('bookings.show', $booking),
                    'Lihat Booking',
                    'success',
                    ['booking_id' => $booking->id],
                );
            } else {
                $this->notifications->bookingConfirmed($booking);
            }
        });
    }

    public function expireBooking(Booking $booking): void
    {
        DB::transaction(function () use ($booking): void {
            $lockedBooking = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();

            if (! $lockedBooking->isPendingPayment()) {
                return;
            }

            $lockedBooking->update([
                'status' => BookingStatus::Expired,
            ]);

            $lockedBooking->slots()->delete();
            $lockedBooking->payments()->where('status', PaymentStatus::Pending)->update(['status' => PaymentStatus::Expired]);

            $this->notifications->bookingExpired($lockedBooking);
        });
    }

    public function cancelUnpaidDp(Booking $booking): void
    {
        DB::transaction(function () use ($booking): void {
            $lockedBooking = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();

            if (! $lockedBooking->isConfirmed() || $lockedBooking->payment_type !== PaymentType::Dp || $lockedBooking->isFullyPaid()) {
                return;
            }

            $dpPayment = $lockedBooking->payments()
                ->where('status', PaymentStatus::Success)
                ->where('type', PaymentType::Dp)
                ->latest('paid_at')
                ->first();

            $refundAmount = (int) round(
                ($dpPayment?->amount ?? $lockedBooking->paid_amount)
                * (float) config('platform.booking.dp_unpaid_refund_percent') / 100
            );

            $reason = 'DP tidak dilunasi sampai 2 jam sebelum jam mulai.';

            $lockedBooking->update([
                'status' => BookingStatus::Cancelled,
                'cancelled_by' => CancelledBy::System,
                'cancellation_reason' => $reason,
                'cancelled_at' => now(),
            ]);

            $lockedBooking->slots()->delete();
            $lockedBooking->payments()->where('status', PaymentStatus::Pending)->update(['status' => PaymentStatus::Expired]);

            $this->refunds->create($lockedBooking, $dpPayment, $refundAmount, RefundTrigger::DpUnpaid, $reason);
            $this->notifications->bookingCancelled($lockedBooking, $reason);
        });
    }

    private function createPayment(Booking $booking, PaymentType $type, int $amount): Payment
    {
        $attempt = $booking->payments()->count() + 1;

        return Payment::create([
            'booking_id' => $booking->id,
            'order_id' => $booking->code.'-'.$type->value.'-'.$attempt,
            'type' => $type,
            'amount' => $amount,
            'status' => PaymentStatus::Pending,
            'gateway' => config('platform.payment.gateway'),
            'expires_at' => $booking->expires_at,
        ]);
    }

    private function startTransaction(Booking $booking, Payment $payment): Payment
    {
        try {
            $result = $this->gateway->createTransaction($booking, $payment);

            $payment->update([
                'snap_token' => $result->token,
                'snap_redirect_url' => $result->redirectUrl,
                'raw_response' => $result->raw,
            ]);
        } catch (Throwable $exception) {
            $payment->update([
                'status' => PaymentStatus::Failed,
                'raw_response' => ['error' => $exception->getMessage()],
            ]);

            throw ValidationException::withMessages([
                'payment' => 'Gagal membuat transaksi pembayaran. Silakan coba lagi.',
            ]);
        }

        return $payment;
    }
}
