<?php

namespace App\Http\Controllers;

use App\Models\DanhGia;
use App\Models\DonDatLich;
use App\Models\HDTraiNghiem;
use App\Models\KhachHang;
use App\Models\LichTraiNghiem;
use App\Models\NhanVien;
use App\Services\ThongKeService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly ThongKeService $thongKe)
    {
    }

    public function customer(Request $request): View
    {
        $customer = $request->user('web');

        $bookings = $customer->donDatLichs()
            ->with(['lich.hoatDong', 'lich.hoatDong.diaDiem'])
            ->latest('ThoiGianDat')
            ->take(5)
            ->get();

        return view('trang-tong-quan.khach-hang', [
            'name' => $customer->HoTen,
            'role' => 'Khách hàng',
            'roleKey' => 'customer',
            'stats' => $this->thongKe->customerStats($customer),
            'bookings' => $bookings,
            'experiences' => HDTraiNghiem::query()
                ->with('diaDiem')
                ->where('TrangThai', 'Đang mở')
                ->orderByDesc('MaTN')
                ->take(3)
                ->get(),
        ]);
    }

    public function staff(Request $request): View
    {
        $staff = $request->user('staff');

        $roleKey = match (true) {
            $request->routeIs('admin.dashboard') => 'admin',
            $request->routeIs('manager.dashboard') => 'manager',
            default => 'employee',
        };

        $tenTrangTongQuan = match ($roleKey) {
            'admin' => 'quan-tri-vien',
            'manager' => 'quan-ly',
            default => 'nhan-vien',
        };

        return view("trang-tong-quan.{$tenTrangTongQuan}", [
            'name' => $staff->HoTen,
            'role' => $staff->vaiTro?->TenVT ?? 'Nhân sự nội bộ',
            'roleKey' => $roleKey,
            'stats' => match ($roleKey) {
                'admin' => $this->thongKe->adminStats(),
                'manager' => $this->thongKe->managerStats(),
                default => $this->thongKe->employeeStats(),
            },
            'employees' => $roleKey === 'admin'
                ? NhanVien::with('vaiTro')->orderBy('MaNV')->take(6)->get()
                : collect(),
            'recentCustomers' => $roleKey === 'admin'
                ? KhachHang::orderByDesc('MaKH')->take(5)->get()
                : collect(),
            'roleCounts' => $roleKey === 'admin'
                ? [
                    'admin' => NhanVien::whereHas('vaiTro', fn($q) => $q->where('TenVT', 'like', '%Admin%'))->count(),
                    'manager' => NhanVien::whereHas('vaiTro', fn($q) => $q->where('TenVT', 'like', '%Quản lý%'))->count(),
                    'employee' => NhanVien::whereHas('vaiTro', fn($q) => $q->where('TenVT', 'like', '%Nhân viên%'))->count(),
                ]
                : ['admin' => 0, 'manager' => 0, 'employee' => 0],
            'schedules' => $roleKey === 'manager'
                ? LichTraiNghiem::with(['hoatDong', 'huongDanVien'])
                    ->whereDate('NgayDienRa', '>=', today())
                    ->orderBy('NgayDienRa')
                    ->orderBy('GioBD')
                    ->take(6)
                    ->get()
                : collect(),
            'reviews' => $roleKey === 'employee'
                ? DanhGia::with(['khachHang', 'hoatDong'])
                    ->orderByRaw("CASE WHEN TrangThai = 'Chờ duyệt' THEN 0 ELSE 1 END")
                    ->latest('TGDanhGia')
                    ->take(5)
                    ->get()
                : collect(),
        ]);
    }
}