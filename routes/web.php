<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Registration Routes
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Login Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Logout Route (only accessible if authenticated)
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Dashboard Route (only accessible if authenticated)
Route::get('/dashboard', function () {
    return view('auth.dashboard'); // dashboard.blade.php inside resources/views/auth/
})->middleware('auth')->name('dashboard');
