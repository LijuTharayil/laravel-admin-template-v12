<?php

use App\Http\Controllers\Web\User\AuthController;
use App\Http\Controllers\Web\User\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('user.landing');
});

Route::get('/lang/{locale}', function ($locale) {
    if (array_key_exists($locale, config('project.languages'))) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['user.auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [\App\Http\Controllers\Web\User\ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/update', [\App\Http\Controllers\Web\User\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/change-password', [\App\Http\Controllers\Web\User\ProfileController::class, 'changePassword'])->name('profile.password');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
