<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@bookarena.test'],
            [
                'name' => 'Admin BookArena',
                'phone' => '081200000001',
                'password' => 'password',
                'role' => UserRole::Admin,
                'email_verified_at' => now(),
            ],
        );

        User::updateOrCreate(
            ['email' => 'owner@bookarena.test'],
            [
                'name' => 'Budi Pemilik',
                'phone' => '081200000002',
                'password' => 'password',
                'role' => UserRole::Owner,
                'email_verified_at' => now(),
                'phone_verified_at' => now(),
                'owner_verified_at' => now(),
            ],
        );

        User::updateOrCreate(
            ['email' => 'user@bookarena.test'],
            [
                'name' => 'Sari Pengguna',
                'phone' => '081200000003',
                'password' => 'password',
                'role' => UserRole::User,
                'email_verified_at' => now(),
            ],
        );
    }
}
