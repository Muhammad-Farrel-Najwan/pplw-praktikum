<?php

namespace Tests\Feature;

use App\Models\FotoVenue;
use App\Models\Kecamatan;
use App\Models\Lapangan;
use App\Models\Venue;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FotoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $this->post(route('login.store'), [
            'email' => 'owner@bookarena.test',
            'password' => 'password',
        ]);
    }

    public function test_owner_bisa_menyimpan_beberapa_foto_venue(): void
    {
        $kecamatan = Kecamatan::query()->firstOrFail();

        $response = $this->post(route('owner.venue.store'), [
            'kecamatan_id' => $kecamatan->id,
            'nama' => 'Venue dengan foto',
            'alamat' => 'Jl. Contoh No. 1',
            'deskripsi' => 'Venue baru.',
            'status' => 'aktif',
            'foto' => [
                $this->fotoDummy('pertama.png'),
                $this->fotoDummy('kedua.png'),
            ],
        ]);

        $venue = Venue::query()->where('nama', 'Venue dengan foto')->firstOrFail();

        $response->assertRedirect(route('owner.venue.index'));
        $this->assertSame(2, $venue->foto()->count());
        $this->assertSame(0, $venue->foto->first()->urutan);

        foreach ($venue->foto as $foto) {
            Storage::disk('public')->assertExists($foto->path);
        }
    }

    public function test_update_foto_venue_menghapus_file_lama(): void
    {
        $venue = Venue::query()->where('nama', 'Dago Court')->firstOrFail();
        $pathLama = $venue->foto->first()->path;

        $this->put(route('owner.venue.update', $venue), [
            'kecamatan_id' => $venue->kecamatan_id,
            'nama' => $venue->nama,
            'alamat' => $venue->alamat,
            'status' => $venue->status,
            'foto' => [$this->fotoDummy('baru.png')],
        ])->assertRedirect(route('owner.venue.index'));

        $this->assertSame(1, $venue->foto()->count());
        Storage::disk('public')->assertMissing($pathLama);
        Storage::disk('public')->assertExists($venue->foto()->firstOrFail()->path);
    }

    public function test_lapangan_hanya_menyimpan_satu_foto(): void
    {
        $lapangan = Lapangan::query()->where('nama', 'Futsal A')->firstOrFail();
        $pathLama = $lapangan->foto;

        $this->put(route('owner.lapangan.update', $lapangan), [
            'venue_id' => $lapangan->venue_id,
            'jenis_lapangan_id' => $lapangan->jenis_lapangan_id,
            'nama' => $lapangan->nama,
            'harga_per_jam' => $lapangan->harga_per_jam,
            'status' => $lapangan->status,
            'foto' => $this->fotoDummy('lapangan.png'),
        ])->assertRedirect(route('owner.lapangan.index'));

        $fotoBaru = $lapangan->fresh()->foto;

        $this->assertNotSame($pathLama, $fotoBaru);
        Storage::disk('public')->assertMissing($pathLama);
        Storage::disk('public')->assertExists($fotoBaru);
    }

    private function fotoDummy(string $nama): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            $nama,
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8DwHwAFAAH/q842iQAAAABJRU5ErkJggg=='),
        );
    }

    public function test_halaman_venue_menampilkan_url_storage(): void
    {
        $this->post(route('logout'));

        $venue = Venue::query()->where('status', 'aktif')->firstOrFail();
        $foto = FotoVenue::query()->where('venue_id', $venue->id)->firstOrFail();

        $this->get(route('venue.show', $venue))
            ->assertOk()
            ->assertSee($foto->url(), false);
    }
}
