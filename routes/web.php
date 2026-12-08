<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Front\BookingController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\ScheduleController;

/*
|--------------------------------------------------------------------------
| ROUTE PUBLIC (Tanpa Login — Cepat, Mudah & Aman)
|--------------------------------------------------------------------------
*/
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/pricelist', [LandingController::class, 'pricelist'])->name('pricelist');
Route::get('/package/{package:slug}', [LandingController::class, 'show'])->name('package.show');
Route::get('/gallery', [LandingController::class, 'gallery'])->name('gallery');

// Booking Flow (Guest-first, tanpa login)
Route::get('/booking', [LandingController::class, 'index'])->name('booking.start');
Route::get('/booking/{package:slug}', [BookingController::class, 'show'])->name('front.booking');
Route::post('/booking/store', [BookingController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('booking.store');
Route::get('/booking/payment/{booking:access_token}', [BookingController::class, 'payment'])->name('booking.payment');
Route::get('/booking/status/{booking:access_token}', [BookingController::class, 'status'])->name('booking.status');

// Cek Booking (Tanpa Login — via LocalStorage atau Kode Booking + No. HP/Email)
Route::get('/cek-booking', [BookingController::class, 'lookup'])->name('booking.lookup');
Route::post('/cek-booking', [BookingController::class, 'lookupSearch'])
    ->middleware('throttle:15,1')
    ->name('booking.lookup.search');
Route::post('/api/recent-bookings', [BookingController::class, 'recentBookings'])
    ->middleware('throttle:20,1')
    ->name('api.recent_bookings');

// API Cek Slot & Real-time Locking (Ajax & Reverb)
Route::get('/api/check-slots/{package}', [BookingController::class, 'checkSlots'])->name('api.check_slots');
Route::get('/api/check-calendar/{package}', [BookingController::class, 'checkCalendar'])->name('api.check_calendar');
Route::post('/api/lock-slot', [BookingController::class, 'lockSlot'])
    ->middleware('throttle:30,1')
    ->name('api.lock_slot');
Route::get('/api/get-active-locks/{package}', [BookingController::class, 'getActiveLocks'])->name('api.get_active_locks');
Route::post('/api/unlock-all', [BookingController::class, 'unlockAll'])->name('api.unlock_all');

/*
|--------------------------------------------------------------------------
| ROUTE ADMIN (Login Khusus Admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        // Dashboard Admin
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // CRUD: Packages & Galleries
        Route::resource('packages', PackageController::class);
        Route::resource('galleries', GalleryController::class);

        // CRUD Jadwal Operasional / Hari Libur
        Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');
        Route::post('/schedules', [ScheduleController::class, 'store'])->name('schedules.store');
        Route::delete('/schedules/{id}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');

        // Transaksi
        Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
        Route::post('/transactions/{booking}/approve', [TransactionController::class, 'approve'])->name('transactions.approve');
        Route::delete('/transactions/{booking}', [TransactionController::class, 'destroy'])->name('transactions.destroy');
        Route::post('/transactions/{transaction}/complete', [TransactionController::class, 'complete'])->name('transactions.complete');
        Route::post('/transactions/{transaction}/drive', [TransactionController::class, 'updateDrive'])->name('transactions.drive');

        // Reschedule
        Route::get('/reschedule-slots/{booking}', [TransactionController::class, 'getRescheduleSlots'])->name('admin.reschedule.slots');
        Route::post('/bookings/{booking}/reschedule', [TransactionController::class, 'reschedule'])->name('bookings.reschedule');
    });
});

require __DIR__.'/auth.php';
