<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Models\DonDatLich;
use App\Models\KhuyenMai;
use App\Models\LichTraiNghiem;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Trang Tổng quan của Quản lý (theo mockup B01).
// Dùng chung bố cục và thanh bên với các trang quản lý khác (giao-dien/quan-ly.blade.php).
// Báo cáo chi tiết, xuất Excel là chức năng "Theo dõi báo cáo" riêng (route quanly.bao-cao.*).
class TongQuanController extends Controller
{
    private const KY = ['hom-nay' => 'Hôm nay', '7-ngay' => '7 ngày', 'thang-nay' => 'Tháng này', '30-ngay' => '30 ngày'];
    private const DA_HUY = ['Chờ hoàn tiền', 'Đã hoàn tiền', 'Đã hủy không hoàn tiền'];

    public function index(Request $request)
    {
        // Kỳ đang xem và kỳ liền trước có cùng độ dài để so sánh
        $ky = array_key_exists($request->query('ky'), self::KY) ? $request->query('ky') : 'thang-nay';
        [$tu, $den] = match ($ky) {
            'hom-nay' => [today(), today()->endOfDay()],
            '7-ngay'  => [today()->subDays(6), today()->endOfDay()],
            '30-ngay' => [today()->subDays(29), today()->endOfDay()],
            default   => [today()->startOfMonth(), today()->endOfDay()],
        };
        $soNgay = $tu->diffInDays($den->copy()->startOfDay()) + 1;
        $tuTruoc = $tu->copy()->subDays($soNgay);
        $denTruoc = $tu->copy()->subSecond();

        $hienTai = $this->chiSo($tu, $den);
        $kyTruoc = $this->chiSo($tuTruoc, $denTruoc);

        return view('quan-ly.tong-quan', [
            'ky'        => $ky,
            'dsKy'      => self::KY,
            'tu'        => $tu,
            'den'       => $den,
            'chiSo'     => $hienTai,
            'thayDoi'   => collect($hienTai)->map(fn ($v, $k) => $this->phanTramThayDoi($v, $kyTruoc[$k])),
            'doanhThuNgay' => $this->doanhThuTheoNgay($tu, $den),
            'donTheoDanhMuc' => $this->donTheoDanhMuc($tu, $den),
            'trangThaiDon' => DonDatLich::whereBetween('ThoiGianDat', [$tu, $den])
                ->select('TrangThai', DB::raw('COUNT(*) as so'))->groupBy('TrangThai')->orderByDesc('so')->pluck('so', 'TrangThai'),
            'topHoatDong' => $this->topHoatDong($tu, $den),
            'caSapToi'  => $this->caSapToi(),
            'canXuLy'   => $this->canXuLy(),
        ]);
    }

    // 4 chỉ số chính trong khoảng thời gian (theo thời gian đặt đơn)
    private function chiSo(Carbon $tu, Carbon $den): array
    {
        $don = DonDatLich::whereBetween('ThoiGianDat', [$tu, $den]);

        $tong = (clone $don)->count();
        $daTT = (clone $don)->where('TrangThai', 'Đã thanh toán');

        return [
            'doanh_thu' => (float) (clone $daTT)->sum('TongTien'),
            'so_don'    => $tong,
            'so_khach'  => (int) (clone $daTT)->sum(DB::raw('SLNguoiLon + SLTreEm')),
            'ty_le_huy' => $tong ? round((clone $don)->whereIn('TrangThai', self::DA_HUY)->count() * 100 / $tong, 1) : 0,
        ];
    }

    private function phanTramThayDoi(float $nay, float $truoc): ?float
    {
        return $truoc > 0 ? round(($nay - $truoc) * 100 / $truoc, 1) : null;
    }

    // Doanh thu từng ngày (ngày không có đơn vẫn hiện 0 để biểu đồ liền mạch)
    private function doanhThuTheoNgay(Carbon $tu, Carbon $den): array
    {
        $theoNgay = DonDatLich::whereBetween('ThoiGianDat', [$tu, $den])
            ->where('TrangThai', 'Đã thanh toán')
            ->select(DB::raw('DATE(ThoiGianDat) as ngay'), DB::raw('SUM(TongTien) as tien'), DB::raw('COUNT(*) as so'))
            ->groupBy('ngay')
            ->get()
            ->keyBy('ngay');

        $ketQua = ['nhan' => [], 'tien' => [], 'so' => []];
        foreach (CarbonPeriod::create($tu, $den->copy()->startOfDay()) as $ngay) {
            $dong = $theoNgay[$ngay->format('Y-m-d')] ?? null;
            $ketQua['nhan'][] = $ngay->format('d/m');
            $ketQua['tien'][] = (float) ($dong->tien ?? 0);
            $ketQua['so'][] = (int) ($dong->so ?? 0);
        }

        return $ketQua;
    }

    // Số đơn theo danh mục trải nghiệm
    private function donTheoDanhMuc(Carbon $tu, Carbon $den)
    {
        return DB::table('don_dat_lich as d')
            ->join('lich_trai_nghiem as l', 'l.MaLich', '=', 'd.MaLich')
            ->join('hd_trai_nghiem as h', 'h.MaTN', '=', 'l.MaTN')
            ->join('dm_trai_nghiem as m', 'm.MaDM', '=', 'h.MaDM')
            ->whereBetween('d.ThoiGianDat', [$tu, $den])
            ->select('m.TenDM', DB::raw('COUNT(*) as so'))
            ->groupBy('m.MaDM', 'm.TenDM')
            ->orderByDesc('so')
            ->get();
    }

    // Top 5 hoạt động có nhiều đơn đã thanh toán nhất
    private function topHoatDong(Carbon $tu, Carbon $den)
    {
        return DB::table('don_dat_lich as d')
            ->join('lich_trai_nghiem as l', 'l.MaLich', '=', 'd.MaLich')
            ->join('hd_trai_nghiem as h', 'h.MaTN', '=', 'l.MaTN')
            ->leftJoin('dia_diem as dd', 'dd.MaDD', '=', 'h.MaDD')
            ->where('d.TrangThai', 'Đã thanh toán')
            ->whereBetween('d.ThoiGianDat', [$tu, $den])
            ->select(
                'h.MaTN', 'h.TenTN', 'h.HinhAnh', 'dd.TenTinh',
                DB::raw('COUNT(*) as so_don'),
                DB::raw('SUM(d.SLNguoiLon + d.SLTreEm) as so_khach'),
                DB::raw('SUM(d.TongTien) as doanh_thu'),
                DB::raw("(SELECT ROUND(AVG(SoSao), 1) FROM danh_gia g WHERE g.MaTN = h.MaTN AND g.TrangThai = 'Hiển thị') as sao")
            )
            ->groupBy('h.MaTN', 'h.TenTN', 'h.HinhAnh', 'dd.TenTinh')
            ->orderByDesc('so_don')
            ->limit(5)
            ->get();
    }

    // Ca diễn ra trong 7 ngày tới kèm số chỗ đã đặt
    private function caSapToi()
    {
        return LichTraiNghiem::with(['hoatDong', 'huongDanVien'])
            ->withSum(['donDatLichs as da_dat_nl' => fn ($q) => $q->whereIn('TrangThai', ['Đã thanh toán', 'Chờ thanh toán'])], 'SLNguoiLon')
            ->withSum(['donDatLichs as da_dat_te' => fn ($q) => $q->whereIn('TrangThai', ['Đã thanh toán', 'Chờ thanh toán'])], 'SLTreEm')
            ->whereBetween('NgayDienRa', [today(), today()->addDays(6)])
            ->where('TrangThai', '!=', 'Đã hủy')
            ->orderBy('NgayDienRa')->orderBy('GioBD')
            ->limit(8)
            ->get();
    }

    // Các việc quản lý cần để ý (mỗi mục dẫn tới trang xử lý nếu trang đó đã có)
    private function canXuLy(): array
    {
        $caSapToi = LichTraiNghiem::whereDate('NgayDienRa', '>=', today())->where('TrangThai', '!=', 'Đã hủy');

        return [
            [
                'so'    => (clone $caSapToi)->whereHas('huongDanVien', fn ($q) => $q->where('TrangThai', 'Ngừng hoạt động'))->count(),
                'tieu_de' => 'Ca do HDV đã ngừng hoạt động phụ trách',
                'mo_ta' => 'Cần đổi hướng dẫn viên trong Lịch tổ chức',
                'route' => 'quanly.lich-to-chuc.index', 'mau' => 'do',
            ],
            [
                'so'    => (clone $caSapToi)->whereBetween('NgayDienRa', [today(), today()->addDays(6)])->where('TrangThai', 'Hết chỗ')->count(),
                'tieu_de' => 'Ca hết chỗ trong 7 ngày tới',
                'mo_ta' => 'Cân nhắc mở thêm ca cho khách',
                'route' => 'quanly.lich-to-chuc.index', 'mau' => 'vang',
            ],
            [
                'so'    => KhuyenMai::where('TrangThai', 'Đang áp dụng')->whereBetween('NgayKT', [now(), now()->addDays(7)])->count(),
                'tieu_de' => 'Khuyến mãi hết hạn trong 7 ngày',
                'mo_ta' => 'Gia hạn hoặc tạo chương trình mới',
                'route' => 'quanly.khuyen-mai.index', 'mau' => 'vang',
            ],
            [
                'so'    => DonDatLich::where('TrangThai', 'Chờ hoàn tiền')->count(),
                'tieu_de' => 'Đơn đang chờ hoàn tiền',
                'mo_ta' => 'Nhân viên xử lý hoàn tiền cho khách',
                'route' => null, 'mau' => 'xanh',
            ],
        ];
    }
}
