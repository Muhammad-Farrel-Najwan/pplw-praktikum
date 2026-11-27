<?php

namespace Database\Factories;

use App\Enums\ChangeRequestStatus;
use App\Models\User;
use App\Models\Venue;
use App\Models\VenueChangeRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VenueChangeRequest>
 */
class VenueChangeRequestFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'venue_id' => Venue::factory(),
            'requested_by' => User::factory()->owner(),
            'payload' => ['name' => fake()->company()],
            'status' => ChangeRequestStatus::Pending,
        ];
    }
}
