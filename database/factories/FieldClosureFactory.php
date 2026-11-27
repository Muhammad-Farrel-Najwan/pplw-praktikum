<?php

namespace Database\Factories;

use App\Models\Field;
use App\Models\FieldClosure;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FieldClosure>
 */
class FieldClosureFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = now()->addDays(2)->setTime(8, 0);

        return [
            'field_id' => Field::factory(),
            'start_at' => $start,
            'end_at' => $start->copy()->addHours(2),
            'reason' => 'Pemeliharaan lapangan.',
        ];
    }
}
