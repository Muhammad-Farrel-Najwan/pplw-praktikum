<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Roles;
use App\Models\Users;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    public function index(): View
    {
        $pengguna = Users::query()->with('peran')->latest()->paginate(15);

        return view('admin.pengguna.index', [
            'pengguna' => $pengguna,
            'roles' => Roles::query()->orderBy('nama')->get(),
        ]);
    }

    public function updateRole(Request $request, Users $pengguna): RedirectResponse
    {
        $data = $request->validate([
            'role_id' => ['required', 'integer', 'exists:roles,id'],
        ]);

        if ($pengguna->id === auth()->id()) {
            return back()->with('error', 'Anda tidak bisa mengubah role akun sendiri.');
        }

        $pengguna->update(['role_id' => $data['role_id']]);

        return back()->with('status', 'Role pengguna berhasil diperbarui.');
    }
}
