<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\Venue;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class KetersediaanController extends Controller
{
    public function show(Request $request, Venue $venue): JsonResponse
    {
        $tanggal = Carbon::parse($request->input('tanggal', today()->toDateString()));
        $jadwal = $venue->jadwal()->where('hari', $tanggal->dayOfWeek)->first();

        if ($jadwal === null || $jadwal->tutup) {
            return response()->json(['lapangan' => []]);
        }

        $lapangan = $venue->lapangan()->where('status', 'aktif')->with('jenis')->get();
        $data = [];

        foreach ($lapangan as $item) {
            $slots = [];
            $buka = $tanggal->copy()->setTimeFromTimeString($jadwal->jam_buka);
            $tutup = $tanggal->copy()->setTimeFromTimeString($jadwal->jam_tutup);

            for ($jam = $buka->copy(); $jam->lt($tutup); $jam->addHour()) {
                $selesai = $jam->copy()->addHour();

                $bentrok = DetailTransaksi::query()
                    ->where('lapangan_id', $item->id)
                    ->where('tanggal_main', $tanggal->toDateString())
                    ->where('jam_mulai', '<', $selesai->format('H:i:s'))
                    ->where('jam_selesai', '>', $jam->format('H:i:s'))
                    ->exists();

                $slots[] = [
                    'jam_mulai' => $jam->format('H:i'),
                    'jam_selesai' => $selesai->format('H:i'),
                    'tersedia' => $jam->isFuture() && ! $bentrok,
                ];
            }

            $data[] = [
                'id' => $item->id,
                'nama' => $item->nama,
                'jenis' => $item->jenis?->nama,
                'harga' => $item->harga_per_jam,
                'slots' => $slots,
            ];
        }

        return response()->json(['lapangan' => $data]);
    }
}
