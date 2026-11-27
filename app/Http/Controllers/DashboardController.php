<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $pengguna = auth()->user();

        if ($pengguna->namaPeran() === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($pengguna->namaPeran() === 'pemilik') {
            return redirect()->route('owner.dashboard');
        }

        $transaksi = Transaksi::query()
            ->where('user_id', $pengguna->id)
            ->with('lapangan.venue')
            ->latest()
            ->take(5)
            ->get();

        $statistik = [
            'total' => Transaksi::query()->where('user_id', $pengguna->id)->count(),
            'pending' => Transaksi::query()->where('user_id', $pengguna->id)->where('status', 'pending')->count(),
            'lunas' => Transaksi::query()->where('user_id', $pengguna->id)->where('status', 'lunas')->count(),
            'selesai' => Transaksi::query()->where('user_id', $pengguna->id)->where('status', 'selesai')->count(),
        ];

        return view('dashboard', [
            'transaksi' => $transaksi,
            'statistik' => $statistik,
        ]);
    }
}
