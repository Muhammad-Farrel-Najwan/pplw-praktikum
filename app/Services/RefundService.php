<?php

namespace App\Services;

use App\Enums\RefundStatus;
use App\Enums\RefundTrigger;
use App\Jobs\ProcessRefundJob;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Refund;
use App\Services\Payments\PaymentGateway;
use Illuminate\Support\Facades\DB;

class RefundService
{
    public function __construct(
        private PaymentGateway $gateway,
        private NotificationService $notifications,
    ) {}

    public function create(
        Booking $booking,
        ?Payment $payment,
        int $amount,
        RefundTrigger $trigger,
        string $reason,
    ): ?Refund {
        if ($amount <= 0) {
            return null;
        }

        $refundKey = 'booking:'.$booking->id.':'.$trigger->value.':'.($payment?->id ?? 'none');

        $refund = Refund::firstOrCreate(
            ['refund_key' => $refundKey],
            [
                'booking_id' => $booking->id,
                'payment_id' => $payment?->id,
                'amount' => $amount,
                'reason' => $reason,
                'trigger' => $trigger,
                'status' => RefundStatus::Pending,
            ],
        );

        if ($refund->wasRecentlyCreated) {
            $this->notifications->refundStatus($refund);
            ProcessRefundJob::dispatch($refund)->afterCommit();
        }

        return $refund;
    }

    public function process(Refund $refund): void
    {
        if ($refund->status === RefundStatus::Success) {
            return;
        }

        $payment = $refund->payment;

        if ($payment === null) {
            $refund->update([
                'status' => RefundStatus::Failed,
                'processed_at' => now(),
                'raw_response' => ['error' => 'Payment tidak ditemukan.'],
            ]);

            $this->notifications->refundStatus($refund);

            return;
        }

        $refund->update(['status' => RefundStatus::Processing]);

        $result = $this->gateway->refund(
            $payment,
            $refund->amount,
            $refund->refund_key,
            $refund->reason,
        );

        $refund->update([
            'status' => $result->success ? RefundStatus::Success : RefundStatus::Failed,
            'gateway_refund_id' => $result->gatewayRefundId,
            'raw_response' => $result->raw,
            'processed_at' => now(),
        ]);

        $this->notifications->refundStatus($refund);
    }

    public function markForManualHandling(Refund $refund, string $reason): void
    {
        DB::transaction(function () use ($refund, $reason): void {
            $refund->update([
                'status' => RefundStatus::Failed,
                'processed_at' => now(),
                'raw_response' => array_merge($refund->raw_response ?? [], ['manual_reason' => $reason]),
            ]);
        });

        $this->notifications->refundStatus($refund);
    }
}
