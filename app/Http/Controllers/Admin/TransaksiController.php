<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'status' => $request->string('status')->toString(),
            'sumber' => $request->string('sumber')->toString(),
        ];

        $transaksi = Transaksi::query()
            ->with(['lapangan.venue', 'pengguna'])
            ->when($filters['status'] !== '', fn ($query) => $query->where('status', $filters['status']))
            ->when($filters['sumber'] !== '', fn ($query) => $query->where('sumber', $filters['sumber']))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.transaksi.index', [
            'transaksi' => $transaksi,
            'filters' => $filters,
        ]);
    }

    public function show(Transaksi $transaksi): View
    {
        $transaksi->load([
            'lapangan.venue.kecamatan.kota.provinsi',
            'detail',
            'pembayaran',
            'pengguna',
            'rating',
        ]);

        return view('admin.transaksi.show', ['transaksi' => $transaksi]);
    }
}
