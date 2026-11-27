<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Mail\OtpCodeMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_as_user(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Test User',
            'email' => 'user@example.com',
            'phone' => '081234567890',
            'role' => 'user',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'user@example.com',
            'role' => UserRole::User->value,
        ]);
    }

    public function test_owner_registration_requires_phone(): void
    {
        Mail::fake();

        $response = $this->post(route('register'), [
            'name' => 'Owner Test',
            'email' => 'owner@example.com',
            'role' => 'owner',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('phone');
        $this->assertGuest();
    }

    public function test_owner_registration_sends_otp_and_redirects_to_profile(): void
    {
        Mail::fake();

        $response = $this->post(route('register'), [
            'name' => 'Owner Test',
            'email' => 'owner@example.com',
            'phone' => '081234567890',
            'role' => 'owner',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('profile.edit'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'owner@example.com',
            'role' => UserRole::Owner->value,
        ]);
        Mail::assertSent(OtpCodeMail::class);
    }

    public function test_suspended_user_cannot_login(): void
    {
        $user = User::factory()->suspended()->create([
            'email' => 'suspended@example.com',
            'password' => 'password123',
        ]);

        $response = $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_user_can_login_and_redirected_by_role(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.com',
            'password' => 'password123',
        ]);

        $response = $this->post(route('login'), [
            'email' => $admin->email,
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }
}
