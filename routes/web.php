<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Customer;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');

// ---------- Tamu ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');

    Route::get('/daftar', [RegisterController::class, 'show'])->name('register');
    Route::post('/daftar', [RegisterController::class, 'store'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Notifikasi Midtrans (server ke server, tanpa login, tanpa CSRF)
Route::post('/midtrans/notification', [MidtransController::class, 'notification'])->name('midtrans.notification');

// ---------- Admin ----------
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('tiket', Admin\TicketController::class)
        ->parameters(['tiket' => 'ticket'])->names('tickets')->except('show');

    Route::resource('paket', Admin\SchoolPackageController::class)
        ->parameters(['paket' => 'package'])->names('packages')->except('show');

    Route::get('/pengajuan', [Admin\SchoolApplicationController::class, 'index'])->name('applications.index');
    Route::get('/pengajuan/{application}', [Admin\SchoolApplicationController::class, 'show'])->name('applications.show');
    Route::post('/pengajuan/{application}/setujui', [Admin\SchoolApplicationController::class, 'approve'])->name('applications.approve');
    Route::post('/pengajuan/{application}/tolak', [Admin\SchoolApplicationController::class, 'reject'])->name('applications.reject');

    Route::get('/pesanan', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');

    Route::get('/pembayaran', [Admin\PaymentController::class, 'index'])->name('payments.index');
});

// ---------- Pelanggan ----------
Route::middleware(['auth', 'role:customer'])->prefix('pelanggan')->name('customer.')->group(function () {
    Route::get('/dashboard', [Customer\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/katalog', [Customer\CatalogController::class, 'index'])->name('catalog.index');
    Route::get('/tiket/{ticket}', [Customer\CatalogController::class, 'ticket'])->name('catalog.ticket');
    Route::get('/paket/{package}', [Customer\CatalogController::class, 'package'])->name('catalog.package');

    Route::get('/pesanan', [Customer\OrderController::class, 'index'])->name('orders.index');
    Route::post('/pesanan', [Customer\OrderController::class, 'store'])->name('orders.store');
    Route::get('/pesanan/{order}', [Customer\OrderController::class, 'show'])->name('orders.show');
    Route::post('/pesanan/{order}/bayar', [Customer\OrderController::class, 'pay'])->name('orders.pay');
    Route::post('/pesanan/{order}/sinkron', [Customer\OrderController::class, 'sync'])->name('orders.sync');

    Route::get('/etiket', [Customer\ETicketController::class, 'index'])->name('etickets.index');
    Route::get('/etiket/{eticket}', [Customer\ETicketController::class, 'show'])->name('etickets.show');

    Route::get('/pengajuan', [Customer\SchoolApplicationController::class, 'index'])->name('applications.index');
    Route::get('/pengajuan/buat', [Customer\SchoolApplicationController::class, 'create'])->name('applications.create');
    Route::post('/pengajuan', [Customer\SchoolApplicationController::class, 'store'])->name('applications.store');
    Route::get('/pengajuan/{application}', [Customer\SchoolApplicationController::class, 'show'])->name('applications.show');
});
