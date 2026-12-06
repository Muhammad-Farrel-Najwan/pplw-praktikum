<?php

namespace Database\Seeders;

use App\Models\DetailTransaksi;
use App\Models\FotoVenue;
use App\Models\JadwalOperasional;
use App\Models\JenisLapangan;
use App\Models\Kecamatan;
use App\Models\Kota;
use App\Models\Pembayaran;
use App\Models\Provinsi;
use App\Models\Rating;
use App\Models\Roles;
use App\Models\Transaksi;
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

        $jabar = Provinsi::create(['nama' => 'Jawa Barat']);
        $jakarta = Provinsi::create(['nama' => 'DKI Jakarta']);
        $jateng = Provinsi::create(['nama' => 'Jawa Tengah']);

        $bandung = Kota::create(['provinsi_id' => $jabar->id, 'nama' => 'Kota Bandung']);
        $jaksel = Kota::create(['provinsi_id' => $jakarta->id, 'nama' => 'Jakarta Selatan']);
        $semarang = Kota::create(['provinsi_id' => $jateng->id, 'nama' => 'Kota Semarang']);

        $coblong = Kecamatan::create(['kota_id' => $bandung->id, 'nama' => 'Coblong']);
        $dago = Kecamatan::create(['kota_id' => $bandung->id, 'nama' => 'Dago']);
        $kebayoran = Kecamatan::create(['kota_id' => $jaksel->id, 'nama' => 'Kebayoran Baru']);
        $semarangTengah = Kecamatan::create(['kota_id' => $semarang->id, 'nama' => 'Semarang Tengah']);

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
            'kecamatan_id' => $dago->id,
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

        // Transaksi online menunggu pembayaran.
        $pending = $this->buatTransaksi([
            'user_id' => $user->id,
            'lapangan_id' => $l1->id,
            'nama_customer' => $user->nama,
            'kontak_customer' => $user->no_hp,
            'sumber' => 'online',
            'tanggal' => today()->addDays(2)->toDateString(),
            'jam_mulai' => '10:00:00',
            'durasi' => 2,
            'harga' => $l1->harga_per_jam,
            'status' => 'pending',
            'kedaluwarsa' => now()->addMinutes(15),
        ]);

        // Transaksi online lunas.
        $lunas = $this->buatTransaksi([
            'user_id' => $user2->id,
            'lapangan_id' => $l3->id,
            'nama_customer' => $user2->nama,
            'kontak_customer' => $user2->no_hp,
            'sumber' => 'online',
            'tanggal' => today()->addDays(3)->toDateString(),
            'jam_mulai' => '13:00:00',
            'durasi' => 2,
            'harga' => $l3->harga_per_jam,
            'status' => 'lunas',
        ]);
        $this->buatPembayaran($lunas, $l3->harga_per_jam * 2, 'klik');

        // Transaksi online selesai + rating.
        $selesai = $this->buatTransaksi([
            'user_id' => $user3->id,
            'lapangan_id' => $l6->id,
            'nama_customer' => $user3->nama,
            'kontak_customer' => $user3->no_hp,
            'sumber' => 'online',
            'tanggal' => today()->subDays(2)->toDateString(),
            'jam_mulai' => '18:00:00',
            'durasi' => 2,
            'harga' => $l6->harga_per_jam,
            'status' => 'selesai',
        ]);
        $this->buatPembayaran($selesai, $l6->harga_per_jam * 2, 'qris');
        Rating::create([
            'transaksi_id' => $selesai->id,
            'user_id' => $user3->id,
            'lapangan_id' => $l6->id,
            'nilai' => 5,
            'komentar' => 'Lapangan bersih dan pelayanan ramah.',
        ]);

        // Transaksi online dibatalkan.
        $this->buatTransaksi([
            'user_id' => $user->id,
            'lapangan_id' => $l7->id,
            'nama_customer' => $user->nama,
            'kontak_customer' => $user->no_hp,
            'sumber' => 'online',
            'tanggal' => today()->addDays(5)->toDateString(),
            'jam_mulai' => '09:00:00',
            'durasi' => 1,
            'harga' => $l7->harga_per_jam,
            'status' => 'batal',
            'catatan' => 'Dibatalkan user.',
        ]);

        // Transaksi offline lunas (cash).
        $offlineLunas = $this->buatTransaksi([
            'user_id' => null,
            'lapangan_id' => $l4->id,
            'nama_customer' => 'Pelanggan Walk-in',
            'kontak_customer' => '081400000001',
            'sumber' => 'offline',
            'tanggal' => today()->addDays(1)->toDateString(),
            'jam_mulai' => '15:00:00',
            'durasi' => 2,
            'harga' => $l4->harga_per_jam,
            'status' => 'lunas',
            'catatan' => 'Booking langsung di tempat.',
        ]);
        $this->buatPembayaran($offlineLunas, $l4->harga_per_jam * 2, 'tunai');

        // Transaksi offline pending (bayar di tempat).
        $this->buatTransaksi([
            'user_id' => null,
            'lapangan_id' => $l5->id,
            'nama_customer' => 'Customer Telepon',
            'kontak_customer' => '081400000002',
            'sumber' => 'offline',
            'tanggal' => today()->addDays(4)->toDateString(),
            'jam_mulai' => '11:00:00',
            'durasi' => 1,
            'harga' => $l5->harga_per_jam,
            'status' => 'pending',
            'catatan' => 'Dipesan lewat telepon.',
        ]);

        // Transaksi selesai kedua dari venue lain agar data admin lebih lengkap.
        $selesai2 = $this->buatTransaksi([
            'user_id' => $user2->id,
            'lapangan_id' => $l2->id,
            'nama_customer' => $user2->nama,
            'kontak_customer' => $user2->no_hp,
            'sumber' => 'online',
            'tanggal' => today()->subDays(3)->toDateString(),
            'jam_mulai' => '16:00:00',
            'durasi' => 1,
            'harga' => $l2->harga_per_jam,
            'status' => 'selesai',
        ]);
        $this->buatPembayaran($selesai2, $l2->harga_per_jam, 'transfer');
        Rating::create([
            'transaksi_id' => $selesai2->id,
            'user_id' => $user2->id,
            'lapangan_id' => $l2->id,
            'nilai' => 4,
            'komentar' => 'Jam sesuai pesanan.',
        ]);

        $this->command?->info('Seeder selesai: '.Transaksi::query()->count().' transaksi, '.Pembayaran::query()->count().' pembayaran, '.Rating::query()->count().' rating.');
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

    /**
     * @param  array<string, mixed>  $data
     */
    private function buatTransaksi(array $data): Transaksi
    {
        $mulai = $data['tanggal'].' '.$data['jam_mulai'];
        $durasi = (int) $data['durasi'];
        $harga = (int) $data['harga'];
        $selesai = date('Y-m-d H:i:s', strtotime($mulai.' +'.$durasi.' hours'));

        $transaksi = Transaksi::create([
            'kode' => 'TRX-'.strtoupper(substr(md5($mulai.$data['lapangan_id'].$data['nama_customer']), 0, 8)),
            'user_id' => $data['user_id'] ?? null,
            'lapangan_id' => $data['lapangan_id'],
            'nama_customer' => $data['nama_customer'],
            'kontak_customer' => $data['kontak_customer'] ?? null,
            'sumber' => $data['sumber'],
            'tanggal_main' => $data['tanggal'],
            'jam_mulai' => $data['jam_mulai'],
            'jam_selesai' => substr($selesai, 11, 8),
            'durasi_jam' => $durasi,
            'total_harga' => $harga * $durasi,
            'status' => $data['status'],
            'catatan' => $data['catatan'] ?? null,
            'kedaluwarsa_pada' => $data['kedaluwarsa'] ?? null,
        ]);

        for ($jam = 0; $jam < $durasi && $transaksi->status !== 'batal'; $jam++) {
            $awal = date('Y-m-d H:i:s', strtotime($mulai.' +'.$jam.' hours'));
            DetailTransaksi::create([
                'transaksi_id' => $transaksi->id,
                'lapangan_id' => $data['lapangan_id'],
                'tanggal_main' => substr($awal, 0, 10),
                'jam_mulai' => substr($awal, 11, 8),
                'jam_selesai' => substr(date('Y-m-d H:i:s', strtotime($awal.' +1 hour')), 11, 8),
                'harga' => $harga,
                'subtotal' => $harga,
            ]);
        }

        return $transaksi;
    }

    private function buatPembayaran(Transaksi $transaksi, int $jumlah, string $metode): void
    {
        Pembayaran::create([
            'transaksi_id' => $transaksi->id,
            'jumlah' => $jumlah,
            'metode' => $metode,
            'dibayar_pada' => now()->subDays(1),
        ]);
    }
}
