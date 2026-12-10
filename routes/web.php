<?php

use App\Http\Controllers\Admin\BillingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\StationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/home', [HomeController::class, 'index'])
    ->name('home.alt');

Route::get('/reservasi', [ReservationController::class, 'create'])
    ->name('reservasi');

Route::post('/reservasi', [ReservationController::class, 'store'])
    ->name('reservasi.store');

Route::get('/reservasi-saya', [ReservationController::class, 'history'])
    ->middleware('auth')
    ->name('reservasi.saya');

Route::middleware(['guest', 'admin.prefs'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('admin.prefs')->group(function () {
    Route::redirect('/admin/login', '/login')->name('admin.login');
    Route::post('/admin/logout', [AuthController::class, 'logout'])
        ->name('admin.logout');
});

/*
|--------------------------------------------------------------------------
| Area Admin
|--------------------------------------------------------------------------
| Semua halaman di bawah ini butuh login. Unit PS baru muncul di dashboard
| dan halaman publik setelah admin menambahkannya lewat "Kelola Stasiun &
| Unit PS", begitu juga jam operasional yang diatur di halaman yang sama.
*/

Route::middleware(['auth', 'admin.only', 'admin.idle', 'admin.prefs'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/admin/stations', [StationController::class, 'index'])
        ->name('admin.stations.index');

    Route::post('/admin/stations', [StationController::class, 'store'])
        ->name('admin.stations.store');

    /* Daftarkan sebelum /admin/stations/{unit} supaya "hours" tidak
       ikut tries-to-bind sebagai Unit. */
    Route::put('/admin/stations/hours', [StationController::class, 'updateHours'])
        ->name('admin.stations.hours.update');

    Route::put('/admin/stations/{unit}', [StationController::class, 'update'])
        ->name('admin.stations.update');

    Route::delete('/admin/stations/{unit}', [StationController::class, 'destroy'])
        ->name('admin.stations.destroy');

    Route::get('/admin/reports', [ReportController::class, 'index'])
        ->name('admin.reports.index');

    Route::get('/admin/billing', [BillingController::class, 'index'])
        ->name('admin.billing.index');

    Route::post('/admin/billing', [BillingController::class, 'store'])
        ->name('admin.billing.store');

    Route::put('/admin/billing/{ratePlan}', [BillingController::class, 'update'])
        ->name('admin.billing.update');

    Route::delete('/admin/billing/{ratePlan}', [BillingController::class, 'destroy'])
        ->name('admin.billing.destroy');

    Route::get('/admin/settings', [SettingsController::class, 'index'])
        ->name('admin.settings.index');

    Route::put('/admin/settings', [SettingsController::class, 'update'])
        ->name('admin.settings.update');

    Route::put('/admin/settings/password', [SettingsController::class, 'updatePassword'])
        ->name('admin.settings.password');
});
