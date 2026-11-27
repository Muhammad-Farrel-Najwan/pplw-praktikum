<?php

namespace App\Services\Payments;

use App\Models\Booking;
use App\Models\Payment;

interface PaymentGateway
{
    public function createTransaction(Booking $booking, Payment $payment): PaymentResult;

    public function refund(Payment $payment, int $amount, string $refundKey, string $reason): RefundResult;

    /**
     * @param  array<string, mixed>  $payload
     */
    public function verifySignature(array $payload): bool;
}
