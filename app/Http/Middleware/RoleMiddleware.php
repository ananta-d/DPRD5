<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        // Cek sudah login guard petugas
        if (!Auth::guard('petugas')->check()) {
            return redirect()->route('petugas.login');
        }

        $user = Auth::guard('petugas')->user();

        // Cek level
        if ($user->level !== $role) {
            abort(403, 'Akses ditolak');
        }

        return $next($request);
    }
}
