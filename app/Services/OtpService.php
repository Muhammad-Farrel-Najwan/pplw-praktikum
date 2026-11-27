<?php

namespace App\Services;

use App\Enums\ContactVerificationPurpose;
use App\Enums\OtpChannel;
use App\Mail\OtpCodeMail;
use App\Models\ContactVerification;
use App\Models\User;
use App\Services\Otp\SmsSender;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class OtpService
{
    public function __construct(private SmsSender $smsSender) {}

    public function send(
        User $user,
        OtpChannel $channel,
        ContactVerificationPurpose $purpose,
        ?string $pendingValue = null,
    ): ContactVerification {
        $destination = $pendingValue ?? ($channel === OtpChannel::Email ? $user->email : $user->phone);

        if ($destination === null || $destination === '') {
            throw ValidationException::withMessages([
                'destination' => 'Tujuan verifikasi belum tersedia.',
            ]);
        }

        $cooldown = (int) config('platform.otp.resend_cooldown_seconds');
        $lastVerification = $user->contactVerifications()
            ->where('channel', $channel)
            ->latest('last_sent_at')
            ->first();

        if ($lastVerification !== null && now()->lt($lastVerification->last_sent_at->copy()->addSeconds($cooldown))) {
            throw ValidationException::withMessages([
                'otp' => 'Tunggu beberapa saat sebelum meminta kode baru.',
            ]);
        }

        $sentLastHour = $user->contactVerifications()
            ->where('channel', $channel)
            ->where('created_at', '>=', now()->subHour())
            ->count();

        if ($sentLastHour >= (int) config('platform.otp.max_sends_per_hour')) {
            throw ValidationException::withMessages([
                'otp' => 'Batas permintaan OTP per jam telah tercapai.',
            ]);
        }

        $length = (int) config('platform.otp.length');
        $code = str_pad((string) random_int(0, (10 ** $length) - 1), $length, '0', STR_PAD_LEFT);
        $expiresMinutes = (int) config('platform.otp.expires_minutes');

        $verification = ContactVerification::create([
            'user_id' => $user->id,
            'channel' => $channel,
            'destination' => $destination,
            'pending_value' => $pendingValue,
            'purpose' => $purpose,
            'code_hash' => Hash::make($code),
            'attempts' => 0,
            'expires_at' => now()->addMinutes($expiresMinutes),
            'last_sent_at' => now(),
        ]);

        if ($channel === OtpChannel::Email) {
            Mail::to($destination)->send(new OtpCodeMail($code, 'Email', $expiresMinutes));
        } else {
            $this->smsSender->send(
                $destination,
                'Kode OTP BookArena: '.$code.'. Berlaku '.$expiresMinutes.' menit. Jangan bagikan kode ini.',
            );
        }

        return $verification;
    }

    public function verify(
        User $user,
        OtpChannel $channel,
        ContactVerificationPurpose $purpose,
        string $code,
    ): ContactVerification {
        $verification = $user->contactVerifications()
            ->where('channel', $channel)
            ->where('purpose', $purpose)
            ->whereNull('consumed_at')
            ->latest()
            ->first();

        if ($verification === null) {
            throw ValidationException::withMessages(['code' => 'Kode OTP tidak ditemukan.']);
        }

        if ($verification->isExpired()) {
            throw ValidationException::withMessages(['code' => 'Kode OTP sudah kedaluwarsa.']);
        }

        if ($verification->attempts >= (int) config('platform.otp.max_attempts')) {
            throw ValidationException::withMessages(['code' => 'Terlalu banyak percobaan. Minta kode baru.']);
        }

        if (! Hash::check($code, $verification->code_hash)) {
            $verification->increment('attempts');

            throw ValidationException::withMessages(['code' => 'Kode OTP tidak valid.']);
        }

        $verification->update(['consumed_at' => now()]);

        if ($purpose === ContactVerificationPurpose::Verify) {
            $user->forceFill([
                $channel === OtpChannel::Email ? 'email_verified_at' : 'phone_verified_at' => now(),
            ])->save();
        } else {
            $pendingValue = $verification->pending_value;

            if ($pendingValue !== null) {
                $user->forceFill([
                    $channel === OtpChannel::Email ? 'email' : 'phone' => $pendingValue,
                    $channel === OtpChannel::Email ? 'email_verified_at' : 'phone_verified_at' => now(),
                ])->save();
            }
        }

        if ($user->hasVerifiedEmailContact() && $user->hasVerifiedPhoneContact() && $user->isOwner()) {
            $user->forceFill(['owner_verified_at' => now()])->save();
        }

        return $verification;
    }
}
