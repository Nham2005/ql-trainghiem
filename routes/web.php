<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\QuenMatKhauController;
use App\Http\Controllers\XacThucController;
use App\Http\Middleware\EnsureUserRole;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthenticatedSessionController::class, 'home'])->name('home');

Route::middleware('guest:web,staff')->group(function (): void {
    Route::get('/dang-nhap', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/dang-nhap', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');

    Route::get('/dang-ky', [XacThucController::class, 'hienThiDangKy'])->name('dangky');
    Route::post('/dang-ky', [XacThucController::class, 'xuLyDangKy'])
        ->middleware('throttle:5,1')
        ->name('dangky.xuly');

    // Quên mật khẩu bằng mã OTP gửi qua email
    Route::controller(QuenMatKhauController::class)->prefix('quen-mat-khau')->group(function (): void {
        Route::get('/', 'formEmail')->name('password.request');
        Route::post('/', 'guiMa')->middleware('throttle:3,1,quenmk-gui-ma')->name('quenmk.gui-ma');
        Route::get('/nhap-ma', 'formNhapMa')->name('quenmk.nhap-ma');
        Route::post('/nhap-ma', 'xacThucMa')->middleware('throttle:10,1,quenmk-xac-thuc')->name('quenmk.xac-thuc');
        Route::get('/dat-lai', 'formDatLai')->name('quenmk.dat-lai');
        Route::post('/dat-lai', 'datLai')->middleware('throttle:10,1,quenmk-luu')->name('quenmk.luu');
    });
});

Route::post('/dang-xuat', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth:web,staff')
    ->name('logout');

Route::middleware('auth:web')->get('/khach-hang', [DashboardController::class, 'customer'])
    ->name('customer.dashboard');

Route::prefix('noi-bo')->middleware('auth:staff')->group(function (): void {
    Route::get('/admin', [DashboardController::class, 'staff'])->middleware(EnsureUserRole::class . ':admin')->name('admin.dashboard');
    Route::get('/quan-ly', [DashboardController::class, 'staff'])->middleware(EnsureUserRole::class . ':manager')->name('manager.dashboard');
    Route::get('/nhan-vien', [DashboardController::class, 'staff'])->middleware(EnsureUserRole::class . ':employee')->name('employee.dashboard');
});