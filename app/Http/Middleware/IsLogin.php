<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsLogin
{
    public function handle(Request $request, Closure $next): Response
    {
        $role = $request->session()->get('users_role');

        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($role === 'pemilik') {
            return redirect()->route('owner.dashboard');
        }

        return $next($request);
    }
}
