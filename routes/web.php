<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ShootingPlanController;
use App\Http\Controllers\Studio\ShootingPlanController as StudioShootingPlanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/plans', ShootingPlanController::class)->name('plans.index');
    Route::resource('bookings', BookingController::class)->only(['index', 'create', 'store', 'show']);
    Route::post('bookings/{booking}/confirm', [BookingController::class, 'confirm'])->name('bookings.confirm');
    Route::post('bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
});

Route::middleware(['auth'])->prefix('studio')->name('studio.')->group(function () {
    Route::resource('plans', StudioShootingPlanController::class)
        ->only(['index', 'create', 'store', 'edit', 'update']);
    Route::patch('plans/{plan}/toggle-active', [StudioShootingPlanController::class, 'toggleActive'])
        ->name('plans.toggle-active');
});

require __DIR__ . '/auth.php';
