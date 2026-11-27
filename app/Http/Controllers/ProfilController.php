<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function edit(): View
    {
        return view('profil.edit', [
            'pengguna' => auth()->user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $pengguna = auth()->user();

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($pengguna->id)],
            'no_hp' => ['nullable', 'string', 'max:30'],
        ]);

        $pengguna->update($data);
        $request->session()->put('pengguna_nama', $pengguna->nama);

        return back()->with('status', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'password_lama' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $pengguna = auth()->user();

        if (! Hash::check($data['password_lama'], $pengguna->password)) {
            return back()->withErrors(['password_lama' => 'Password lama tidak sesuai.']);
        }

        $pengguna->update(['password' => $data['password']]);

        return back()->with('status', 'Password berhasil diubah.');
    }
}
