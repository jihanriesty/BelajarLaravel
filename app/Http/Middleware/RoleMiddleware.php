<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role)
    {
        if (Auth::check() && trim(Auth::user()->role) === $role) {
    return $next($request);
}

        abort(403, 'Akses ditolak');
    }
}
