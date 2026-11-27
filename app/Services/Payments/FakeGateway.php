<?php

namespace App\Services\Payments;

use App\Models\Booking;
use App\Models\Payment;

class FakeGateway implements PaymentGateway
{
    public function createTransaction(Booking $booking, Payment $payment): PaymentResult
    {
        return new PaymentResult(
            token: 'FAKE-'.$payment->order_id,
            redirectUrl: route('payments.fake', $payment),
            raw: ['gateway' => 'fake', 'order_id' => $payment->order_id],
        );
    }

    public function refund(Payment $payment, int $amount, string $refundKey, string $reason): RefundResult
    {
        return new RefundResult(
            success: true,
            gatewayRefundId: 'FAKE-REFUND-'.$refundKey,
            raw: ['gateway' => 'fake', 'amount' => $amount, 'reason' => $reason],
        );
    }

    public function verifySignature(array $payload): bool
    {
        return true;
    }
}
