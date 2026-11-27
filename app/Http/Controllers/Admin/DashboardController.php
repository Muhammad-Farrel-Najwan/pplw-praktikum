<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Transaksi;
use App\Models\Users;
use App\Models\Venue;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $statistik = [
            'pengguna' => Users::query()->count(),
            'venue' => Venue::query()->count(),
            'transaksi' => Transaksi::query()->count(),
            'pendapatan' => Pembayaran::query()->sum('jumlah'),
        ];

        $transaksiTerbaru = Transaksi::query()
            ->with(['lapangan.venue', 'pengguna'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', [
            'statistik' => $statistik,
            'transaksiTerbaru' => $transaksiTerbaru,
        ]);
    }
}
