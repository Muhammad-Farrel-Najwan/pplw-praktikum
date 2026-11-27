<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Lapangan extends Model
{
    protected $table = 'lapangan';

    protected $fillable = [
        'venue_id',
        'jenis_lapangan_id',
        'nama',
        'harga_per_jam',
        'foto',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'harga_per_jam' => 'integer',
        ];
    }

    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class, 'venue_id');
    }

    public function jenis(): BelongsTo
    {
        return $this->belongsTo(JenisLapangan::class, 'jenis_lapangan_id');
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'lapangan_id');
    }

    public function rating(): HasMany
    {
        return $this->hasMany(Rating::class, 'lapangan_id');
    }

    public function fotoUrl(): ?string
    {
        return $this->foto !== null ? Storage::disk('public')->url($this->foto) : null;
    }
}
