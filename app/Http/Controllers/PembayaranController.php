<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Services\LayananPembayaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PembayaranController extends Controller
{
    public function create(Transaksi $transaksi): View|RedirectResponse
    {
        abort_unless($transaksi->user_id === auth()->id(), 403);

        if ($this->sudahKedaluwarsa($transaksi)) {
            return redirect()
                ->route('transaksi.show', $transaksi)
                ->with('error', 'Waktu pembayaran habis. Transaksi dibatalkan dan slot dilepas.');
        }

        if ($transaksi->status !== 'pending') {
            return redirect()
                ->route('transaksi.show', $transaksi)
                ->with('error', 'Transaksi ini tidak menunggu pembayaran.');
        }

        $transaksi->load('lapangan.venue');

        return view('pembayaran.create', [
            'transaksi' => $transaksi,
        ]);
    }

    public function bayar(Request $request, Transaksi $transaksi, LayananPembayaran $layananPembayaran): RedirectResponse
    {
        abort_unless($transaksi->user_id === auth()->id(), 403);
        abort_if($this->sudahKedaluwarsa($transaksi), 403, 'Waktu pembayaran sudah habis.');

        $data = $request->validate([
            'metode' => ['required', 'in:klik,transfer,qris,tunai'],
        ]);

        $layananPembayaran->bayar($transaksi, $data['metode']);

        return redirect()
            ->route('transaksi.show', $transaksi)
            ->with('status', 'Pembayaran lunas berhasil dicatat.');
    }

    private function sudahKedaluwarsa(Transaksi $transaksi): bool
    {
        if ($transaksi->status !== 'pending'
            || $transaksi->kedaluwarsa_pada === null
            || ! $transaksi->kedaluwarsa_pada->isPast()) {
            return false;
        }

        $transaksi->detail()->delete();
        $transaksi->update(['status' => 'batal']);

        return true;
    }
}
