<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PendakianController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\User\DashboardController as UserDashboard;
use App\Http\Controllers\Admin\PendakianController as AdminPendakianController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('index');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'viewLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'viewRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

/*
|--------------------------------------------------------------------------
| FORM PENDAKIAN (PUBLIC VIEW)
|--------------------------------------------------------------------------
| Bisa diakses tanpa login
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/pendakian/daftar', [PendakianController::class, 'create'])
        ->name('pendakian.register');
});

/*
|--------------------------------------------------------------------------
| FORM PENDAKIAN (SUBMIT - HARUS LOGIN)
|--------------------------------------------------------------------------
*/
Route::post('/pendakian/daftar', [PendakianController::class, 'store'])
    ->middleware('auth')
    ->name('pendakian.store');

/*
|--------------------------------------------------------------------------
| USER AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [UserDashboard::class, 'index'])
        ->name('user.dashboard');
});

/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/pendakian', [AdminPendakianController::class, 'index'])
            ->name('pendakian.index');

        Route::get('/pendakian/{id}', [AdminPendakianController::class, 'show'])
            ->name('pendakian.show');

        Route::post('/pendakian/{id}/approve', [AdminPendakianController::class, 'approve'])
            ->name('pendakian.approve');

        Route::post('/pendakian/{id}/reject', [AdminPendakianController::class, 'reject'])
            ->name('pendakian.reject');

        // User management
        Route::get('/users', [UserController::class, 'index'])->name('management.users');
        Route::post('/users/store', [UserController::class, 'store'])->name('management.users.store');
        Route::post('/users/update/{id}', [UserController::class, 'update'])->name('management.users.update');
        Route::post('/users/delete/{id}', [UserController::class, 'destroy'])->name('management.users.destroy');
});
