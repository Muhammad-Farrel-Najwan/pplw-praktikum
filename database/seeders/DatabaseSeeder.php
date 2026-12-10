<?php

namespace Database\Seeders;

use App\Models\FotoVenue;
use App\Models\JadwalOperasional;
use App\Models\JenisLapangan;
use App\Models\Kecamatan;
use App\Models\Kota;
use App\Models\Provinsi;
use App\Models\Roles;
use App\Models\Users;
use App\Models\Venue;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(WilayahSeeder::class);

        if (Roles::query()->exists()) {
            $this->command?->info('Seeder dilewati: data demo sudah ada.');

            return;
        }

        DB::transaction(fn () => $this->seedDemoData());
    }

    private function seedDemoData(): void
    {
        $roleAdmin = Roles::create(['nama' => 'admin']);
        $rolePemilik = Roles::create(['nama' => 'pemilik']);
        $roleUser = Roles::create(['nama' => 'user']);

        $admin = $this->buatUser($roleAdmin->id, 'Administrator', 'admin@locarena.test');
        $pemilik = $this->buatUser($rolePemilik->id, 'Budi Pemilik', 'owner@locarena.test', '081200000001');
        $pemilik2 = $this->buatUser($rolePemilik->id, 'Sari Pemilik', 'owner2@locarena.test', '081200000002');
        $user = $this->buatUser($roleUser->id, 'Andi Customer', 'user@locarena.test', '081300000001');
        $user2 = $this->buatUser($roleUser->id, 'Dewi Customer', 'user2@locarena.test', '081300000002');
        $user3 = $this->buatUser($roleUser->id, 'Rizky Customer', 'user3@locarena.test', '081300000003');

        $jabar = Provinsi::query()->where('nama', 'Jawa Barat')->firstOrFail();
        $jakarta = Provinsi::query()->where('nama', 'DKI Jakarta')->firstOrFail();
        $jateng = Provinsi::query()->where('nama', 'Jawa Tengah')->firstOrFail();

        $bandung = Kota::query()->where('provinsi_id', $jabar->id)->where('nama', 'Kota Bandung')->firstOrFail();
        $jaksel = Kota::query()->where('provinsi_id', $jakarta->id)->where('nama', 'Jakarta Selatan')->firstOrFail();
        $semarang = Kota::query()->where('provinsi_id', $jateng->id)->where('nama', 'Kota Semarang')->firstOrFail();

        $coblong = Kecamatan::query()->where('kota_id', $bandung->id)->where('nama', 'Coblong')->firstOrFail();
        $kebayoran = Kecamatan::query()->where('kota_id', $jaksel->id)->where('nama', 'Kebayoran Baru')->firstOrFail();
        $semarangTengah = Kecamatan::query()->where('kota_id', $semarang->id)->where('nama', 'Semarang Tengah')->firstOrFail();

        $futsal = JenisLapangan::create(['nama' => 'Futsal']);
        $badminton = JenisLapangan::create(['nama' => 'Badminton']);
        $basket = JenisLapangan::create(['nama' => 'Basket']);
        $tenis = JenisLapangan::create(['nama' => 'Tenis']);
        $voli = JenisLapangan::create(['nama' => 'Voli']);

        $venue1 = Venue::create([
            'owner_id' => $pemilik->id,
            'kecamatan_id' => $coblong->id,
            'nama' => 'Arena Sport Bandung',
            'alamat' => 'Jl. Dago No. 45, Bandung',
            'deskripsi' => "Venue futsal dan badminton di pusat Bandung.\nBersih, terang, dan mudah dijangkau.",
            'status' => 'aktif',
        ]);

        $venue2 = Venue::create([
            'owner_id' => $pemilik->id,
            'kecamatan_id' => $coblong->id,
            'nama' => 'Dago Court',
            'alamat' => 'Jl. Dago Atas No. 12, Bandung',
            'deskripsi' => 'Lapangan basket dan tenis dengan suasana sejuk.',
            'status' => 'aktif',
        ]);

        $venue3 = Venue::create([
            'owner_id' => $pemilik2->id,
            'kecamatan_id' => $kebayoran->id,
            'nama' => 'Senayan Sports Hall',
            'alamat' => 'Jl. Senayan No. 8, Jakarta Selatan',
            'deskripsi' => 'Fasilitas olahraga lengkap di area Senayan.',
            'status' => 'aktif',
        ]);

        $venue4 = Venue::create([
            'owner_id' => $pemilik2->id,
            'kecamatan_id' => $semarangTengah->id,
            'nama' => 'Semarang Sport Center',
            'alamat' => 'Jl. Pemuda No. 21, Semarang',
            'deskripsi' => 'Lapangan voli dan futsal di pusat kota Semarang.',
            'status' => 'nonaktif',
        ]);

        foreach ([$venue1, $venue2, $venue3, $venue4] as $venue) {
            foreach (range(1, 2) as $nomor) {
                $path = 'foto_venue/venue-'.$venue->id.'-'.$nomor.'.png';
                Storage::disk('public')->put($path, $this->gambarDummy());

                FotoVenue::create([
                    'venue_id' => $venue->id,
                    'path' => $path,
                    'urutan' => $nomor - 1,
                ]);
            }

            foreach (range(0, 6) as $hari) {
                JadwalOperasional::create([
                    'venue_id' => $venue->id,
                    'hari' => $hari,
                    'jam_buka' => '08:00:00',
                    'jam_tutup' => '22:00:00',
                    'tutup' => $venue->id === $venue4->id && $hari === 0,
                ]);
            }
        }

        $l1 = $venue1->lapangan()->create(['jenis_lapangan_id' => $futsal->id, 'nama' => 'Futsal A', 'harga_per_jam' => 120000, 'status' => 'aktif']);
        $l2 = $venue1->lapangan()->create(['jenis_lapangan_id' => $futsal->id, 'nama' => 'Futsal B', 'harga_per_jam' => 110000, 'status' => 'aktif']);
        $l3 = $venue1->lapangan()->create(['jenis_lapangan_id' => $badminton->id, 'nama' => 'Badminton 1', 'harga_per_jam' => 80000, 'status' => 'aktif']);
        $l4 = $venue2->lapangan()->create(['jenis_lapangan_id' => $basket->id, 'nama' => 'Basket Utama', 'harga_per_jam' => 150000, 'status' => 'aktif']);
        $l5 = $venue2->lapangan()->create(['jenis_lapangan_id' => $tenis->id, 'nama' => 'Tenis 1', 'harga_per_jam' => 100000, 'status' => 'aktif']);
        $l6 = $venue3->lapangan()->create(['jenis_lapangan_id' => $futsal->id, 'nama' => 'Futsal VIP', 'harga_per_jam' => 200000, 'status' => 'aktif']);
        $l7 = $venue3->lapangan()->create(['jenis_lapangan_id' => $badminton->id, 'nama' => 'Badminton VIP', 'harga_per_jam' => 130000, 'status' => 'aktif']);
        $l8 = $venue4->lapangan()->create(['jenis_lapangan_id' => $voli->id, 'nama' => 'Voli 1', 'harga_per_jam' => 90000, 'status' => 'aktif']);

        foreach ([$l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8] as $lapangan) {
            $path = 'foto_lapangan/lapangan-'.$lapangan->id.'.png';
            Storage::disk('public')->put($path, $this->gambarDummy());
            $lapangan->update(['foto' => $path]);
        }

        $this->call(TransaksiSeeder::class);
    }

    private function gambarDummy(): string
    {
        return base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8DwHwAFAAH/q842iQAAAABJRU5ErkJggg==');
    }

    private function buatUser(int $roleId, string $nama, string $email, ?string $noHp = null): Users
    {
        return Users::create([
            'role_id' => $roleId,
            'nama' => $nama,
            'email' => $email,
            'password' => Hash::make('password'),
            'no_hp' => $noHp,
        ]);
    }
}
