<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\View\View;

class PembayaranController extends Controller
{
    public function index(): View
    {
        $pembayaran = Pembayaran::query()
            ->with(['transaksi.lapangan.venue', 'transaksi.pengguna'])
            ->latest()
            ->paginate(15);

        return view('admin.pembayaran.index', ['pembayaran' => $pembayaran]);
    }
}
