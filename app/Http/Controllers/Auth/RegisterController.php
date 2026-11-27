<?php

namespace App\Http\Controllers\Auth;

use App\Enums\ContactVerificationPurpose;
use App\Enums\OtpChannel;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Throwable;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register', [
            'role' => request('role') === 'owner' ? 'owner' : 'user',
        ]);
    }

    public function store(RegisterRequest $request, OtpService $otpService): RedirectResponse
    {
        $data = $request->validated();
        $role = UserRole::from($data['role']);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => $data['password'],
            'role' => $role,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        if ($role === UserRole::Owner) {
            $this->sendInitialOtp($user, $otpService);

            return redirect()
                ->route('profile.edit')
                ->with('status', 'Akun owner berhasil dibuat. Verifikasi email dan nomor telepon untuk dapat mengajukan venue.');
        }

        return redirect()
            ->route('dashboard')
            ->with('status', 'Selamat datang di BookArena.');
    }

    private function sendInitialOtp(User $user, OtpService $otpService): void
    {
        try {
            $otpService->send($user, OtpChannel::Email, ContactVerificationPurpose::Verify);
        } catch (Throwable $exception) {
            report($exception);
        }

        if ($user->phone !== null) {
            try {
                $otpService->send($user, OtpChannel::Phone, ContactVerificationPurpose::Verify);
            } catch (Throwable $exception) {
                report($exception);
            }
        }
    }
}
