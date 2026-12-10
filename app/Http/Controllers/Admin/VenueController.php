<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Venue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VenueController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $venue = Venue::query()
            ->with(['pemilik', 'kecamatan.kota.provinsi', 'lapangan'])
            ->when($q !== '', fn ($query) => $query->where(function ($sub) use ($q) {
                $sub->whereLike('nama', '%'.$q.'%')
                    ->orWhereLike('alamat', '%'.$q.'%')
                    ->orWhereHas('pemilik', fn ($pemilik) => $pemilik->whereLike('nama', '%'.$q.'%'));
            }))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.venue.index', ['venue' => $venue, 'q' => $q]);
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
