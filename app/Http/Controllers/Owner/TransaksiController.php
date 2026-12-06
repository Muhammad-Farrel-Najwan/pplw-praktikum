<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Lapangan;
use App\Models\Transaksi;
use App\Models\Venue;
use App\Services\LayananBooking;
use App\Services\LayananPembayaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    public function index(Request $request): View
    {
        $lapanganIds = Lapangan::query()
            ->whereIn('venue_id', Venue::query()->where('owner_id', auth()->id())->pluck('id'))
            ->pluck('id');

        $filters = [
            'status' => $request->string('status')->toString(),
            'sumber' => $request->string('sumber')->toString(),
            'tanggal' => $request->string('tanggal')->toString(),
        ];

        $transaksi = Transaksi::query()
            ->whereIn('lapangan_id', $lapanganIds)
            ->with('lapangan.venue')
            ->when($filters['status'] !== '', fn ($query) => $query->where('status', $filters['status']))
            ->when($filters['sumber'] !== '', fn ($query) => $query->where('sumber', $filters['sumber']))
            ->when($filters['tanggal'] !== '', fn ($query) => $query->whereDate('tanggal_main', $filters['tanggal']))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('owner.transaksi.index', [
            'transaksi' => $transaksi,
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        $venue = Venue::query()
            ->where('owner_id', auth()->id())
            ->with(['lapangan' => fn ($query) => $query->where('status', 'aktif')->with('jenis')])
            ->orderBy('nama')
            ->get();

        return view('owner.transaksi.create', ['venue' => $venue]);
    }

    public function store(Request $request, LayananBooking $layananBooking): RedirectResponse
    {
        $data = $request->validate([
            'lapangan_id' => ['required', 'integer', 'exists:lapangan,id'],
            'nama_customer' => ['required', 'string', 'max:100'],
            'kontak_customer' => ['nullable', 'string', 'max:30'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'tanggal_main' => ['required', 'date', 'after_or_equal:today'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'durasi_jam' => ['required', 'integer', 'min:1', 'max:12'],
            'status' => ['required', 'in:pending,lunas'],
        ]);

        $transaksi = $layananBooking->buatManual(auth()->user(), $data);

        return redirect()
            ->route('owner.transaksi.show', $transaksi)
            ->with('status', 'Booking manual berhasil dibuat.');
    }

    public function show(Transaksi $transaksi): View
    {
        abort_unless($transaksi->lapangan->venue->owner_id === auth()->id(), 403);

        $transaksi->load([
            'lapangan.venue.kecamatan.kota.provinsi',
            'detail',
            'pembayaran',
            'users',
            'rating',
        ]);

        return view('owner.transaksi.show', ['transaksi' => $transaksi]);
    }

    public function lunas(Transaksi $transaksi, LayananPembayaran $layananPembayaran): RedirectResponse
    {
        abort_unless($transaksi->lapangan->venue->owner_id === auth()->id(), 403);
        abort_unless($transaksi->sumber === 'offline', 403);
        abort_unless($transaksi->status === 'pending', 403);

        $layananPembayaran->bayar($transaksi, 'tunai');

        return back()->with('status', 'Transaksi berhasil ditandai lunas.');
    }

    public function batal(Transaksi $transaksi): RedirectResponse
    {
        abort_unless($transaksi->lapangan->venue->owner_id === auth()->id(), 403);
        abort_if(in_array($transaksi->status, ['selesai', 'batal'], true), 403);

        $transaksi->detail()->delete();
        $transaksi->pembayaran()->delete();
        $transaksi->update(['status' => 'batal']);

        return back()->with('status', 'Transaksi dibatalkan.');
    }
}
