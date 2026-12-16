<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Models\NhanVien;
use App\Models\VaiTro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Xem nhân viên (bảng nhan_vien), theo mockup B02.
// Quản lý CHỈ CÓ QUYỀN XEM: danh sách (tìm, lọc) và chi tiết thông tin nhân viên.
// Thêm / sửa / khóa tài khoản nhân viên do Quản trị viên (Admin) thực hiện ở khu Admin.
// Danh sách gồm tài khoản Quản lý và Nhân viên, không hiện tài khoản Admin.
class NhanVienController extends Controller
{
    public function index(Request $request)
    {
        $tuKhoa = trim((string) $request->query('tu_khoa'));
        $vaiTros = $this->vaiTroXemDuoc();

        $coSo = NhanVien::whereIn('MaVT', $vaiTros->pluck('MaVT'));

        $nhanViens = (clone $coSo)
            ->with('vaiTro')
            ->withCount([
                'lichs as ca_thang_nay' => fn ($q) => $q->whereBetween('NgayDienRa', [today()->startOfMonth(), today()->endOfMonth()])
                    ->where('TrangThai', '!=', 'Đã hủy'),
                'lichs as ca_sap_toi' => fn ($q) => $q->whereDate('NgayDienRa', '>=', today())
                    ->where('TrangThai', '!=', 'Đã hủy'),
            ])
            ->when($tuKhoa !== '', function ($q) use ($tuKhoa) {
                $q->where(function ($q) use ($tuKhoa) {
                    $q->where('HoTen', 'like', "%{$tuKhoa}%")
                      ->orWhere('Email', 'like', "%{$tuKhoa}%")
                      ->orWhere('SDT', 'like', "%{$tuKhoa}%");
                });
            })
            ->when($request->filled('MaVT'), fn ($q) => $q->where('MaVT', $request->query('MaVT')))
            ->when($request->filled('trang_thai'), fn ($q) => $q->where('TrangThai', $request->query('trang_thai')))
            ->orderBy('MaNV')
            ->paginate(10)
            ->withQueryString();

        return view('quan-ly.nhan-vien.danh-sach', [
            'nhanViens'  => $nhanViens,
            'vaiTros'    => $vaiTros,
            'tongSo'     => (clone $coSo)->count(),
            'soHoatDong' => (clone $coSo)->where('TrangThai', 'Hoạt động')->count(),
            'soBiKhoa'   => (clone $coSo)->where('TrangThai', 'Bị khóa')->count(),
            'toiId'      => Auth::guard('staff')->id(),
        ]);
    }

    public function show(NhanVien $nhanVien)
    {
        // Không cho xem tài khoản Admin
        abort_unless($this->vaiTroXemDuoc()->pluck('MaVT')->contains($nhanVien->MaVT), 404);

        $nhanVien->load('vaiTro');
        $laNhanVien = $nhanVien->vaiTro?->TenVT === 'Nhân viên';

        $duLieu = [
            'nhanVien'   => $nhanVien,
            'caThangNay' => $nhanVien->lichs()->whereBetween('NgayDienRa', [today()->startOfMonth(), today()->endOfMonth()])
                ->where('TrangThai', '!=', 'Đã hủy')->count(),
            'laToi'      => $nhanVien->MaNV === Auth::guard('staff')->id(),
        ];

        if ($laNhanVien) {
            $duLieu['caSapToi'] = $nhanVien->lichs()
                ->with(['hoatDong', 'huongDanVien'])
                ->whereDate('NgayDienRa', '>=', today())
                ->where('TrangThai', '!=', 'Đã hủy')
                ->orderBy('NgayDienRa')->orderBy('GioBD')
                ->get();
            $duLieu['linkLich'] = Route::has('quanly.lich-to-chuc.index')
                ? route('quanly.lich-to-chuc.index')
                : null;
        } else {
            $duLieu['soTinTuc'] = $nhanVien->tinTucs()->count();
            $duLieu['soKhuyenMai'] = $nhanVien->khuyenMais()->count();
        }

        return view('quan-ly.nhan-vien.chi-tiet', $duLieu);
    }

    // Vai trò Quản lý được xem: Quản lý và Nhân viên (không có Admin)
    private function vaiTroXemDuoc()
    {
        return VaiTro::whereIn('TenVT', ['Quản lý', 'Nhân viên'])->orderBy('MaVT')->get();
    }
}
