<?php

use App\Http\Controllers\{AuthController, BerandaController, GoogleAuthController, CustomerAreaController, CustomerController,
    KasirController, MenuController, MidtransController, PenjualanController, PoinController, RewardController,
    TransaksiController, UserController};
use Illuminate\Support\Facades\{Auth, Route};

Route::get('/', function () {
    if (! Auth::check()) {
        return redirect()->route('login');
    }
    return redirect()->route(Auth::user()->halamanAwal());
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('google.callback');
    Route::post('/daftar', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.proses');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Webhook Midtrans (tanpa login & tanpa CSRF)
Route::post('/midtrans/notification', [MidtransController::class, 'notification']);

// Admin + Kasir
Route::middleware(['auth', 'role:admin,kasir'])->group(function () {
    Route::get('/beranda', [BerandaController::class, 'index'])->name('beranda');
    Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
    Route::post('/kasir', [KasirController::class, 'store'])->name('kasir.store');

    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::put('/transaksi/{transaksi}/status', [TransaksiController::class, 'status'])->name('transaksi.status');
    Route::get('/transaksi/{transaksi}/struk', [TransaksiController::class, 'struk'])->name('transaksi.struk');
    Route::get('/transaksi/{transaksi}/bayar-status', [TransaksiController::class, 'bayarStatus'])->name('transaksi.bayar-status');

    Route::get('/loyalty', [RewardController::class, 'index'])->name('rewards.index');
    Route::post('/loyalty/tukar', [RewardController::class, 'tukar'])->name('rewards.tukar');

    Route::get('/poin', [PoinController::class, 'index'])->name('poin.index');
    Route::post('/poin', [PoinController::class, 'store'])->name('poin.store');
});

// Admin saja
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
    Route::get('/penjualan/ekspor', [PenjualanController::class, 'export'])->name('penjualan.export');
    Route::delete('/transaksi/{transaksi}', [TransaksiController::class, 'destroy'])->name('transaksi.destroy');

    Route::resource('menus', MenuController::class)->except(['create', 'show', 'edit']);
    Route::resource('customers', CustomerController::class)->except(['create', 'show', 'edit']);
    Route::resource('users', UserController::class)->except(['create', 'show', 'edit']);

    Route::put('/poin/{penyesuaian}', [PoinController::class, 'update'])->name('poin.update');
    Route::delete('/poin/{penyesuaian}', [PoinController::class, 'destroy'])->name('poin.destroy');

    Route::post('/loyalty/reward', [RewardController::class, 'store'])->name('rewards.store');
    Route::put('/loyalty/reward/{reward}', [RewardController::class, 'update'])->name('rewards.update');
    Route::delete('/loyalty/reward/{reward}', [RewardController::class, 'destroy'])->name('rewards.destroy');
});

// Customer
Route::middleware(['auth', 'role:customer'])->prefix('customer')->group(function () {
    Route::get('/poin-saya', [CustomerAreaController::class, 'poin'])->name('customer.poin');
    Route::get('/katalog-menu', [CustomerAreaController::class, 'katalog'])->name('customer.katalog');
});
