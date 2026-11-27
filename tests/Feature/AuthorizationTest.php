<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Sport;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_cannot_view_another_users_booking(): void
    {
        $owner = User::factory()->owner()->create();
        $venue = Venue::factory()->for($owner, 'owner')->create();
        $field = $venue->fields()->create([
            'sport_id' => Sport::factory()->create()->id,
            'name' => 'Lapangan Test',
            'price_per_hour' => 100000,
            'is_active' => true,
        ]);

        $booking = Booking::factory()->confirmed()->for($field)->for(User::factory())->create();

        $otherUser = User::factory()->create();

        $this->actingAs($otherUser)
            ->get(route('bookings.show', $booking))
            ->assertForbidden();
    }

    public function test_owner_cannot_view_another_owners_venue(): void
    {
        $ownerA = User::factory()->owner()->create();
        $ownerB = User::factory()->owner()->create();
        $venue = Venue::factory()->for($ownerA, 'owner')->create();

        $this->actingAs($ownerB)
            ->get(route('owner.venues.show', $venue))
            ->assertForbidden();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }
}
