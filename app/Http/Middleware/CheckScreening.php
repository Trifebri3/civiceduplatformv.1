<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckScreening
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
public function handle(Request $request, Closure $next)
{
    $user = auth()->user();

    // Hanya berlaku untuk role 4 (User Biasa)
    if ($user && $user->role == 4) {
        // Jika belum jawab & bukan di halaman screening, lempar ke halaman screening
        if (!$user->has_answered_screening && !$request->is('screening*')) {
            return redirect()->route('screening.index');
        }
        
        // Jika sudah jawab tapi mau akses screening lagi, lempar balik ke dashboard
        if ($user->has_answered_screening && $request->is('screening*')) {
            return redirect()->route('dashboard');
        }
    }

    return $next($request);
}
}
