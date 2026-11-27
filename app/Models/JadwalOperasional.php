<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalOperasional extends Model
{
    protected $table = 'jadwal_operasional';

    protected $fillable = [
        'venue_id',
        'hari',
        'jam_buka',
        'jam_tutup',
        'tutup',
    ];

    protected function casts(): array
    {
        return [
            'hari' => 'integer',
            'tutup' => 'boolean',
        ];
    }

    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class, 'venue_id');
    }

    public function namaHari(): string
    {
        return [
            0 => 'Minggu',
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
        ][$this->hari] ?? '-';
    }
}
