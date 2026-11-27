<?php

namespace App\Http\Middleware;

use App\Models\Users;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CekLogin
{
    public function handle(Request $request, Closure $next): Response
    {
        $id = $request->session()->get('pengguna_id');

        if (! $id) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $pengguna = Users::query()->with('peran')->find($id);

        if ($pengguna === null) {
            $request->session()->forget(['pengguna_id', 'pengguna_nama', 'pengguna_role', 'pengguna_role_id']);

            return redirect()->route('login')->with('error', 'Sesi login tidak valid. Silakan login ulang.');
        }

        if (! $request->session()->has('pengguna_role_id')) {
            $request->session()->put('pengguna_role_id', $pengguna->role_id);
        }

        Auth::setUser($pengguna);

        return $next($request);
    }
}
