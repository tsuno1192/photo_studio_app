<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\GalleryPhotoController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShootingPlanController;
use App\Http\Controllers\Studio\GalleryController as StudioGalleryController;
use App\Http\Controllers\Studio\GalleryPhotoController as StudioGalleryPhotoController;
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

Route::middleware(['auth'])->group(function () {
    Route::get('galleries', [GalleryController::class, 'index'])->name('galleries.index');
    Route::get('galleries/{gallery}', [GalleryController::class, 'show'])->name('galleries.show');
    Route::get('galleries/{gallery}/photos/{photo}/download', [GalleryPhotoController::class, 'download'])
        ->name('galleries.photos.download');

    Route::prefix('studio')->name('studio.')->group(function () {
        Route::post('bookings/{booking}/gallery', [StudioGalleryController::class, 'store'])
            ->name('bookings.gallery.store');
        Route::get('galleries/{gallery}', [StudioGalleryController::class, 'show'])
            ->name('galleries.show');
        Route::post('galleries/{gallery}/photos', [StudioGalleryPhotoController::class, 'store'])
            ->name('galleries.photos.store');
        Route::patch('galleries/{gallery}/publish', [StudioGalleryController::class, 'publish'])
            ->name('galleries.publish');
        Route::patch('galleries/{gallery}/extend', [StudioGalleryController::class, 'extend'])
            ->name('galleries.extend');
    });
});

Route::middleware(['auth'])->group(function () {
    Route::get('products', [ProductController::class, 'index'])->name('products.index');

    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
});

Route::prefix('studio')->name('studio.')->group(function () {
    Route::get('orders', [OrderController::class, 'studioIndex'])->name('orders.index');
    Route::patch('orders/{order}/mark-paid', [OrderController::class, 'markPaid'])->name('orders.mark-paid');
    Route::patch('orders/{order}/fulfill', [OrderController::class, 'fulfill'])->name('orders.fulfill');
});
require __DIR__.'/auth.php';
