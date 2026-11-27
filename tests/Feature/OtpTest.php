<?php

namespace Tests\Feature;

use App\Enums\ContactVerificationPurpose;
use App\Enums\OtpChannel;
use App\Mail\OtpCodeMail;
use App\Models\ContactVerification;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class OtpTest extends TestCase
{
    use RefreshDatabase;

    public function test_email_otp_can_be_verified(): void
    {
        Mail::fake();

        $user = User::factory()->unverifiedOwner()->create();
        $otpService = app(OtpService::class);

        $otpService->send($user, OtpChannel::Email, ContactVerificationPurpose::Verify);

        $code = null;
        Mail::assertSent(OtpCodeMail::class, function (OtpCodeMail $mail) use (&$code): bool {
            $code = $mail->code;

            return true;
        });

        $otpService->verify($user, OtpChannel::Email, ContactVerificationPurpose::Verify, $code);

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_wrong_otp_increments_attempts(): void
    {
        Mail::fake();

        $user = User::factory()->unverifiedOwner()->create();
        $otpService = app(OtpService::class);

        $verification = $otpService->send($user, OtpChannel::Email, ContactVerificationPurpose::Verify);

        try {
            $otpService->verify($user, OtpChannel::Email, ContactVerificationPurpose::Verify, '999999');
            $this->fail('ValidationException was not thrown.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('code', $exception->errors());
        }

        $this->assertSame(1, $verification->refresh()->attempts);
    }

    public function test_expired_otp_is_rejected(): void
    {
        $user = User::factory()->unverifiedOwner()->create();

        ContactVerification::create([
            'user_id' => $user->id,
            'channel' => OtpChannel::Email,
            'destination' => $user->email,
            'purpose' => ContactVerificationPurpose::Verify,
            'code_hash' => Hash::make('123456'),
            'attempts' => 0,
            'expires_at' => now()->subMinute(),
            'last_sent_at' => now()->subMinutes(10),
        ]);

        $this->expectException(ValidationException::class);

        app(OtpService::class)->verify($user, OtpChannel::Email, ContactVerificationPurpose::Verify, '123456');
    }

    public function test_email_can_be_changed_after_otp_verification(): void
    {
        Mail::fake();

        $user = User::factory()->owner()->create(['email' => 'old@example.com']);
        $otpService = app(OtpService::class);

        $otpService->send($user, OtpChannel::Email, ContactVerificationPurpose::Change, 'new@example.com');

        $code = null;
        Mail::assertSent(OtpCodeMail::class, function (OtpCodeMail $mail) use (&$code): bool {
            $code = $mail->code;

            return true;
        });

        $otpService->verify($user, OtpChannel::Email, ContactVerificationPurpose::Change, $code);

        $this->assertSame('new@example.com', $user->refresh()->email);
        $this->assertNotNull($user->email_verified_at);
    }
}
