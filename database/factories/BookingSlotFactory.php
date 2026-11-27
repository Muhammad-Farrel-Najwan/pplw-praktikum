<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\BookingSlot;
use App\Models\Field;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BookingSlot>
 */
class BookingSlotFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory(),
            'field_id' => Field::factory(),
            'slot_at' => now()->addDays(2)->setTime(8, 0),
            'created_at' => now(),
        ];
    }
}
