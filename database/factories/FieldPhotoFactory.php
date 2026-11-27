<?php

namespace Database\Factories;

use App\Models\Field;
use App\Models\FieldPhoto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FieldPhoto>
 */
class FieldPhotoFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'field_id' => Field::factory(),
            'path' => 'fields/placeholder.jpg',
            'sort_order' => 0,
            'is_primary' => true,
        ];
    }
}
