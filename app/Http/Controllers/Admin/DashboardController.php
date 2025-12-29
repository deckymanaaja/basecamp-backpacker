<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;

/**
 * Dashboard Admin Controller
 */
class DashboardController extends Controller
{
    public function index()
    {
        Log::info('Admin membuka dashboard');

        return view('admin.dashboard');
    }
}
