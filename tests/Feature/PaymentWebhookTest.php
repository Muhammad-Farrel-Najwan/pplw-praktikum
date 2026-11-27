<?php

namespace Tests\Feature;

use App\Enums\BookingSource;
use App\Enums\BookingStatus;
use App\Enums\VenueStatus;
use App\Models\Booking;
use App\Models\Field;
use App\Models\Payment;
use App\Models\Sport;
use App\Models\User;
use App\Models\Venue;
use App\Services\Payments\MidtransGateway;
use App\Services\Payments\PaymentGateway;
use App\Services\Payments\PaymentResult;
use App\Services\Payments\RefundResult;
use App\Services\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class PaymentWebhookTest extends TestCase
{
    use RefreshDatabase;

    private function createBookableField(): Field
    {
        $owner = User::factory()->owner()->create();
        $venue = Venue::factory()->for($owner, 'owner')->create([
            'status' => VenueStatus::Published,
            'published_at' => now(),
        ]);
        $sport = Sport::factory()->create();

        $field = Field::factory()->for($venue)->for($sport)->create([
            'price_per_hour' => 100000,
            'is_active' => true,
        ]);

        foreach (range(0, 6) as $day) {
            $field->operatingHours()->create([
                'day_of_week' => $day,
                'open_time' => '08:00',
                'close_time' => '22:00',
                'is_closed' => false,
            ]);
        }

        return $field;
    }

    private function createPendingPayment(): array
    {
        $user = User::factory()->create();
        $field = $this->createBookableField();
        $start = now()->addDays(2)->setTime(8, 0);

        $this->actingAs($user)->post(route('bookings.store'), [
            'field_id' => $field->id,
            'date' => $start->toDateString(),
            'start_time' => '08:00',
            'duration_hours' => 1,
            'payment_type' => 'full',
            'terms' => '1',
        ])->assertRedirect();

        $booking = Booking::query()->latest('id')->firstOrFail();

        $this->post(route('payments.store', $booking), [
            'payment_type' => 'full',
            'terms' => '1',
        ])->assertRedirect();

        return [$booking, $booking->payments()->firstOrFail()];
    }

    public function test_duplicate_success_notification_is_idempotent(): void
    {
        Notification::fake();

        [$booking, $payment] = $this->createPendingPayment();

        $payload = [
            'order_id' => $payment->order_id,
            'transaction_status' => 'settlement',
            'status_code' => '200',
            'gross_amount' => (string) $payment->amount,
            'signature_key' => 'fake',
        ];

        app(PaymentService::class)->handleNotification($payload);
        app(PaymentService::class)->handleNotification($payload);

        $booking->refresh();

        $this->assertSame(BookingStatus::Confirmed, $booking->status);
        $this->assertSame(100000, $booking->paid_amount);
    }

    public function test_invalid_signature_is_rejected(): void
    {
        [$booking, $payment] = $this->createPendingPayment();

        $this->app->instance(PaymentGateway::class, new class implements PaymentGateway
        {
            public function createTransaction(Booking $booking, Payment $payment): PaymentResult
            {
                return new PaymentResult('token', 'https://example.test');
            }

            public function refund(Payment $payment, int $amount, string $refundKey, string $reason): RefundResult
            {
                return new RefundResult(true);
            }

            public function verifySignature(array $payload): bool
            {
                return false;
            }
        });

        $this->app->forgetInstance(PaymentService::class);

        $this->expectException(ValidationException::class);

        app(PaymentService::class)->handleNotification([
            'order_id' => $payment->order_id,
            'transaction_status' => 'settlement',
            'signature_key' => 'invalid',
        ]);
    }

    public function test_midtrans_signature_verification(): void
    {
        config(['platform.payment.midtrans.server_key' => 'secret-key']);

        $gateway = new MidtransGateway;

        $payload = [
            'order_id' => 'ORDER-123',
            'status_code' => '200',
            'gross_amount' => '100000',
        ];

        $payload['signature_key'] = hash('sha512', 'ORDER-123'.'200'.'100000'.'secret-key');

        $this->assertTrue($gateway->verifySignature($payload));

        $payload['signature_key'] = 'wrong';

        $this->assertFalse($gateway->verifySignature($payload));
    }

    public function test_owner_can_create_offline_booking_without_payment(): void
    {
        $owner = User::factory()->owner()->create();
        $field = $this->createBookableField();
        $field->venue->update(['owner_id' => $owner->id]);

        $start = now()->addDays(2)->setTime(9, 0);

        $this->actingAs($owner)->post(route('owner.bookings.store'), [
            'field_id' => $field->id,
            'customer_name' => 'Walk-in Customer',
            'customer_phone' => '081234567890',
            'start_at' => $start->toDateString(),
            'start_time' => '09:00',
            'duration_hours' => 1,
            'notes' => 'Bayar di tempat.',
        ])->assertRedirect();

        $booking = Booking::query()->latest('id')->firstOrFail();

        $this->assertSame(BookingSource::Offline, $booking->source);
        $this->assertSame(BookingStatus::Confirmed, $booking->status);
        $this->assertNull($booking->user_id);
        $this->assertSame(0, $booking->paid_amount);
        $this->assertDatabaseCount('payments', 0);
        $this->assertDatabaseCount('booking_slots', 1);
    }
}
