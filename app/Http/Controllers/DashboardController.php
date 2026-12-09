<?php

namespace App\Http\Controllers;

use App\Models\DanhGia;
use App\Models\DonDatLich;
use App\Models\HDTraiNghiem;
use App\Models\KhachHang;
use App\Models\KhuyenMai;
use App\Models\LichTraiNghiem;
use App\Models\NhanVien;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function customer(Request $request): View
    {
        $customer = $request->user('web');
        $bookings = $customer->donDatLichs()
            ->with(['lich.hoatDong', 'lich.hoatDong.diaDiem'])
            ->latest('ThoiGianDat')
            ->take(5)
            ->get();

        return view('dashboards.customer', [
            'name' => $customer->HoTen,
            'role' => 'Khách hàng',
            'roleKey' => 'customer',
            'stats' => [
                ['label' => 'Đơn đặt lịch', 'value' => $customer->donDatLichs()->count(), 'note' => 'Lịch sử đặt chỗ của bạn'],
                ['label' => 'Đánh giá', 'value' => $customer->danhGias()->count(), 'note' => 'Chia sẻ trải nghiệm đã tham gia'],
                ['label' => 'Trải nghiệm đang mở', 'value' => HDTraiNghiem::where('TrangThai', 'Đang mở')->count(), 'note' => 'Đang có thể khám phá'],
            ],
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

        return view("dashboards.{$roleKey}", [
            'name' => $staff->HoTen,
            'role' => $staff->vaiTro?->TenVT ?? 'Nhân sự nội bộ',
            'roleKey' => $roleKey,
            'stats' => match ($roleKey) {
                'admin' => $this->adminStats(),
                'manager' => $this->managerStats(),
                default => $this->employeeStats(),
            },
            'employees' => $roleKey === 'admin'
                ? NhanVien::with('vaiTro')->orderBy('MaNV')->take(6)->get()
                : collect(),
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

    private function adminStats(): array
    {
        return [
            ['label' => 'Tài khoản nhân viên', 'value' => NhanVien::count(), 'note' => 'Admin, quản lý và nhân viên'],
            ['label' => 'Khách hàng', 'value' => KhachHang::count(), 'note' => 'Tài khoản đã đăng ký'],
            ['label' => 'Tài khoản bị khóa', 'value' => NhanVien::where('TrangThai', 'Bị khóa')->count() + KhachHang::where('TrangThai', 'Bị khóa')->count(), 'note' => 'Trên cả hai nhóm tài khoản'],
            ['label' => 'Vai trò nội bộ', 'value' => \App\Models\VaiTro::count(), 'note' => 'Các nhóm quyền hiện có'],
        ];
    }

    private function managerStats(): array
    {
        return [
            ['label' => 'Hoạt động trải nghiệm', 'value' => HDTraiNghiem::count(), 'note' => 'Tổng số chương trình'],
            ['label' => 'Ca sắp diễn ra', 'value' => LichTraiNghiem::whereDate('NgayDienRa', '>=', today())->count(), 'note' => 'Từ hôm nay trở đi'],
            ['label' => 'Đơn đặt lịch', 'value' => DonDatLich::count(), 'note' => 'Tất cả trạng thái'],
            ['label' => 'Doanh thu đã thanh toán', 'value' => number_format((float) DonDatLich::where('TrangThai', 'Đã thanh toán')->sum('TongTien'), 0, ',', '.') . ' đ', 'note' => 'Tính theo đơn đã thanh toán'],
        ];
    }

    private function employeeStats(): array
    {
        return [
            ['label' => 'Khách chờ check-in', 'value' => DonDatLich::where('TrangThai', 'Đã thanh toán')->whereNull('TGCheckin')->count(), 'note' => 'Đơn đã thanh toán, chưa điểm danh'],
            ['label' => 'Đánh giá chờ duyệt', 'value' => DanhGia::where('TrangThai', 'Chờ duyệt')->count(), 'note' => 'Cần xem và xử lý'],
            ['label' => 'Yêu cầu hoàn tiền', 'value' => DonDatLich::where('TrangThai', 'Chờ hoàn tiền')->count(), 'note' => 'Đang chờ đối soát'],
        ];
    }
}
