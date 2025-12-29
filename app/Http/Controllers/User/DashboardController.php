<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;

/**
 * Dashboard User Controller
 */
class DashboardController extends Controller
{
    public function index()
    {
        Log::info('User membuka dashboard');

        return view('index');
    }
}
