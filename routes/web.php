<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;

// Redirect root ke dashboard
Route::get('/', fn() => redirect()->route('dashboard'));

// Auth routes (dari Breeze)
require __DIR__.'/auth.php';

// User routes (harus login)
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : view('dashboard');
    })->name('dashboard');

    // Booking routes
    Route::prefix('bookings')->name('bookings.')->group(function () {
        Route::get('/',         [BookingController::class, 'index'])->name('index');
        Route::get('/create',   [BookingController::class, 'create'])->name('create');
        Route::post('/',        [BookingController::class, 'store'])->name('store');
        Route::get('/{booking}/edit',   [BookingController::class, 'edit'])->name('edit');
        Route::put('/{booking}',        [BookingController::class, 'update'])->name('update');
        Route::delete('/{booking}',     [BookingController::class, 'destroy'])->name('destroy');
    });

});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Bookings
    Route::get('/bookings',                        [AdminController::class, 'bookings'])->name('bookings');
    Route::get('/bookings/{booking}/edit',         [AdminController::class, 'editBooking'])->name('bookings.edit');
    Route::put('/bookings/{booking}',              [AdminController::class, 'updateBooking'])->name('bookings.update');
    Route::patch('/bookings/{booking}/approve',    [AdminController::class, 'approveBooking'])->name('bookings.approve');
    Route::patch('/bookings/{booking}/reject',     [AdminController::class, 'rejectBooking'])->name('bookings.reject');
    Route::delete('/bookings/{booking}',           [AdminController::class, 'destroyBooking'])->name('bookings.destroy');

    // Users
    Route::get('/users',               [AdminController::class, 'users'])->name('users');
    Route::get('/users/create',        [AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users',              [AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{user}/edit',   [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}',        [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}',     [AdminController::class, 'destroyUser'])->name('users.destroy');

});