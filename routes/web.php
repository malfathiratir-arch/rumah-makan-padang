<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\TableController as AdminTableController;
use App\Http\Controllers\AppDownloadController;
use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\PasswordResetOtpController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/menu', [PageController::class, 'menu'])->name('menu.index');
Route::get('/reservasi', [PageController::class, 'reservation'])->name('reservation.index');
Route::get('/aplikasi', [AppDownloadController::class, 'index'])->name('apps.index');
Route::get('/unduh/apk/{variant?}', [AppDownloadController::class, 'download'])
    ->whereIn('variant', ['pelanggan', 'admin'])
    ->name('apps.download');

// Endpoint Notifikasi Aplikasi Android & PWA (Realtime Polling)
Route::get('/api/admin-alerts/poll', [AdminNotificationController::class, 'pollWithToken'])->name('api.admin.alerts.poll');
Route::get('/api/customer-orders/poll', [AdminNotificationController::class, 'customerOrdersPoll'])->middleware('auth')->name('api.customer.orders.poll');

// Halaman Pesan wajib masuk & verifikasi Gmail terlebih dahulu
Route::get('/pesan', [PageController::class, 'order'])->middleware(['auth', 'verified.otp'])->name('order.index');

// Autentikasi Pelanggan (Masuk / Daftar + Verifikasi 2 Langkah Gmail + Lupa Kata Sandi + Google OAuth)
Route::get('/masuk', [CustomerAuthController::class, 'show'])->name('customer.login');
Route::post('/masuk', [CustomerAuthController::class, 'login'])->name('customer.login.submit');
Route::post('/daftar', [CustomerAuthController::class, 'register'])->name('customer.register');

// Verifikasi 2 langkah sebelum akun benar-benar dibuat & login (tidak membutuhkan auth)
Route::get('/verifikasi-email', [CustomerAuthController::class, 'showVerify'])->name('customer.verify.show');
Route::post('/verifikasi-email', [CustomerAuthController::class, 'verifyCode'])->name('customer.verify.submit');
Route::post('/verifikasi-email/kirim-ulang', [CustomerAuthController::class, 'resendCode'])->name('customer.verify.resend');
Route::post('/verifikasi-email/batal', [CustomerAuthController::class, 'cancelVerify'])->name('customer.verify.cancel');

Route::post('/logout', [GoogleAuthController::class, 'logout'])->middleware('auth')->name('customer.logout');

Route::get('/lupa-sandi', [PasswordResetOtpController::class, 'showForgotForm'])->name('password.forgot');
Route::post('/lupa-sandi', [PasswordResetOtpController::class, 'sendResetCode'])->name('password.send-otp');
Route::post('/lupa-sandi/kirim-ulang', [PasswordResetOtpController::class, 'resendResetCode'])->name('password.resend-otp');
Route::get('/reset-sandi', [PasswordResetOtpController::class, 'showResetForm'])->name('password.reset.form');
Route::post('/reset-sandi', [PasswordResetOtpController::class, 'resetPassword'])->name('password.reset.submit');

Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');
Route::get('/auth/app-exchange', [GoogleAuthController::class, 'appExchange'])->name('auth.google.app-exchange');

// Panel Admin
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');

    Route::middleware(['auth', 'admin'])->group(function (): void {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/api/notifications', [AdminNotificationController::class, 'feed'])->name('api.notifications');
        Route::post('/api/notifications/test-push', [AdminNotificationController::class, 'sendTestPush'])->name('api.notifications.test-push');

        // Kelola Menu
        Route::get('/menu', [AdminMenuController::class, 'index'])->name('menu.index');
        Route::get('/menu/create', [AdminMenuController::class, 'create'])->name('menu.create');
        Route::post('/menu', [AdminMenuController::class, 'store'])->name('menu.store');
        Route::post('/menu/bulk', [AdminMenuController::class, 'storeBulk'])->name('menu.bulk.store');
        Route::post('/menu/bulk-action', [AdminMenuController::class, 'bulkAction'])->name('menu.bulk.action');
        Route::get('/menu/{menuItem}/edit', [AdminMenuController::class, 'edit'])->name('menu.edit');
        Route::put('/menu/{menuItem}', [AdminMenuController::class, 'update'])->name('menu.update');
        Route::patch('/menu/{menuItem}/toggle', [AdminMenuController::class, 'toggleAvailability'])->name('menu.toggle');
        Route::delete('/menu/{menuItem}', [AdminMenuController::class, 'destroy'])->name('menu.destroy');

        // Kelola Pesanan
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

        // Kelola Reservasi & Meja
        Route::get('/reservations', [AdminReservationController::class, 'index'])->name('reservations.index');
        Route::patch('/reservations/{reservation}/status', [AdminReservationController::class, 'updateStatus'])->name('reservations.status');

        Route::post('/tables', [AdminTableController::class, 'store'])->name('tables.store');
        Route::put('/tables/{table}', [AdminTableController::class, 'update'])->name('tables.update');
        Route::patch('/tables/{table}/toggle', [AdminTableController::class, 'toggleActive'])->name('tables.toggle');
        Route::delete('/tables/{table}', [AdminTableController::class, 'destroy'])->name('tables.destroy');

        // Pengaturan
        Route::get('/settings', [AdminSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
    });
});
