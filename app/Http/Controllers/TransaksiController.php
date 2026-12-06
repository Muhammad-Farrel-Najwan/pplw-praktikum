<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Services\LayananBooking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();

        $transaksi = Transaksi::query()
            ->where('user_id', auth()->id())
            ->with('lapangan.venue')
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('transaksi.index', [
            'transaksi' => $transaksi,
            'status' => $status,
        ]);
    }

    public function show(Transaksi $transaksi): View
    {
        abort_unless($transaksi->user_id === auth()->id(), 403);

        $this->batalkanJikaKedaluwarsa($transaksi);

        $transaksi->load([
            'lapangan.venue.kecamatan.kota.provinsi',
            'detail',
            'pembayaran',
            'rating',
        ]);

        return view('transaksi.show', [
            'transaksi' => $transaksi,
        ]);
    }

    public function store(Request $request, LayananBooking $layananBooking): RedirectResponse
    {
        $data = $request->validate([
            'lapangan_id' => ['required', 'integer', 'exists:lapangan,id'],
            'tanggal_main' => ['required', 'date', 'after_or_equal:today'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'durasi_jam' => ['required', 'integer', 'min:1', 'max:12'],
        ]);

        $transaksi = $layananBooking->buat(auth()->user(), $data);

        return redirect()
            ->route('pembayaran.create', $transaksi)
            ->with('status', 'Slot berhasil ditahan. Silakan selesaikan pembayaran.');
    }

    public function batal(Transaksi $transaksi): RedirectResponse
    {
        abort_unless($transaksi->user_id === auth()->id(), 403);
        abort_if(in_array($transaksi->status, ['selesai', 'batal'], true), 403);

        $transaksi->detail()->delete();
        $transaksi->pembayaran()->delete();
        $transaksi->update(['status' => 'batal']);

        return back()->with('status', 'Transaksi dibatalkan.');
    }

    private function batalkanJikaKedaluwarsa(Transaksi $transaksi): void
    {
        if (
            $transaksi->status === 'pending'
            && $transaksi->kedaluwarsa_pada !== null
            && $transaksi->kedaluwarsa_pada->isPast()
        ) {
            $transaksi->detail()->delete();
            $transaksi->update(['status' => 'batal']);
        }
    }
}
