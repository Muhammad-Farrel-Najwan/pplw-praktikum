<?php

namespace Database\Factories;

use App\Enums\BookingSource;
use App\Enums\BookingStatus;
use App\Enums\PaymentType;
use App\Models\Booking;
use App\Models\Field;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = now()->addDays(2)->setTime(8, 0);
        $duration = 1;
        $price = 100000;

        return [
            'code' => 'BK-'.Str::upper(Str::random(8)),
            'field_id' => Field::factory(),
            'user_id' => User::factory(),
            'source' => BookingSource::Online,
            'customer_name' => fake()->name(),
            'customer_phone' => fake()->numerify('08##########'),
            'notes' => null,
            'start_at' => $start,
            'end_at' => $start->copy()->addHours($duration),
            'duration_hours' => $duration,
            'price_per_hour' => $price,
            'total_price' => $price * $duration,
            'payment_type' => PaymentType::Full,
            'status' => BookingStatus::PendingPayment,
            'expires_at' => now()->addMinutes(5),
            'terms_accepted_at' => now(),
            'paid_amount' => 0,
        ];
    }

    public function confirmed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => BookingStatus::Confirmed,
            'paid_amount' => $attributes['total_price'],
        ]);
    }

    public function offline(): static
    {
        return $this->state(fn (array $attributes) => [
            'source' => BookingSource::Offline,
            'user_id' => null,
            'payment_type' => null,
            'status' => BookingStatus::Confirmed,
            'paid_amount' => 0,
            'terms_accepted_at' => null,
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => BookingStatus::Completed,
            'start_at' => now()->subHours(3),
            'end_at' => now()->subHours(2),
            'completed_at' => now()->subHours(2),
            'paid_amount' => $attributes['total_price'],
        ]);
    }
}
