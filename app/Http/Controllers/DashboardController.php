<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View|RedirectResponse
    {

        $user = auth()->user();

        // User biasa langsung diarahkan ke halaman profil baru
        if ($user->namaRole() === 'user') {
            return redirect()->route('profil.edit');
        }

        // Jika suatu saat admin/pemilik nyasar ke /dashboard, arahkan ke dashboard masing-masing
        if ($user->namaRole() === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->namaRole() === 'pemilik') {
            return redirect()->route('owner.dashboard');
        }

        $transaksi = Transaksi::query()
            ->where('user_id', $user->id)
            ->with('lapangan.venue')
            ->latest()
            ->take(5)
            ->get();

        $statistik = [
            'total' => Transaksi::query()->where('user_id', $user->id)->count(),
            'pending' => Transaksi::query()->where('user_id', $user->id)->where('status', 'pending')->count(),
            'lunas' => Transaksi::query()->where('user_id', $user->id)->where('status', 'lunas')->count(),
            'selesai' => Transaksi::query()->where('user_id', $user->id)->where('status', 'selesai')->count(),
        ];

        return view('dashboard', [
            'transaksi' => $transaksi,
            'statistik' => $statistik,
        ]);
    }
}
