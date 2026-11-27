<?php

namespace Database\Factories;

use App\Models\Venue;
use App\Models\VenuePhoto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VenuePhoto>
 */
class VenuePhotoFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'venue_id' => Venue::factory(),
            'path' => 'venues/placeholder.jpg',
            'sort_order' => 0,
            'is_primary' => true,
            'status' => 'active',
        ];
    }
}
