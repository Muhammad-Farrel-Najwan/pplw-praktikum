<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Roles;
use App\Models\Users;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register', [
            'roles' => Roles::query()->whereIn('nama', ['user', 'pemilik'])->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'role' => ['required', 'in:user,pemilik'],
        ]);

        $role = Roles::query()->where('nama', $data['role'])->firstOrFail();

        $pengguna = Users::create([
            'role_id' => $role->id,
            'nama' => $data['nama'],
            'email' => $data['email'],
            'no_hp' => $data['no_hp'] ?? null,
            'password' => $data['password'],
        ]);

        $request->session()->put('pengguna_id', $pengguna->id);
        $request->session()->put('pengguna_nama', $pengguna->nama);
        $request->session()->put('pengguna_role', $role->nama);
        $request->session()->put('pengguna_role_id', $role->id);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('status', 'Akun berhasil dibuat.');
    }
}
