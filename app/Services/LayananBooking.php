<?php

namespace App\Services;

use App\Models\DetailTransaksi;
use App\Models\JadwalOperasional;
use App\Models\Lapangan;
use App\Models\Transaksi;
use App\Models\Users;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LayananBooking
{
    public function buat(Users $pengguna, array $data): Transaksi
    {
        return $this->simpan($pengguna, $data, 'online');
    }

    public function buatManual(Users $pemilik, array $data): Transaksi
    {
        $lapangan = Lapangan::query()->with('venue')->findOrFail($data['lapangan_id']);

        if ($lapangan->venue->owner_id !== $pemilik->id) {
            throw ValidationException::withMessages([
                'lapangan_id' => 'Lapangan ini bukan milik Anda.',
            ]);
        }

        return $this->simpan($pemilik, $data, 'offline');
    }

    private function simpan(Users $pengguna, array $data, string $sumber): Transaksi
    {
        $lapangan = Lapangan::query()->with('venue')->findOrFail($data['lapangan_id']);
        $mulai = Carbon::parse($data['tanggal_main'].' '.$data['jam_mulai']);
        $durasi = (int) $data['durasi_jam'];
        $selesai = $mulai->copy()->addHours($durasi);

        $this->pastikanSlotTersedia($lapangan, $mulai, $selesai);

        try {
            return DB::transaction(function () use ($pengguna, $lapangan, $data, $sumber, $mulai, $selesai, $durasi) {
                $status = $sumber === 'offline' ? ($data['status'] ?? 'lunas') : 'pending';
                $total = $lapangan->harga_per_jam * $durasi;

                $transaksi = Transaksi::create([
                    'kode' => 'TRX-'.now()->format('ymd').'-'.strtoupper(Str::random(5)),
                    'user_id' => $sumber === 'online' ? $pengguna->id : null,
                    'lapangan_id' => $lapangan->id,
                    'nama_customer' => $sumber === 'online' ? $pengguna->nama : $data['nama_customer'],
                    'kontak_customer' => $sumber === 'online' ? $pengguna->no_hp : ($data['kontak_customer'] ?? null),
                    'sumber' => $sumber,
                    'tanggal_main' => $mulai->toDateString(),
                    'jam_mulai' => $mulai->format('H:i:s'),
                    'jam_selesai' => $selesai->format('H:i:s'),
                    'durasi_jam' => $durasi,
                    'total_harga' => $total,
                    'status' => $status,
                    'catatan' => $data['catatan'] ?? null,
                    'kedaluwarsa_pada' => $sumber === 'online' ? now()->addMinutes(15) : null,
                ]);

                for ($jam = $mulai->copy(); $jam->lt($selesai); $jam->addHour()) {
                    DetailTransaksi::create([
                        'transaksi_id' => $transaksi->id,
                        'lapangan_id' => $lapangan->id,
                        'tanggal_main' => $jam->toDateString(),
                        'jam_mulai' => $jam->format('H:i:s'),
                        'jam_selesai' => $jam->copy()->addHour()->format('H:i:s'),
                        'harga' => $lapangan->harga_per_jam,
                        'subtotal' => $lapangan->harga_per_jam,
                    ]);
                }

                if ($sumber === 'offline' && $status === 'lunas') {
                    $transaksi->pembayaran()->create([
                        'jumlah' => $total,
                        'metode' => 'tunai',
                        'dibayar_pada' => now(),
                    ]);
                }

                return $transaksi;
            });
        } catch (QueryException $exception) {
            if (in_array((string) $exception->getCode(), ['23505', '23000', '19'], true)) {
                throw ValidationException::withMessages([
                    'jam_mulai' => 'Jadwal baru saja dipesan orang lain. Pilih jam lain.',
                ]);
            }

            throw $exception;
        }
    }

    private function pastikanSlotTersedia(Lapangan $lapangan, Carbon $mulai, Carbon $selesai): void
    {
        if ($lapangan->status !== 'aktif' || $lapangan->venue->status !== 'aktif') {
            throw ValidationException::withMessages(['lapangan_id' => 'Lapangan sedang tidak aktif.']);
        }

        if (! $mulai->isFuture()) {
            throw ValidationException::withMessages(['jam_mulai' => 'Jam mulai harus di masa depan.']);
        }

        if ($mulai->minute !== 0 || $mulai->second !== 0) {
            throw ValidationException::withMessages(['jam_mulai' => 'Jam mulai harus tepat pada pergantian jam.']);
        }

        if ($mulai->greaterThan(now()->addDays(30))) {
            throw ValidationException::withMessages(['tanggal_main' => 'Pemesanan hanya untuk 30 hari ke depan.']);
        }

        if ($selesai->toDateString() !== $mulai->toDateString()) {
            throw ValidationException::withMessages(['durasi_jam' => 'Booking tidak boleh melewati tengah malam.']);
        }

        $jadwal = JadwalOperasional::query()
            ->where('venue_id', $lapangan->venue_id)
            ->where('hari', $mulai->dayOfWeek)
            ->first();

        if ($jadwal === null || $jadwal->tutup) {
            throw ValidationException::withMessages(['tanggal_main' => 'Venue tutup pada hari tersebut.']);
        }

        $buka = $mulai->copy()->setTimeFromTimeString($jadwal->jam_buka);
        $tutup = $mulai->copy()->setTimeFromTimeString($jadwal->jam_tutup);

        if ($mulai->lt($buka) || $selesai->gt($tutup)) {
            throw ValidationException::withMessages(['jam_mulai' => 'Jadwal di luar jam operasional venue.']);
        }

        $bentrok = DetailTransaksi::query()
            ->where('lapangan_id', $lapangan->id)
            ->where('tanggal_main', $mulai->toDateString())
            ->where('jam_mulai', '<', $selesai->format('H:i:s'))
            ->where('jam_selesai', '>', $mulai->format('H:i:s'))
            ->exists();

        if ($bentrok) {
            throw ValidationException::withMessages(['jam_mulai' => 'Jadwal sudah dipesan. Pilih jam lain.']);
        }
    }
}
