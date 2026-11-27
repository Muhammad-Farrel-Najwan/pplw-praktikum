<?php

namespace App\Services\Otp;

use Illuminate\Support\Facades\Log;

class LogSmsSender implements SmsSender
{
    public function send(string $phone, string $message): void
    {
        Log::info('OTP SMS (development driver)', [
            'phone' => $phone,
            'message' => $message,
        ]);
    }
}
