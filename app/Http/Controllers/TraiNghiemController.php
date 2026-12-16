<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HDTraiNghiem;
use App\Models\LichTraiNghiem;
use App\Models\DanhGia;
use Carbon\Carbon;

class TraiNghiemController extends Controller
{
    public function chiTiet($id)
    {
        // 1. Lấy thông tin hoạt động trải nghiệm theo MaTN
        $traiNghiem = HDTraiNghiem::with(['danhMuc', 'diaDiem'])->findOrFail($id);

        // 2. Chỉ lấy lịch TỪ NGÀY HÔM NAY trở đi (và chỉ 2 trạng thái: Còn chỗ / Hết chỗ)
        $homNay = Carbon::today()->format('Y-m-d');
        $tatCaLich = LichTraiNghiem::with('huongDanVien')
            ->where('MaTN', $id)
            ->where('NgayDienRa', '>=', $homNay)
            ->whereIn('TrangThai', ['Còn chỗ', 'Hết chỗ'])
            ->orderBy('NgayDienRa', 'asc')
            ->orderBy('GioBD', 'asc')
            ->get();

        // Tính số chỗ còn lại cho từng ca
        $tatCaLich->each(function ($lich) {
            $daDat = (int) ($lich->tong_khach_da_dat ?? 0);
            $conLai = max(0, (int) $lich->SoChoToiDa - $daDat);
            $lich->so_cho_con_lai = ($lich->TrangThai === 'Hết chỗ') ? 0 : $conLai;
        });

        // 3. Ngày mặc định đầu tiên có ca còn chỗ
        $lichConChoDauTien = $tatCaLich->first(function ($lich) {
            return $lich->TrangThai === 'Còn chỗ' && $lich->so_cho_con_lai > 0;
        });

        $ngayMacDinh = $lichConChoDauTien
            ? Carbon::parse($lichConChoDauTien->NgayDienRa)->format('Y-m-d')
            : ($tatCaLich->first() ? Carbon::parse($tatCaLich->first()->NgayDienRa)->format('Y-m-d') : $homNay);

        // 4. Lấy danh sách Hướng dẫn viên duy nhất phụ trách trải nghiệm
        $danhSachHDV = $tatCaLich->pluck('huongDanVien')->filter()->unique('MaHDV');

        // 5. Lấy TẤT CẢ đánh giá hiển thị của trải nghiệm (kèm khách hàng & nhân viên phản hồi nếu có)
        $quanHeDanhGia = method_exists(DanhGia::class, 'nhanVien')
            ? ['khachHang', 'nhanVien']
            : ['khachHang'];

        $danhSachDanhGia = DanhGia::with($quanHeDanhGia)
            ->where('MaTN', $id)
            ->where('TrangThai', 'Hiển thị')
            ->orderByDesc('TGDanhGia')
            ->get();

        // 6. Tính điểm trung bình và thống kê từng mức sao
        $tongDanhGia = $danhSachDanhGia->count();
        $diemTrungBinh = $tongDanhGia > 0 ? round($danhSachDanhGia->avg('SoSao'), 1) : 4.9;

        $thongKeSao = [];
        for ($sao = 5; $sao >= 1; $sao--) {
            $soLuong = $danhSachDanhGia->where('SoSao', $sao)->count();
            $phanTram = $tongDanhGia > 0 ? round(($soLuong / $tongDanhGia) * 100) : ($sao === 5 ? 85 : ($sao === 4 ? 11 : 2));
            $thongKeSao[$sao] = [
                'so_luong'  => $soLuong,
                'phan_tram' => $phanTram,
            ];
        }

        // 7. Lấy tối đa 4 "Trải nghiệm tương tự"
        $traiNghiemTuongTu = HDTraiNghiem::with(['danhMuc', 'diaDiem'])
            ->where('MaTN', '!=', $id)
            ->where('TrangThai', 'Đang mở')
            ->take(4)
            ->get();

        // 8. Chuẩn hóa JSON lịch khởi hành cho JS
        $thoiLuongPhut = (int) ($traiNghiem->ThoiLuong ?? 180);
        $thuTiengViet = [
            0 => 'Chủ nhật', 1 => 'Thứ Hai', 2 => 'Thứ Ba',
            3 => 'Thứ Tư',   4 => 'Thứ Năm', 5 => 'Thứ Sáu', 6 => 'Thứ Bảy'
        ];

        $duLieuLichJson = $tatCaLich->map(function ($lich) use ($thoiLuongPhut, $thuTiengViet) {
            $ngayObj = Carbon::parse($lich->NgayDienRa);
            $gioBD   = Carbon::parse($lich->GioBD);
            $gioKT   = $gioBD->copy()->addMinutes($thoiLuongPhut);
            $thuStr  = $thuTiengViet[$ngayObj->dayOfWeek] ?? '';
            $conCho  = ($lich->TrangThai === 'Còn chỗ' && $lich->so_cho_con_lai > 0);

            return [
                'ma_lich'       => $lich->MaLich,
                'ngay'          => $ngayObj->format('Y-m-d'),
                'ngay_hien_thi' => $thuStr . ', ' . $ngayObj->format('d/m/Y'),
                'ngay_ngan'     => $ngayObj->format('d/m/Y'),
                'gio_bat_dau'   => $gioBD->format('H:i'),
                'gio_ket_thuc'  => $gioKT->format('H:i'),
                'so_cho_con'    => $lich->so_cho_con_lai,
                'trang_thai'    => $conCho ? 'Còn chỗ' : 'Hết chỗ',
                'cho_phep_dat'  => $conCho,
                'ten_hdv'       => $lich->huongDanVien->TenHDV ?? 'Nghệ nhân bản địa',
            ];
        })->values();

        return view('khach-hang.chi-tiet-trai-nghiem', compact(
            'traiNghiem',
            'tatCaLich',
            'ngayMacDinh',
            'duLieuLichJson',
            'danhSachHDV',
            'danhSachDanhGia',
            'tongDanhGia',
            'diemTrungBinh',
            'thongKeSao',
            'traiNghiemTuongTu'
        ));
    }

    public function show($id)
    {
        return $this->chiTiet($id);
    }
}