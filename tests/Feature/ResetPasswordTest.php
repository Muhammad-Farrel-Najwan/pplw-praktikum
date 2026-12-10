<?php

namespace Tests\Feature;

use App\Models\Users;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class ResetPasswordTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_halaman_lupa_password_bisa_diakses(): void
    {
        $this->get('/lupa-password')->assertOk();
    }

    public function test_tautan_reset_dikirim_untuk_email_terdaftar(): void
    {
        Notification::fake();

        $user = Users::query()->where('email', 'user@locarena.test')->firstOrFail();

        $this->post('/lupa-password', ['email' => $user->email])
            ->assertSessionHasNoErrors();

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_email_tidak_terdaftar_mendapat_pesan_error(): void
    {
        $this->post('/lupa-password', ['email' => 'tidakada@locarena.test'])
            ->assertSessionHasErrors('email');
    }

    public function test_password_bisa_diubah_dengan_token_valid(): void
    {
        $user = Users::query()->where('email', 'user@locarena.test')->firstOrFail();
        $token = Password::broker()->createToken($user);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('passwordbaru123', $user->fresh()->password));
    }

    public function test_token_palsu_ditolak(): void
    {
        $this->post('/reset-password', [
            'token' => 'token-palsu',
            'email' => 'user@locarena.test',
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertSessionHasErrors('email');
    }
}
