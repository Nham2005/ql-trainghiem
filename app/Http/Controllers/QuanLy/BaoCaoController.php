<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Models\DanhGia;
use App\Models\DonDatLich;
use App\Models\HDTraiNghiem;
use App\Models\KhachHang;
use App\Models\LichTraiNghiem;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class BaoCaoController extends Controller
{
    private const TRANG_THAI = [
        'Chờ thanh toán',
        'Đã thanh toán',
        'Chờ hoàn tiền',
        'Đã hoàn tiền',
        'Đã hủy không hoàn tiền',
    ];

    private const DA_HUY = [
        'Chờ hoàn tiền',
        'Đã hoàn tiền',
        'Đã hủy không hoàn tiền',
    ];

    public function index(Request $request)
    {
        [$tu, $den] = $this->khoangThoiGian($request);
        $denCuoi     = $den->copy()->endOfDay();

        // Kỳ trước (cùng độ dài)
        $soNgay  = $tu->diffInDays($den) + 1;
        $tuTruoc = $tu->copy()->subDays($soNgay);
        $denTruoc = $tu->copy()->subSecond();

        // ── Thẻ 1: Khách hàng ──────────────────────
        $tongKH      = KhachHang::count();
        $khMoi       = 0;   // khach_hang không có timestamps
        $khMoiTruoc  = 0;

        // ── Thẻ 2: Lịch tổ chức ────────────────────
        $tongLich    = LichTraiNghiem::whereBetween('NgayDienRa', [$tu->toDateString(), $den->toDateString()])->count();
        $lichTruoc   = LichTraiNghiem::whereBetween('NgayDienRa', [$tuTruoc->toDateString(), $denTruoc->toDateString()])->count();

        // ── Thẻ 3: Đơn đặt ─────────────────────────
        $donQuery   = DonDatLich::whereBetween('ThoiGianDat', [$tu, $denCuoi]);
        $tongDon    = (clone $donQuery)->count();
        $donTruocQ  = DonDatLich::whereBetween('ThoiGianDat', [$tuTruoc, $denTruoc]);
        $donTruoc   = $donTruocQ->count();
        $daTT       = (clone $donQuery)->where('TrangThai', 'Đã thanh toán');
        $doanhThu   = (float)(clone $daTT)->sum('TongTien');
        $tongKhach  = (int)(clone $daTT)->sum(DB::raw('SLNguoiLon + SLTreEm'));
        $soHuy      = (clone $donQuery)->whereIn('TrangThai', self::DA_HUY)->count();
        $tyLeHuy    = $tongDon > 0 ? round($soHuy * 100 / $tongDon, 1) : 0;

        // ── Thẻ 4: Đánh giá trung bình ─────────────
        $avgSao     = DanhGia::whereBetween('TGDanhGia', [$tu, $denCuoi])
                        ->where('TrangThai', 'Hiển thị')
                        ->avg('SoSao');
        $avgSaoTruoc = DanhGia::whereBetween('TGDanhGia', [$tuTruoc, $denTruoc])
                        ->where('TrangThai', 'Hiển thị')
                        ->avg('SoSao');
        $avgSao     = $avgSao ? round($avgSao, 1) : 0;

        // ── Biểu đồ đường: doanh thu + đơn theo ngày ─
        $doanhThuNgay = $this->doanhThuTheoNgay($tu, $den);

        // ── Biểu đồ donut: đơn theo danh mục ──────
        $donTheoDanhMuc = $this->donTheoDanhMuc($tu, $den);

        // ── Biểu đồ cột: đơn theo địa điểm ───────
        $donTheoDD = DB::table('don_dat_lich as d')
            ->join('lich_trai_nghiem as l', 'l.MaLich', '=', 'd.MaLich')
            ->join('hd_trai_nghiem as h', 'h.MaTN', '=', 'l.MaTN')
            ->join('dia_diem as dd', 'dd.MaDD', '=', 'h.MaDD')
            ->whereBetween('d.ThoiGianDat', [$tu, $denCuoi])
            ->select('dd.TenTinh', DB::raw('COUNT(*) as so'))
            ->groupBy('dd.TenTinh')
            ->orderByDesc('so')
            ->limit(6)
            ->get();

        // ── Top 5 hoạt động ────────────────────────
        $topHoatDong = DB::table('don_dat_lich as d')
            ->join('lich_trai_nghiem as l', 'l.MaLich', '=', 'd.MaLich')
            ->join('hd_trai_nghiem as h', 'h.MaTN', '=', 'l.MaTN')
            ->whereBetween('d.ThoiGianDat', [$tu, $denCuoi])
            ->select(
                'h.TenTN',
                DB::raw('COUNT(*) as so_don'),
                DB::raw('SUM(d.SLNguoiLon + d.SLTreEm) as so_khach'),
                DB::raw("ROUND(AVG(
                    (SELECT AVG(g.SoSao) FROM danh_gia g
                     WHERE g.MaTN = h.MaTN AND g.TrangThai = 'Hiển thị')
                ), 1) as sao")
            )
            ->groupBy('h.MaTN', 'h.TenTN')
            ->orderByDesc('so_don')
            ->limit(5)
            ->get();

        // ── Thống kê theo trạng thái ───────────────
        $theoTrangThai = (clone $donQuery)
            ->select('TrangThai', DB::raw('COUNT(*) as so_don'), DB::raw('SUM(TongTien) as doanh_thu'))
            ->groupBy('TrangThai')
            ->orderByDesc('so_don')
            ->get();

        // ── Danh sách đơn (phân trang) ─────────────
        $maTN      = $request->query('MaTN');
        $trangThai = $request->query('trang_thai');

        $donList = DonDatLich::with(['khachHang', 'lich.hoatDong', 'khuyenMai'])
            ->whereBetween('ThoiGianDat', [$tu, $denCuoi])
            ->when($maTN, fn ($q) => $q->whereHas('lich', fn ($q) => $q->where('MaTN', $maTN)))
            ->when($trangThai, fn ($q) => $q->where('TrangThai', $trangThai))
            ->orderByDesc('ThoiGianDat')
            ->paginate(15)
            ->withQueryString();

        return view('quanly.bao-cao.index', [
            'tu'             => $tu,
            'den'            => $den,
            // Thẻ
            'tongKH'         => $tongKH,
            'khMoi'          => $khMoi,
            'pctKH'          => $this->pct($khMoi, $khMoiTruoc),
            'tongLich'       => $tongLich,
            'pctLich'        => $this->pct($tongLich, $lichTruoc),
            'tongDon'        => $tongDon,
            'pctDon'         => $this->pct($tongDon, $donTruoc),
            'avgSao'         => $avgSao,
            'pctSao'         => $this->pct($avgSao, $avgSaoTruoc ?: 0),
            // Charts
            'doanhThuNgay'   => $doanhThuNgay,
            'donTheoDanhMuc' => $donTheoDanhMuc,
            'donTheoDD'      => $donTheoDD,
            // Bảng
            'topHoatDong'    => $topHoatDong,
            'theoTrangThai'  => $theoTrangThai,
            'doanhThu'       => $doanhThu,
            'tongKhach'      => $tongKhach,
            'tyLeHuy'        => $tyLeHuy,
            'donList'        => $donList,
            'hoatDongs'      => HDTraiNghiem::orderBy('TenTN')->get(['MaTN', 'TenTN']),
            'dsTrangThai'    => self::TRANG_THAI,
        ]);
    }

    public function xuatCsv(Request $request): Response
    {
        [$tu, $den] = $this->khoangThoiGian($request);
        $denCuoi    = $den->copy()->endOfDay();
        $maTN       = $request->query('MaTN');
        $trangThai  = $request->query('trang_thai');

        // ── Lấy lại toàn bộ số liệu (giống index) ─
        $donQuery  = DonDatLich::whereBetween('ThoiGianDat', [$tu, $denCuoi]);
        $tongDon   = (clone $donQuery)->count();
        $daTT      = (clone $donQuery)->where('TrangThai', 'Đã thanh toán');
        $doanhThu  = (float)(clone $daTT)->sum('TongTien');
        $tongKhach = (int)(clone $daTT)->sum(DB::raw('SLNguoiLon + SLTreEm'));
        $soHuy     = (clone $donQuery)->whereIn('TrangThai', self::DA_HUY)->count();
        $tyLeHuy   = $tongDon > 0 ? round($soHuy * 100 / $tongDon, 1) : 0;
        $avgSao    = round((float) DanhGia::whereBetween('TGDanhGia', [$tu, $denCuoi])
                        ->where('TrangThai', 'Hiển thị')->avg('SoSao'), 1);
        $tongLich  = LichTraiNghiem::whereBetween('NgayDienRa', [$tu->toDateString(), $den->toDateString()])->count();

        $theoTrangThai = (clone $donQuery)
            ->select('TrangThai', DB::raw('COUNT(*) as so_don'), DB::raw('SUM(TongTien) as doanh_thu'))
            ->groupBy('TrangThai')->orderByDesc('so_don')->get();

        $topHoatDong = DB::table('don_dat_lich as d')
            ->join('lich_trai_nghiem as l', 'l.MaLich', '=', 'd.MaLich')
            ->join('hd_trai_nghiem as h', 'h.MaTN', '=', 'l.MaTN')
            ->whereBetween('d.ThoiGianDat', [$tu, $denCuoi])
            ->select('h.TenTN',
                DB::raw('COUNT(*) as so_don'),
                DB::raw('SUM(d.SLNguoiLon + d.SLTreEm) as so_khach'),
                DB::raw('SUM(d.TongTien) as doanh_thu'))
            ->groupBy('h.MaTN', 'h.TenTN')
            ->orderByDesc('doanh_thu')->limit(10)->get();

        $theoDD = DB::table('don_dat_lich as d')
            ->join('lich_trai_nghiem as l', 'l.MaLich', '=', 'd.MaLich')
            ->join('hd_trai_nghiem as h', 'h.MaTN', '=', 'l.MaTN')
            ->join('dia_diem as dd', 'dd.MaDD', '=', 'h.MaDD')
            ->whereBetween('d.ThoiGianDat', [$tu, $denCuoi])
            ->select('dd.TenTinh', DB::raw('COUNT(*) as so_don'), DB::raw('SUM(d.TongTien) as doanh_thu'))
            ->groupBy('dd.TenTinh')->orderByDesc('so_don')->get();

        $dons = DonDatLich::with(['khachHang', 'lich.hoatDong', 'lich.huongDanVien', 'khuyenMai'])
            ->whereBetween('ThoiGianDat', [$tu, $denCuoi])
            ->when($maTN, fn ($q) => $q->whereHas('lich', fn ($q) => $q->where('MaTN', $maTN)))
            ->when($trangThai, fn ($q) => $q->where('TrangThai', $trangThai))
            ->orderByDesc('ThoiGianDat')->get();

        // ── Hàm tiện ích ─────────────────────────
        $esc = fn ($v) => '"' . str_replace('"', '""', (string) $v) . '"';
        $row = fn (array $cols) => implode(',', array_map($esc, $cols)) . "\n";
        $sep = fn (string $title) => "\n" . $esc($title) . "\n";
        $fmt = fn ($n) => number_format((float)$n, 0, ',', '.');

        // ── Bắt đầu xây CSV ──────────────────────
        $csv = "\xEF\xBB\xBF"; // UTF-8 BOM

        // --- TIÊU ĐỀ ---
        $csv .= $row(['BÁO CÁO THỐNG KÊ - NÉT VIỆT']);
        $csv .= $row(['Kỳ báo cáo:', 'Từ ' . $tu->format('d/m/Y') . ' đến ' . $den->format('d/m/Y')]);
        $csv .= $row(['Xuất lúc:', now()->format('H:i d/m/Y')]);
        $csv .= $row(['Người xuất:', auth()->guard('staff')->user()?->HoTen ?? '—']);
        $csv .= "\n";

        // --- PHẦN 1: CHỈ SỐ TỔNG QUAN ---
        $csv .= $sep('1. CHỈ SỐ TỔNG QUAN');
        $csv .= $row(['Chỉ số', 'Giá trị', 'Ghi chú']);
        $csv .= $row(['Tổng số đơn đặt lịch', $tongDon, 'Tất cả trạng thái']);
        $csv .= $row(['Đơn đã thanh toán', (clone $donQuery)->where('TrangThai', 'Đã thanh toán')->count(), '']);
        $csv .= $row(['Doanh thu (đã thanh toán)', $fmt($doanhThu) . ' đ', '']);
        $csv .= $row(['Tổng số khách (đã thanh toán)', $tongKhach, 'Người lớn + trẻ em']);
        $csv .= $row(['Tổng lịch tổ chức', $tongLich, 'Trong kỳ']);
        $csv .= $row(['Đánh giá trung bình', $avgSao > 0 ? $avgSao . '/5' : 'Chưa có', 'Đánh giá đã duyệt']);
        $csv .= $row(['Tỷ lệ hủy', $tyLeHuy . '%', 'Trên tổng đơn']);
        $csv .= "\n";

        // --- PHẦN 2: THEO TRẠNG THÁI ĐƠN ---
        $csv .= $sep('2. THỐNG KÊ THEO TRẠNG THÁI ĐƠN');
        $csv .= $row(['Trạng thái', 'Số đơn', 'Tỷ lệ (%)', 'Doanh thu (đ)']);
        foreach ($theoTrangThai as $item) {
            $pct = $tongDon > 0 ? round($item->so_don * 100 / $tongDon, 1) : 0;
            $csv .= $row([$item->TrangThai, $item->so_don, $pct, $fmt($item->doanh_thu ?? 0)]);
        }
        $csv .= "\n";

        // --- PHẦN 3: TOP HOẠT ĐỘNG ---
        $csv .= $sep('3. TOP HOẠT ĐỘNG TRẢI NGHIỆM (theo doanh thu)');
        $csv .= $row(['#', 'Tên hoạt động', 'Số đơn', 'Tỷ lệ (%)', 'Số khách', 'Doanh thu (đ)']);
        foreach ($topHoatDong as $i => $hd) {
            $pct = $tongDon > 0 ? round($hd->so_don * 100 / $tongDon, 1) : 0;
            $csv .= $row([$i + 1, $hd->TenTN, $hd->so_don, $pct, $hd->so_khach, $fmt($hd->doanh_thu)]);
        }
        $csv .= "\n";

        // --- PHẦN 4: THEO ĐỊA ĐIỂM ---
        $csv .= $sep('4. THỐNG KÊ THEO ĐỊA ĐIỂM');
        $csv .= $row(['Tỉnh / Thành phố', 'Số đơn', 'Tỷ lệ (%)', 'Doanh thu (đ)']);
        foreach ($theoDD as $dd) {
            $pct = $tongDon > 0 ? round($dd->so_don * 100 / $tongDon, 1) : 0;
            $csv .= $row([$dd->TenTinh, $dd->so_don, $pct, $fmt($dd->doanh_thu)]);
        }
        $csv .= "\n";

        // --- PHẦN 5: DANH SÁCH ĐƠN CHI TIẾT ---
        $csv .= $sep('5. DANH SÁCH ĐƠN ĐẶT LỊCH CHI TIẾT');
        if ($maTN || $trangThai) {
            $csv .= $row(['(Đã lọc theo bộ lọc hiện tại)']);
        }
        $csv .= $row([
            'STT', 'Mã vé', 'Khách hàng', 'SĐT khách', 'Hoạt động',
            'Địa điểm', 'Hướng dẫn viên', 'Ngày đặt', 'Ngày diễn ra',
            'Người lớn', 'Trẻ em', 'Giá NL (đ)', 'Giá TE (đ)',
            'Tổng tiền (đ)', 'Khuyến mãi', 'Ghi chú', 'Trạng thái',
        ]);
        foreach ($dons as $i => $don) {
            $csv .= $row([
                $i + 1,
                $don->MaVe,
                $don->khachHang?->HoTen ?? '',
                $don->khachHang?->SDT ?? '',
                $don->lich?->hoatDong?->TenTN ?? '',
                $don->lich?->hoatDong?->diaDiem?->TenDD ?? '',
                $don->lich?->huongDanVien?->TenHDV ?? '',
                $don->ThoiGianDat?->format('d/m/Y H:i'),
                $don->lich?->NgayDienRa?->format('d/m/Y'),
                $don->SLNguoiLon,
                $don->SLTreEm,
                $fmt($don->GiaNguoiLon),
                $fmt($don->GiaTreEm),
                $fmt($don->TongTien),
                $don->khuyenMai?->MaCode ?? '',
                $don->GhiChu ?? '',
                $don->TrangThai,
            ]);
        }

        $tenFile = 'bao-cao-net-viet-' . $tu->format('Ymd') . '-' . $den->format('Ymd') . '.csv';

        return response($csv, 200, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $tenFile . '"',
        ]);
    }

    // ── Private helpers ─────────────────────────────

    private function khoangThoiGian(Request $request): array
    {
        $tu  = $request->query('tu_ngay')
            ? Carbon::parse($request->query('tu_ngay'))->startOfDay()
            : today()->startOfMonth();
        $den = $request->query('den_ngay')
            ? Carbon::parse($request->query('den_ngay'))->startOfDay()
            : today();

        if ($tu->gt($den)) [$tu, $den] = [$den, $tu];
        return [$tu, $den];
    }

    private function pct(float $nay, float $truoc): ?float
    {
        return $truoc > 0 ? round(($nay - $truoc) * 100 / $truoc, 1) : null;
    }

    private function doanhThuTheoNgay(Carbon $tu, Carbon $den): array
    {
        $theoNgay = DonDatLich::whereBetween('ThoiGianDat', [$tu, $den->copy()->endOfDay()])
            ->where('TrangThai', 'Đã thanh toán')
            ->select(DB::raw('DATE(ThoiGianDat) as ngay'), DB::raw('SUM(TongTien) as tien'), DB::raw('COUNT(*) as so'))
            ->groupBy('ngay')->get()->keyBy('ngay');

        $ketQua = ['nhan' => [], 'tien' => [], 'so' => []];
        foreach (CarbonPeriod::create($tu, $den->copy()->startOfDay()) as $ngay) {
            $dong = $theoNgay[$ngay->format('Y-m-d')] ?? null;
            $ketQua['nhan'][] = $ngay->format('d/m');
            $ketQua['tien'][] = (float)($dong->tien ?? 0);
            $ketQua['so'][]   = (int)($dong->so ?? 0);
        }
        return $ketQua;
    }

    private function donTheoDanhMuc(Carbon $tu, Carbon $den)
    {
        return DB::table('don_dat_lich as d')
            ->join('lich_trai_nghiem as l', 'l.MaLich', '=', 'd.MaLich')
            ->join('hd_trai_nghiem as h', 'h.MaTN', '=', 'l.MaTN')
            ->join('dm_trai_nghiem as m', 'm.MaDM', '=', 'h.MaDM')
            ->whereBetween('d.ThoiGianDat', [$tu, $den->copy()->endOfDay()])
            ->select('m.TenDM', DB::raw('COUNT(*) as so'))
            ->groupBy('m.MaDM', 'm.TenDM')
            ->orderByDesc('so')
            ->get();
    }
}
