<?php

namespace App\Http\Controllers;

use App\Models\Roles;
use Illuminate\View\View;

class TermsController extends Controller
{
    public function index(): View
    {
        $idRoleUser = Roles::query()->where('nama', 'user')->value('id');

        if (session('pengguna_role_id') === $idRoleUser) {
            return view('user.terms');
        }

        return view('guest.terms');
    }
}
