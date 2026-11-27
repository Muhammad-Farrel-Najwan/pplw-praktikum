<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Owner = 'owner';
    case User = 'user';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Owner => 'Pemilik Venue',
            self::User => 'Pengguna',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Admin => 'bg-violet-100 text-violet-700',
            self::Owner => 'bg-amber-100 text-amber-700',
            self::User => 'bg-sky-100 text-sky-700',
        };
    }
}
