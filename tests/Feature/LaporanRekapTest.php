<?php

namespace Tests\Feature;

use App\Models\Transaksi;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanRekapTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_admin_bisa_membuka_halaman_laporan(): void
    {
        $this->loginSebagai('admin@locarena.test');

        $response = $this->get(route('admin.laporan.index'));

        $response->assertOk();
        $response->assertSee('Pendapatan per venue');
        $response->assertSee('Pendapatan per jenis lapangan');
        $response->assertSee('Rekap per bulan');
    }

    public function test_ringkasan_laporan_hanya_menghitung_transaksi_lunas_dan_selesai(): void
    {
        $this->loginSebagai('admin@locarena.test');

        $dari = today()->subYear()->toDateString();
        $sampai = today()->addYear()->toDateString();

        $response = $this->get(route('admin.laporan.index', ['dari' => $dari, 'sampai' => $sampai]));

        $response->assertOk();

        $harapan = Transaksi::query()
            ->whereIn('status', ['lunas', 'selesai'])
            ->whereBetween('tanggal_main', [$dari, $sampai])
            ->count();

        $this->assertSame($harapan, (int) $response->viewData('ringkasan')->jumlah);
    }

    public function test_rekap_per_venue_hanya_berisi_venue_yang_punya_pendapatan(): void
    {
        $this->loginSebagai('admin@locarena.test');

        $response = $this->get(route('admin.laporan.index', [
            'dari' => today()->subYear()->toDateString(),
            'sampai' => today()->addYear()->toDateString(),
        ]));

        $perVenue = $response->viewData('perVenue');

        $this->assertGreaterThan(0, $perVenue->count());
        $this->assertGreaterThan(0, (int) $perVenue->first()->pendapatan);
    }

    public function test_pemilik_tidak_bisa_membuka_laporan_admin(): void
    {
        $this->loginSebagai('owner@locarena.test');

        $this->get(route('admin.laporan.index'))->assertForbidden();
    }

    private function loginSebagai(string $email): void
    {
        $this->post(route('login.store'), [
            'email' => $email,
            'password' => 'password',
        ]);
    }
}
