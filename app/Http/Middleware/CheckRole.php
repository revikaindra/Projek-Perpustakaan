<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request; // TAMBAHKAN BARIS INI
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Jika user belum login atau role user tidak ada dalam daftar yang diizinkan
        if (! Auth::check() || ! in_array(Auth::user()->role, $roles)) {
            return redirect('/')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
