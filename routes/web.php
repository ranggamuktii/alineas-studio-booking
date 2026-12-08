<?php

use App\Http\Controllers\Front\WhatsappBookingController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/booking', [LandingController::class, 'index'])->name('booking.start');
Route::get('/pricelist', [LandingController::class, 'pricelist'])->name('pricelist');
Route::get('/gallery', [LandingController::class, 'gallery'])->name('gallery');
Route::get('/package/{slug}', fn (string $slug) => redirect()->route('front.booking', $slug))->name('package.show');
Route::post('/booking/store', [WhatsappBookingController::class, 'send'])->middleware('throttle:10,1')->name('booking.store');
Route::get('/booking/{slug}', [WhatsappBookingController::class, 'show'])->name('front.booking');
