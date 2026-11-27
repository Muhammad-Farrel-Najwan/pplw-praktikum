<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Venue;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VenueController extends Controller
{
    public function index(): View
    {
        $venue = Venue::query()
            ->with(['pemilik', 'kecamatan.kota.provinsi', 'lapangan'])
            ->latest()
            ->paginate(15);

        return view('admin.venue.index', ['venue' => $venue]);
    }

    public function show(Venue $venue): View
    {
        $venue->load([
            'pemilik',
            'kecamatan.kota.provinsi',
            'foto',
            'lapangan' => fn ($query) => $query->with(['jenis'])->withCount('transaksi'),
        ]);

        return view('admin.venue.show', ['venue' => $venue]);
    }

    public function toggle(Venue $venue): RedirectResponse
    {
        $venue->update([
            'status' => $venue->status === 'aktif' ? 'nonaktif' : 'aktif',
        ]);

        return back()->with('status', 'Status venue berhasil diubah.');
    }
}
