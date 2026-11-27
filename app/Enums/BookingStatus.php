<?php

namespace App\Enums;

enum BookingStatus: string
{
    case PendingPayment = 'pending_payment';
    case Confirmed = 'confirmed';
    case Expired = 'expired';
    case Cancelled = 'cancelled';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::PendingPayment => 'Menunggu Pembayaran',
            self::Confirmed => 'Terkonfirmasi',
            self::Expired => 'Kedaluwarsa',
            self::Cancelled => 'Dibatalkan',
            self::Completed => 'Selesai',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::PendingPayment => 'bg-amber-100 text-amber-700',
            self::Confirmed => 'bg-emerald-100 text-emerald-700',
            self::Expired => 'bg-slate-100 text-slate-600',
            self::Cancelled => 'bg-rose-100 text-rose-700',
            self::Completed => 'bg-sky-100 text-sky-700',
        };
    }

    /**
     * @return array<int, self>
     */
    public static function activeStatuses(): array
    {
        return [self::PendingPayment, self::Confirmed];
    }
}
