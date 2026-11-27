<?php

namespace Database\Factories;

use App\Enums\ContactVerificationPurpose;
use App\Enums\OtpChannel;
use App\Models\ContactVerification;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<ContactVerification>
 */
class ContactVerificationFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'channel' => OtpChannel::Email,
            'destination' => fake()->safeEmail(),
            'pending_value' => null,
            'purpose' => ContactVerificationPurpose::Verify,
            'code_hash' => Hash::make('123456'),
            'attempts' => 0,
            'expires_at' => now()->addMinutes(10),
            'consumed_at' => null,
            'last_sent_at' => now(),
        ];
    }
}
