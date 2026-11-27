<?php

namespace Tests\Feature;

use App\Models\DetailTransaksi;
use App\Models\Lapangan;
use App\Models\Pembayaran;
use App\Models\Transaksi;
use App\Models\Users;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransaksiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        $this->post(route('login.store'), [
            'email' => 'user@bookarena.test',
            'password' => 'password',
        ]);
    }

    public function test_booking_online_membuat_transaksi_pending_dan_detail_per_jam(): void
    {
        $lapangan = Lapangan::query()->where('nama', 'Futsal A')->firstOrFail();
        $tanggal = today()->addDays(6)->toDateString();

        $response = $this->post(route('transaksi.store'), [
            'lapangan_id' => $lapangan->id,
            'tanggal_main' => $tanggal,
            'jam_mulai' => '10:00',
            'durasi_jam' => 2,
        ]);

        $transaksi = Transaksi::query()->whereDate('tanggal_main', $tanggal)->where('jam_mulai', '10:00:00')->firstOrFail();

        $response->assertRedirect(route('pembayaran.create', $transaksi));
        $this->assertSame('online', $transaksi->sumber);
        $this->assertSame($lapangan->harga_per_jam * 2, $transaksi->total_harga);
        $this->assertSame(2, $transaksi->detail()->count());
        $this->assertSame(0, $transaksi->pembayaran()->count());
        $this->assertNotNull($transaksi->kedaluwarsa_pada);
    }

    public function test_pembayaran_klik_menjadikan_transaksi_lunas_dengan_jumlah_penuh(): void
    {
        $lapangan = Lapangan::query()->where('nama', 'Futsal A')->firstOrFail();
        $tanggal = today()->addDays(7)->toDateString();

        $this->post(route('transaksi.store'), [
            'lapangan_id' => $lapangan->id,
            'tanggal_main' => $tanggal,
            'jam_mulai' => '12:00',
            'durasi_jam' => 1,
        ]);

        $transaksi = Transaksi::query()->whereDate('tanggal_main', $tanggal)->firstOrFail();

        $this->post(route('pembayaran.bayar', $transaksi), ['metode' => 'klik'])
            ->assertRedirect(route('transaksi.show', $transaksi));

        $this->assertSame('lunas', $transaksi->fresh()->status);
        $this->assertNull($transaksi->fresh()->kedaluwarsa_pada);

        $pembayaran = Pembayaran::query()->where('transaksi_id', $transaksi->id)->firstOrFail();
        $this->assertSame($transaksi->total_harga, $pembayaran->jumlah);
        $this->assertSame('klik', $pembayaran->metode);
    }

    public function test_booking_bentrok_ditolak(): void
    {
        $lapangan = Lapangan::query()->where('nama', 'Futsal A')->firstOrFail();
        $tanggal = today()->addDays(8)->toDateString();
        $data = [
            'lapangan_id' => $lapangan->id,
            'tanggal_main' => $tanggal,
            'jam_mulai' => '14:00',
            'durasi_jam' => 2,
        ];

        $this->post(route('transaksi.store'), $data)->assertRedirectContains('/bayar');
        $this->post(route('transaksi.store'), $data)->assertSessionHasErrors('jam_mulai');

        $transaksi = Transaksi::query()->whereDate('tanggal_main', $tanggal)->firstOrFail();
        $this->assertSame(2, DetailTransaksi::query()->where('transaksi_id', $transaksi->id)->count());
    }

    public function test_pembayaran_tidak_bisa_diulang_untuk_transaksi_lunas(): void
    {
        $lapangan = Lapangan::query()->where('nama', 'Futsal A')->firstOrFail();
        $tanggal = today()->addDays(12)->toDateString();

        $this->post(route('transaksi.store'), [
            'lapangan_id' => $lapangan->id,
            'tanggal_main' => $tanggal,
            'jam_mulai' => '12:00',
            'durasi_jam' => 1,
        ]);
        $transaksi = Transaksi::query()->whereDate('tanggal_main', $tanggal)->firstOrFail();
        $this->post(route('pembayaran.bayar', $transaksi), ['metode' => 'klik']);

        $this->get(route('pembayaran.create', $transaksi))
            ->assertRedirect(route('transaksi.show', $transaksi));
        $this->assertSame(1, Pembayaran::query()->where('transaksi_id', $transaksi->id)->count());
    }

    public function test_pengguna_tidak_bisa_melihat_transaksi_orang_lain(): void
    {
        $penggunaLain = Users::query()->where('email', 'user2@bookarena.test')->firstOrFail();
        $transaksi = Transaksi::query()->where('user_id', $penggunaLain->id)->firstOrFail();

        $this->get(route('transaksi.show', $transaksi))->assertForbidden();
    }
}
