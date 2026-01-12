<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/**
 * Class HomeController
 *
 * Handle homepage (compro) & redirect based on role
 */
class HomeController extends Controller
{
    /**
     * Show homepage / redirect user based on role
     *
     * @param Request $request
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function index(Request $request)
    {
        try {
            Log::info('Access homepage', [
                'is_logged_in' => Auth::check(),
                'user_id' => Auth::id()
            ]);

            // Jika belum login → tampilkan landing page
            if (!Auth::check()) {
                Log::info('Guest user accessing homepage');
                return view('index');
            }

            $user = Auth::user();

            Log::info('Authenticated user accessing homepage', [
                'username' => $user->username,
                'role' => $user->roles
            ]);

            /**
             * ROLE HANDLING
             * Sesuaikan dengan env kamu:
             * SUPERUSER, ADMINROLES, USERROLES
             */
            $adminRoles = [
                env('SUPERUSER'),
                env('ADMINROLES'),
            ];

            // Jika admin → redirect dashboard admin
            if (in_array($user->roles, $adminRoles)) {
                Log::info('Redirecting admin to dashboard');
                return redirect()->route('admin.dashboard');
            }

            // Jika user biasa → tetap ke homepage
            Log::info('User role detected, show homepage');
            return view('index');

        } catch (\Throwable $e) {
            Log::error('Error accessing homepage', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // fallback aman
            return view('index');
        }
    }
}
