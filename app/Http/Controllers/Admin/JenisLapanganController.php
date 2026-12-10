<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisLapangan;
use App\Models\Lapangan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class JenisLapanganController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $jenis = JenisLapangan::query()
            ->withCount('lapangan')
            ->when($q !== '', fn ($query) => $query->whereLike('nama', '%'.$q.'%'))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.jenis-lapangan.index', ['jenis' => $jenis, 'q' => $q]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', 'unique:jenis_lapangan,nama'],
        ]);

        JenisLapangan::create($data);

        return back()->with('status', 'Jenis lapangan berhasil ditambahkan.');
    }

    public function update(Request $request, JenisLapangan $jenis): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('jenis_lapangan', 'nama')->ignore($jenis->id)],
        ]);

        $jenis->update($data);

        return back()->with('status', 'Jenis lapangan berhasil diperbarui.');
    }

    public function destroy(JenisLapangan $jenis): RedirectResponse
    {
        if (Lapangan::query()->where('jenis_lapangan_id', $jenis->id)->exists()) {
            return back()->with('error', 'Jenis lapangan tidak bisa dihapus karena masih dipakai.');
        }

        $jenis->delete();

        return back()->with('status', 'Jenis lapangan berhasil dihapus.');
    }
}
