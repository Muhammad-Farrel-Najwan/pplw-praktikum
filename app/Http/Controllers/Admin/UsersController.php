<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Roles;
use App\Models\Users;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UsersController extends Controller
{
    public function index(): View
    {
        $users = Users::query()->with('roles')->latest()->paginate(15);

        return view('admin.users.index', [
            'users' => $users,
            'roles' => Roles::query()->orderBy('nama')->get(),
        ]);
    }

    public function updateRole(Request $request, Users $user): RedirectResponse
    {
        $data = $request->validate([
            'role_id' => ['required', 'integer', 'exists:roles,id'],
        ]);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak bisa mengubah role akun sendiri.');
        }

        $user->update(['role_id' => $data['role_id']]);

        return back()->with('status', 'Role user berhasil diperbarui.');
    }
}
