<?php

namespace Database\Factories;

use App\Models\Field;
use App\Models\Sport;
use App\Models\Venue;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Field>
 */
class FieldFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'venue_id' => Venue::factory(),
            'sport_id' => Sport::factory(),
            'name' => 'Lapangan '.fake()->unique()->numerify('##'),
            'description' => fake()->sentence(),
            'price_per_hour' => fake()->randomElement([80000, 100000, 125000, 150000]),
            'is_active' => true,
        ];
    }
}
