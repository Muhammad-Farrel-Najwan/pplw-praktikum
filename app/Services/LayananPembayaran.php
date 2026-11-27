<?php

namespace App\Services;

use App\Models\Pembayaran;
use App\Models\Transaksi;
use Illuminate\Validation\ValidationException;

class LayananPembayaran
{
    public function bayar(Transaksi $transaksi, string $metode = 'klik'): Pembayaran
    {
        if ($transaksi->status !== 'pending') {
            throw ValidationException::withMessages([
                'transaksi' => 'Transaksi ini tidak menunggu pembayaran.',
            ]);
        }

        $pembayaran = Pembayaran::create([
            'transaksi_id' => $transaksi->id,
            'jumlah' => $transaksi->total_harga,
            'metode' => $metode,
            'dibayar_pada' => now(),
        ]);

        $transaksi->update([
            'status' => 'lunas',
            'kedaluwarsa_pada' => null,
        ]);

        return $pembayaran;
    }
}
