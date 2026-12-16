<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BuyController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/jelajahi', [PageController::class, 'explore'])->name('explore');
Route::get('/event/{event}', [PageController::class, 'event'])->name('event');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'form'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login']);
    Route::post('/daftar', [AuthController::class, 'register'])->name('register');
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

    Route::post('/event/{event}/beli', [BuyController::class, 'join'])->name('buy');
    Route::get('/antre/{entry}', [BuyController::class, 'queue'])->name('queue');
    Route::get('/antre/{entry}/status', [BuyController::class, 'status'])->name('queue.status');

    Route::get('/checkout/{order:code}', [CheckoutController::class, 'form'])->name('checkout');
    Route::post('/checkout/{order:code}', [CheckoutController::class, 'buyer'])->name('checkout.save');
    Route::get('/bayar/{order:code}', [CheckoutController::class, 'pay'])->name('pay');
    Route::post('/bayar/{order:code}', [CheckoutController::class, 'confirm'])->name('pay.confirm');

    Route::get('/tiket', [TicketController::class, 'index'])->name('tickets');
    Route::get('/etiket/{order:code}', [TicketController::class, 'show'])->name('ticket');

    Route::get('/admin/{section?}', AdminController::class)->name('admin');
});
