<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use Tests\TestCase;

class PencarianMasterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_admin_bisa_mencari_jenis_lapangan(): void
    {
        $this->loginSebagai('admin@locarena.test');

        $response = $this->get('/admin/jenis-lapangan?q=futsal');

        $response->assertOk();
        $response->assertSee('Futsal');
        $response->assertDontSee('Badminton');
        $this->assertInstanceOf(LengthAwarePaginator::class, $response->viewData('jenis'));
    }

    public function test_admin_bisa_mencari_venue_berdasarkan_nama_pemilik(): void
    {
        $this->loginSebagai('admin@locarena.test');

        $response = $this->get('/admin/venue?q=Budi');

        $response->assertOk();
        $response->assertSee('Arena Sport Bandung');
        $response->assertSee('Dago Court');
        $response->assertDontSee('Senayan Sports Hall');
    }

    public function test_owner_hanya_mendapat_venue_miliknya_saat_mencari(): void
    {
        $this->loginSebagai('owner@locarena.test');

        $response = $this->get('/owner/venue?q=Dago');

        $response->assertOk();
        $response->assertSee('Dago Court');
        $response->assertDontSee('Senayan Sports Hall');
    }

    public function test_owner_bisa_mencari_lapangan_miliknya(): void
    {
        $this->loginSebagai('owner@locarena.test');

        $response = $this->get('/owner/lapangan?q=Badminton');

        $response->assertOk();
        $response->assertSee('Badminton 1');
        $response->assertDontSee('Futsal A');
        $response->assertDontSee('Badminton VIP');
    }

    private function loginSebagai(string $email): void
    {
        $this->post(route('login.store'), [
            'email' => $email,
            'password' => 'password',
        ]);
    }
}
