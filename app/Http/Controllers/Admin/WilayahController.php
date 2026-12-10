<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kecamatan;
use App\Models\Kota;
use App\Models\Provinsi;
use App\Models\Venue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WilayahController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $provinsiId = $request->integer('provinsi_id') ?: null;
        $kotaId = $request->integer('kota_id') ?: null;

        // Kota menentukan provinsi agar filter tetap konsisten.
        if ($kotaId !== null) {
            $kotaTerpilih = Kota::query()->find($kotaId);

            if ($kotaTerpilih === null) {
                $kotaId = null;
            } else {
                $provinsiId = $kotaTerpilih->provinsi_id;
            }
        }

        $provinsi = Provinsi::query()
            ->withCount('kota')
            ->when($q !== '', fn ($query) => $query->whereLike('nama', '%'.$q.'%'))
            ->orderBy('nama')
            ->paginate(12, ['*'], 'provinsi_page')
            ->withQueryString();

        $kota = Kota::query()
            ->with('provinsi')
            ->withCount('kecamatan')
            ->when($provinsiId !== null, fn ($query) => $query->where('provinsi_id', $provinsiId))
            ->when($q !== '', fn ($query) => $query->where(function ($sub) use ($q) {
                $sub->whereLike('nama', '%'.$q.'%')
                    ->orWhereHas('provinsi', fn ($provinsi) => $provinsi->whereLike('nama', '%'.$q.'%'));
            }))
            ->orderBy('nama')
            ->paginate(12, ['*'], 'kota_page')
            ->withQueryString();

        $kecamatan = Kecamatan::query()
            ->with('kota.provinsi')
            ->when($kotaId !== null, fn ($query) => $query->where('kota_id', $kotaId))
            ->when($kotaId === null && $provinsiId !== null, fn ($query) => $query->whereHas(
                'kota',
                fn ($kota) => $kota->where('provinsi_id', $provinsiId)
            ))
            ->when($q !== '', fn ($query) => $query->where(function ($sub) use ($q) {
                $sub->whereLike('nama', '%'.$q.'%')
                    ->orWhereHas('kota', fn ($kota) => $kota->whereLike('nama', '%'.$q.'%'));
            }))
            ->orderBy('nama')
            ->paginate(15, ['*'], 'kecamatan_page')
            ->withQueryString();

        return view('admin.wilayah.index', [
            'provinsi' => $provinsi,
            'kota' => $kota,
            'kecamatan' => $kecamatan,
            'semuaProvinsi' => Provinsi::query()->orderBy('nama')->get(),
            'kotaFilter' => $provinsiId !== null
                ? Kota::query()->where('provinsi_id', $provinsiId)->orderBy('nama')->get()
                : collect(),
            'provinsiId' => $provinsiId,
            'kotaId' => $kotaId,
            'q' => $q,
        ]);
    }

    public function storeProvinsi(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', 'unique:provinsi,nama'],
        ]);

        Provinsi::create($data);

        return back()->with('status', 'Provinsi berhasil ditambahkan.');
    }

    public function updateProvinsi(Request $request, Provinsi $provinsi): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('provinsi', 'nama')->ignore($provinsi->id)],
        ]);

        $provinsi->update($data);

        return back()->with('status', 'Provinsi berhasil diperbarui.');
    }

    public function destroyProvinsi(Provinsi $provinsi): RedirectResponse
    {
        if ($provinsi->kota()->exists()) {
            return back()->with('error', 'Provinsi tidak bisa dihapus karena masih memiliki kota/kabupaten.');
        }

        $provinsi->delete();

        return back()->with('status', 'Provinsi berhasil dihapus.');
    }

    public function storeKota(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'provinsi_id' => ['required', 'integer', 'exists:provinsi,id'],
            'nama' => ['required', 'string', 'max:100'],
        ]);

        $sudahAda = Kota::query()
            ->where('provinsi_id', $data['provinsi_id'])
            ->where('nama', $data['nama'])
            ->exists();

        if ($sudahAda) {
            return back()->with('error', 'Kota tersebut sudah ada di provinsi ini.');
        }

        Kota::create($data);

        return back()->with('status', 'Kota berhasil ditambahkan.');
    }

    public function updateKota(Request $request, Kota $kota): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
        ]);

        $sudahAda = Kota::query()
            ->where('provinsi_id', $kota->provinsi_id)
            ->where('nama', $data['nama'])
            ->whereKeyNot($kota->id)
            ->exists();

        if ($sudahAda) {
            return back()->with('error', 'Kota tersebut sudah ada di provinsi ini.');
        }

        $kota->update($data);

        return back()->with('status', 'Kota berhasil diperbarui.');
    }

    public function destroyKota(Kota $kota): RedirectResponse
    {
        if ($kota->kecamatan()->exists()) {
            return back()->with('error', 'Kota tidak bisa dihapus karena masih memiliki kecamatan.');
        }

        $kota->delete();

        return back()->with('status', 'Kota berhasil dihapus.');
    }

    public function storeKecamatan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kota_id' => ['required', 'integer', 'exists:kota,id'],
            'nama' => ['required', 'string', 'max:100'],
        ]);

        $sudahAda = Kecamatan::query()
            ->where('kota_id', $data['kota_id'])
            ->where('nama', $data['nama'])
            ->exists();

        if ($sudahAda) {
            return back()->with('error', 'Kecamatan tersebut sudah ada di kota ini.');
        }

        Kecamatan::create($data);

        return back()->with('status', 'Kecamatan berhasil ditambahkan.');
    }

    public function updateKecamatan(Request $request, Kecamatan $kecamatan): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
        ]);

        $sudahAda = Kecamatan::query()
            ->where('kota_id', $kecamatan->kota_id)
            ->where('nama', $data['nama'])
            ->whereKeyNot($kecamatan->id)
            ->exists();

        if ($sudahAda) {
            return back()->with('error', 'Kecamatan tersebut sudah ada di kota ini.');
        }

        $kecamatan->update($data);

        return back()->with('status', 'Kecamatan berhasil diperbarui.');
    }

    public function destroyKecamatan(Kecamatan $kecamatan): RedirectResponse
    {
        if (Venue::query()->where('kecamatan_id', $kecamatan->id)->exists()) {
            return back()->with('error', 'Kecamatan tidak bisa dihapus karena masih dipakai venue.');
        }

        $kecamatan->delete();

        return back()->with('status', 'Kecamatan berhasil dihapus.');
    }
}
