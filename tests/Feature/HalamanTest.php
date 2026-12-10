<?php

namespace Tests\Feature;

use App\Models\Lapangan;
use App\Models\Transaksi;
use App\Models\Users;
use App\Models\Venue;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HalamanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_halaman_publik_bisa_diakses(): void
    {
        $venue = Venue::query()->where('status', 'aktif')->firstOrFail();

        foreach (['/', '/venue', '/venue/'.$venue->id, '/venue/'.$venue->id.'/ketersediaan', '/venue/'.$venue->id.'/rating', '/syarat', '/login', '/register'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_halaman_publik_tamu_menggunakan_view_guest(): void
    {
        $venue = Venue::query()->where('status', 'aktif')->firstOrFail();

        $this->get(route('home'))->assertViewIs('guest.home');
        $this->get(route('venue.index'))->assertViewIs('guest.venues.index');
        $this->get(route('venue.show', $venue))->assertViewIs('guest.venues.show');
        $this->get(route('terms'))->assertViewIs('guest.terms');
    }

    public function test_halaman_publik_user_menggunakan_view_user(): void
    {
        $this->masuk('user@locarena.test');
        $venue = Venue::query()->where('status', 'aktif')->firstOrFail();

        $this->get(route('home'))->assertViewIs('user.home');
        $this->get(route('venue.index'))->assertViewIs('user.venues.index');
        $this->get(route('venue.show', $venue))->assertViewIs('user.venues.show');
        $this->get(route('terms'))->assertViewIs('user.terms');
    }

    public function test_admin_dan_pemilik_dialihkan_dari_halaman_publik(): void
    {
        $this->masuk('admin@locarena.test');
        $this->get(route('home'))->assertRedirect(route('admin.dashboard'));
        $this->get(route('venue.index'))->assertRedirect(route('admin.dashboard'));
        $this->post(route('logout'));

        $this->masuk('owner@locarena.test');
        $this->get(route('home'))->assertRedirect(route('owner.dashboard'));
        $this->get(route('venue.index'))->assertRedirect(route('owner.dashboard'));
    }

    public function test_halaman_user_bisa_diakses(): void
    {
        $this->masuk('user@locarena.test');
        $transaksi = Transaksi::query()->where('user_id', Users::query()->where('email', 'user@locarena.test')->value('id'))->firstOrFail();

        $this->get('/dashboard')->assertRedirect(route('profil.edit'));

        foreach (['/transaksi', '/transaksi/'.$transaksi->id, '/profil', '/venue/'.$transaksi->lapangan->venue_id.'/rating'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_halaman_owner_bisa_diakses(): void
    {
        $this->masuk('owner@locarena.test');
        $venue = Venue::query()->where('nama', 'Arena Sport Bandung')->firstOrFail();
        $lapangan = Lapangan::query()->where('venue_id', $venue->id)->firstOrFail();
        $transaksi = Transaksi::query()->where('lapangan_id', $lapangan->id)->firstOrFail();

        foreach ([
            '/owner',
            '/owner/venue',
            '/owner/venue/create',
            '/owner/venue/'.$venue->id.'/edit',
            '/owner/lapangan',
            '/owner/lapangan/create',
            '/owner/lapangan/'.$lapangan->id.'/edit',
            '/owner/jadwal',
            '/owner/transaksi',
            '/owner/transaksi/create',
            '/owner/transaksi/'.$transaksi->id,
            '/owner/rating',
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_halaman_admin_bisa_diakses(): void
    {
        $this->masuk('admin@locarena.test');
        $venue = Venue::query()->firstOrFail();
        $transaksi = Transaksi::query()->firstOrFail();

        foreach ([
            '/admin',
            '/admin/users',
            '/admin/venue',
            '/admin/venue/'.$venue->id,
            '/admin/wilayah',
            '/admin/jenis-lapangan',
            '/admin/transaksi',
            '/admin/transaksi/'.$transaksi->id,
            '/admin/pembayaran',
            '/admin/rating',
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_halaman_detail_venue_admin_menampilkan_daftar_lapangan(): void
    {
        $this->masuk('admin@locarena.test');
        $venue = Venue::query()->where('nama', 'Arena Sport Bandung')->firstOrFail();
        $lapangan = Lapangan::query()->where('venue_id', $venue->id)->firstOrFail();

        $this->get(route('admin.venue.show', $venue))
            ->assertOk()
            ->assertSee($lapangan->nama)
            ->assertSee('Daftar lapangan');
    }

    public function test_halaman_admin_menampilkan_waktu_transaksi(): void
    {
        $this->masuk('admin@locarena.test');
        $transaksi = Transaksi::query()->latest()->firstOrFail();
        $waktu = $transaksi->created_at->translatedFormat('d M Y H:i');

        $this->get(route('admin.dashboard'))->assertOk()->assertSee($waktu);
        $this->get(route('admin.transaksi.index'))->assertOk()->assertSee($waktu);
    }

    public function test_halaman_pembayaran_hanya_untuk_transaksi_pending(): void
    {
        $this->masuk('user@locarena.test');
        $transaksi = Transaksi::query()->where('status', 'pending')->whereNotNull('kedaluwarsa_pada')->firstOrFail();

        $this->get(route('pembayaran.create', $transaksi))->assertOk();
    }

    private function masuk(string $email): void
    {
        $this->post(route('login.store'), [
            'email' => $email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));
    }
}
