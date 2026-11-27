<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Users;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $pengguna = Users::query()->with('peran')->where('email', $data['email'])->first();

        if ($pengguna === null || ! Hash::check($data['password'], $pengguna->password)) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->withInput($request->only('email'));
        }

        $request->session()->put('pengguna_id', $pengguna->id);
        $request->session()->put('pengguna_nama', $pengguna->nama);
        $request->session()->put('pengguna_role', $pengguna->namaPeran());
        $request->session()->put('pengguna_role_id', $pengguna->role_id);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('status', 'Selamat datang, '.$pengguna->nama.'.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->session()->forget(['pengguna_id', 'pengguna_nama', 'pengguna_role', 'pengguna_role_id']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', 'Anda telah keluar.');
    }
}
