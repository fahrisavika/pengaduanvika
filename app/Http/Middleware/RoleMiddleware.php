<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle($request, Closure $next, $role)
    {
        // belum login
        if (!session('login')) {
            return redirect('/login');
        }

        // role tidak sesuai
        if (session('role') !== $role) {
            abort(403, 'Akses ditolak');
        }

        return $next($request);
    }
}
