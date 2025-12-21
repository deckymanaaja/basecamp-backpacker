<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PendakianController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/', [HomeController::class, 'index'])->name('index');
Route::get('/login', [AuthController::class, 'viewLogin'])->name('login');
Route::get('/register', [PendakianController::class, 'index'])->name('pendakian.register');

Route::middleware(['auth'])->group(function () {
    Route::post('/pendakian/submit', [PendakianController::class, 'store'])->name('pendakian.store');
});
