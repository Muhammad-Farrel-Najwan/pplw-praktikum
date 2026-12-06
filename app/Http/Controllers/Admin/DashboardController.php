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
            'users' => Users::query()->count(),
            'venue' => Venue::query()->count(),
            'transaksi' => Transaksi::query()->count(),
            'pendapatan' => Pembayaran::query()->whereHas('transaksi', function ($query) {
                $query->where('status', 'selesai');
            })->sum('jumlah'),
        ];

        $transaksiTerbaru = Transaksi::query()
            ->with(['lapangan.venue', 'users'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', [
            'statistik' => $statistik,
            'transaksiTerbaru' => $transaksiTerbaru,
        ]);
    }
}
