<?php

namespace Database\Seeders;

use App\Models\DetailTransaksi;
use App\Models\Lapangan;
use App\Models\Pembayaran;
use App\Models\Rating;
use App\Models\Transaksi;
use App\Models\Users;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransaksiSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            Rating::query()->delete();
            Pembayaran::query()->delete();
            DetailTransaksi::query()->delete();
            Transaksi::query()->delete();

            $user = $this->user('user@locarena.test');
            $user2 = $this->user('user2@locarena.test');
            $user3 = $this->user('user3@locarena.test');

            // 1. Online pending: jadwal dan batas bayar sama-sama di masa depan.
            $this->buatTransaksi(
                pemesan: $user,
                lapangan: $this->lapangan('Arena Sport Bandung', 'Futsal A'),
                sumber: 'online',
                status: 'pending',
                mulai: $this->jadwal(1, '10:00'),
                durasi: 2,
                kedaluwarsa: now()->addMinutes(15),
                dibuatPada: now()->subMinutes(10),
                catatan: 'Menunggu pembayaran online.',
            );

            // 2. Offline pending: tidak memakai kedaluwarsa otomatis.
            $this->buatTransaksi(
                pemesan: null,
                lapangan: $this->lapangan('Dago Court', 'Tenis 1'),
                sumber: 'offline',
                status: 'pending',
                mulai: $this->jadwal(2, '11:00'),
                durasi: 1,
                namaCustomer: 'Customer Telepon',
                kontakCustomer: '081400000002',
                dibuatPada: now()->subMinutes(30),
                catatan: 'Dipesan lewat telepon, bayar di tempat.',
            );

            // 3. Online lunas: jadwal belum lewat agar tidak diproses jadi selesai.
            $lunas1 = $this->buatTransaksi(
                pemesan: $user2,
                lapangan: $this->lapangan('Arena Sport Bandung', 'Badminton 1'),
                sumber: 'online',
                status: 'lunas',
                mulai: $this->jadwal(1, '13:00'),
                durasi: 2,
                dibuatPada: now()->subHours(2),
            );
            $this->buatPembayaran($lunas1, 'klik', $lunas1->created_at->copy()->addMinutes(10));

            // 4. Offline lunas: pembayaran tunai penuh.
            $lunas2 = $this->buatTransaksi(
                pemesan: null,
                lapangan: $this->lapangan('Dago Court', 'Basket Utama'),
                sumber: 'offline',
                status: 'lunas',
                mulai: $this->jadwal(2, '15:00'),
                durasi: 2,
                namaCustomer: 'Pelanggan Walk-in',
                kontakCustomer: '081400000001',
                dibuatPada: now()->subHour(),
                catatan: 'Booking langsung di tempat.',
            );
            $this->buatPembayaran($lunas2, 'tunai', $lunas2->created_at->copy()->addMinutes(5));

            // 5. Online lunas dengan metode QRIS.
            $lunas3 = $this->buatTransaksi(
                pemesan: $user3,
                lapangan: $this->lapangan('Arena Sport Bandung', 'Futsal B'),
                sumber: 'online',
                status: 'lunas',
                mulai: $this->jadwal(3, '09:00'),
                durasi: 1,
                dibuatPada: now()->subHours(3),
            );
            $this->buatPembayaran($lunas3, 'qris', $lunas3->created_at->copy()->addMinutes(10));

            // 6. Online selesai + rating.
            $selesai1 = $this->buatTransaksi(
                pemesan: $user3,
                lapangan: $this->lapangan('Senayan Sports Hall', 'Futsal VIP'),
                sumber: 'online',
                status: 'selesai',
                mulai: $this->jadwal(-1, '18:00'),
                durasi: 2,
                dibuatPada: $this->jadwal(-1, '18:00')->subDay(),
            );
            $this->buatPembayaran($selesai1, 'qris', $selesai1->created_at->copy()->addMinutes(10));
            $this->buatRating($selesai1, 5, 'Lapangan bersih dan pelayanan ramah.', $this->akhir($selesai1)->addHours(2));

            // 7. Online selesai + rating dari venue lain.
            $selesai2 = $this->buatTransaksi(
                pemesan: $user2,
                lapangan: $this->lapangan('Arena Sport Bandung', 'Futsal B'),
                sumber: 'online',
                status: 'selesai',
                mulai: $this->jadwal(-2, '16:00'),
                durasi: 1,
                dibuatPada: $this->jadwal(-2, '16:00')->subDay(),
            );
            $this->buatPembayaran($selesai2, 'transfer', $selesai2->created_at->copy()->addMinutes(10));
            $this->buatRating($selesai2, 4, 'Jam sesuai pesanan.', $this->akhir($selesai2)->addHours(2));

            // 8. Offline selesai, tetap punya pembayaran tetapi tidak punya rating.
            $selesai3 = $this->buatTransaksi(
                pemesan: null,
                lapangan: $this->lapangan('Dago Court', 'Basket Utama'),
                sumber: 'offline',
                status: 'selesai',
                mulai: $this->jadwal(-3, '09:00'),
                durasi: 2,
                namaCustomer: 'Pelanggan Walk-in Selesai',
                kontakCustomer: '081400000003',
                dibuatPada: $this->jadwal(-3, '09:00')->subDay(),
            );
            $this->buatPembayaran($selesai3, 'tunai', $selesai3->created_at->copy()->addMinutes(5));

            // 9. Online batal: tidak membuat detail maupun pembayaran.
            $this->buatTransaksi(
                pemesan: $user,
                lapangan: $this->lapangan('Senayan Sports Hall', 'Badminton VIP'),
                sumber: 'online',
                status: 'batal',
                mulai: $this->jadwal(4, '09:00'),
                durasi: 1,
                dibuatPada: now()->subHours(4),
                catatan: 'Dibatalkan user.',
            );

            // 10. Offline batal: tidak membuat detail maupun pembayaran.
            $this->buatTransaksi(
                pemesan: null,
                lapangan: $this->lapangan('Dago Court', 'Tenis 1'),
                sumber: 'offline',
                status: 'batal',
                mulai: $this->jadwal(5, '15:00'),
                durasi: 1,
                namaCustomer: 'Customer Batal',
                kontakCustomer: '081400000004',
                dibuatPada: now()->subHours(5),
                catatan: 'Dibatalkan pemilik.',
            );

            $this->command?->info(
                'TransaksiSeeder selesai: '.Transaksi::query()->count().' transaksi, '.
                DetailTransaksi::query()->count().' detail, '.
                Pembayaran::query()->count().' pembayaran, '.
                Rating::query()->count().' rating.'
            );
        });
    }

    private function user(string $email): Users
    {
        return Users::query()->where('email', $email)->firstOrFail();
    }

    private function lapangan(string $venue, string $lapangan): Lapangan
    {
        return Lapangan::query()
            ->where('nama', $lapangan)
            ->whereHas('venue', fn ($query) => $query->where('nama', $venue))
            ->firstOrFail();
    }

    private function jadwal(int $selisihHari, string $jam): Carbon
    {
        return today()->addDays($selisihHari)->setTimeFromTimeString($jam);
    }

    private function akhir(Transaksi $transaksi): Carbon
    {
        return Carbon::parse($transaksi->tanggal_main->toDateString().' '.$transaksi->jam_selesai);
    }

    private function buatTransaksi(
        ?Users $pemesan,
        Lapangan $lapangan,
        string $sumber,
        string $status,
        Carbon $mulai,
        int $durasi,
        ?Carbon $kedaluwarsa = null,
        ?string $namaCustomer = null,
        ?string $kontakCustomer = null,
        ?string $catatan = null,
        ?Carbon $dibuatPada = null,
    ): Transaksi {
        $selesai = $mulai->copy()->addHours($durasi);
        $harga = $lapangan->harga_per_jam;
        $total = $harga * $durasi;

        $transaksi = Transaksi::create([
            'kode' => 'TRX-'.$mulai->format('ymd').'-'.strtoupper(Str::random(5)),
            'user_id' => $sumber === 'online' ? $pemesan?->id : null,
            'lapangan_id' => $lapangan->id,
            'nama_customer' => $sumber === 'online' ? $pemesan?->nama : $namaCustomer,
            'kontak_customer' => $sumber === 'online' ? $pemesan?->no_hp : $kontakCustomer,
            'sumber' => $sumber,
            'tanggal_main' => $mulai->toDateString(),
            'jam_mulai' => $mulai->format('H:i:s'),
            'jam_selesai' => $selesai->format('H:i:s'),
            'durasi_jam' => $durasi,
            'total_harga' => $total,
            'status' => $status,
            'catatan' => $catatan,
            'kedaluwarsa_pada' => $kedaluwarsa,
        ]);

        if ($dibuatPada !== null) {
            $transaksi->forceFill([
                'created_at' => $dibuatPada,
                'updated_at' => $dibuatPada,
            ])->saveQuietly();
        }

        if ($status !== 'batal') {
            for ($jam = 0; $jam < $durasi; $jam++) {
                $awal = $mulai->copy()->addHours($jam);

                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'lapangan_id' => $lapangan->id,
                    'tanggal_main' => $awal->toDateString(),
                    'jam_mulai' => $awal->format('H:i:s'),
                    'jam_selesai' => $awal->copy()->addHour()->format('H:i:s'),
                    'harga' => $harga,
                    'subtotal' => $harga,
                ]);
            }
        }

        return $transaksi;
    }

    private function buatPembayaran(Transaksi $transaksi, string $metode, Carbon $dibayarPada): void
    {
        $pembayaran = Pembayaran::create([
            'transaksi_id' => $transaksi->id,
            'jumlah' => $transaksi->total_harga,
            'metode' => $metode,
            'dibayar_pada' => $dibayarPada,
        ]);

        $pembayaran->forceFill([
            'created_at' => $dibayarPada,
            'updated_at' => $dibayarPada,
        ])->saveQuietly();
    }

    private function buatRating(Transaksi $transaksi, int $nilai, string $komentar, Carbon $dibuatPada): void
    {
        $rating = Rating::create([
            'transaksi_id' => $transaksi->id,
            'user_id' => $transaksi->user_id,
            'lapangan_id' => $transaksi->lapangan_id,
            'nilai' => $nilai,
            'komentar' => $komentar,
        ]);

        $rating->forceFill([
            'created_at' => $dibuatPada,
            'updated_at' => $dibuatPada,
        ])->saveQuietly();
    }
}
