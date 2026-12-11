<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PastikanKarakter
{
    /**
     * Pengguna yang belum membuat karakter diarahkan ke halaman
     * buat karakter (karakter dibuat sekali di awal, sesuai F2).
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && ! $request->user()->character) {
            return redirect()->route('karakter.buat');
        }

        return $next($request);
    }
}
