<?php

namespace App\Enums;

enum OtpChannel: string
{
    case Email = 'email';
    case Phone = 'phone';

    public function label(): string
    {
        return match ($this) {
            self::Email => 'Email',
            self::Phone => 'Telepon',
        };
    }
}
