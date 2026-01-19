<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class CheckAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user sudah login (ada user_id di session)
        if (!Session::has('user_id')) {
            return redirect()->route('login')->withErrors([
                'error' => 'Anda harus login terlebih dahulu'
            ]);
        }

        return $next($request);
    }
}
