<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReviewController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'show'])->name('login');   // login + register on one page
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/home', fn () => redirect()->route(auth()->user()->isAdmin() ? 'dashboard' : 'reviews.index'))->name('home');

    Route::middleware(AdminOnly::class)->group(function () {
        Route::get('/dashboard', [ReviewController::class, 'dashboard'])->name('dashboard');
        Route::patch('/reviews/{review}/status', [ReviewController::class, 'status'])->name('reviews.status');
    });

    Route::resource('reviews', ReviewController::class);
});
