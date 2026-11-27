<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kecamatan;
use App\Models\Kota;
use App\Models\Provinsi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WilayahController extends Controller
{
    public function index(): View
    {
        return view('admin.wilayah.index', [
            'provinsi' => Provinsi::query()->with(['kota.kecamatan'])->orderBy('nama')->get(),
            'semuaKota' => Kota::query()->with('provinsi')->orderBy('nama')->get(),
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
}
