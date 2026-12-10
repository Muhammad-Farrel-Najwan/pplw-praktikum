<?php

namespace Tests\Feature;

use App\Models\Kecamatan;
use App\Models\Kota;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PencarianVenueTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_tanpa_filter_kecamatan_tidak_dimuat_semua(): void
    {
        $response = $this->get(route('venue.index'));

        $response->assertOk();
        $this->assertCount(0, $response->viewData('kecamatan'));
        $response->assertSee('Pilih kota dulu');
    }

    public function test_filter_kota_memuat_kecamatan_kota_tersebut_saja(): void
    {
        $bandung = Kota::query()->where('nama', 'Kota Bandung')->firstOrFail();

        $response = $this->get(route('venue.index', ['kota_id' => $bandung->id]));

        $response->assertOk();

        $harapan = Kecamatan::query()->where('kota_id', $bandung->id)->count();

        $this->assertSame($harapan, $response->viewData('kecamatan')->count());
        $this->assertLessThan(Kecamatan::query()->count(), $harapan);
        $this->assertSame($bandung->provinsi_id, $response->viewData('filters')['provinsi_id']);
        $response->assertSee('Coblong');
    }

    public function test_filter_kecamatan_tanpa_kota_tetap_memuat_pilihannya(): void
    {
        $bandung = Kota::query()->where('nama', 'Kota Bandung')->firstOrFail();
        $coblong = Kecamatan::query()
            ->where('kota_id', $bandung->id)
            ->where('nama', 'Coblong')
            ->firstOrFail();

        $response = $this->get(route('venue.index', ['kecamatan_id' => $coblong->id]));

        $response->assertOk();

        $harapan = Kecamatan::query()->where('kota_id', $bandung->id)->count();

        $this->assertSame($harapan, $response->viewData('kecamatan')->count());
        $response->assertSee('Coblong');
    }
}
