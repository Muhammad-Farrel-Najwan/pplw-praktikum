<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\FotoVenue;
use App\Models\Kecamatan;
use App\Models\Transaksi;
use App\Models\Venue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class VenueController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $venue = Venue::query()
            ->where('owner_id', auth()->id())
            ->when($q !== '', fn ($query) => $query->where(function ($sub) use ($q) {
                $sub->whereLike('nama', '%'.$q.'%')->orWhereLike('alamat', '%'.$q.'%');
            }))
            ->with(['kecamatan.kota.provinsi', 'lapangan', 'foto'])
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('owner.venue.index', ['venue' => $venue, 'q' => $q]);
    }

    public function create(): View
    {
        return view('owner.venue.create', [
            'kecamatan' => Kecamatan::query()->with('kota.provinsi')->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kecamatan_id' => ['required', 'integer', 'exists:kecamatan,id'],
            'nama' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'foto' => ['required', 'array', 'min:1'],
            'foto.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        $venue = Venue::create([
            'owner_id' => auth()->id(),
            'kecamatan_id' => $data['kecamatan_id'],
            'nama' => $data['nama'],
            'alamat' => $data['alamat'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'status' => $data['status'],
        ]);

        $this->simpanFoto($venue, $data['foto']);

        return redirect()->route('owner.venue.index')->with('status', 'Venue berhasil ditambahkan.');
    }

    public function edit(Venue $venue): View
    {
        abort_unless($venue->owner_id === auth()->id(), 403);

        return view('owner.venue.edit', [
            'venue' => $venue->load('foto'),
            'kecamatan' => Kecamatan::query()->with('kota.provinsi')->orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, Venue $venue): RedirectResponse
    {
        abort_unless($venue->owner_id === auth()->id(), 403);

        $data = $request->validate([
            'kecamatan_id' => ['required', 'integer', 'exists:kecamatan,id'],
            'nama' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'foto' => ['nullable', 'array'],
            'foto.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        $venue->update([
            'kecamatan_id' => $data['kecamatan_id'],
            'nama' => $data['nama'],
            'alamat' => $data['alamat'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'status' => $data['status'],
        ]);

        if (! empty($data['foto'])) {
            $this->hapusFoto($venue);
            $this->simpanFoto($venue, $data['foto']);
        }

        return redirect()->route('owner.venue.index')->with('status', 'Venue berhasil diperbarui.');
    }

    public function destroy(Venue $venue): RedirectResponse
    {
        abort_unless($venue->owner_id === auth()->id(), 403);

        $lapanganIds = $venue->lapangan()->pluck('id');

        if (Transaksi::query()->whereIn('lapangan_id', $lapanganIds)->exists()) {
            return back()->with('error', 'Venue tidak bisa dihapus karena sudah memiliki transaksi.');
        }

        $this->hapusFoto($venue);
        $venue->delete();

        return back()->with('status', 'Venue berhasil dihapus.');
    }

    /**
     * @param  array<int, UploadedFile>  $foto
     */
    private function simpanFoto(Venue $venue, array $foto): void
    {
        foreach (array_values($foto) as $urutan => $file) {
            FotoVenue::create([
                'venue_id' => $venue->id,
                'path' => $file->store('foto_venue', 'public'),
                'urutan' => $urutan,
            ]);
        }
    }

    private function hapusFoto(Venue $venue): void
    {
        foreach ($venue->foto as $foto) {
            Storage::disk('public')->delete($foto->path);
            $foto->delete();
        }
    }
}
