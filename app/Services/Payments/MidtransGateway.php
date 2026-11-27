<?php

namespace App\Services\Payments;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class MidtransGateway implements PaymentGateway
{
    public function createTransaction(Booking $booking, Payment $payment): PaymentResult
    {
        $serverKey = (string) config('platform.payment.midtrans.server_key');

        if ($serverKey === '') {
            throw new RuntimeException('MIDTRANS_SERVER_KEY belum diatur.');
        }

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->post((string) config('platform.payment.midtrans.snap_url'), [
                'transaction_details' => [
                    'order_id' => $payment->order_id,
                    'gross_amount' => $payment->amount,
                ],
                'item_details' => [
                    [
                        'id' => (string) $booking->field_id,
                        'price' => $payment->amount,
                        'quantity' => 1,
                        'name' => Str::limit($booking->field->venue->name.' - '.$booking->field->name, 50),
                    ],
                ],
                'customer_details' => [
                    'first_name' => $booking->customer_name,
                    'email' => $booking->user?->email,
                    'phone' => $booking->customer_phone,
                ],
                'enabled_payments' => config('platform.payment.methods'),
                'expiry' => [
                    'start_time' => now()->format('Y-m-d H:i:s O'),
                    'unit' => 'minutes',
                    'duration' => config('platform.booking.payment_timeout_minutes'),
                ],
            ])
            ->throw()
            ->json();

        return new PaymentResult(
            token: (string) ($response['token'] ?? ''),
            redirectUrl: (string) ($response['redirect_url'] ?? ''),
            raw: $response,
        );
    }

    public function refund(Payment $payment, int $amount, string $refundKey, string $reason): RefundResult
    {
        $serverKey = (string) config('platform.payment.midtrans.server_key');

        if ($serverKey === '') {
            return new RefundResult(false, error: 'MIDTRANS_SERVER_KEY belum diatur.');
        }

        $baseUrl = config('platform.payment.midtrans.is_production')
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->post($baseUrl.'/v2/'.$payment->order_id.'/refund', [
                'refund_key' => $refundKey,
                'amount' => $amount,
                'reason' => $reason,
            ]);

        $payload = $response->json() ?? [];

        if (! $response->successful() || ($payload['status_code'] ?? '') !== '200') {
            return new RefundResult(
                success: false,
                raw: $payload,
                error: $payload['status_message'] ?? 'Refund Midtrans gagal.',
            );
        }

        return new RefundResult(
            success: true,
            gatewayRefundId: $payload['refund_id'] ?? $refundKey,
            raw: $payload,
        );
    }

    public function verifySignature(array $payload): bool
    {
        $serverKey = (string) config('platform.payment.midtrans.server_key');

        if ($serverKey === '') {
            return false;
        }

        $expected = hash('sha512',
            ($payload['order_id'] ?? '').
            ($payload['status_code'] ?? '').
            ($payload['gross_amount'] ?? '').
            $serverKey
        );

        return hash_equals($expected, (string) ($payload['signature_key'] ?? ''));
    }
}
