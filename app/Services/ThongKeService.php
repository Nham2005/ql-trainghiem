<?php

namespace App\Services;

use App\Models\DanhGia;
use App\Models\DonDatLich;
use App\Models\HDTraiNghiem;
use App\Models\KhachHang;
use App\Models\LichTraiNghiem;
use App\Models\NhanVien;
use App\Models\VaiTro;

/**
 * Nguồn số liệu thống kê dùng chung cho dashboard và trang báo cáo.
 * Chỉ thực hiện truy vấn đọc, không thay đổi dữ liệu.
 */
class ThongKeService
{
    /**
     * Thống kê cho dashboard khách hàng.
     */
    public function customerStats(KhachHang $customer): array
    {
        return [
            ['label' => 'Đơn đặt lịch', 'value' => $customer->donDatLichs()->count(), 'note' => 'Lịch sử đặt chỗ của bạn'],
            ['label' => 'Đánh giá', 'value' => $customer->danhGias()->count(), 'note' => 'Chia sẻ trải nghiệm đã tham gia'],
            ['label' => 'Trải nghiệm đang mở', 'value' => HDTraiNghiem::where('TrangThai', 'Đang mở')->count(), 'note' => 'Đang có thể khám phá'],
        ];
    }

    /**
     * Thống kê cho dashboard quản trị.
     */
    public function adminStats(): array
    {
        return [
            ['label' => 'Tài khoản nhân viên', 'value' => NhanVien::count(), 'note' => 'Admin, quản lý và nhân viên'],
            ['label' => 'Khách hàng', 'value' => KhachHang::count(), 'note' => 'Tài khoản đã đăng ký'],
            ['label' => 'Tài khoản bị khóa', 'value' => NhanVien::where('TrangThai', 'Bị khóa')->count() + KhachHang::where('TrangThai', 'Bị khóa')->count(), 'note' => 'Trên cả hai nhóm tài khoản'],
            ['label' => 'Vai trò nội bộ', 'value' => VaiTro::count(), 'note' => 'Các nhóm quyền hiện có'],
        ];
    }

    /**
     * Thống kê cho dashboard quản lý.
     */
    public function managerStats(): array
    {
        return [
            ['label' => 'Hoạt động trải nghiệm', 'value' => HDTraiNghiem::count(), 'note' => 'Tổng số chương trình'],
            ['label' => 'Ca sắp diễn ra', 'value' => LichTraiNghiem::whereDate('NgayDienRa', '>=', today())->count(), 'note' => 'Từ hôm nay trở đi'],
            ['label' => 'Đơn đặt lịch', 'value' => DonDatLich::count(), 'note' => 'Tất cả trạng thái'],
            ['label' => 'Doanh thu đã thanh toán', 'value' => number_format((float) DonDatLich::where('TrangThai', 'Đã thanh toán')->sum('TongTien'), 0, ',', '.') . ' đ', 'note' => 'Tính theo đơn đã thanh toán'],
        ];
    }

    /**
     * Thống kê cho dashboard nhân viên.
     */
    public function employeeStats(): array
    {
        return [
            ['label' => 'Khách chờ check-in', 'value' => DonDatLich::where('TrangThai', 'Đã thanh toán')->whereNull('TGCheckin')->count(), 'note' => 'Đơn đã thanh toán, chưa điểm danh'],
            ['label' => 'Đánh giá chờ duyệt', 'value' => DanhGia::where('TrangThai', 'Chờ duyệt')->count(), 'note' => 'Cần xem và xử lý'],
            ['label' => 'Yêu cầu hoàn tiền', 'value' => DonDatLich::where('TrangThai', 'Chờ hoàn tiền')->count(), 'note' => 'Đang chờ đối soát'],
        ];
    }
}
