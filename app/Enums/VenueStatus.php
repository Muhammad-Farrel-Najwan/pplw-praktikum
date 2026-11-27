<?php

namespace App\Enums;

enum VenueStatus: string
{
    case Draft = 'draft';
    case PendingApproval = 'pending_approval';
    case Published = 'published';
    case Rejected = 'rejected';
    case Suspended = 'suspended';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::PendingApproval => 'Menunggu Persetujuan',
            self::Published => 'Tayang',
            self::Rejected => 'Ditolak',
            self::Suspended => 'Disuspend',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Draft => 'bg-slate-100 text-slate-600',
            self::PendingApproval => 'bg-amber-100 text-amber-700',
            self::Published => 'bg-emerald-100 text-emerald-700',
            self::Rejected => 'bg-rose-100 text-rose-700',
            self::Suspended => 'bg-rose-100 text-rose-700',
        };
    }
}
