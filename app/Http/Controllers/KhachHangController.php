<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\DonDatLich;
use App\Models\LichTraiNghiem;
use App\Models\GDHoanTien;
use App\Models\TinNhan;
use App\Models\NhanVien;
use App\Models\DanhGia;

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
        $daDat = DonDatLich::where('MaLich', $lich->MaLich)
            ->whereNotIn('TrangThai', ['Đã hủy', 'Chờ hoàn tiền', 'Đã hoàn tiền'])
            ->selectRaw('COALESCE(SUM(SLNguoiLon + SLTreEm), 0) as tong_khach')
            ->value('tong_khach');

        return max(0, $lich->SoChoToiDa - $daDat);
    }

    // ================= 1. HỒ SƠ CÁ NHÂN & ĐỔI MẬT KHẨU (K09) =================
    public function hoSo()
    {
        $kh = $this->getKhachHang();

        // Thống kê nhanh hiển thị ở 3 thẻ dưới cùng trang Hồ sơ (giống K09)
        $tongDon = DonDatLich::where('MaKH', $kh->MaKH)->count();
        $daThamGia = DonDatLich::where('MaKH', $kh->MaKH)->where('TrangThai', 'Đã tham gia')->count();
        $tongDanhGia = DanhGia::where('MaKH', $kh->MaKH)->count();

        return view('client.account.profile', compact('kh', 'tongDon', 'daThamGia', 'tongDanhGia'));
    }

    public function capNhatHoSo(Request $request)
    {
        $kh = $this->getKhachHang();

        $request->validate([
            'HoTen' => 'required|string|max:50',
            'SDT'   => ['required', 'regex:/^0[0-9]{9}$/'],
        ], [
            'HoTen.required' => 'Vui lòng nhập họ và tên.',
            'SDT.required'   => 'Vui lòng nhập số điện thoại.',
            'SDT.regex'      => 'Số điện thoại phải gồm 10 chữ số, bắt đầu bằng số 0.',
        ]);

        $kh->HoTen = $request->HoTen;
        $kh->SDT   = $request->SDT;
        $kh->save();

        return back()->with('thanh_cong', 'Cập nhật thông tin hồ sơ thành công!');
    }

    public function doiMatKhau(Request $request)
    {
        $kh = $this->getKhachHang();

        $request->validate([
            'MatKhauCu'      => 'required',
            'MatKhauMoi'     => ['required', 'min:8', 'max:50', 'regex:/[A-Za-z]/', 'regex:/[0-9]/'],
            'NhapLaiMatKhau' => 'required|same:MatKhauMoi',
        ], [
            'MatKhauCu.required'      => 'Vui lòng nhập mật khẩu hiện tại.',
            'MatKhauMoi.required'     => 'Vui lòng nhập mật khẩu mới.',
            'MatKhauMoi.min'          => 'Mật khẩu mới phải từ 8 ký tự trở lên, gồm cả chữ và số.',
            'MatKhauMoi.regex'        => 'Mật khẩu mới phải bao gồm cả chữ và số.',
            'NhapLaiMatKhau.same'     => 'Mật khẩu nhập lại không khớp.',
        ]);

        // Kiểm tra mật khẩu cũ bằng Hash::check
        if (!Hash::check($request->MatKhauCu, $kh->MatKhau)) {
            return back()->withErrors(['MatKhauCu' => 'Mật khẩu hiện tại không chính xác!']);
        }

        $kh->MatKhau = Hash::make($request->MatKhauMoi);
        $kh->save();

        return back()->with('thanh_cong', 'Đổi mật khẩu thành công!');
    }

    // ================= 2. QUẢN LÝ "ĐƠN ĐẶT LỊCH CỦA TÔI" =================
    public function donDatLich(Request $request)
    {
        $kh = $this->getKhachHang();
        $trangThai = $request->get('trang_thai', 'tat-ca');
        $tuKhoa = $request->get('q');

        // Đếm số lượng đơn theo từng tab trạng thái
        $demTatCa = DonDatLich::where('MaKH', $kh->MaKH)->count();
        $demChoTT = DonDatLich::where('MaKH', $kh->MaKH)->where('TrangThai', 'Chờ thanh toán')->count();
        $demSapDienRa = DonDatLich::where('MaKH', $kh->MaKH)->whereIn('TrangThai', ['Đã thanh toán', 'Sắp diễn ra'])->count();
        $demDaThamGia = DonDatLich::where('MaKH', $kh->MaKH)->where('TrangThai', 'Đã tham gia')->count();
        $demDaHuy = DonDatLich::where('MaKH', $kh->MaKH)->whereIn('TrangThai', ['Đã hủy', 'Chờ hoàn tiền', 'Đã hoàn tiền'])->count();

        // Truy vấn danh sách đơn kèm quan hệ Lịch, Hoạt động, Địa điểm, Hướng dẫn viên, Hoàn tiền
        $query = DonDatLich::with([
            'lich.hoatDong.diaDiem',
            'lich.huongDanVien',
            'hoanTien'
        ])->where('MaKH', $kh->MaKH);

        // Lọc theo Tab
        if ($trangThai === 'cho-thanh-toan') {
            $query->where('TrangThai', 'Chờ thanh toán');
        } elseif ($trangThai === 'sap-dien-ra') {
            $query->whereIn('TrangThai', ['Đã thanh toán', 'Sắp diễn ra']);
        } elseif ($trangThai === 'da-tham-gia') {
            $query->where('TrangThai', 'Đã tham gia');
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

        return view('client.account.bookings', compact(
            'kh', 'danhSachDon', 'trangThai', 'tuKhoa',
            'demTatCa', 'demChoTT', 'demSapDienRa', 'demDaThamGia', 'demDaHuy',
            'lichThayThe'
        ));
    }

    // ================= 3A. ĐỔI LỊCH TRẢI NGHIỆM (K15) =================
    public function doiLich(Request $request, $maDon)
    {
        $kh = $this->getKhachHang();
        $don = DonDatLich::with('lich')->where('MaKH', $kh->MaKH)->where('MaDon', $maDon)->firstOrFail();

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
        $lichMoi = LichTraiNghiem::findOrFail($request->MaLichMoi);
        $soKhachCuaDon = $don->SLNguoiLon + $don->SLTreEm;
        $choTrongMoi = self::tinhChoTrong($lichMoi);

        if ($choTrongMoi < $soKhachCuaDon) {
            return back()->with('loi', 'Ca mới đã hết chỗ hoặc không đủ ' . $soKhachCuaDon . ' chỗ trống!');
        }

        // Cập nhật sang lịch mới (Ca cũ tự động được cộng lại chỗ trống)
        $don->MaLich = $lichMoi->MaLich;
        $don->save();

        return back()->with('thanh_cong', 'Đổi lịch trải nghiệm thành công! Mã vé của bạn đã được cập nhật sang ca mới.');
    }

    // ================= 3B. HỦY LỊCH & HOÀN TIỀN (K14) =================
    public function huyLich(Request $request, $maDon)
    {
        $kh = $this->getKhachHang();
        $don = DonDatLich::with('lich')->where('MaKH', $kh->MaKH)->where('MaDon', $maDon)->firstOrFail();

        $request->validate([
            'LyDoHuy' => 'required|string|max:255',
            'MoTaThem' => 'nullable|string|max:500',
        ], [
            'LyDoHuy.required' => 'Vui lòng chọn lý do hủy lịch.',
        ]);

        // Kiểm tra điều kiện thời gian: cho phép hủy trước ngày diễn ra (ví dụ trước 7 ngày được hoàn 100%, dưới 7 ngày vẫn cho hủy hoặc cảnh báo tùy quy định)
        $ngayDienRa = Carbon::parse($don->lich->NgayDienRa);
        if ($ngayDienRa->isPast()) {
            return back()->with('loi', 'Không thể hủy trải nghiệm đã diễn ra!');
        }

        $lyDoDayDu = $request->LyDoHuy . ($request->MoTaThem ? ' - ' . $request->MoTaThem : '');
        $don->LyDoHuy = $lyDoDayDu;

        // Nếu đơn ĐÃ THANH TOÁN -> chuyển sang 'Chờ hoàn tiền' và tạo bản ghi ở gd_hoan_tien
        if ($don->ThoiGianTT !== null || in_array($don->TrangThai, ['Đã thanh toán', 'Sắp diễn ra'])) {
            $don->TrangThai = 'Chờ hoàn tiền';
            $don->save();

            // Tạo giao dịch hoàn tiền (tránh tạo trùng nếu đã có)
            GDHoanTien::firstOrCreate(
                ['MaDon' => $don->MaDon],
                [
                    'MaNV'       => NhanVien::first()?->MaNV,
                    'SoTienHoan' => $don->TongTien,
                    'MaGDHoan'   => 'HT-' . date('Ymd') . '-' . strtoupper(Str::random(5)),
                    'TGHoanTien' => null, // Nhân viên sẽ cập nhật thời gian hoàn thực tế khi chuyển khoản xong
                ]
            );

            return back()->with('thanh_cong', 'Đã hủy lịch thành công! Đơn chuyển sang trạng thái Chờ hoàn tiền (' . number_format($don->TongTien, 0, ',', '.') . 'đ).');
        }

        // Nếu đơn CHƯA THANH TOÁN -> hủy trực tiếp
        $don->TrangThai = 'Đã hủy';
        $don->save();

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

        return view('client.account.support', compact('kh', 'lichSuTinNhan'));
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
            'MaNV'     => NhanVien::first()?->MaNV,
            'NguoiGui' => 'Khách hàng',
            'NoiDung'  => $request->NoiDung,
            'ThoiGian' => now(),
        ]);

        return back()->with('thanh_cong', 'Đã gửi yêu cầu hỗ trợ tới bộ phận CSKH!');
    }
}