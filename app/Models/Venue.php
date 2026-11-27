<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Venue extends Model
{
    protected $table = 'venue';

    protected $fillable = [
        'owner_id',
        'kecamatan_id',
        'nama',
        'alamat',
        'deskripsi',
        'status',
    ];

    public function pemilik(): BelongsTo
    {
        return $this->belongsTo(Users::class, 'owner_id');
    }

    public function kecamatan(): BelongsTo
    {
        return $this->belongsTo(Kecamatan::class, 'kecamatan_id');
    }

    public function lapangan(): HasMany
    {
        return $this->hasMany(Lapangan::class, 'venue_id');
    }

    public function jadwal(): HasMany
    {
        return $this->hasMany(JadwalOperasional::class, 'venue_id');
    }

    public function foto(): HasMany
    {
        return $this->hasMany(FotoVenue::class, 'venue_id')->orderBy('urutan')->orderBy('id');
    }

    public function fotoUtama(): ?FotoVenue
    {
        return $this->foto->first();
    }

    public function lapanganAktif(): HasMany
    {
        return $this->lapangan()->where('status', 'aktif');
    }

    public function ratingRata(): float
    {
        $lapanganIds = $this->lapangan()->pluck('id');

        return round((float) Rating::query()->whereIn('lapangan_id', $lapanganIds)->avg('nilai'), 1);
    }
}
