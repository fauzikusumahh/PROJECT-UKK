<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check() || auth()->user()->role !== $role) {
            if (auth()->check()) {
                return redirect()->route(auth()->user()->role === 'admin' ? 'admin.dashboard' : 'siswa.dashboard')
                    ->with('error', 'Akses tidak diizinkan.');
            }
            return redirect()->route('login');
        }
        return $next($request);
    }
}
