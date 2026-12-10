<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\JenisLapangan;
use App\Models\Lapangan;
use App\Models\Transaksi;
use App\Models\Venue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LapanganController extends Controller
{
    public function index(Request $request): View
    {
        $venueIds = Venue::query()->where('owner_id', auth()->id())->pluck('id');
        $venueId = $request->integer('venue_id') ?: null;
        $q = trim((string) $request->query('q', ''));

        $lapangan = Lapangan::query()
            ->whereIn('venue_id', $venueIds)
            ->when($venueId !== null, fn ($query) => $query->where('venue_id', $venueId))
            ->when($q !== '', fn ($query) => $query->where(function ($sub) use ($q) {
                $sub->whereLike('nama', '%'.$q.'%')
                    ->orWhereHas('venue', fn ($venue) => $venue->whereLike('nama', '%'.$q.'%'));
            }))
            ->with(['venue', 'jenis'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('owner.lapangan.index', [
            'lapangan' => $lapangan,
            'venue' => Venue::query()->where('owner_id', auth()->id())->orderBy('nama')->get(),
            'venueId' => $venueId,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        return view('owner.lapangan.create', [
            'venue' => Venue::query()->where('owner_id', auth()->id())->orderBy('nama')->get(),
            'jenis' => JenisLapangan::query()->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'venue_id' => ['required', 'integer', 'exists:venue,id'],
            'jenis_lapangan_id' => ['required', 'integer', 'exists:jenis_lapangan,id'],
            'nama' => ['required', 'string', 'max:100'],
            'harga_per_jam' => ['required', 'integer', 'min:0'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        $venue = Venue::query()->where('owner_id', auth()->id())->findOrFail($data['venue_id']);

        $venue->lapangan()->create([
            'jenis_lapangan_id' => $data['jenis_lapangan_id'],
            'nama' => $data['nama'],
            'harga_per_jam' => $data['harga_per_jam'],
            'foto' => isset($data['foto']) ? $data['foto']->store('foto_lapangan', 'public') : null,
            'status' => $data['status'],
        ]);

        return redirect()->route('owner.lapangan.index')->with('status', 'Lapangan berhasil ditambahkan.');
    }

    public function edit(Lapangan $lapangan): View
    {
        abort_unless($lapangan->venue->owner_id === auth()->id(), 403);

        return view('owner.lapangan.edit', [
            'lapangan' => $lapangan,
            'venue' => Venue::query()->where('owner_id', auth()->id())->orderBy('nama')->get(),
            'jenis' => JenisLapangan::query()->orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, Lapangan $lapangan): RedirectResponse
    {
        abort_unless($lapangan->venue->owner_id === auth()->id(), 403);

        $data = $request->validate([
            'venue_id' => ['required', 'integer', 'exists:venue,id'],
            'jenis_lapangan_id' => ['required', 'integer', 'exists:jenis_lapangan,id'],
            'nama' => ['required', 'string', 'max:100'],
            'harga_per_jam' => ['required', 'integer', 'min:0'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        Venue::query()->where('owner_id', auth()->id())->findOrFail($data['venue_id']);

        $foto = $lapangan->foto;

        if (isset($data['foto'])) {
            if ($foto !== null) {
                Storage::disk('public')->delete($foto);
            }

            $foto = $data['foto']->store('foto_lapangan', 'public');
        }

        $lapangan->update([
            'venue_id' => $data['venue_id'],
            'jenis_lapangan_id' => $data['jenis_lapangan_id'],
            'nama' => $data['nama'],
            'harga_per_jam' => $data['harga_per_jam'],
            'foto' => $foto,
            'status' => $data['status'],
        ]);

        return redirect()->route('owner.lapangan.index')->with('status', 'Lapangan berhasil diperbarui.');
    }

    public function destroy(Lapangan $lapangan): RedirectResponse
    {
        abort_unless($lapangan->venue->owner_id === auth()->id(), 403);

        if (Transaksi::query()->where('lapangan_id', $lapangan->id)->exists()) {
            return back()->with('error', 'Lapangan tidak bisa dihapus karena sudah memiliki transaksi.');
        }

        if ($lapangan->foto !== null) {
            Storage::disk('public')->delete($lapangan->foto);
        }

        $lapangan->delete();

        return back()->with('status', 'Lapangan berhasil dihapus.');
    }
}
