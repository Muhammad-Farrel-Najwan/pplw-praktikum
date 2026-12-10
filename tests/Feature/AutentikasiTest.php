<?php

namespace Tests\Feature;

use App\Models\Roles;
use App\Models\Transaksi;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AutentikasiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_tamu_tidak_bisa_mengakses_halaman_transaksi(): void
    {
        $this->get(route('transaksi.index'))
            ->assertRedirect(route('login'));
    }

    public function test_tamu_tidak_bisa_mengakses_halaman_pembayaran(): void
    {
        $transaksi = Transaksi::query()->firstOrFail();

        $this->get(route('pembayaran.create', $transaksi))
            ->assertRedirect(route('login'));
    }

    public function test_login_menyimpan_session_dan_mengizinkan_akses_dashboard(): void
    {
        $this->post(route('login.store'), [
            'email' => 'user@locarena.test',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertSame('user', session('users_role'));
        $this->assertSame(Roles::query()->where('nama', 'user')->value('id'), session('users_role_id'));

        $this->get(route('dashboard'))->assertRedirect(route('profil.edit'));
        $this->get(route('profil.edit'))->assertOk();
    }

    public function test_user_biasa_tidak_bisa_mengakses_area_owner(): void
    {
        $this->post(route('login.store'), [
            'email' => 'user@locarena.test',
            'password' => 'password',
        ]);

        $this->get(route('owner.dashboard'))->assertForbidden();
    }

    public function test_logout_menghapus_session(): void
    {
        $this->post(route('login.store'), [
            'email' => 'user@locarena.test',
            'password' => 'password',
        ]);

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertNull(session('users_id'));
        $this->get(route('transaksi.index'))->assertRedirect(route('login'));
    }
}
