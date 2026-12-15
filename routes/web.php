<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KhachHangController;
use App\Http\Controllers\TinTucController;
use App\Http\Controllers\QuanLy\BaoCaoController;
use App\Http\Controllers\QuanLy\DanhMucTinTucController;
use App\Http\Controllers\QuanLy\DanhMucTraiNghiemController;
use App\Http\Controllers\QuanLy\HoatDongController;
use App\Http\Controllers\QuanLy\HuongDanVienController;
use App\Http\Controllers\QuanLy\KhuyenMaiController;
use App\Http\Controllers\QuanLy\LichToChucController;
use App\Http\Controllers\QuanLy\NhanVienController;
use App\Http\Controllers\QuanLy\TinTucController as QuanLyTinTucController;
use App\Http\Controllers\QuenMatKhauController;
use App\Http\Controllers\TaiKhoanController;
use App\Http\Controllers\XacThucController;
use App\Http\Controllers\TraiNghiemController;
use App\Http\Controllers\DatLichController;
use App\Http\Middleware\EnsureUserRole;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NhanVien\DanhGiaController;
use App\Http\Controllers\NhanVien\CheckInController;
use App\Http\Controllers\NhanVien\HoanTienController;
use App\Http\Controllers\NhanVien\HoTroController;
use App\Http\Controllers\QuanLy\KhachHangQuanTriController;
use App\Http\Controllers\NhanVien\DashboardController as NhanVienDashboardController;

// 1. TRANG CHỦ CÔNG KHAI: Ai vào xem cũng được
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/trai-nghiem/{id}', [TraiNghiemController::class, 'chiTiet'])->name('trainghiem.chitiet');
Route::get('/tin-tuc', [TinTucController::class, 'index'])->name('tintuc.index');
Route::get('/tin-tuc/{id}', [TinTucController::class, 'chiTiet'])->name('tintuc.chitiet');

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
Route::get('/xac-nhan-email/{token}', [XacThucController::class, 'xacNhanEmail'])
    ->name('dangky.xacnhan');

// 3. KHU VỰC KHÁCH HÀNG (Bắt buộc đăng nhập guard web)
Route::middleware('auth:web')->group(function (): void {
    Route::get('/khach-hang', [KhachHangController::class, 'donDatLich'])->name('customer.dashboard');
    // Các chức năng quản lý của Khách hàng
    Route::prefix('khach-hang')->group(function (): void {
       Route::get('/ho-so', [KhachHangController::class, 'hoSo'])->name('khachhang.hoso');
        Route::put('/ho-so', [KhachHangController::class, 'capNhatHoSo'])->name('khachhang.hoso.capnhat');
        Route::put('/doi-mat-khau', [KhachHangController::class, 'doiMatKhau'])->name('khachhang.matkhau.capnhat');
        Route::get('/lich-da-dat', [KhachHangController::class, 'donDatLich'])->name('khachhang.dondat');
        Route::post('/doi-lich/{maDon}', [KhachHangController::class, 'doiLich'])->name('khachhang.doilich');
        Route::post('/huy-lich/{maDon}', [KhachHangController::class, 'huyLich'])->name('khachhang.huylich');
        Route::get('/tin-nhan', [KhachHangController::class, 'hoTro'])->name('khachhang.tinnhan');
        Route::post('/tin-nhan', [KhachHangController::class, 'guiTinNhan'])->name('khachhang.tinnhan.gui');
        Route::get('/danh-gia', [KhachHangController::class, 'danhSachDanhGia'])->name('khachhang.danhgia.index');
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
    // Vé điện tử & mã QR sau khi thanh toán thành công
    Route::get('/dat-lich/{maDon}/ve', [DatLichController::class, 'xemVeThanhCong'])->name('datlich.ve');
    Route::post('/dat-lich/{maDon}/gui-lai-ve', [DatLichController::class, 'guiLaiVeEmail'])->name('datlich.guilaive');
    // Route gửi tin nhắn nhanh từ bong bóng chat
   // Route gửi tin nhắn nhanh từ bong bóng chat (hỗ trợ cả AJAX & form thường)
    Route::post('/gui-tin-nhan', function (\Illuminate\Http\Request $request) {
        $validated = $request->validate([
            'NoiDung' => 'required|string|max:500',
        ]);

        $maKH = \Illuminate\Support\Facades\Auth::guard('web')->id();

        $tinNhan = \App\Models\TinNhan::create([
            'MaKH'     => $maKH,
            'MaNV'     => null,
            'NguoiGui' => 'Khách hàng',
            'NoiDung'  => $validated['NoiDung'],
            'ThoiGian' => now(),
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'tin_nhan' => [
                    'id'        => $tinNhan->MaTinNhan,
                    'nguoi_gui' => $tinNhan->NguoiGui,
                    'noi_dung'  => $tinNhan->NoiDung,
                    'thoi_gian' => $tinNhan->ThoiGian ? $tinNhan->ThoiGian->format('H:i d/m') : now()->format('H:i d/m'),
                ],
            ]);
        }

        return back()->with('mo_chat', true);
    })->name('tinnhan.gui');

    // Route lấy tin nhắn mới (phục vụ cập nhật real-time không cần reload)
    Route::get('/tin-nhan-moi', function (\Illuminate\Http\Request $request) {
        $maKH = \Illuminate\Support\Facades\Auth::guard('web')->id();
        $afterId = (int) $request->query('after_id', 0);

        $dsMoi = \App\Models\TinNhan::where('MaKH', $maKH)
            ->when($afterId > 0, fn ($q) => $q->where('MaTinNhan', '>', $afterId))
            ->orderBy('MaTinNhan', 'asc')
            ->get()
            ->map(fn ($tn) => [
                'id'        => $tn->MaTinNhan,
                'nguoi_gui' => $tn->NguoiGui,
                'noi_dung'  => $tn->NoiDung,
                'thoi_gian' => $tn->ThoiGian ? $tn->ThoiGian->format('H:i d/m') : '',
            ]);

        return response()->json([
            'tin_nhan' => $dsMoi,
        ]);
    })->name('tinnhan.moi');
});

// 4. KHU VỰC NỘI BỘ 3 VAI TRÒ (Admin, Quản lý, Nhân viên)
Route::prefix('noi-bo')->middleware('auth:staff')->group(function (): void {
    Route::get('/admin', [DashboardController::class, 'staff'])
        ->middleware(EnsureUserRole::class . ':admin')
        ->name('admin.dashboard');
    Route::prefix('admin/tai-khoan')->name('admin.tai-khoan.')->middleware(EnsureUserRole::class . ':admin')->controller(\App\Http\Controllers\QuanLy\TaiKhoanNoiBoController::class)->group(function (): void {
        Route::get('/', 'index')->name('index');
        Route::get('/tao-moi', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{taiKhoan}', 'show')->whereNumber('taiKhoan')->name('show');
        Route::get('/{taiKhoan}/sua', 'edit')->whereNumber('taiKhoan')->name('edit');
        Route::put('/{taiKhoan}', 'update')->whereNumber('taiKhoan')->name('update');
        Route::patch('/{taiKhoan}/trang-thai', 'doiTrangThai')->whereNumber('taiKhoan')->name('trang-thai');
    });
    Route::get('/admin/vai-tro', [\App\Http\Controllers\QuanLy\TaiKhoanNoiBoController::class, 'vaiTro'])
        ->middleware(EnsureUserRole::class . ':admin')
        ->name('admin.vai-tro.index');
    Route::get('/admin/ho-so', [\App\Http\Controllers\QuanLy\TaiKhoanNoiBoController::class, 'hoSoCaNhan'])
        ->middleware(EnsureUserRole::class . ':admin')
        ->name('admin.ho-so');
    Route::put('/admin/ho-so', [\App\Http\Controllers\QuanLy\TaiKhoanNoiBoController::class, 'capNhatHoSoCaNhan'])
        ->middleware(EnsureUserRole::class . ':admin')
        ->name('admin.ho-so.update');
    Route::prefix('admin/khach-hang')->name('admin.khach-hang.')->middleware(EnsureUserRole::class . ':admin')->controller(KhachHangQuanTriController::class)->group(function (): void {
        Route::get('/', 'index')->name('index');
        Route::get('/{khachHang}', 'show')->whereNumber('khachHang')->name('show');
        Route::get('/{khachHang}/sua', 'edit')->whereNumber('khachHang')->name('edit');
        Route::put('/{khachHang}', 'update')->whereNumber('khachHang')->name('update');
        Route::patch('/{khachHang}/trang-thai', 'doiTrangThai')->whereNumber('khachHang')->name('trang-thai');
    });
    // Báo cáo thống kê (gộp Tổng quan + Báo cáo chi tiết)
    Route::get('/quan-ly', [BaoCaoController::class, 'index'])
        ->middleware(EnsureUserRole::class . ':manager')
        ->name('manager.dashboard');
    Route::get('/nhan-vien', [NhanVienDashboardController::class, 'index'])
        ->middleware(EnsureUserRole::class . ':employee')
        ->name('employee.dashboard');
});

// 5. KHU VỰC QUẢN LÝ (chỉ tài khoản có vai trò Quản lý)
//    Mỗi chức năng một Route::resource (giống LAB 05). Tên route: quanly.<chuc-nang>.<hanh-dong>
Route::prefix('noi-bo/quan-ly')
    ->name('quanly.')
    ->middleware(['auth:staff', EnsureUserRole::class . ':manager'])
    ->group(function (): void {
        // Nhân viên (mockup B02): Quản lý chỉ được XEM
        Route::resource('nhan-vien', NhanVienController::class)
            ->only(['index', 'show'])
            ->parameters(['nhan-vien' => 'nhanVien']);

        // Lịch tổ chức
        Route::resource('lich-to-chuc', LichToChucController::class)
            ->parameters(['lich-to-chuc' => 'lich']);
        Route::get('lich-to-chuc/{lich}/doi-lich', [LichToChucController::class, 'formDoiLich'])
            ->name('lich-to-chuc.doi-lich');
        Route::post('lich-to-chuc/{lich}/doi-lich', [LichToChucController::class, 'xuLyDoiLich'])
            ->name('lich-to-chuc.xu-ly-doi-lich');

        // Địa điểm
        Route::resource('dia-diem', \App\Http\Controllers\QuanLy\DiaDiemController::class)
            ->parameters(['dia-diem' => 'diaDiem']);

        // Hướng dẫn viên: không xóa, chỉ chuyển "Ngừng hoạt động"
        Route::resource('huong-dan-vien', HuongDanVienController::class)
            ->except(['destroy'])
            ->parameters(['huong-dan-vien' => 'huongDanVien']);
        Route::patch('huong-dan-vien/{huongDanVien}/trang-thai', [HuongDanVienController::class, 'doiTrangThai'])
            ->name('huong-dan-vien.trang-thai');

        // Danh mục trải nghiệm
        Route::resource('danh-muc-trai-nghiem', DanhMucTraiNghiemController::class)
            ->except(['create'])
            ->parameters(['danh-muc-trai-nghiem' => 'danhMuc']);
        Route::patch('danh-muc-trai-nghiem/{danhMuc}/chuyen', [DanhMucTraiNghiemController::class, 'chuyen'])
            ->name('danh-muc-trai-nghiem.chuyen');

        // Hoạt động trải nghiệm: thêm, sửa, tạm ngưng / mở bán lại, xóa
        Route::resource('hoat-dong', HoatDongController::class)
            ->parameters(['hoat-dong' => 'hoatDong']);
        Route::patch('hoat-dong/{hoatDong}/trang-thai', [HoatDongController::class, 'doiTrangThai'])
            ->name('hoat-dong.trang-thai');

        // Khuyến mãi
        Route::resource('khuyen-mai', KhuyenMaiController::class)
            ->parameters(['khuyen-mai' => 'khuyenMai']);
        Route::patch('khuyen-mai/{khuyenMai}/ket-thuc', [KhuyenMaiController::class, 'ketThuc'])
            ->name('khuyen-mai.ket-thuc');

        // Danh mục tin tức
        Route::resource('danh-muc-tin-tuc', DanhMucTinTucController::class)
            ->except(['create'])
            ->parameters(['danh-muc-tin-tuc' => 'danhMuc']);
        Route::patch('danh-muc-tin-tuc/{danhMuc}/chuyen', [DanhMucTinTucController::class, 'chuyen'])
            ->name('danh-muc-tin-tuc.chuyen');

        // Bài viết tin tức
        Route::resource('tin-tuc', QuanLyTinTucController::class)
            ->parameters(['tin-tuc' => 'tinTuc']);

        // Báo cáo thống kê: xuất CSV
        Route::get('bao-cao/xuat-csv', [BaoCaoController::class, 'xuatCsv'])
            ->name('bao-cao.xuat-csv');

        // Tài liệu hướng dẫn quản trị
        Route::view('huong-dan', 'quanly.huong-dan')->name('huong-dan');
    });
    // 6. KHU VỰC NHÂN VIÊN (chỉ tài khoản có vai trò Nhân viên)
Route::prefix('noi-bo/nhan-vien')
    ->name('nhanvien.')
    ->middleware(['auth:staff', EnsureUserRole::class . ':employee'])
    ->group(function (): void {
        // 1. Quản lý đánh giá
        Route::get('danh-gia', [DanhGiaController::class, 'index'])->name('danhgia.index');
        Route::patch('danh-gia/{id}/trang-thai', [DanhGiaController::class, 'doiTrangThai'])->name('danhgia.trang-thai');
        Route::post('danh-gia/{id}/phan-hoi', [DanhGiaController::class, 'phanHoi'])->name('danhgia.phan-hoi');

        // 2. Check-in khách hàng
        Route::get('check-in', [CheckInController::class, 'index'])->name('checkin.index');
        Route::post('check-in/{id}', [CheckInController::class, 'xacNhan'])->name('checkin.xac-nhan');
        Route::patch('check-in/{id}/hoan-tac', [CheckInController::class, 'hoanTac'])->name('checkin.hoan-tac');

        // 3. Đối soát hoàn tiền
        Route::get('hoan-tien', [HoanTienController::class, 'index'])->name('hoan-tien.index');
        Route::get('hoan-tien/{id}', [HoanTienController::class, 'show'])->name('hoan-tien.show');
        Route::post('hoan-tien/{id}', [HoanTienController::class, 'xacNhan'])->name('hoan-tien.xac-nhan');

        // 4. Hỗ trợ khách hàng
        Route::get('ho-tro', [HoTroController::class, 'index'])->name('ho-tro.index');
        Route::get('ho-tro/{maKH}', [HoTroController::class, 'show'])->name('ho-tro.show');
        Route::post('ho-tro/{maKH}', [HoTroController::class, 'guiTinNhan'])->name('ho-tro.gui');
        Route::get('ho-tro/{maKH}/tin-nhan', [HoTroController::class, 'layTinNhanMoi'])->name('ho-tro.tin-nhan');
    });
