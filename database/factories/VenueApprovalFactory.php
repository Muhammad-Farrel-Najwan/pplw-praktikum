<?php

namespace Database\Factories;

use App\Enums\ApprovalAction;
use App\Models\User;
use App\Models\Venue;
use App\Models\VenueApproval;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VenueApproval>
 */
class VenueApprovalFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'venue_id' => Venue::factory(),
            'admin_id' => User::factory()->admin(),
            'action' => ApprovalAction::Submitted,
            'reason' => null,
        ];
    }
}
