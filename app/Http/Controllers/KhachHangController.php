<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\DanhGia;
use App\Models\DonDatLich;
use App\Models\LichTraiNghiem;
use App\Models\GDHoanTien;
use App\Models\TinNhan;
use App\Models\NhanVien;

class KhachHangController extends Controller
{
    // Hàm lấy thông tin khách hàng đang đăng nhập
    private function getKhachHang()
    {
        return Auth::guard('web')->user();
    }

    // Hàm tính số chỗ còn trống của 1 lịch trải nghiệm
    public static function tinhChoTrong($lich)
    {
        return max(0, (int) $lich->SoChoToiDa - $lich->soChoDaDat());
    }

    // ================= HỒ SƠ CÁ NHÂN & ĐỔI MẬT KHẨU =================
   public function hoSo()
{
    $kh = Auth::guard('web')->user();

    $soLuotDatLich = DonDatLich::where('MaKH', $kh->MaKH)->count();
    $soDaThamGia = DonDatLich::where('MaKH', $kh->MaKH)
    ->whereIn('TrangThai', ['Đã check-in', 'Đã checkin'])
    ->count();
    $soDanhGiaDaViet = DanhGia::where('MaKH', $kh->MaKH)->count();

    return view('khach-hang.tai-khoan.ho-so', [
        'nguoiDung'       => $kh,
        'khachHang'       => $kh,
        'soLuotDatLich'   => $soLuotDatLich,
        'soDaThamGia'     => $soDaThamGia,
        'soDanhGiaDaViet' => $soDanhGiaDaViet,
    ]);
}

    public function danhSachDanhGia()
    {
        $kh = Auth::guard('web')->user();

        $danhSachDanhGia = DanhGia::with('hoatDong')
            ->where('MaKH', $kh->MaKH)
            ->orderByDesc('TGDanhGia')
            ->get();

        return view('khach-hang.tai-khoan.danh-gia', compact('danhSachDanhGia'));
    }

    // ================= 2. QUẢN LÝ "ĐƠN ĐẶT LỊCH CỦA TÔI" =================
    public function donDatLich(Request $request)
    {
        $kh = $this->getKhachHang();
        $trangThai = $request->get('trang_thai', 'tat-ca');
        $tuKhoa = $request->get('q');

        // 1. Phần đếm số lượng cho các tab (dùng TRIM + LOWER để không bao giờ trượt do hoa/thường hay khoảng trắng)
        $demTatCa = DonDatLich::where('MaKH', $kh->MaKH)->count();

        $demChoTT = DonDatLich::where('MaKH', $kh->MaKH)
            ->where('TrangThai', 'Chờ thanh toán')
            ->count();

        $demSapDienRa = DonDatLich::where('MaKH', $kh->MaKH)
            ->whereIn('TrangThai', ['Đã thanh toán', 'Sắp diễn ra'])
            ->count();

        $demDaThamGia = DonDatLich::where('MaKH', $kh->MaKH)
            ->whereRaw("LOWER(TRIM(TrangThai)) IN ('đã check-in', 'đã checkin', 'đã tham gia')")
            ->count();

        $demDaHuy = DonDatLich::where('MaKH', $kh->MaKH)
            ->whereIn('TrangThai', ['Đã hủy', 'Chờ hoàn tiền', 'Đã hoàn tiền'])
            ->count();

        // Truy vấn danh sách đơn kèm quan hệ Lịch, Hoạt động, Địa điểm, Hướng dẫn viên, Hoàn tiền
        $query = DonDatLich::with([
            'lich.hoatDong.diaDiem',
            'lich.huongDanVien',
            'lichDeXuat.huongDanVien',
            'lichDeXuat.hoatDong.diaDiem',
            'hoanTien'
        ])->where('MaKH', $kh->MaKH);

        // Lọc theo Tab
        if ($trangThai === 'cho-thanh-toan') {
            $query->where('TrangThai', 'Chờ thanh toán');
        } elseif ($trangThai === 'sap-dien-ra') {
            $query->whereIn('TrangThai', ['Đã thanh toán', 'Sắp diễn ra']);
        } elseif ($trangThai === 'da-tham-gia' || $trangThai === 'da-checkin') {
            $query->whereRaw("LOWER(TRIM(TrangThai)) IN ('đã check-in', 'đã checkin', 'đã tham gia')");
        } elseif ($trangThai === 'da-huy') {
            $query->whereIn('TrangThai', ['Đã hủy', 'Chờ hoàn tiền', 'Đã hoàn tiền']);
        }

        // Tìm kiếm theo Mã vé hoặc Tên trải nghiệm
        if (!empty($tuKhoa)) {
            $query->where(function ($q) use ($tuKhoa) {
                $q->where('MaVe', 'like', "%$tuKhoa%")
                  ->orWhereHas('lich.hoatDong', function ($q2) use ($tuKhoa) {
                      $q2->where('TenTN', 'like', "%$tuKhoa%");
                  });
            });
        }

        $danhSachDon = $query->orderByDesc('ThoiGianDat')->get();

        // Lấy các lịch sắp tới cùng hoạt động để phục vụ Modal Đổi lịch (K15)
        $lichThayThe = [];
        foreach ($danhSachDon as $don) {
            if ($don->lich) {
                $cacLich = LichTraiNghiem::with('huongDanVien')
                    ->where('MaTN', $don->lich->MaTN)
                    ->where('MaLich', '!=', $don->MaLich)
                    ->whereDate('NgayDienRa', '>=', Carbon::today())
                    ->orderBy('NgayDienRa')
                    ->orderBy('GioBD')
                    ->get();

                foreach ($cacLich as $l) {
                    $l->cho_trong = self::tinhChoTrong($l);
                }
                $lichThayThe[$don->MaDon] = $cacLich;
            }
        }

        return view('khach-hang.tai-khoan.lich-da-dat', compact(
            'kh', 'danhSachDon', 'trangThai', 'tuKhoa',
            'demTatCa', 'demChoTT', 'demSapDienRa', 'demDaThamGia', 'demDaHuy',
            'lichThayThe'
        ));
    }

    // ================= 3A. ĐỔI LỊCH TRẢI NGHIỆM (K15) =================
    public function phanHoiLichDeXuat(Request $request, int $maDon)
    {
        $quyetDinh = $request->validate(['phan_hoi' => 'required|in:dong-y,tu-choi'])['phan_hoi'];

        return DB::transaction(function () use ($maDon, $quyetDinh) {
            $don = DonDatLich::where('MaKH', Auth::guard('web')->id())
                ->whereKey($maDon)->lockForUpdate()->firstOrFail();

            if ($don->TrangThaiXacNhanDoi !== 'ChoXacNhan' || $don->TGCheckin !== null
                || !in_array($don->TrangThai, ['Chờ thanh toán', 'Đã thanh toán', 'Sắp diễn ra'], true)) {
                return back()->with('loi', 'Đơn không còn đề xuất lịch chờ phản hồi.');
            }

            $lichMoi = LichTraiNghiem::whereKey($don->MaLichDeXuat)->lockForUpdate()->first();
            $lichCu = $don->lich;

            if ($quyetDinh === 'dong-y') {
                if (!$lichMoi || !in_array($lichMoi->TrangThai, ['Còn chỗ', 'Hết chỗ'], true)
                    || Carbon::parse($lichMoi->NgayDienRa->toDateString() . ' ' . $lichMoi->GioBD)->lte(now())
                    || $lichMoi->soChoDaDat() > $lichMoi->SoChoToiDa) {
                    return back()->with('loi', 'Ca đề xuất đã bắt đầu hoặc không còn đủ chỗ. Bạn vẫn có thể từ chối.');
                }

                $don->MaLich = $lichMoi->MaLich;
                $don->TrangThaiXacNhanDoi = 'DaDongY';
            } else {
                $daThanhToan = $don->ThoiGianTT !== null || $don->TrangThai !== 'Chờ thanh toán';
                $don->TrangThai = $daThanhToan ? 'Chờ hoàn tiền' : 'Đã hủy';
                $don->TrangThaiXacNhanDoi = 'DaTuChoi';
                $don->LyDoHuy = 'Khách hàng từ chối lịch được đề xuất.';
            }

            $don->save();
            $lichCu?->syncAvailabilityStatus();
            $lichMoi?->syncAvailabilityStatus();

            return back()->with('thanh_cong', $quyetDinh === 'dong-y'
                ? 'Đã đồng ý với lịch mới. Thông tin vé đã được cập nhật.'
                : 'Đã từ chối lịch đề xuất. Trạng thái đơn: ' . $don->TrangThai . '.');
        });
    }

    public function doiLich(Request $request, $maDon)
    {
        $kh = $this->getKhachHang();
        $don = DonDatLich::with('lich')->where('MaKH', $kh->MaKH)->where('MaDon', $maDon)->firstOrFail();

        if ($don->TrangThaiXacNhanDoi === 'ChoXacNhan') {
            return back()->with('loi', 'Vui lòng phản hồi đề xuất lịch trước.');
        }


        if (!in_array($don->TrangThai, ['Chờ thanh toán', 'Đã thanh toán', 'Sắp diễn ra'], true)) {
            return back()->with('loi', 'Đơn ở trạng thái "' . $don->TrangThai . '" nên không thể đổi lịch.');
        }

        $request->validate([
            'MaLichMoi' => 'required|exists:lich_trai_nghiem,MaLich',
        ], [
            'MaLichMoi.required' => 'Vui lòng chọn ca trải nghiệm mới muốn đổi sang.',
        ]);

        // Kiểm tra điều kiện thời gian: chỉ được đổi trước ngày diễn ra ít nhất 2 ngày (48h)
        $ngayDienRaCu = Carbon::parse($don->lich->NgayDienRa);
        if (Carbon::now()->diffInDays($ngayDienRaCu, false) < 2) {
            return back()->with('loi', 'Chỉ hỗ trợ đổi lịch trước ngày diễn ra ít nhất 2 ngày!');
        }

        // Kiểm tra số chỗ trống của ca mới
        $lichCu = $don->lich;
        $lichMoi = LichTraiNghiem::findOrFail($request->MaLichMoi);
        $lichMoi->syncAvailabilityStatus();
        if (in_array($lichMoi->TrangThai, ['Đã hủy', 'Đã dời'], true)) {
            return back()->with('loi', 'Ca mới không còn nhận đổi lịch.');
        }

        // Ca mới phải cùng hoạt động, khác ca hiện tại và cũng còn ít nhất 2 ngày nữa mới diễn ra
        if ((int) $lichMoi->MaTN !== (int) $lichCu?->MaTN || (int) $lichMoi->MaLich === (int) $lichCu?->MaLich) {
            return back()->with('loi', 'Chỉ được đổi sang một ca khác của cùng hoạt động trải nghiệm.');
        }
        if (Carbon::now()->diffInDays(Carbon::parse($lichMoi->NgayDienRa), false) < 2) {
            return back()->with('loi', 'Ca mới phải diễn ra sau thời điểm hiện tại ít nhất 2 ngày.');
        }

        $soKhachCuaDon = $don->SLNguoiLon + $don->SLTreEm;
        $choTrongMoi = self::tinhChoTrong($lichMoi);

        if ($choTrongMoi < $soKhachCuaDon) {
            return back()->with('loi', 'Ca mới đã hết chỗ hoặc không đủ ' . $soKhachCuaDon . ' chỗ trống!');
        }

        // Cập nhật sang lịch mới (Ca cũ tự động được cộng lại chỗ trống)
        $don->MaLich = $lichMoi->MaLich;
        $don->save();
        $lichCu?->syncAvailabilityStatus();
        $lichMoi->syncAvailabilityStatus();

        return back()->with('thanh_cong', 'Đổi lịch trải nghiệm thành công! Mã vé của bạn đã được cập nhật sang ca mới.');
    }

    // ================= 3B. HỦY LỊCH & HOÀN TIỀN (K14) =================
    public function huyLich(Request $request, $maDon)
    {
        $kh = $this->getKhachHang();
        $don = DonDatLich::with('lich')->where('MaKH', $kh->MaKH)->where('MaDon', $maDon)->firstOrFail();

        if ($don->TrangThaiXacNhanDoi === 'ChoXacNhan') {
            return back()->with('loi', 'Vui lòng phản hồi đề xuất lịch trước.');
        }


        $request->validate([
            'LyDoHuy' => 'required|string|max:255',
            'MoTaThem' => 'nullable|string|max:500',
        ], [
            'LyDoHuy.required' => 'Vui lòng chọn lý do hủy lịch.',
        ]);

        // Chỉ hủy được đơn còn hiệu lực (chưa hủy, chưa hoàn tiền, chưa check-in...)
        if (!in_array($don->TrangThai, ['Chờ thanh toán', 'Đã thanh toán', 'Sắp diễn ra'], true)) {
            return back()->with('loi', 'Đơn ở trạng thái "' . $don->TrangThai . '" nên không thể hủy.');
        }

        // 1. Kiểm tra trước ngày diễn ra ít nhất 2 ngày (48 giờ)
        $ngayDienRa = Carbon::parse($don->lich->NgayDienRa);
        if (Carbon::now()->diffInDays($ngayDienRa, false) < 2) {
            return back()->with('loi', 'Không thể hủy lịch khi còn dưới 2 ngày trước ngày diễn ra hoạt động!');
        }

        // 2. Kiểm tra điều kiện 24 tiếng kể từ thời điểm đặt lịch (ThoiGianDat)
        $qua24Gio = Carbon::parse($don->ThoiGianDat)->diffInHours(now()) >= 24;
        if ($qua24Gio) {
            return back()->with('loi', 'Đã quá 24 giờ kể từ lúc đặt lịch nên không được phép hủy/hoàn tiền!');
        }

        $lyDoDayDu = $request->LyDoHuy . ($request->MoTaThem ? ' - ' . $request->MoTaThem : '');
        $don->LyDoHuy = $lyDoDayDu;

        // Nếu đơn ĐÃ THANH TOÁN (và trong vòng 24h) -> chuyển sang 'Chờ hoàn tiền' (chỉ cập nhật bảng don_dat_lich)
        if ($don->ThoiGianTT !== null || in_array($don->TrangThai, ['Đã thanh toán', 'Sắp diễn ra'])) {
            $don->TrangThai = 'Chờ hoàn tiền';
            $don->save();
            $don->lich?->syncAvailabilityStatus();

            return back()->with('thanh_cong', 'Đã hủy lịch thành công! Đơn chuyển sang trạng thái Chờ hoàn tiền (' . number_format($don->TongTien, 0, ',', '.') . 'đ).');
        }

        // Nếu đơn CHƯA THANH TOÁN -> hủy trực tiếp
        $don->TrangThai = 'Đã hủy';
        $don->save();
        $don->lich?->syncAvailabilityStatus();

        return back()->with('thanh_cong', 'Đã hủy đơn đặt lịch thành công!');
    }
    // ================= 4 & 5. HỘP THƯ HỖ TRỢ & LỊCH SỬ PHẢN HỒI (K17) =================
    public function hoTro()
    {
        $kh = $this->getKhachHang();

        $lichSuTinNhan = TinNhan::with('nhanVien')
            ->where('MaKH', $kh->MaKH)
            ->orderBy('ThoiGian', 'asc')
            ->get();

        return view('khach-hang.tai-khoan.ho-tro', compact('kh', 'lichSuTinNhan'));
    }

   public function guiTinNhan(Request $request)
    {
        $request->validate([
            'NoiDung' => 'required|string|max:1000',
        ], [
            'NoiDung.required' => 'Vui lòng nhập nội dung câu hỏi hoặc yêu cầu hỗ trợ.',
        ]);

        TinNhan::create([
            'MaKH'     => $this->getKhachHang()->MaKH,
            'MaNV'     => null,
            'NguoiGui' => 'Khách hàng',
            'NoiDung'  => $request->NoiDung,
            'ThoiGian' => now(),
        ]);

        return back()->with('thanh_cong', 'Đã gửi yêu cầu hỗ trợ tới bộ phận CSKH!');
    }
}