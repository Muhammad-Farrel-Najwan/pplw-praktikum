<?php

namespace Tests\Feature;

use App\Models\Roles;
use App\Models\Users;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_tidak_menggandakan_data_saat_dijalankan_ulang(): void
    {
        Storage::fake('public');

        $this->seed(DatabaseSeeder::class);

        $jumlahUser = Users::query()->count();

        $this->seed(DatabaseSeeder::class);

        $this->assertSame(3, Roles::query()->count());
        $this->assertSame($jumlahUser, Users::query()->count());
    }
}
