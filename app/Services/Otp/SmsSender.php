<?php

namespace App\Services\Otp;

interface SmsSender
{
    public function send(string $phone, string $message): void;
}
