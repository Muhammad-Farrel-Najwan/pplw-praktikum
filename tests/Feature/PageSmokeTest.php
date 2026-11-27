<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Field;
use App\Models\Payment;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_guest_pages_render(): void
    {
        $this->get(route('home'))->assertOk();
        $this->get(route('venues.index'))->assertOk();
        $this->get(route('terms'))->assertOk();
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();

        $venue = Venue::query()->published()->firstOrFail();
        $this->get(route('venues.show', $venue))->assertOk();

        $field = Field::query()->where('is_active', true)->firstOrFail();
        $this->get(route('venues.availability', $venue).'?field_id='.$field->id.'&date='.now()->addDay()->toDateString())
            ->assertOk();
    }

    public function test_user_pages_render(): void
    {
        $user = User::query()->where('email', 'user@bookarena.test')->firstOrFail();
        $booking = Booking::query()->where('user_id', $user->id)->firstOrFail();

        $this->actingAs($user)->get(route('dashboard'))->assertOk();
        $this->actingAs($user)->get(route('bookings.index'))->assertOk();
        $this->actingAs($user)->get(route('bookings.show', $booking))->assertOk();
        $this->actingAs($user)->get(route('profile.edit'))->assertOk();
        $this->actingAs($user)->get(route('notifications.index'))->assertOk();
    }

    public function test_owner_pages_render(): void
    {
        $owner = User::query()->where('email', 'owner@bookarena.test')->firstOrFail();
        $venue = $owner->venues()->firstOrFail();
        $field = $venue->fields()->firstOrFail();
        $booking = Booking::query()->whereHas('field.venue', fn ($query) => $query->where('owner_id', $owner->id))->firstOrFail();

        $this->actingAs($owner)->get(route('owner.dashboard'))->assertOk();
        $this->actingAs($owner)->get(route('owner.venues.index'))->assertOk();
        $this->actingAs($owner)->get(route('owner.venues.show', $venue))->assertOk();
        $this->actingAs($owner)->get(route('owner.venues.edit', $venue))->assertOk();
        $this->actingAs($owner)->get(route('owner.fields.create', $venue))->assertOk();
        $this->actingAs($owner)->get(route('owner.fields.edit', [$venue, $field]))->assertOk();
        $this->actingAs($owner)->get(route('owner.fields.deactivate', [$venue, $field]))->assertOk();
        $this->actingAs($owner)->get(route('owner.bookings.index'))->assertOk();
        $this->actingAs($owner)->get(route('owner.calendar.index'))->assertOk();
        $this->actingAs($owner)->get(route('owner.bookings.create'))->assertOk();
        $this->actingAs($owner)->get(route('owner.bookings.show', $booking))->assertOk();
        $this->actingAs($owner)->get(route('owner.reviews.index'))->assertOk();
        $this->actingAs($owner)->get(route('owner.earnings.index'))->assertOk();
    }

    public function test_admin_pages_render(): void
    {
        $admin = User::query()->where('email', 'admin@bookarena.test')->firstOrFail();
        $venue = Venue::query()->firstOrFail();
        $booking = Booking::query()->firstOrFail();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.venues.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.venues.show', $venue))->assertOk();
        $this->actingAs($admin)->get(route('admin.change-requests.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.sports.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.facilities.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.bookings.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.bookings.show', $booking))->assertOk();
        $this->actingAs($admin)->get(route('admin.payments.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.refunds.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.payouts.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.audit-logs.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.reviews.index'))->assertOk();
    }

    public function test_payment_pages_render(): void
    {
        $user = User::query()->where('email', 'user@bookarena.test')->firstOrFail();
        $booking = Booking::query()
            ->where('user_id', $user->id)
            ->where('status', BookingStatus::PendingPayment)
            ->firstOrFail();

        $this->actingAs($user)->get(route('payments.create', $booking))->assertOk();

        $payment = Payment::query()->where('booking_id', $booking->id)->firstOrFail();
        $this->actingAs($user)->get(route('payments.fake', $payment))->assertOk();
    }
}
