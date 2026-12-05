<?php

namespace Tests\Feature;

use App\Models\Lapangan;
use App\Models\Pembayaran;
use App\Models\Transaksi;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingManualTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        $this->post(route('login.store'), [
            'email' => 'owner@locarena.test',
            'password' => 'password',
        ]);
    }

    public function test_owner_dapat_membuat_booking_manual_lunas(): void
    {
        $lapangan = Lapangan::query()->where('nama', 'Badminton 1')->firstOrFail();

        $response = $this->post(route('owner.transaksi.store'), [
            'lapangan_id' => $lapangan->id,
            'nama_customer' => 'Pelanggan Manual',
            'kontak_customer' => '081399999999',
            'tanggal_main' => today()->addDays(9)->toDateString(),
            'jam_mulai' => '10:00',
            'durasi_jam' => 1,
            'status' => 'lunas',
        ]);

        $transaksi = Transaksi::query()->where('nama_customer', 'Pelanggan Manual')->firstOrFail();

        $response->assertRedirect(route('owner.transaksi.show', $transaksi));
        $this->assertSame('offline', $transaksi->sumber);
        $this->assertNull($transaksi->user_id);
        $this->assertSame('081399999999', $transaksi->kontak_customer);
        $this->assertSame('lunas', $transaksi->status);
        $this->assertSame(1, $transaksi->detail()->count());

        $pembayaran = Pembayaran::query()->where('transaksi_id', $transaksi->id)->firstOrFail();
        $this->assertSame('tunai', $pembayaran->metode);
        $this->assertSame($transaksi->total_harga, $pembayaran->jumlah);
    }

    public function test_owner_tidak_bisa_memesan_lapangan_milik_owner_lain(): void
    {
        $lapangan = Lapangan::query()->where('nama', 'Futsal VIP')->firstOrFail();

        $this->post(route('owner.transaksi.store'), [
            'lapangan_id' => $lapangan->id,
            'nama_customer' => 'Pelanggan Manual',
            'tanggal_main' => today()->addDays(10)->toDateString(),
            'jam_mulai' => '10:00',
            'durasi_jam' => 1,
            'status' => 'pending',
        ])->assertSessionHasErrors('lapangan_id');
    }

    public function test_booking_manual_pending_tidak_membuat_pembayaran(): void
    {
        $lapangan = Lapangan::query()->where('nama', 'Badminton 1')->firstOrFail();

        $this->post(route('owner.transaksi.store'), [
            'lapangan_id' => $lapangan->id,
            'nama_customer' => 'Pelanggan Pending',
            'tanggal_main' => today()->addDays(11)->toDateString(),
            'jam_mulai' => '11:00',
            'durasi_jam' => 1,
            'status' => 'pending',
        ]);

        $transaksi = Transaksi::query()->where('nama_customer', 'Pelanggan Pending')->firstOrFail();
        $this->assertSame('pending', $transaksi->status);
        $this->assertSame(0, $transaksi->pembayaran()->count());
    }

    public function test_owner_dapat_menandai_booking_manual_pending_lunas(): void
    {
        $lapangan = Lapangan::query()->where('nama', 'Badminton 1')->firstOrFail();

        $this->post(route('owner.transaksi.store'), [
            'lapangan_id' => $lapangan->id,
            'nama_customer' => 'Pelanggan Belum Bayar',
            'tanggal_main' => today()->addDays(12)->toDateString(),
            'jam_mulai' => '13:00',
            'durasi_jam' => 2,
            'status' => 'pending',
        ]);

        $transaksi = Transaksi::query()->where('nama_customer', 'Pelanggan Belum Bayar')->firstOrFail();

        $this->get(route('owner.transaksi.show', $transaksi))
            ->assertOk()
            ->assertSee('Tandai Lunas');

        $this->post(route('owner.transaksi.lunas', $transaksi))
            ->assertRedirect()
            ->assertSessionHas('status', 'Transaksi berhasil ditandai lunas.');

        $transaksi->refresh();
        $this->assertSame('lunas', $transaksi->status);
        $this->assertNull($transaksi->kedaluwarsa_pada);

        $pembayaran = Pembayaran::query()->where('transaksi_id', $transaksi->id)->sole();
        $this->assertSame('tunai', $pembayaran->metode);
        $this->assertSame($transaksi->total_harga, $pembayaran->jumlah);

        $this->get(route('owner.transaksi.show', $transaksi))
            ->assertOk()
            ->assertDontSee('Tandai Lunas');
    }

    public function test_owner_tidak_bisa_menandai_transaksi_milik_owner_lain_lunas(): void
    {
        $lapangan = Lapangan::query()->where('nama', 'Futsal VIP')->firstOrFail();

        $transaksi = Transaksi::create([
            'kode' => 'TRX-TEST-OWNER-LAIN',
            'lapangan_id' => $lapangan->id,
            'nama_customer' => 'Pelanggan Owner Lain',
            'sumber' => 'offline',
            'tanggal_main' => today()->addDays(12)->toDateString(),
            'jam_mulai' => '15:00:00',
            'jam_selesai' => '16:00:00',
            'durasi_jam' => 1,
            'total_harga' => $lapangan->harga_per_jam,
            'status' => 'pending',
        ]);

        $this->post(route('owner.transaksi.lunas', $transaksi))->assertForbidden();

        $this->assertSame('pending', $transaksi->fresh()->status);
        $this->assertSame(0, $transaksi->pembayaran()->count());
    }

    public function test_transaksi_online_pending_tidak_bisa_ditandai_lunas_manual(): void
    {
        $transaksi = Transaksi::query()
            ->where('sumber', 'online')
            ->where('status', 'pending')
            ->firstOrFail();

        $this->post(route('owner.transaksi.lunas', $transaksi))->assertForbidden();

        $this->assertSame('pending', $transaksi->fresh()->status);
    }
}
