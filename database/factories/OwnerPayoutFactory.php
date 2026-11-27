<?php

namespace Database\Factories;

use App\Models\OwnerPayout;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OwnerPayout>
 */
class OwnerPayoutFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'owner_id' => User::factory()->owner(),
            'amount' => fake()->randomElement([500000, 750000, 1000000]),
            'paid_at' => today(),
            'reference' => 'TRF-'.fake()->unique()->numerify('########'),
            'notes' => null,
            'created_by' => User::factory()->admin(),
        ];
    }
}
