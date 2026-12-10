<?php

namespace App\Http\Controllers;

use App\Models\JenisLapangan;
use App\Models\Kecamatan;
use App\Models\Kota;
use App\Models\Provinsi;
use App\Models\Roles;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PencarianVenueController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'provinsi_id' => $request->integer('provinsi_id') ?: null,
            'kota_id' => $request->integer('kota_id') ?: null,
            'kecamatan_id' => $request->integer('kecamatan_id') ?: null,
            'jenis_lapangan_id' => $request->integer('jenis_lapangan_id') ?: null,
            'harga_max' => $request->integer('harga_max') ?: null,
        ];

        // Kecamatan hanya dimuat untuk kota terpilih agar dropdown tidak
        // menampilkan seluruh kecamatan Indonesia sekaligus.
        $kotaUntukKecamatan = $filters['kota_id'];

        if ($kotaUntukKecamatan === null && $filters['kecamatan_id'] !== null) {
            $kotaUntukKecamatan = Kecamatan::query()->whereKey($filters['kecamatan_id'])->value('kota_id');
        }

        // Jaga agar pilihan provinsi/kota tetap konsisten saat hanya salah satu diisi.
        if ($filters['provinsi_id'] === null && $kotaUntukKecamatan !== null) {
            $filters['provinsi_id'] = Kota::query()->whereKey($kotaUntukKecamatan)->value('provinsi_id');
        }

        $venues = Venue::query()
            ->where('status', 'aktif')
            ->with([
                'kecamatan.kota.provinsi',
                'foto',
                'lapangan' => fn ($query) => $query->where('status', 'aktif')->with(['jenis', 'rating']),
            ])
            ->when($filters['provinsi_id'], fn ($query, $id) => $query->whereHas(
                'kecamatan.kota',
                fn ($kota) => $kota->where('provinsi_id', $id),
            ))
            ->when($filters['kota_id'], fn ($query, $id) => $query->whereHas(
                'kecamatan',
                fn ($kecamatan) => $kecamatan->where('kota_id', $id),
            ))
            ->when($filters['kecamatan_id'], fn ($query, $id) => $query->where('kecamatan_id', $id))
            ->when($filters['jenis_lapangan_id'], fn ($query, $id) => $query->whereHas(
                'lapangan',
                fn ($lapangan) => $lapangan->where('jenis_lapangan_id', $id),
            ))
            ->when($filters['harga_max'], fn ($query, $harga) => $query->whereHas(
                'lapangan',
                fn ($lapangan) => $lapangan->where('harga_per_jam', '<=', $harga),
            ))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $data = [
            'venues' => $venues,
            'provinsi' => Provinsi::query()->orderBy('nama')->get(),
            'kota' => Kota::query()->orderBy('nama')->get(),
            'kecamatan' => $kotaUntukKecamatan !== null
                ? Kecamatan::query()->where('kota_id', $kotaUntukKecamatan)->orderBy('nama')->get()
                : collect(),
            'jenis' => JenisLapangan::query()->orderBy('nama')->get(),
            'filters' => $filters,
        ];

        $idRoleUser = Roles::query()->where('nama', 'user')->value('id');

        if (session('users_role_id') === $idRoleUser) {
            return view('user.venues.index', $data);
        }

        return view('guest.venues.index', $data);
    }
}
