<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // kalau role user tidak ada di daftar role yang diizinkan, tolak
        if (!in_array(auth()->user()->role, $roles)) {
            abort(403, 'Anda tidak punya hak akses untuk melakukan aksi ini.');
        }

        return $next($request);
    }
}