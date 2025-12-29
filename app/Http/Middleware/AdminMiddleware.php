<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/**
 * Class AdminMiddleware
 *
 * Middleware untuk membatasi akses hanya untuk user
 * dengan role admin.
 */
class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            Log::warning('Akses admin ditolak: belum login');

            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu');
        }

        if (Auth::user()->roles !== 'admin') {
            Log::error('Akses admin ditolak: bukan admin', [
                'user_id' => Auth::id(),
                'role' => Auth::user()->roles
            ]);

            abort(403, 'Anda tidak memiliki akses ke halaman ini');
        }

        Log::info('Akses admin diterima', [
            'user_id' => Auth::id()
        ]);

        return $next($request);
    }
}
