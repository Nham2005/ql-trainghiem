<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DMTraiNghiem;
use App\Models\HDTraiNghiem;
use App\Models\LichTraiNghiem;
use App\Models\DiaDiem;
use App\Models\DanhGia;
use App\Models\TinTuc;
use App\Models\KhuyenMai;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // 1. Lấy danh sách danh mục kèm đếm số lượng hoạt động
        $danhMucs = DMTraiNghiem::withCount('hoatDongs')->take(6)->get();

        // 2. Lấy 8 trải nghiệm nổi bật (kèm danh mục, địa điểm, đánh giá để hiển thị)
        // Chỉ hiện hoạt động đang mở bán (Quản lý "Tạm ngưng" thì ẩn khỏi trang chủ)
        $query = HDTraiNghiem::with(['danhMuc', 'diaDiem', 'danhGias'])
            ->where('TrangThai', 'Đang mở');

        // Nếu người dùng bấm lọc theo danh mục hoặc tìm kiếm trên trang chủ
        if ($request->filled('danh_muc')) {
            $query->where('MaDM', $request->danh_muc);
        }
        if ($request->filled('dia_diem')) {
            $tuKhoa = $request->dia_diem;
            $query->whereHas('diaDiem', function ($q) use ($tuKhoa) {
                $q->where('TenTinh', 'like', "%$tuKhoa%")
                  ->orWhere('TenDD', 'like', "%$tuKhoa%");
            });
        }

        // Lọc theo ngày: chỉ lấy hoạt động có ca tổ chức (chưa hủy / dời) vào đúng ngày khách chọn
        $ngay = $request->query('ngay');
        if (is_string($ngay) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $ngay) && strtotime($ngay) !== false) {
            $query->whereHas('lichs', function ($q) use ($ngay) {
                $q->whereDate('NgayDienRa', $ngay)
                  ->whereNotIn('TrangThai', ['Đã hủy', 'Đã dời']);
            });
        }

        $traiNghiems = $query->take(8)->get();

        // 3. Lấy 5 địa điểm / vùng miền kèm đếm số hoạt động
        $diaDiems = DiaDiem::withCount('hoatDongs')->take(5)->get();

        // 4. Lấy 3 đánh giá 5 sao mới nhất của khách hàng
        $danhGias = DanhGia::with(['khachHang', 'hoatDong'])
            ->where('SoSao', '>=', 4)
            ->take(3)
            ->get();

        // 5. Lấy 3 tin tức / câu chuyện làng nghề
        //    (bài hẹn ngày đăng trong tương lai chưa hiện)
        $tinTucs = TinTuc::with('danhMuc')
            ->where('NgayTao', '<=', now())
            ->orderByDesc('NgayTao')
            ->take(3)
            ->get();

        // 6. Lấy 1 khuyến mãi đang áp dụng (còn hạn), mã sắp hết hạn ưu tiên trước
        $khuyenMai = KhuyenMai::where('TrangThai', 'Đang áp dụng')
            ->where('NgayBD', '<=', now())
            ->where('NgayKT', '>=', now())
            ->orderBy('NgayKT')
            ->first();

        return view('khach-hang.trang-chu', compact(
            'danhMucs',
            'traiNghiems',
            'diaDiems',
            'danhGias',
            'tinTucs',
            'khuyenMai'
        ));
    }
    public function chiTietTraiNghiem($id)
{
    // 1. Lấy hoạt động trải nghiệm kèm danh mục, địa điểm và đánh giá đã duyệt ('Hiển thị')
    $traiNghiem = HDTraiNghiem::with([
        'danhMuc',
        'diaDiem',
        'danhGias' => function ($q) {
            $q->with('khachHang')
              ->where('TrangThai', 'Hiển thị')
              ->orderBy('TGDanhGia', 'desc');
        }
    ])->findOrFail($id);

    // 2. Lấy các ca khởi hành của trải nghiệm này (sắp xếp theo ngày diễn ra)
    $lichTrinhs = LichTraiNghiem::with(['huongDanVien', 'donDatLichs'])
        ->where('MaTN', $id)
        ->where('TrangThai', '!=', 'Đã hủy')
        ->orderBy('NgayDienRa', 'asc')
        ->orderBy('GioBD', 'asc')
        ->get()
        ->map(function ($lich) {
            // Tính số chỗ đã đặt (các đơn không bị hủy/hoàn tiền)
            $daDat = $lich->donDatLichs
                ->whereIn('TrangThai', ['Đã thanh toán', 'Chờ thanh toán'])
                ->sum(fn($d) => $d->SLNguoiLon + $d->SLTreEm);
            $lich->so_cho_con = max(0, $lich->SoChoToiDa - $daDat);
            return $lich;
        });

    // Lấy danh sách hướng dẫn viên tham gia hướng dẫn trải nghiệm này
    $huongDanViens = $lichTrinhs->pluck('huongDanVien')->filter()->unique('MaHDV');

    // 3. Lấy 4 trải nghiệm tương tự đang mở
    $traiNghiemTuongTus = HDTraiNghiem::with(['danhMuc', 'diaDiem', 'danhGias' => function ($q) {
            $q->where('TrangThai', 'Hiển thị');
        }])
        ->where('TrangThai', 'Đang mở')
        ->where('MaDM', $traiNghiem->MaDM)
        ->where('MaTN', '!=', $id)
        ->take(4)
        ->get();

    if ($traiNghiemTuongTus->count() < 4) {
        $daCoIds = $traiNghiemTuongTus->pluck('MaTN')->push($id);
        $boSung = HDTraiNghiem::with(['danhMuc', 'diaDiem', 'danhGias' => function ($q) {
                $q->where('TrangThai', 'Hiển thị');
            }])
            ->where('TrangThai', 'Đang mở')
            ->whereNotIn('MaTN', $daCoIds)
            ->take(4 - $traiNghiemTuongTus->count())
            ->get();
        $traiNghiemTuongTus = $traiNghiemTuongTus->merge($boSung);
    }

    return view('khach-hang.chi-tiet-trai-nghiem', compact(
        'traiNghiem',
        'lichTrinhs',
        'huongDanViens',
        'traiNghiemTuongTus'
    ));
}
}