<?php

namespace App\Http\Controllers;

use App\Models\Rating;
use App\Models\Roles;
use App\Models\Venue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VenueController extends Controller
{
    public function show(Venue $venue): View
    {
        abort_unless($venue->status === 'aktif', 404);

        $venue->load([
            'kecamatan.kota.provinsi',
            'foto',
            'jadwal',
            'lapangan' => fn ($query) => $query->where('status', 'aktif')->with(['jenis', 'rating']),
        ]);

        $semuaRating = $venue->lapangan->flatMap(fn ($lapangan) => $lapangan->rating);
        // dd($semuaRating->toArray());

        $data = [
            'venue' => $venue,
            'ratingRata' => $semuaRating->count() > 0 ? round((float) $semuaRating->avg('nilai'), 1) : null,
            'jumlahRating' => $semuaRating->count(),
        ];

        $idRoleUser = Roles::query()->where('nama', 'user')->value('id');

        if (session('users_role_id') === $idRoleUser) {
            return view('user.venues.show', $data);
        }

        return view('guest.venues.show', $data);
    }

    public function rating(Request $request, Venue $venue): View|RedirectResponse
    {
        if (session('users_role') === 'admin') {
            return redirect()->route('admin.rating.index');
        }

        if (session('users_role') === 'pemilik') {
            return redirect()->route('owner.rating.index');
        }

        abort_unless($venue->status === 'aktif', 404);

        $venue->load([
            'kecamatan.kota.provinsi',
            'lapangan' => fn ($query) => $query->orderBy('nama'),
        ]);

        $lapanganId = $request->integer('lapangan_id') ?: null;
        $lapanganTerpilih = null;

        if ($lapanganId !== null) {
            $lapanganTerpilih = $venue->lapangan->firstWhere('id', $lapanganId);
            abort_if($lapanganTerpilih === null, 404);
        }

        $lapanganIds = $lapanganTerpilih !== null
            ? collect([$lapanganTerpilih->id])
            : $venue->lapangan->pluck('id');

        $rating = Rating::query()
            ->whereIn('lapangan_id', $lapanganIds)
            ->with(['users', 'lapangan'])
            ->latest()
            ->get();

        $data = [
            'venue' => $venue,
            'rating' => $rating,
            'lapanganTerpilih' => $lapanganTerpilih,
            'filters' => ['lapangan_id' => $lapanganId],
            'ratingRata' => $rating->count() > 0 ? round((float) $rating->avg('nilai'), 1) : null,
            'jumlahRating' => $rating->count(),
        ];

        $idRoleUser = Roles::query()->where('nama', 'user')->value('id');

        if (session('users_role_id') === $idRoleUser) {
            return view('user.venues.rating', $data);
        }

        return view('guest.venues.rating', $data);
    }
}
