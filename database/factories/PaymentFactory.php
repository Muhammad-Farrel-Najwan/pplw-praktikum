<?php

namespace Database\Factories;

use App\Enums\PaymentStatus;
use App\Enums\PaymentType;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory(),
            'order_id' => 'ORDER-'.Str::upper(Str::random(10)),
            'type' => PaymentType::Full,
            'amount' => 100000,
            'status' => PaymentStatus::Pending,
            'gateway' => 'fake',
            'raw_response' => null,
            'expires_at' => now()->addMinutes(5),
        ];
    }

    public function success(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => PaymentStatus::Success,
            'paid_at' => now(),
        ]);
    }
}
