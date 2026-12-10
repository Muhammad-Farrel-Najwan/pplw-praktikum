<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Users;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function forgot(): View
    {
        return view('auth.forgot-password');
    }

    public function sendLink(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', $this->pesan($status))
            : back()->withInput($request->only('email'))->withErrors(['email' => $this->pesan($status)]);
    }

    public function resetForm(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    public function reset(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (Users $user, string $password): void {
                $user->password = $password;
                $user->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', $this->pesan($status))
            : back()->withInput($request->only('email'))->withErrors(['email' => $this->pesan($status)]);
    }

    private function pesan(string $status): string
    {
        return match ($status) {
            Password::RESET_LINK_SENT => 'Tautan reset password sudah dikirim ke email Anda.',
            Password::PASSWORD_RESET => 'Password berhasil diubah. Silakan masuk dengan password baru.',
            Password::INVALID_USER => 'Email tersebut tidak terdaftar.',
            Password::INVALID_TOKEN => 'Token reset tidak valid atau sudah kedaluwarsa.',
            Password::RESET_THROTTLED => 'Tunggu sebentar sebelum meminta tautan reset lagi.',
            default => 'Permintaan reset password gagal diproses.',
        };
    }
}
