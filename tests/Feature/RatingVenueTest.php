<?php

namespace Tests\Feature;

use App\Models\Lapangan;
use App\Models\Rating;
use App\Models\Transaksi;
use App\Models\Users;
use App\Models\Venue;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RatingVenueTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_dapat_membuka_halaman_rating_venue(): void
    {
        $venue = Venue::query()->where('nama', 'Arena Sport Bandung')->firstOrFail();
        $rating = Rating::query()
            ->whereHas('lapangan', fn ($query) => $query->where('venue_id', $venue->id))
            ->with(['lapangan', 'users'])
            ->firstOrFail();

        $this->get(route('venue.rating', $venue))
            ->assertOk()
            ->assertViewIs('guest.venues.rating')
            ->assertSee($venue->nama)
            ->assertSee($rating->users->nama)
            ->assertSee($rating->lapangan->nama)
            ->assertSee($rating->created_at->translatedFormat('d M Y'))
            ->assertSee($rating->komentar)
            ->assertSee('★ 4');
    }

    public function test_guest_dan_customer_melihat_tombol_rating_di_detail_venue(): void
    {
        $venue = Venue::query()->where('nama', 'Arena Sport Bandung')->firstOrFail();

        $this->get(route('venue.show', $venue))
            ->assertOk()
            ->assertSee('Lihat semua rating')
            ->assertSee(route('venue.rating', $venue));

        $this->masuk('user@locarena.test');

        $this->get(route('venue.show', $venue))
            ->assertOk()
            ->assertSee('Lihat semua rating');
    }

    public function test_customer_membuka_halaman_rating_venue(): void
    {
        $venue = Venue::query()->where('nama', 'Arena Sport Bandung')->firstOrFail();
        $lapangan = Lapangan::query()->where('venue_id', $venue->id)->firstOrFail();

        $this->masuk('user@locarena.test');

        $this->get(route('venue.rating', ['venue' => $venue, 'lapangan_id' => $lapangan->id]))
            ->assertOk()
            ->assertViewIs('user.venues.rating')
            ->assertSee('Filter lapangan')
            ->assertSee($lapangan->nama);
    }

    public function test_guest_dapat_memfilter_rating_berdasarkan_lapangan(): void
    {
        $venue = Venue::query()->where('nama', 'Arena Sport Bandung')->firstOrFail();
        $lapangan = Lapangan::query()->where('venue_id', $venue->id)->where('nama', 'Futsal B')->firstOrFail();
        $lapanganLain = Lapangan::query()->where('venue_id', $venue->id)->where('nama', 'Badminton 1')->firstOrFail();

        $transaksiLain = Transaksi::query()->where('lapangan_id', $lapanganLain->id)->firstOrFail();
        $user = Users::query()->where('email', 'user2@locarena.test')->firstOrFail();

        Rating::create([
            'transaksi_id' => $transaksiLain->id,
            'user_id' => $user->id,
            'lapangan_id' => $lapanganLain->id,
            'nilai' => 5,
            'komentar' => 'Rating badminton.',
        ]);

        $this->get(route('venue.rating', ['venue' => $venue, 'lapangan_id' => $lapangan->id]))
            ->assertOk()
            ->assertSee('Filter lapangan')
            ->assertSee('Jam sesuai pesanan.')
            ->assertDontSee('Rating badminton.')
            ->assertSee('★ 4');

        $this->get(route('venue.rating', ['venue' => $venue, 'lapangan_id' => $lapanganLain->id]))
            ->assertOk()
            ->assertSee('Rating badminton.')
            ->assertDontSee('Jam sesuai pesanan.')
            ->assertSee('★ 5');
    }

    public function test_lapangan_dari_venue_lain_tidak_bisa_difilter(): void
    {
        $venue = Venue::query()->where('nama', 'Arena Sport Bandung')->firstOrFail();
        $lapanganLain = Lapangan::query()
            ->whereHas('venue', fn ($query) => $query->where('nama', 'Senayan Sports Hall'))
            ->firstOrFail();

        $this->get(route('venue.rating', ['venue' => $venue, 'lapangan_id' => $lapanganLain->id]))
            ->assertNotFound();
    }

    public function test_admin_dan_pemilik_dialihkan_ke_halaman_rating_masing_masing(): void
    {
        $venue = Venue::query()->where('nama', 'Arena Sport Bandung')->firstOrFail();

        $this->masuk('admin@locarena.test');
        $this->get(route('venue.rating', $venue))->assertRedirect(route('admin.rating.index'));

        $this->post(route('logout'));
        $this->masuk('owner@locarena.test');
        $this->get(route('venue.rating', $venue))->assertRedirect(route('owner.rating.index'));
    }

    public function test_venue_nonaktif_tidak_punya_halaman_rating(): void
    {
        $venue = Venue::query()->where('status', 'nonaktif')->firstOrFail();

        $this->get(route('venue.rating', $venue))->assertNotFound();
    }

    public function test_lapangan_tanpa_rating_menampilkan_empty_state(): void
    {
        $venue = Venue::query()->where('nama', 'Dago Court')->firstOrFail();

        $this->get(route('venue.rating', $venue))
            ->assertOk()
            ->assertSee('Belum ada rating untuk venue ini.');
    }

    public function test_owner_dapat_memfilter_rating_berdasarkan_venue(): void
    {
        $this->masuk('owner@locarena.test');

        $venue = Venue::query()->where('nama', 'Arena Sport Bandung')->firstOrFail();
        $venueLain = Venue::query()->where('nama', 'Dago Court')->firstOrFail();

        $lapanganLain = Lapangan::query()->where('venue_id', $venueLain->id)->firstOrFail();
        $transaksiLain = Transaksi::query()->where('lapangan_id', $lapanganLain->id)->firstOrFail();
        $user = Users::query()->where('email', 'user@locarena.test')->firstOrFail();

        Rating::create([
            'transaksi_id' => $transaksiLain->id,
            'user_id' => $user->id,
            'lapangan_id' => $lapanganLain->id,
            'nilai' => 2,
            'komentar' => 'Rating dari venue lain.',
        ]);

        $this->get(route('owner.rating.index', ['venue_id' => $venue->id]))
            ->assertOk()
            ->assertSee($venue->nama)
            ->assertSee('★ 4')
            ->assertSee('Jam sesuai pesanan.')
            ->assertDontSee('Rating dari venue lain.');

        $this->get(route('owner.rating.index', ['venue_id' => $venueLain->id]))
            ->assertOk()
            ->assertSee($venueLain->nama)
            ->assertSee('★ 2')
            ->assertSee('Rating dari venue lain.')
            ->assertDontSee('Jam sesuai pesanan.');
    }

    public function test_owner_tidak_bisa_memfilter_venue_milik_owner_lain(): void
    {
        $this->masuk('owner@locarena.test');

        $venue = Venue::query()->where('nama', 'Senayan Sports Hall')->firstOrFail();

        $this->get(route('owner.rating.index', ['venue_id' => $venue->id]))->assertNotFound();
    }

    private function masuk(string $email): void
    {
        $this->post(route('login.store'), [
            'email' => $email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));
    }
}
