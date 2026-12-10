<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KhachHangController;
use App\Http\Controllers\QuanLy\DanhMucTinTucController;
use App\Http\Controllers\QuanLy\DanhMucTraiNghiemController;
use App\Http\Controllers\QuanLy\HuongDanVienController;
use App\Http\Controllers\QuanLy\KhuyenMaiController;
use App\Http\Controllers\QuanLy\NhanVienController;
use App\Http\Controllers\QuanLy\TinTucController;
use App\Http\Controllers\QuanLy\TongQuanController;
use App\Http\Controllers\QuenMatKhauController;
use App\Http\Controllers\TaiKhoanController;
use App\Http\Controllers\XacThucController;
use App\Http\Controllers\TraiNghiemController;
use App\Http\Controllers\DatLichController;
use App\Http\Middleware\EnsureUserRole;
use Illuminate\Support\Facades\Route;

// 1. TRANG CHỦ CÔNG KHAI: Ai vào xem cũng được
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/trai-nghiem/{id}', [TraiNghiemController::class, 'chiTiet'])->name('trainghiem.chitiet');
Route::get('/tin-tuc', [TraiNghiemController::class, 'danhSachTinTuc'])->name('tintuc.index');
Route::get('/tin-tuc/{id}', [TraiNghiemController::class, 'chiTietTinTuc'])->name('tintuc.chitiet');

// 2. ĐĂNG NHẬP / ĐĂNG KÝ / QUÊN MẬT KHẨU (Chỉ dành cho khách chưa đăng nhập)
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
}); // <--- Đóng nhóm guest:web,staff tại đây

// 2B. CÁC CHỨC NĂNG DÙNG CHUNG CHO CẢ 4 VAI TRÒ ĐÃ ĐĂNG NHẬP (web + staff)
Route::middleware('auth:web,staff')->group(function (): void {
    Route::post('/dang-xuat', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Hồ sơ & Đổi mật khẩu dùng chung cho cả 4 vai trò
    Route::prefix('tai-khoan')->group(function (): void {
        Route::get('/ho-so', [TaiKhoanController::class, 'hienThiHoSo'])->name('taikhoan.hoso');
        Route::post('/ho-so', [TaiKhoanController::class, 'capNhatHoSo'])->name('taikhoan.hoso.update');
        Route::post('/doi-mat-khau', [TaiKhoanController::class, 'doiMatKhau'])->name('taikhoan.doimatkhau');
    });
});

// 3. KHU VỰC KHÁCH HÀNG (Bắt buộc đăng nhập guard web)
Route::middleware('auth:web')->group(function (): void {
    Route::get('/khach-hang', [KhachHangController::class, 'donDatLich'])->name('customer.dashboard');

    // Các chức năng quản lý của Khách hàng
    Route::prefix('khach-hang')->group(function (): void {
        Route::get('/ho-so', [TaiKhoanController::class, 'hienThiHoSo'])->name('khachhang.hoso');
        Route::get('/lich-da-dat', [KhachHangController::class, 'donDatLich'])->name('khachhang.dondat');
        Route::post('/doi-lich/{maDon}', [KhachHangController::class, 'doiLich'])->name('khachhang.doilich');
        Route::post('/huy-lich/{maDon}', [KhachHangController::class, 'huyLich'])->name('khachhang.huylich');
        Route::get('/tin-nhan', [KhachHangController::class, 'hoTro'])->name('khachhang.tinnhan');
        Route::post('/tin-nhan', [KhachHangController::class, 'guiTinNhan'])->name('khachhang.tinnhan.gui');
        Route::post('/danh-gia/{maDon}', [DatLichController::class, 'luuDanhGia'])->name('khachhang.danhgia');
    });

    // Đặt lịch trải nghiệm & Áp dụng khuyến mãi
    Route::get('/dat-lich/{maTN}', [DatLichController::class, 'hienThiForm'])->name('datlich.create');
    Route::post('/dat-lich/{maTN}', [DatLichController::class, 'luuDonDat'])->name('datlich.store');

    // Thanh toán trực tuyến (VNPay & VietQR)
    Route::get('/thanh-toan/{maDon}', [DatLichController::class, 'trangThanhToan'])->name('thanhtoan.show');
    Route::post('/thanh-toan/{maDon}/vnpay', [DatLichController::class, 'thanhToanVNPay'])->name('thanhtoan.vnpay');
    Route::get('/thanh-toan-vnpay-return', [DatLichController::class, 'ketQuaVNPay'])->name('thanhtoan.vnpay.return');
    Route::post('/thanh-toan/{maDon}/qr', [DatLichController::class, 'xacNhanQR'])->name('thanhtoan.qr');

    // Route gửi tin nhắn nhanh từ bong bóng chat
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