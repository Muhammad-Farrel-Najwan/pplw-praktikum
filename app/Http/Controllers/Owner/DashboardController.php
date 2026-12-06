<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Lapangan;
use App\Models\Pembayaran;
use App\Models\Transaksi;
use App\Models\Venue;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $owner = auth()->user();

        $venueIds = Venue::query()->where('owner_id', $owner->id)->pluck('id');
        $lapanganIds = Lapangan::query()->whereIn('venue_id', $venueIds)->pluck('id');
        $transaksiIds = Transaksi::query()->whereIn('lapangan_id', $lapanganIds)->pluck('id');

        $statistik = [
            'venue' => $venueIds->count(),
            'lapangan' => $lapanganIds->count(),
            'transaksi' => $transaksiIds->count(),
            'pendapatan' => Pembayaran::query()->whereIn('transaksi_id', $transaksiIds)->whereHas('transaksi', function ($query) {
                $query->where('status', 'selesai');
            })->sum('jumlah'),
        ];

        $transaksiTerbaru = Transaksi::query()
            ->whereIn('lapangan_id', $lapanganIds)
            ->with('lapangan.venue')
            ->latest()
            ->take(5)
            ->get();

        return view('owner.dashboard', [
            'statistik' => $statistik,
            'transaksiTerbaru' => $transaksiTerbaru,
        ]);
    }
}
