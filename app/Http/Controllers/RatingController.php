<?php

namespace App\Http\Controllers;

use App\Models\Rating;
use App\Models\Transaksi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function store(Request $request, Transaksi $transaksi): RedirectResponse
    {
        abort_unless($transaksi->user_id === auth()->id(), 403);
        abort_unless($transaksi->status === 'selesai', 403);
        abort_if(Rating::query()->where('transaksi_id', $transaksi->id)->exists(), 403);

        $data = $request->validate([
            'nilai' => ['required', 'integer', 'min:1', 'max:5'],
            'komentar' => ['nullable', 'string', 'max:500'],
        ]);

        Rating::create([
            'transaksi_id' => $transaksi->id,
            'user_id' => auth()->id(),
            'lapangan_id' => $transaksi->lapangan_id,
            'nilai' => $data['nilai'],
            'komentar' => $data['komentar'] ?? null,
        ]);

        return back()->with('status', 'Terima kasih, rating Anda sudah disimpan.');
    }
}
