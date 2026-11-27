<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\ChangeRequestStatus;
use App\Enums\VenueStatus;
use App\Models\Booking;
use App\Models\City;
use App\Models\Field;
use App\Models\Payment;
use App\Models\Refund;
use App\Models\Sport;
use App\Models\User;
use App\Models\Venue;
use App\Models\VenuePhoto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class VenueManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createVenueWithRequirements(User $owner, VenueStatus $status = VenueStatus::Draft): Venue
    {
        $city = City::factory()->create();

        $venue = Venue::factory()->for($owner, 'owner')->create([
            'city_id' => $city->id,
            'address' => 'Jl. Test No. 1',
            'latitude' => -6.2,
            'longitude' => 106.8,
            'status' => $status,
            'published_at' => $status === VenueStatus::Published ? now() : null,
        ]);

        VenuePhoto::create([
            'venue_id' => $venue->id,
            'path' => 'venues/test.svg',
            'sort_order' => 0,
            'is_primary' => true,
            'status' => 'active',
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

        return $venue->refresh();
    }

    public function test_unverified_owner_cannot_submit_venue_for_publication(): void
    {
        $owner = User::factory()->unverifiedOwner()->create();
        $venue = $this->createVenueWithRequirements($owner);

        $this->actingAs($owner)
            ->post(route('owner.venues.submit', $venue))
            ->assertSessionHasErrors('venue');

        $this->assertSame(VenueStatus::Draft, $venue->refresh()->status);
    }

    public function test_verified_owner_can_submit_and_admin_can_approve_venue(): void
    {
        Notification::fake();

        $owner = User::factory()->owner()->create();
        $venue = $this->createVenueWithRequirements($owner);
        $admin = User::factory()->admin()->create();

        $this->actingAs($owner)
            ->post(route('owner.venues.submit', $venue))
            ->assertRedirect();

        $this->assertSame(VenueStatus::PendingApproval, $venue->refresh()->status);

        $this->actingAs($admin)
            ->post(route('admin.venues.approve', $venue))
            ->assertRedirect();

        $this->assertSame(VenueStatus::Published, $venue->refresh()->status);
        $this->assertNotNull($venue->published_at);
    }

    public function test_published_venue_name_change_requires_admin_approval(): void
    {
        Notification::fake();

        $owner = User::factory()->owner()->create();
        $venue = $this->createVenueWithRequirements($owner, VenueStatus::Published);
        $admin = User::factory()->admin()->create();
        $originalName = $venue->name;

        $this->actingAs($owner)
            ->put(route('owner.venues.update', $venue), [
                'name' => 'Nama Venue Baru',
                'city_id' => $venue->city_id,
                'address' => $venue->address,
                'description' => $venue->description,
                'latitude' => $venue->latitude,
                'longitude' => $venue->longitude,
            ])
            ->assertRedirect();

        $venue->refresh();
        $this->assertSame($originalName, $venue->name);
        $this->assertDatabaseHas('venue_change_requests', [
            'venue_id' => $venue->id,
            'status' => ChangeRequestStatus::Pending->value,
        ]);

        $changeRequest = $venue->changeRequests()->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.change-requests.approve', $changeRequest))
            ->assertRedirect();

        $this->assertSame('Nama Venue Baru', $venue->refresh()->name);
    }

    public function test_field_deactivation_cancels_active_bookings_with_full_refund(): void
    {
        Notification::fake();

        $owner = User::factory()->owner()->create();
        $venue = $this->createVenueWithRequirements($owner, VenueStatus::Published);
        $field = $venue->fields()->firstOrFail();
        $user = User::factory()->create();

        $booking = Booking::factory()->confirmed()->for($field)->for($user)->create([
            'start_at' => now()->addDays(2)->setTime(8, 0),
            'end_at' => now()->addDays(2)->setTime(9, 0),
            'duration_hours' => 1,
            'price_per_hour' => 100000,
            'total_price' => 100000,
            'paid_amount' => 100000,
        ]);

        Payment::factory()->success()->for($booking)->create(['amount' => 100000]);

        $this->actingAs($owner)
            ->post(route('owner.fields.deactivate.confirm', [$venue, $field]), ['confirm' => 1])
            ->assertRedirect();

        $this->assertFalse($field->refresh()->is_active);
        $this->assertSame(BookingStatus::Cancelled, $booking->refresh()->status);

        $refund = Refund::query()->firstOrFail();
        $this->assertSame(100000, $refund->amount);
    }

    public function test_admin_can_suspend_venue_and_active_bookings_are_cancelled(): void
    {
        Notification::fake();

        $owner = User::factory()->owner()->create();
        $venue = $this->createVenueWithRequirements($owner, VenueStatus::Published);
        $field = $venue->fields()->firstOrFail();
        $user = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $booking = Booking::factory()->confirmed()->for($field)->for($user)->create([
            'start_at' => now()->addDays(2)->setTime(8, 0),
            'end_at' => now()->addDays(2)->setTime(9, 0),
            'duration_hours' => 1,
            'price_per_hour' => 100000,
            'total_price' => 100000,
            'paid_amount' => 100000,
        ]);

        Payment::factory()->success()->for($booking)->create(['amount' => 100000]);

        $this->actingAs($admin)
            ->post(route('admin.venues.suspend', $venue), ['reason' => 'Pelanggaran ketentuan.'])
            ->assertRedirect();

        $this->assertSame(VenueStatus::Suspended, $venue->refresh()->status);
        $this->assertSame(BookingStatus::Cancelled, $booking->refresh()->status);
        $this->assertDatabaseHas('audit_logs', ['action' => 'venue.suspended']);
    }
}
