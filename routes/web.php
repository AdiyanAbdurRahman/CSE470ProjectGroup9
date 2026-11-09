<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('role:customer')->group(function () {
        Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');

        Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

        Route::get('/profile/pin', [ProfileController::class, 'pinForm'])->name('pin.form');
        Route::put('/profile/pin', [ProfileController::class, 'updatePin'])
            ->middleware('throttle:5,1')->name('pin.update');
    });

    Route::middleware('role:admin')->group(function () {
        Route::get('/admin', fn () => view('admin.dashboard'))->name('admin.dashboard');
    });
});