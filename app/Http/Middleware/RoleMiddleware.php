<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role): Response
    {
        // Cek user sudah login atau belum
        if (!auth()->check()) {
            abort(403);
        }

        // 🔴 KODE KAMU TARUH DI SINI
        if (auth()->user()->role !== $role) {
            abort(403);
        }

        return $next($request);
    }
}
