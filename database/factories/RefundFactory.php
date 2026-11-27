<?php

namespace Database\Factories;

use App\Enums\RefundStatus;
use App\Enums\RefundTrigger;
use App\Models\Booking;
use App\Models\Refund;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Refund>
 */
class RefundFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory(),
            'payment_id' => null,
            'refund_key' => 'REF-'.Str::upper(Str::random(10)),
            'amount' => 100000,
            'reason' => 'Pembatalan booking.',
            'trigger' => RefundTrigger::UserCancellation,
            'status' => RefundStatus::Pending,
        ];
    }
}
