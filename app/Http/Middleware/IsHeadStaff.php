<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsHeadStaff
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::user()->role == "HEAD_STAFF") {
            return $next($request); // Lanjutkan ke request berikutnya
        } else {
            // Redirect jika bukan HEAD_STAFF
            return redirect()->route('landing-page')->with('failed', 'Anda tidak memiliki akses ke halaman ini.');
        }
    }
}
