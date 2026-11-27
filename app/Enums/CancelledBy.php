<?php

namespace App\Enums;

enum CancelledBy: string
{
    case User = 'user';
    case Owner = 'owner';
    case Admin = 'admin';
    case System = 'system';

    public function label(): string
    {
        return match ($this) {
            self::User => 'Pengguna',
            self::Owner => 'Pemilik',
            self::Admin => 'Admin',
            self::System => 'Sistem',
        };
    }
}
