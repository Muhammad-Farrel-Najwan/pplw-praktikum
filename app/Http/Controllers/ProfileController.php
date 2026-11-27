<?php

namespace App\Http\Controllers;

use App\Enums\ContactVerificationPurpose;
use App\Enums\OtpChannel;
use App\Http\Requests\Profile\SendOtpRequest;
use App\Http\Requests\Profile\UpdateProfileRequest;
use App\Http\Requests\Profile\VerifyOtpRequest;
use App\Services\OtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
            'verifications' => $request->user()
                ->contactVerifications()
                ->latest()
                ->limit(10)
                ->get(),
        ]);
    }

    public function update(UpdateProfileRequest $request, OtpService $otpService): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();
        $messages = [];

        $user->update(['name' => $data['name']]);

        if ($data['email'] !== $user->email) {
            try {
                $otpService->send($user, OtpChannel::Email, ContactVerificationPurpose::Change, $data['email']);
                $messages[] = 'Kode OTP dikirim ke email baru.';
            } catch (Throwable $exception) {
                $messages[] = 'Gagal mengirim OTP email: '.$exception->getMessage();
            }
        }

        $newPhone = $data['phone'] ?? null;

        if ($newPhone !== $user->phone) {
            if ($newPhone === null) {
                $user->update(['phone' => null, 'phone_verified_at' => null]);
            } else {
                try {
                    $otpService->send($user, OtpChannel::Phone, ContactVerificationPurpose::Change, $newPhone);
                    $messages[] = 'Kode OTP dikirim ke nomor telepon baru.';
                } catch (Throwable $exception) {
                    $messages[] = 'Gagal mengirim OTP telepon: '.$exception->getMessage();
                }
            }
        }

        return back()->with('status', $messages === [] ? 'Profil diperbarui.' : implode(' ', $messages));
    }

    public function sendOtp(SendOtpRequest $request, OtpService $otpService): RedirectResponse
    {
        $otpService->send(
            $request->user(),
            OtpChannel::from($request->input('channel')),
            ContactVerificationPurpose::from($request->input('purpose')),
            $request->input('pending_value'),
        );

        return back()->with('status', 'Kode OTP telah dikirim.');
    }

    public function verifyOtp(VerifyOtpRequest $request, OtpService $otpService): RedirectResponse
    {
        $otpService->verify(
            $request->user(),
            OtpChannel::from($request->input('channel')),
            ContactVerificationPurpose::from($request->input('purpose')),
            $request->string('code')->toString(),
        );

        return back()->with('status', 'Verifikasi berhasil.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $request->user()->update(['password' => $request->input('password')]);

        return back()->with('status', 'Password berhasil diperbarui.');
    }
}
