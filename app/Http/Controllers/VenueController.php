<?php

namespace App\Http\Controllers;

use App\Models\Roles;
use App\Models\Venue;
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
}
