<?php

namespace App\Enums;

enum PaymentType: string
{
    case Dp = 'dp';
    case Settlement = 'settlement';
    case Full = 'full';

    public function label(): string
    {
        return match ($this) {
            self::Dp => 'DP 50%',
            self::Settlement => 'Pelunasan',
            self::Full => 'Bayar Penuh',
        };
    }
}
