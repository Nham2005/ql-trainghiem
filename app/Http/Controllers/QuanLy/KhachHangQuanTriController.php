<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Models\KhachHang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class KhachHangQuanTriController extends Controller
{
    private const HOAT_DONG = 'Hoạt động';
    private const BI_KHOA = 'Bị khóa';

    public function index(Request $request)
    {
        $query = KhachHang::query()->withCount('donDatLichs');
        $tuKhoa = trim((string) $request->query('tu_khoa'));

        $query->when($tuKhoa !== '', fn ($q) => $q->where(fn ($q) => $q
            ->where('HoTen', 'like', "%{$tuKhoa}%")
            ->orWhere('Email', 'like', "%{$tuKhoa}%")
            ->orWhere('SDT', 'like', "%{$tuKhoa}%")))
            ->when($request->filled('trang_thai'), fn ($q) => $q->where('TrangThai', $request->query('trang_thai')));

        return view('quan-tri.khach-hang.danh-sach', array_merge($this->adminLayoutData(), [
            'khachHangs' => $query->orderBy('MaKH')->paginate(12)->withQueryString(),
            'tongSo' => KhachHang::count(),
            'soHoatDong' => KhachHang::where('TrangThai', self::HOAT_DONG)->count(),
            'soBiKhoa' => KhachHang::where('TrangThai', self::BI_KHOA)->count(),
        ]));
    }

    public function show(KhachHang $khachHang)
    {
        $khachHang->loadCount('donDatLichs');
        $khachHang->load(['donDatLichs' => fn ($query) => $query->latest('ThoiGianDat')->limit(10)]);

        return view('quan-tri.khach-hang.chi-tiet', array_merge($this->adminLayoutData(), [
            'khachHang' => $khachHang,
        ]));
    }

    public function edit(KhachHang $khachHang)
    {
        return view('quan-tri.khach-hang.bieu-mau', array_merge($this->adminLayoutData(), [
            'khachHang' => $khachHang,
        ]));
    }

    public function update(Request $request, KhachHang $khachHang)
    {
        $data = $request->validate([
            'HoTen' => ['required', 'string', 'max:50'],
            'Email' => [
                'required',
                'email:rfc',
                'max:100',
                Rule::unique('khach_hang', 'Email')->ignore($khachHang->MaKH, 'MaKH'),
                Rule::unique('nhan_vien', 'Email'),
            ],
            'SDT' => ['required', 'regex:/^[0-9]{9,15}$/'],
            'MatKhau' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'Email.unique' => 'Email này đã được sử dụng.',
            'SDT.regex' => 'Số điện thoại chỉ gồm 9-15 chữ số.',
            'MatKhau.confirmed' => 'Mật khẩu xác nhận không khớp.',
            'MatKhau.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
        ]);

        if (empty($data['MatKhau'])) {
            unset($data['MatKhau']);
        } else {
            $data['MatKhau'] = Hash::make($data['MatKhau']);
        }

        $khachHang->update($data);

        return redirect()->route('admin.khach-hang.show', $khachHang)
            ->with('status', 'Đã cập nhật thông tin khách hàng.');
    }

    public function doiTrangThai(KhachHang $khachHang)
    {
        if ($khachHang->TrangThai === self::HOAT_DONG) {
            $khachHang->update(['TrangThai' => self::BI_KHOA]);
            $message = 'Đã khóa tài khoản khách hàng.';
        } else {
            $khachHang->update(['TrangThai' => self::HOAT_DONG]);
            $message = 'Đã mở khóa tài khoản khách hàng.';
        }

        return back()->with('status', $message);
    }

    private function adminLayoutData(): array
    {
        $admin = auth('staff')->user();

        return [
            'name' => $admin->HoTen,
            'role' => 'Admin',
            'roleKey' => 'admin',
            'menuItems' => [
                ['label' => 'Tài khoản & phân quyền', 'icon' => '♙', 'url' => route('admin.tai-khoan.index'), 'active' => 'admin.tai-khoan.*'],
                ['label' => 'Khách hàng', 'icon' => '♙', 'url' => route('admin.khach-hang.index'), 'active' => 'admin.khach-hang.*'],
                ['label' => 'Vai trò & phân quyền', 'icon' => '♙', 'url' => route('admin.vai-tro.index'), 'active' => 'admin.vai-tro.*'],
                ['label' => 'Thông tin cá nhân', 'icon' => '♙', 'url' => route('taikhoan.hoso'), 'active' => 'taikhoan.hoso'],
            ],
        ];
    }
}
