<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Users extends Authenticatable
{
    protected $table = 'users';

    protected $fillable = [
        'role_id',
        'nama',
        'email',
        'password',
        'no_hp',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function peran(): BelongsTo
    {
        return $this->belongsTo(Roles::class, 'role_id');
    }

    public function venue(): HasMany
    {
        return $this->hasMany(Venue::class, 'owner_id');
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'user_id');
    }

    public function rating(): HasMany
    {
        return $this->hasMany(Rating::class, 'user_id');
    }

    public function namaPeran(): string
    {
        return $this->peran?->nama ?? 'user';
    }

    public function routeDashboard(): string
    {
        return match ($this->namaPeran()) {
            'admin' => route('admin.dashboard'),
            'pemilik' => route('owner.dashboard'),
            default => route('dashboard'),
        };
    }
}
