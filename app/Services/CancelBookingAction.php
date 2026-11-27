<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Enums\CancelledBy;
use App\Enums\PaymentStatus;
use App\Enums\RefundTrigger;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CancelBookingAction
{
    public function __construct(
        private RefundService $refunds,
        private NotificationService $notifications,
    ) {}

    public function byUser(Booking $booking, User $user, string $reason): void
    {
        if ($booking->user_id !== $user->id) {
            throw new AuthorizationException('Booking ini bukan milik Anda.');
        }

        if (! $booking->canBeCancelledByUser()) {
            throw ValidationException::withMessages([
                'booking' => 'Booking tidak dapat dibatalkan. Batas pembatalan adalah H-1 sebelum jam mulai.',
            ]);
        }

        DB::transaction(function () use ($booking, $reason): void {
            $lockedBooking = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();

            $firstPayment = $lockedBooking->payments()
                ->where('status', PaymentStatus::Success)
                ->oldest('paid_at')
                ->first();

            $refundAmount = $this->userRefundAmount($lockedBooking, $firstPayment);

            $this->markCancelled($lockedBooking, CancelledBy::User, $reason);
            $this->refundPaidAmount($lockedBooking, $refundAmount, RefundTrigger::UserCancellation, $reason);
            $this->notifications->bookingCancelled($lockedBooking, $reason);
        });
    }

    public function byOwner(Booking $booking, User $owner, string $reason): void
    {
        if ($booking->field->venue->owner_id !== $owner->id) {
            throw new AuthorizationException('Booking ini bukan milik venue Anda.');
        }

        if (! $booking->canBeCancelledByOwner()) {
            throw ValidationException::withMessages([
                'booking' => 'Booking tidak dapat dibatalkan pada waktu ini.',
            ]);
        }

        DB::transaction(function () use ($booking, $reason): void {
            $lockedBooking = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();
            $refundAmount = $lockedBooking->isOnline() ? $lockedBooking->paid_amount : 0;

            $this->markCancelled($lockedBooking, CancelledBy::Owner, $reason);
            $this->refundPaidAmount($lockedBooking, $refundAmount, RefundTrigger::OwnerCancellation, $reason);
            $this->notifications->bookingCancelled($lockedBooking, $reason);
        });
    }

    public function byAdmin(Booking $booking, string $reason): void
    {
        DB::transaction(function () use ($booking, $reason): void {
            $lockedBooking = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();
            $refundAmount = $lockedBooking->isOnline() ? $lockedBooking->paid_amount : 0;

            $this->markCancelled($lockedBooking, CancelledBy::Admin, $reason);
            $this->refundPaidAmount($lockedBooking, $refundAmount, RefundTrigger::AdminSuspension, $reason);
            $this->notifications->bookingCancelled($lockedBooking, $reason);
        });
    }

    public function bySystem(
        Booking $booking,
        string $reason,
        RefundTrigger $trigger,
        CancelledBy $cancelledBy = CancelledBy::System,
        ?int $refundAmount = null,
    ): void {
        DB::transaction(function () use ($booking, $reason, $trigger, $cancelledBy, $refundAmount): void {
            $lockedBooking = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();

            if ($lockedBooking->isCancelled() || $lockedBooking->isCompleted()) {
                return;
            }

            $amount = $refundAmount ?? ($lockedBooking->isOnline() && $lockedBooking->isConfirmed()
                ? $lockedBooking->paid_amount
                : 0);

            $this->markCancelled($lockedBooking, $cancelledBy, $reason);
            $this->refundPaidAmount($lockedBooking, $amount, $trigger, $reason);
            $this->notifications->bookingCancelled($lockedBooking, $reason);
        });
    }

    private function markCancelled(Booking $booking, CancelledBy $cancelledBy, string $reason): void
    {
        $booking->update([
            'status' => BookingStatus::Cancelled,
            'cancelled_by' => $cancelledBy,
            'cancellation_reason' => $reason,
            'cancelled_at' => now(),
        ]);

        $booking->slots()->delete();
        $booking->payments()->where('status', PaymentStatus::Pending)->update(['status' => PaymentStatus::Expired]);
    }

    private function userRefundAmount(Booking $booking, ?Payment $firstPayment): int
    {
        $paid = $booking->paid_amount;

        if ($paid <= 0) {
            return 0;
        }

        $freeWindowMinutes = (int) config('platform.booking.free_cancellation_minutes');

        if ($firstPayment?->paid_at !== null
            && now()->lessThanOrEqualTo($firstPayment->paid_at->copy()->addMinutes($freeWindowMinutes))) {
            return $paid;
        }

        $feePercent = (float) config('platform.booking.cancellation_fee_percent');

        return (int) round($paid * (100 - $feePercent) / 100);
    }

    private function refundPaidAmount(Booking $booking, int $amount, RefundTrigger $trigger, string $reason): void
    {
        if ($amount <= 0) {
            return;
        }

        $remaining = $amount;
        $payments = $booking->payments()
            ->where('status', PaymentStatus::Success)
            ->oldest('paid_at')
            ->get();

        foreach ($payments as $payment) {
            if ($remaining <= 0) {
                break;
            }

            $refundAmount = min($remaining, $payment->amount);

            $this->refunds->create($booking, $payment, $refundAmount, $trigger, $reason);
            $remaining -= $refundAmount;
        }
    }
}
