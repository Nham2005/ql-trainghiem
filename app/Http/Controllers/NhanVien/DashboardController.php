<?php

namespace App\Http\Controllers\NhanVien;

use App\Http\Controllers\Controller;
use App\Models\DanhGia;
use App\Models\DonDatLich;
use App\Models\KhachHang;
use App\Models\LichTraiNghiem;
use App\Models\TinNhan;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // 1. Chỉ số Hàng 1 (4 thẻ tổng quan)
        $choCheckinHomNay = DonDatLich::where('TrangThai', 'Đã thanh toán')
            ->whereNull('TGCheckin')
            ->whereHas('lich', function ($q) {
                $q->whereDate('NgayDienRa', today());
            })
            ->count();

        $tongChoCheckin = DonDatLich::where('TrangThai', 'Đã thanh toán')
            ->whereNull('TGCheckin')
            ->count();

        $choHoanTien = DonDatLich::where('TrangThai', 'Chờ hoàn tiền')
            ->whereDoesntHave('hoanTien')
            ->count();

        $tongTienChoHoan = (float) DonDatLich::where('TrangThai', 'Chờ hoàn tiền')
            ->whereDoesntHave('hoanTien')
            ->sum('TongTien');

        $danhGiaChoDuyet = DanhGia::where('TrangThai', 'Chờ duyệt')->count();
        $tongDanhGia = DanhGia::count();

        // 2. Tin nhắn chờ phản hồi (dựa trên tin nhắn cuối cùng của từng khách hàng)
        $nhomTin = TinNhan::select('MaKH')
            ->selectRaw('MAX(MaTinNhan) as ma_tin_cuoi')
            ->whereNotNull('MaKH')
            ->groupBy('MaKH')
            ->orderByDesc('ma_tin_cuoi')
            ->get();

        $tinCuoiMap = TinNhan::whereIn('MaTinNhan', $nhomTin->pluck('ma_tin_cuoi')->all())
            ->get()
            ->keyBy('MaTinNhan');

        $khachMap = KhachHang::whereIn('MaKH', $nhomTin->pluck('MaKH')->all())
            ->get()
            ->keyBy('MaKH');

        $dsChoPhanHoi = collect();
        foreach ($nhomTin as $item) {
            $tin = $tinCuoiMap->get($item->ma_tin_cuoi);
            $khach = $khachMap->get($item->MaKH);

            if (! $tin or ! $khach) {
                continue;
            }

            if (! $this->laTinNhanNhanVien($tin)) {
                $dsChoPhanHoi->push([
                    'khach_hang' => $khach,
                    'tin_cuoi'   => $tin,
                ]);
            }
        }

        $tinChoPhanHoiCount = $dsChoPhanHoi->count();
        $tinChoTraLoi = $dsChoPhanHoi->take(5)->values();

        // 3. Hàng 2 (Trái): Lịch ca trải nghiệm diễn ra hôm nay
        $lichHomNayRaw = LichTraiNghiem::with('hoatDong')
            ->whereDate('NgayDienRa', today())
            ->orderBy('GioBD')
            ->get();

        $maLichs = $lichHomNayRaw->pluck('MaLich')->all();
        $donTheoLich = DonDatLich::whereIn('MaLich', $maLichs)
            ->whereIn('TrangThai', ['Đã thanh toán', 'Đã check-in'])
            ->get()
            ->groupBy('MaLich');

        $lichHomNay = $lichHomNayRaw->map(function (LichTraiNghiem $lich) use ($donTheoLich) {
            $dsDon = $donTheoLich->get($lich->MaLich, collect());
            $tongKhach = 0;
            $daCheckinKhach = 0;

            foreach ($dsDon as $don) {
                $soNguoi = (int) $don->SLNguoiLon + (int) $don->SLTreEm;
                $tongKhach += $soNguoi;
                if ($don->TGCheckin !== null or $don->TrangThai === 'Đã check-in') {
                    $daCheckinKhach += $soNguoi;
                }
            }

            return [
                'lich'          => $lich,
                'tong_don'      => $dsDon->count(),
                'da_checkin_don'=> $dsDon->filter(fn ($d) => $d->TGCheckin !== null or $d->TrangThai === 'Đã check-in')->count(),
                'tong_khach'    => $tongKhach,
                'da_checkin'    => $daCheckinKhach,
            ];
        });

        // 4. Hàng 3: Đánh giá gần đây (ưu tiên Chờ duyệt lên trước)
        $danhGiaGanDay = DanhGia::query()
            ->orderByRaw("CASE WHEN TrangThai = 'Chờ duyệt' THEN 0 ELSE 1 END")
            ->orderByDesc('MaDG')
            ->take(5)
            ->get()
            ->map(function (DanhGia $dg) {
                $khach = method_exists($dg, 'khachHang') ? $dg->khachHang : null;
                $don = method_exists($dg, 'donDatLich') ? $dg->donDatLich : null;

                if (! $khach and $don and method_exists($don, 'khachHang')) {
                    $khach = $don->khachHang;
                }

                $tenTN = '—';
                if (method_exists($dg, 'hoatDong') and $dg->hoatDong) {
                    $tenTN = $dg->hoatDong->TenTN ?? '—';
                } elseif ($don and $don->lich and $don->lich->hoatDong) {
                    $tenTN = $don->lich->hoatDong->TenTN ?? '—';
                }

                $ngayRaw = $dg->ThoiGian ?? $dg->NgayDG ?? $dg->NgayDanhGia ?? null;
                $ngayHienThi = '—';
                if ($ngayRaw instanceof Carbon) {
                    $ngayHienThi = $ngayRaw->format('d/m/Y');
                } elseif (! empty($ngayRaw)) {
                    $ngayHienThi = Carbon::parse((string) $ngayRaw)->format('d/m/Y');
                }

                return [
                    'khach_hang' => $khach ? ($khach->HoTen ?? 'Khách hàng') : 'Khách hàng',
                    'trai_nghiem'=> $tenTN,
                    'so_sao'     => max(1, min(5, (int) ($dg->SoSao ?? 5))),
                    'noi_dung'   => (string) ($dg->NoiDung ?? ''),
                    'ngay_gui'   => $ngayHienThi,
                    'trang_thai' => (string) ($dg->TrangThai ?? 'Chờ duyệt'),
                ];
            });

        return view('nhan-vien.tong-quan', [
            'dem' => [
                'cho_checkin_hom_nay' => $choCheckinHomNay,
                'tong_cho_checkin'    => $tongChoCheckin,
                'tin_cho_phan_hoi'    => $tinChoPhanHoiCount,
                'cho_hoan_tien'       => $choHoanTien,
                'tong_tien_cho_hoan'  => $tongTienChoHoan,
                'danh_gia_cho_duyet'  => $danhGiaChoDuyet,
                'tong_danh_gia'       => $tongDanhGia,
            ],
            'lichHomNay'    => $lichHomNay,
            'tinChoTraLoi'  => $tinChoTraLoi,
            'danhGiaGanDay' => $danhGiaGanDay,
        ]);
    }

    private function laTinNhanNhanVien(TinNhan $tn): bool
    {
        $nguoiGui = mb_strtolower(trim((string) $tn->NguoiGui));

        if (in_array($nguoiGui, ['nhân viên', 'nhanvien', 'nhan vien', 'nv', 'staff', '1'], true)) {
            return true;
        }

        if ($nguoiGui === '' and $tn->MaNV !== null) {
            return true;
        }

        return false;
    }
}