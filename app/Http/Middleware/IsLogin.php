<?php

namespace App\Http\Middleware;

use App\Models\Users;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsLogin
{
    public function handle(Request $request, Closure $next): Response
    {
        $peran = $request->session()->get('pengguna_role');

        if ($peran === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($peran === 'pemilik') {
            return redirect()->route('owner.dashboard');
        }

        if ($request->session()->has('pengguna_id') && ! $request->session()->has('pengguna_role_id')) {
            $pengguna = Users::query()->find($request->session()->get('pengguna_id'));

            if ($pengguna !== null) {
                $request->session()->put('pengguna_role_id', $pengguna->role_id);
            }
        }

        return $next($request);
    }
}
