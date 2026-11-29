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
        $id = $request->session()->get('users_id');

        if (! $id) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Users::query()->with('roles')->find($id);

        if ($user === null) {
            $request->session()->forget(['users_id', 'users_nama', 'users_role', 'users_role_id']);

            return redirect()->route('login')->with('error', 'Sesi login tidak valid. Silakan login ulang.');
        }

        if (! $request->session()->has('users_role_id')) {
            $request->session()->put('users_role_id', $user->role_id);
        }

        Auth::setUser($user);

        return $next($request);
    }
}
