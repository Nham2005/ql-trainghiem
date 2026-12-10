<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\QuenMatKhauController;
use App\Http\Controllers\XacThucController;
use App\Http\Middleware\EnsureUserRole;
use Illuminate\Support\Facades\Route;

// 1. TRANG CHỦ CÔNG KHAI: Ai vào xem cũng được
Route::get('/', [HomeController::class, 'index'])->name('home');

// 2. ĐĂNG NHẬP / ĐĂNG KÝ (Chỉ dành cho khách chưa đăng nhập)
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

// 3. KHU VỰC KHÁCH HÀNG (Bắt buộc đăng nhập guard web)
Route::middleware('auth:web')->group(function (): void {
    Route::get('/khach-hang', [DashboardController::class, 'customer'])->name('customer.dashboard');

    // Đường dẫn đặt lịch
    Route::get('/dat-lich/{id}', function ($id) {
        return redirect()->route('customer.dashboard')->with('status', 'Bạn đã chọn đặt lịch trải nghiệm mã #' . $id);
    })->name('datlich.create');

    // Route gửi tin nhắn đặt tại đây (đúng nhóm đã đăng nhập)
    Route::post('/gui-tin-nhan', function (\Illuminate\Http\Request $request) {
        $request->validate([
            'NoiDung' => 'required|string|max:500',
        ]);

        \App\Models\TinNhan::create([
            'MaKH'     => \Illuminate\Support\Facades\Auth::guard('web')->id(),
            'MaNV'     => \App\Models\NhanVien::first()?->MaNV,
            'NguoiGui' => 'Khách hàng',
            'NoiDung'  => $request->NoiDung,
            'ThoiGian' => now(),
        ]);

        return back()->with('mo_chat', true);
    })->name('tinnhan.gui');
});

// 4. KHU VỰC NỘI BỘ 3 VAI TRÒ (Admin, Quản lý, Nhân viên)
Route::prefix('noi-bo')->middleware('auth:staff')->group(function (): void {
    Route::get('/admin', [DashboardController::class, 'staff'])->middleware(EnsureUserRole::class . ':admin')->name('admin.dashboard');
    Route::get('/quan-ly', [DashboardController::class, 'staff'])->middleware(EnsureUserRole::class . ':manager')->name('manager.dashboard');
    Route::get('/nhan-vien', [DashboardController::class, 'staff'])->middleware(EnsureUserRole::class . ':employee')->name('employee.dashboard');
});