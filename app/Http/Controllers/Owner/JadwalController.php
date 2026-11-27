<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\JadwalOperasional;
use App\Models\Venue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JadwalController extends Controller
{
    public function index(Request $request): View
    {
        $venue = Venue::query()->where('owner_id', auth()->id())->orderBy('nama')->get();
        $venueId = $request->integer('venue_id') ?: $venue->first()?->id;

        $jadwal = collect();

        if ($venueId !== null) {
            $jadwal = JadwalOperasional::query()
                ->where('venue_id', $venueId)
                ->get()
                ->keyBy('hari');
        }

        return view('owner.jadwal.index', [
            'venue' => $venue,
            'venueId' => $venueId,
            'jadwal' => $jadwal,
            'hari' => [
                0 => 'Minggu',
                1 => 'Senin',
                2 => 'Selasa',
                3 => 'Rabu',
                4 => 'Kamis',
                5 => 'Jumat',
                6 => 'Sabtu',
            ],
        ]);
    }

    public function update(Request $request, Venue $venue): RedirectResponse
    {
        abort_unless($venue->owner_id === auth()->id(), 403);

        $data = $request->validate([
            'jam_buka' => ['required', 'array'],
            'jam_buka.*' => ['required', 'date_format:H:i'],
            'jam_tutup' => ['required', 'array'],
            'jam_tutup.*' => ['required', 'date_format:H:i'],
            'tutup' => ['nullable', 'array'],
        ]);

        foreach (range(0, 6) as $hari) {
            JadwalOperasional::updateOrCreate(
                ['venue_id' => $venue->id, 'hari' => $hari],
                [
                    'jam_buka' => $data['jam_buka'][$hari],
                    'jam_tutup' => $data['jam_tutup'][$hari],
                    'tutup' => isset($data['tutup'][$hari]),
                ],
            );
        }

        return redirect()
            ->route('owner.jadwal.index', ['venue_id' => $venue->id])
            ->with('status', 'Jadwal operasional berhasil disimpan.');
    }
}
