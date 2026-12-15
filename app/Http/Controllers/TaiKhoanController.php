<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\DonDatLich;
use App\Models\DanhGia;

class TaiKhoanController extends Controller
{
    // Hàm lấy tài khoản đang đăng nhập (tự phân biệt guard 'web' và 'staff')
    private function getNguoiDungHienTai()
    {
        if (Auth::guard('web')->check()) {
            return Auth::guard('web')->user(); // Khách hàng
        }
        return Auth::guard('staff')->user(); // Admin, Quản lý, Nhân viên
    }

    // 1. Hiển thị trang Hồ sơ & Đổi mật khẩu
    public function hienThiHoSo()
    {
        $nguoiDung = $this->getNguoiDungHienTai();

        // Nếu là Khách hàng -> trả về giao diện Khách hàng (K09)
        if (Auth::guard('web')->check()) {
            $kh = $nguoiDung;
            $tongDon = DonDatLich::where('MaKH', $kh->MaKH)->count();
            $daThamGia = DonDatLich::where('MaKH', $kh->MaKH)->where('TrangThai', 'Đã tham gia')->count();
            $tongDanhGia = DanhGia::where('MaKH', $kh->MaKH)->count();

            return view('client.account.profile', compact('nguoiDung', 'kh', 'tongDon', 'daThamGia', 'tongDanhGia'));
        }

        // Nếu là Admin / Quản lý / Nhân viên -> trả về giao diện Nội bộ (portal)
        $staff = $nguoiDung;
        $tenVaiTro = mb_strtolower(trim((string) $staff->vaiTro?->TenVT));
        $roleKey = match ($tenVaiTro) {
            'admin', 'quản trị viên' => 'admin',
            'quản lý' => 'manager',
            default => 'employee',
        };

        return view('dashboards.profile', [
            'nguoiDung' => $staff,
            'name'      => $staff->HoTen,
            'role'      => $staff->vaiTro?->TenVT ?? 'Nhân viên',
            'roleKey'   => $roleKey,
            'menuItems' => $roleKey === 'admin' ? [
                ['label' => 'Tài khoản & phân quyền', 'icon' => '♙', 'url' => route('admin.tai-khoan.index'), 'active' => 'admin.tai-khoan.*'],
                ['label' => 'Khách hàng', 'icon' => '♙', 'url' => route('admin.khach-hang.index'), 'active' => 'admin.khach-hang.*'],
                ['label' => 'Vai trò & phân quyền', 'icon' => '♙', 'url' => route('admin.vai-tro.index'), 'active' => 'admin.vai-tro.*'],
                ['label' => 'Thông tin cá nhân', 'icon' => '♙', 'url' => route('taikhoan.hoso'), 'active' => 'taikhoan.hoso'],
            ] : [],
        ]);
    }

    // 2. Xử lý cập nhật Họ tên & Số điện thoại (Dùng chung cả 4 vai trò)
    public function capNhatHoSo(Request $request)
    {
        $nguoiDung = $this->getNguoiDungHienTai();

        $request->validate([
            'HoTen' => 'required|string|max:50',
            'SDT'   => ['required', 'regex:/^0[0-9]{9}$/'],
        ], [
            'HoTen.required' => 'Vui lòng nhập họ và tên.',
            'SDT.required'   => 'Vui lòng nhập số điện thoại.',
            'SDT.regex'      => 'Số điện thoại phải gồm 10 chữ số, bắt đầu bằng số 0.',
        ]);

        $nguoiDung->HoTen = $request->HoTen;
        $nguoiDung->SDT   = $request->SDT;
        $nguoiDung->save();

        return back()->with('thanh_cong', 'Cập nhật thông tin hồ sơ thành công!');
    }

    // 3. Xử lý Đổi mật khẩu có kiểm tra Hash::check (Dùng chung cả 4 vai trò)
    public function doiMatKhau(Request $request)
    {
        $nguoiDung = $this->getNguoiDungHienTai();

        $request->validate([
            'MatKhauCu'      => 'required',
            'MatKhauMoi'     => ['required', 'min:8', 'max:50', 'regex:/[A-Za-z]/', 'regex:/[0-9]/'],
            'NhapLaiMatKhau' => 'required|same:MatKhauMoi',
        ], [
            'MatKhauCu.required'  => 'Vui lòng nhập mật khẩu hiện tại.',
            'MatKhauMoi.required' => 'Vui lòng nhập mật khẩu mới.',
            'MatKhauMoi.min'      => 'Mật khẩu mới phải từ 8 ký tự trở lên, gồm cả chữ và số.',
            'MatKhauMoi.regex'    => 'Mật khẩu mới phải bao gồm cả chữ và số.',
            'NhapLaiMatKhau.same' => 'Mật khẩu nhập lại không khớp.',
        ]);

        // Kiểm tra mật khẩu cũ
        if (!Hash::check($request->MatKhauCu, $nguoiDung->MatKhau)) {
            return back()->withErrors(['MatKhauCu' => 'Mật khẩu hiện tại không chính xác!']);
        }

        $nguoiDung->MatKhau = Hash::make($request->MatKhauMoi);
        $nguoiDung->save();

        return back()->with('thanh_cong', 'Đổi mật khẩu thành công!');
    }
}