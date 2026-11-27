<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Transaksi extends Model
{
    protected $table = 'transaksi';

    protected $fillable = [
        'kode',
        'user_id',
        'lapangan_id',
        'nama_customer',
        'kontak_customer',
        'sumber',
        'tanggal_main',
        'jam_mulai',
        'jam_selesai',
        'durasi_jam',
        'total_harga',
        'status',
        'catatan',
        'kedaluwarsa_pada',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_main' => 'date',
            'kedaluwarsa_pada' => 'datetime',
            'durasi_jam' => 'integer',
            'total_harga' => 'integer',
        ];
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Users::class, 'user_id');
    }

    public function lapangan(): BelongsTo
    {
        return $this->belongsTo(Lapangan::class, 'lapangan_id');
    }

    public function detail(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class, 'transaksi_id');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'transaksi_id');
    }

    public function rating(): HasOne
    {
        return $this->hasOne(Rating::class, 'transaksi_id');
    }

    public function labelStatus(): string
    {
        return [
            'pending' => 'Belum Bayar',
            'lunas' => 'Lunas',
            'selesai' => 'Selesai',
            'batal' => 'Batal',
        ][$this->status] ?? $this->status;
    }

    public function badgeStatus(): string
    {
        return [
            'pending' => 'bg-amber-100 text-amber-700',
            'lunas' => 'bg-emerald-100 text-emerald-700',
            'selesai' => 'bg-sky-100 text-sky-700',
            'batal' => 'bg-rose-100 text-rose-700',
        ][$this->status] ?? 'bg-ink-100 text-ink-600';
    }
}
