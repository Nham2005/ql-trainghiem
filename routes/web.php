<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\XacThucController;
use App\Http\Middleware\EnsureUserRole;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\XacThucController;

Route::get('/dang-ky', [XacThucController::class, 'hienThiDangKy'])->name('dangky');
Route::post('/dang-ky', [XacThucController::class, 'xuLyDangKy'])->name('dangky.xuly');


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
});

Route::post('/dang-xuat', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth:web,staff')
    ->name('logout');

Route::view('/quen-mat-khau', 'auth.forgot-password')->name('password.request');

Route::middleware('auth:web')->get('/khach-hang', [DashboardController::class, 'customer'])
    ->name('customer.dashboard');

Route::prefix('noi-bo')->middleware('auth:staff')->group(function (): void {
    Route::get('/admin', [DashboardController::class, 'staff'])->middleware(EnsureUserRole::class . ':admin')->name('admin.dashboard');
    Route::get('/quan-ly', [DashboardController::class, 'staff'])->middleware(EnsureUserRole::class . ':manager')->name('manager.dashboard');
    Route::get('/nhan-vien', [DashboardController::class, 'staff'])->middleware(EnsureUserRole::class . ':employee')->name('employee.dashboard');
});
