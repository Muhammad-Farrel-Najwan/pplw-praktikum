<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Enums\PaymentType;
use App\Enums\VenueStatus;
use App\Models\Booking;
use App\Models\Field;
use App\Models\Refund;
use App\Models\Sport;
use App\Models\User;
use App\Models\Venue;
use App\Services\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class BookingFlowTest extends TestCase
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

    private function createConfirmedBooking(User $user, Field $field, int $duration = 1): Booking
    {
        $start = now()->addDays(2)->setTime(8, 0);

        $response = $this->actingAs($user)->post(route('bookings.store'), [
            'field_id' => $field->id,
            'date' => $start->toDateString(),
            'start_time' => '08:00',
            'duration_hours' => $duration,
            'payment_type' => 'full',
            'terms' => '1',
        ]);

        $response->assertRedirect();
        $booking = Booking::query()->latest('id')->firstOrFail();

        $this->post(route('payments.store', $booking), [
            'payment_type' => 'full',
            'terms' => '1',
        ])->assertRedirect();

        $payment = $booking->payments()->firstOrFail();
        $this->post(route('payments.fake.complete', $payment))->assertRedirect(route('bookings.show', $booking));

        return $booking->refresh();
    }

    public function test_user_can_create_booking_and_pay_with_fake_gateway(): void
    {
        Notification::fake();

        $user = User::factory()->create();
        $field = $this->createBookableField();
        $start = now()->addDays(2)->setTime(8, 0);

        $response = $this->actingAs($user)->post(route('bookings.store'), [
            'field_id' => $field->id,
            'date' => $start->toDateString(),
            'start_time' => '08:00',
            'duration_hours' => 2,
            'payment_type' => 'full',
            'terms' => '1',
        ]);

        $response->assertRedirect();
        $booking = Booking::query()->latest('id')->firstOrFail();

        $this->assertSame(BookingStatus::PendingPayment, $booking->status);
        $this->assertSame(200000, $booking->total_price);
        $this->assertDatabaseCount('booking_slots', 2);

        $this->post(route('payments.store', $booking), [
            'payment_type' => 'full',
            'terms' => '1',
        ])->assertRedirect();

        $payment = $booking->payments()->firstOrFail();
        $this->post(route('payments.fake.complete', $payment))->assertRedirect(route('bookings.show', $booking));

        $booking->refresh();

        $this->assertSame(BookingStatus::Confirmed, $booking->status);
        $this->assertSame(200000, $booking->paid_amount);
        $this->assertSame(PaymentStatus::Success, $payment->refresh()->status);
    }

    public function test_overlapping_booking_is_rejected(): void
    {
        $user = User::factory()->create();
        $field = $this->createBookableField();
        $start = now()->addDays(2)->setTime(8, 0);

        $this->actingAs($user)->post(route('bookings.store'), [
            'field_id' => $field->id,
            'date' => $start->toDateString(),
            'start_time' => '08:00',
            'duration_hours' => 2,
            'payment_type' => 'full',
            'terms' => '1',
        ])->assertRedirect();

        $response = $this->post(route('bookings.store'), [
            'field_id' => $field->id,
            'date' => $start->toDateString(),
            'start_time' => '09:00',
            'duration_hours' => 1,
            'payment_type' => 'full',
            'terms' => '1',
        ]);

        $response->assertSessionHasErrors('start_at');
        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_dp_is_rejected_when_booking_is_within_two_hours(): void
    {
        $this->travelTo(Carbon::parse('2026-11-26 10:00:00'));

        $user = User::factory()->create();
        $field = $this->createBookableField();

        $response = $this->actingAs($user)->post(route('bookings.store'), [
            'field_id' => $field->id,
            'date' => '2026-11-26',
            'start_time' => '11:00',
            'duration_hours' => 1,
            'payment_type' => 'dp',
            'terms' => '1',
        ]);

        $response->assertSessionHasErrors('payment_type');
        $this->assertDatabaseCount('bookings', 0);

        $this->travelBack();
    }

    public function test_dp_is_allowed_when_booking_is_more_than_two_hours_away(): void
    {
        $this->travelTo(Carbon::parse('2026-11-26 10:00:00'));

        $user = User::factory()->create();
        $field = $this->createBookableField();

        $this->actingAs($user)->post(route('bookings.store'), [
            'field_id' => $field->id,
            'date' => '2026-11-26',
            'start_time' => '13:00',
            'duration_hours' => 1,
            'payment_type' => 'dp',
            'terms' => '1',
        ])->assertRedirect();

        $booking = Booking::query()->latest('id')->firstOrFail();
        $this->assertSame(PaymentType::Dp, $booking->payment_type);

        $this->travelBack();
    }

    public function test_user_cancellation_within_30_minutes_gets_full_refund(): void
    {
        Notification::fake();
        Queue::fake();

        $user = User::factory()->create();
        $field = $this->createBookableField();
        $booking = $this->createConfirmedBooking($user, $field);

        $this->actingAs($user)->post(route('bookings.cancel', $booking), [
            'reason' => 'Ada acara keluarga.',
        ])->assertRedirect();

        $booking->refresh();
        $this->assertSame(BookingStatus::Cancelled, $booking->status);

        $refund = Refund::query()->firstOrFail();
        $this->assertSame(100000, $refund->amount);
    }

    public function test_user_cancellation_after_30_minutes_is_reduced_by_10_percent(): void
    {
        Notification::fake();
        Queue::fake();

        $user = User::factory()->create();
        $field = $this->createBookableField();
        $booking = $this->createConfirmedBooking($user, $field);

        $booking->payments()->firstOrFail()->update(['paid_at' => now()->subMinutes(31)]);

        $this->actingAs($user)->post(route('bookings.cancel', $booking), [
            'reason' => 'Berubah rencana.',
        ])->assertRedirect();

        $refund = Refund::query()->firstOrFail();
        $this->assertSame(90000, $refund->amount);
    }

    public function test_unpaid_dp_is_cancelled_and_half_dp_is_refunded(): void
    {
        Notification::fake();
        Queue::fake();

        $user = User::factory()->create();
        $field = $this->createBookableField();

        $start = now()->addDays(2)->setTime(8, 0);

        $this->actingAs($user)->post(route('bookings.store'), [
            'field_id' => $field->id,
            'date' => $start->toDateString(),
            'start_time' => '08:00',
            'duration_hours' => 1,
            'payment_type' => 'dp',
            'terms' => '1',
        ])->assertRedirect();

        $booking = Booking::query()->latest('id')->firstOrFail();

        $this->post(route('payments.store', $booking), [
            'payment_type' => 'dp',
            'terms' => '1',
        ])->assertRedirect();

        $payment = $booking->payments()->firstOrFail();
        $this->post(route('payments.fake.complete', $payment))->assertRedirect();

        $booking->update(['start_at' => now()->addHour(), 'end_at' => now()->addHours(2)]);

        $this->artisan('bookings:cancel-unpaid-dp')->assertSuccessful();

        $booking->refresh();
        $this->assertSame(BookingStatus::Cancelled, $booking->status);

        $refund = Refund::query()->firstOrFail();
        $this->assertSame(25000, $refund->amount);
    }

    public function test_late_payment_after_expiry_is_refunded_fully(): void
    {
        Notification::fake();
        Queue::fake();

        $user = User::factory()->create();
        $field = $this->createBookableField();
        $booking = $this->createConfirmedBooking($user, $field);

        $booking->update(['status' => BookingStatus::Expired]);
        $payment = $booking->payments()->firstOrFail();
        $payment->update(['status' => PaymentStatus::Pending, 'paid_at' => null]);

        app(PaymentService::class)->markSuccess($payment, ['transaction_status' => 'settlement']);

        $refund = Refund::query()->firstOrFail();
        $this->assertSame(100000, $refund->amount);
        $this->assertSame($payment->id, $refund->payment_id);
    }
}
