<?php

namespace App\Http\Middleware;

use Closure;

class RoleMiddleware
{
    public function handle($request, Closure $next, $role)
    {
        $user = auth()->user();

        if (!$user) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 🔥 Super Admin selalu diberi akses
        if ($user->role === 'super_admin') {
            return $next($request);
        }

        // 🔥 Jika role pada route tidak cocok → blok
        if ($user->role !== $role) {
            return redirect('/')->with('error', 'Anda tidak memiliki akses!');
        }

        return $next($request);
    }
}
