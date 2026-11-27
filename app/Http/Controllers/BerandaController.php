<?php

namespace App\Http\Controllers;

use App\Models\JenisLapangan;
use App\Models\Provinsi;
use App\Models\Roles;
use App\Models\Venue;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function index(): View
    {
        $venues = Venue::query()
            ->where('status', 'aktif')
            ->with([
                'kecamatan.kota.provinsi',
                'foto',
                'lapangan' => fn ($query) => $query->where('status', 'aktif')->with(['jenis', 'rating']),
            ])
            ->latest()
            ->take(6)
            ->get();

        $data = [
            'venues' => $venues,
            'provinsi' => Provinsi::query()->orderBy('nama')->get(),
            'jenis' => JenisLapangan::query()->orderBy('nama')->get(),
        ];

        $idRoleUser = Roles::query()->where('nama', 'user')->value('id');

        if (session('pengguna_role_id') === $idRoleUser) {
            return view('user.home', $data);
        }

        return view('guest.home', $data);
    }
}
