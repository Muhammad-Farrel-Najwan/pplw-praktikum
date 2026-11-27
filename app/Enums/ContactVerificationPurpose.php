<?php

namespace App\Enums;

enum ContactVerificationPurpose: string
{
    case Verify = 'verify';
    case Change = 'change';

    public function label(): string
    {
        return match ($this) {
            self::Verify => 'Verifikasi',
            self::Change => 'Perubahan Kontak',
        };
    }
}
