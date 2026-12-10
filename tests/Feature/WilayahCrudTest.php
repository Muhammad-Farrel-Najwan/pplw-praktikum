<?php

namespace Tests\Feature;

use App\Models\Kecamatan;
use App\Models\Kota;
use App\Models\Provinsi;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WilayahCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        $this->post(route('login.store'), [
            'email' => 'admin@locarena.test',
            'password' => 'password',
        ]);
    }

    public function test_admin_bisa_mencari_wilayah(): void
    {
        $response = $this->get('/admin/wilayah?q=Coblong');

        $response->assertOk();
        $response->assertSee('Coblong');
    }

    public function test_filter_provinsi_menyempitkan_kota_dan_kecamatan(): void
    {
        $jabar = Provinsi::query()->where('nama', 'Jawa Barat')->firstOrFail();

        $response = $this->get('/admin/wilayah?provinsi_id='.$jabar->id);

        $response->assertOk();

        $harapanKota = Kota::query()->where('provinsi_id', $jabar->id)->count();
        $harapanKecamatan = Kecamatan::query()
            ->whereHas('kota', fn ($query) => $query->where('provinsi_id', $jabar->id))
            ->count();

        $this->assertSame($harapanKota, $response->viewData('kota')->total());
        $this->assertSame($harapanKecamatan, $response->viewData('kecamatan')->total());
        $this->assertLessThan(Kota::query()->count(), $harapanKota);
        $response->assertDontSee('Jakarta Selatan');
    }

    public function test_filter_kota_menyempitkan_kecamatan(): void
    {
        $bandung = Kota::query()->where('nama', 'Kota Bandung')->firstOrFail();

        $response = $this->get('/admin/wilayah?kota_id='.$bandung->id);

        $response->assertOk();

        $harapan = Kecamatan::query()->where('kota_id', $bandung->id)->count();

        $this->assertSame($harapan, $response->viewData('kecamatan')->total());
        $this->assertLessThan(Kecamatan::query()->count(), $harapan);
        $this->assertSame($bandung->provinsi_id, $response->viewData('provinsiId'));
        $response->assertDontSee('Kebayoran Baru');
    }

    public function test_admin_bisa_mengubah_nama_provinsi(): void
    {
        $provinsi = Provinsi::query()->where('nama', 'Jawa Barat')->firstOrFail();

        $this->put(route('admin.wilayah.provinsi.update', $provinsi), ['nama' => 'Jawa Barat Raya'])
            ->assertSessionHasNoErrors();

        $this->assertSame('Jawa Barat Raya', $provinsi->fresh()->nama);
    }

    public function test_provinsi_yang_masih_punya_kota_tidak_bisa_dihapus(): void
    {
        $provinsi = Provinsi::query()->where('nama', 'Jawa Barat')->firstOrFail();

        $this->delete(route('admin.wilayah.provinsi.destroy', $provinsi))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('provinsi', ['id' => $provinsi->id]);
    }

    public function test_provinsi_baru_tanpa_kota_bisa_dihapus(): void
    {
        $provinsi = Provinsi::create(['nama' => 'Provinsi Uji']);

        $this->delete(route('admin.wilayah.provinsi.destroy', $provinsi))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('provinsi', ['id' => $provinsi->id]);
    }

    public function test_kota_bisa_diubah_dan_kecamatan_yang_dipakai_venue_dilindungi(): void
    {
        $kota = Kota::query()->where('nama', 'Kota Bandung')->firstOrFail();
        $this->put(route('admin.wilayah.kota.update', $kota), ['nama' => 'Kota Bandung Raya'])
            ->assertSessionHasNoErrors();
        $this->assertSame('Kota Bandung Raya', $kota->fresh()->nama);

        $kecamatan = Kecamatan::query()->where('nama', 'Coblong')->firstOrFail();
        $this->delete(route('admin.wilayah.kecamatan.destroy', $kecamatan))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('kecamatan', ['id' => $kecamatan->id]);
    }
}
