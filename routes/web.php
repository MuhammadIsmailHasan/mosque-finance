<?php

use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PeriodController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\PublicController;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

Route::withoutMiddleware([
    EncryptCookies::class,
    AddQueuedCookiesToResponse::class,
    StartSession::class,
    ShareErrorsFromSession::class,
    ValidateCsrfToken::class,
])->controller(PublicController::class)->group(function () {
    Route::get('/', 'index')->name('home');
    Route::get('/laporan/pdf', 'pdf')->middleware('throttle:downloads')->name('public.pdf');
    Route::get('/laporan/excel', 'excel')->middleware('throttle:downloads')->name('public.excel');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');

    Route::middleware(['password.changed', 'lscache.purge'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::get('transaksi/{transaction}/bukti', [TransactionController::class, 'proof'])->name('transaksi.proof');
        Route::resource('transaksi', TransactionController::class)
            ->except('show')
            ->parameters(['transaksi' => 'transaction']);

        Route::resource('kategori', CategoryController::class)
            ->only(['index', 'store', 'update', 'destroy'])
            ->parameters(['kategori' => 'category']);

        Route::get('laporan', [ReportController::class, 'index'])->name('laporan.index');
        Route::get('laporan/pdf', [ReportController::class, 'pdf'])->name('laporan.pdf');
        Route::get('laporan/excel', [ReportController::class, 'excel'])->name('laporan.excel');

        Route::get('periode', [PeriodController::class, 'index'])->name('periode.index');
        Route::post('periode/{period}/kunci', [PeriodController::class, 'lock'])->where('period', '\d{4}-\d{2}')->name('periode.lock');
        Route::delete('periode/{period}/kunci', [PeriodController::class, 'unlock'])->where('period', '\d{4}-\d{2}')->name('periode.unlock');

        Route::get('log-aktivitas', AuditLogController::class)->name('audit.index');

        Route::get('pengaturan', [SettingController::class, 'edit'])->name('pengaturan.edit');
        Route::put('pengaturan', [SettingController::class, 'update'])->name('pengaturan.update');
    });
});
