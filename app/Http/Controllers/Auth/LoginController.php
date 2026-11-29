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

        $user = Users::query()->with('roles')->where('email', $data['email'])->first();

        if ($user === null || ! Hash::check($data['password'], $user->password)) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->withInput($request->only('email'));
        }

        $request->session()->put('users_id', $user->id);
        $request->session()->put('users_nama', $user->nama);
        $request->session()->put('users_role', $user->namaRole());
        $request->session()->put('users_role_id', $user->role_id);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('status', 'Selamat datang, '.$user->nama.'.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->session()->forget(['users_id', 'users_nama', 'users_role', 'users_role_id']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', 'Anda telah keluar.');
    }
}
