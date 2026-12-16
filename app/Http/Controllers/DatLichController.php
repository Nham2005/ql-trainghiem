<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\HDTraiNghiem;
use App\Models\LichTraiNghiem;
use App\Models\KhuyenMai;
use App\Models\DonDatLich;
use App\Models\DanhGia;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatLichController extends Controller
{
    // ================= 3. FORM ĐẶT LỊCH & KIỂM TRA MÃ KHUYẾN MÃI =================
    public function hienThiForm(Request $request, $maTN)
    {
        $traiNghiem = HDTraiNghiem::with(['danhMuc', 'diaDiem'])->findOrFail($maTN);

        // Hoạt động bị Quản lý "Tạm ngưng" thì không nhận đặt mới
        if ($traiNghiem->TrangThai !== 'Đang mở') {
            return redirect()->route('trainghiem.chitiet', $maTN)->with('loi', 'Hoạt động này đang tạm ngưng nhận đặt lịch.');
        }

        $cacLich = LichTraiNghiem::with('huongDanVien')
            ->where('MaTN', $maTN)
            ->whereIn('TrangThai', ['Còn chỗ', 'Hết chỗ'])
            ->whereDate('NgayDienRa', '>=', Carbon::today())
            ->orderBy('NgayDienRa')
            ->orderBy('GioBD')
            ->get();

        foreach ($cacLich as $lich) {
            $lich->syncAvailabilityStatus();
            $lich->cho_trong = KhachHangController::tinhChoTrong($lich);
        }

        // Hiện tất cả mã để khách thấy; mã chưa tới ngày / hết hạn / bị Quản lý kết thúc sớm sẽ bị làm mờ ở giao diện
        $dsKhuyenMai = KhuyenMai::orderBy('DonToiThieu', 'asc')->get();

        // Nhận đúng tham số MaLich từ trang chi tiết truyền sang
        $maLichChon = $request->get('MaLich', $request->get('ma_lich'));

        return view('khach-hang.dat-lich', compact('traiNghiem', 'cacLich', 'dsKhuyenMai', 'maLichChon'));
    }

    // Xử lý lưu đơn đặt lịch + áp dụng mã khuyến mãi
    public function luuDonDat(Request $request, $maTN)
    {
        $kh = Auth::guard('web')->user();
        $traiNghiem = HDTraiNghiem::findOrFail($maTN);

        if ($traiNghiem->TrangThai !== 'Đang mở') {
            return back()->withInput()->with('loi', 'Hoạt động này đang tạm ngưng nhận đặt lịch.');
        }

        $request->validate([
            'MaLich'     => 'required|exists:lich_trai_nghiem,MaLich',
            'SLNguoiLon' => 'required|integer|min:1|max:30',
            'SLTreEm'    => 'nullable|integer|min:0|max:30',
            'MaCode'     => 'nullable|string|max:50',
            'GhiChu'     => 'nullable|string|max:500',
        ], [
            'MaLich.required'     => 'Vui lòng chọn ngày và ca trải nghiệm.',
            'SLNguoiLon.required' => 'Vui lòng nhập số lượng người lớn (tối thiểu 1).',
        ]);

        $lich = LichTraiNghiem::findOrFail($request->MaLich);
        $lich->syncAvailabilityStatus();
        if (in_array($lich->TrangThai, ['Đã hủy', 'Đã dời'], true)) {
            return back()->withInput()->with('loi', 'Ca trải nghiệm này không còn nhận đặt chỗ.');
        }

        $slNguoiLon = (int) $request->SLNguoiLon;
        $slTreEm = (int) ($request->SLTreEm ?? 0);
        $tongKhach = $slNguoiLon + $slTreEm;

        // 1. Kiểm tra chỗ trống thực tế
        $choTrong = KhachHangController::tinhChoTrong($lich);
        if ($choTrong < $tongKhach) {
            return back()->withInput()->with('loi', "Ca này chỉ còn $choTrong chỗ trống, không đủ cho $tongKhach khách!");
        }

        // 2. Tính tiền tạm tính
        $giaNL = $traiNghiem->GiaNguoiLon;
        $giaTE = $traiNghiem->GiaTreEm ?? 0;
        $tamTinh = ($slNguoiLon * $giaNL) + ($slTreEm * $giaTE);

        // 3. Kiểm tra mã khuyến mãi (nếu khách nhập)
        $maKM = null;
        $tienGiam = 0;

        if ($request->filled('MaCode')) {
            $code = strtoupper(trim($request->MaCode));
            $km = KhuyenMai::where('MaCode', $code)->first();

            if (!$km) {
                return back()->withInput()->with('loi', "Mã khuyến mãi '$code' không tồn tại!");
            }

            // Kiểm tra trạng thái hoạt động (chấp nhận Đang áp dụng, Hoạt động, Đang diễn ra, Còn hiệu lực...)
            $trangThai = mb_strtolower(trim((string) ($km->TrangThai ?? '')));
            $trangThaiNgung = [
                'ngừng áp dụng', 'tạm ngừng', 'ngừng hoạt động', 'ngưng hoạt động',
                'hết hiệu lực', 'đã hủy', 'không hoạt động', '0', 'inactive', 'disabled'
            ];
            if ($trangThai !== '' && in_array($trangThai, $trangThaiNgung, true)) {
                return back()->withInput()->with('loi', "Mã khuyến mãi '$code' hiện không khả dụng!");
            }

            // Kiểm tra hạn sử dụng (tính hết 23:59:59 của NgayKT)
            $homNay = Carbon::now();
            if (($km->NgayBD && $homNay->lt($km->NgayBD)) || ($km->NgayKT && $homNay->gt($km->NgayKT->copy()->endOfDay()))) {
                return back()->withInput()->with('loi', "Mã khuyến mãi '$code' đã hết hạn hoặc chưa đến ngày áp dụng!");
            }

            // Kiểm tra trạng thái (Quản lý dùng 2 trạng thái: "Đang áp dụng" / "Hết hạn"; bấm "Kết thúc" sẽ thành "Hết hạn" ngay)
            if ($km->TrangThai !== 'Đang áp dụng') {
                return back()->withInput()->with('loi', "Mã khuyến mãi '$code' hiện không khả dụng!");
            }

            if ($tamTinh < ($km->DonToiThieu ?? 0)) {
                return back()->withInput()->with('loi', 'Đơn hàng tối thiểu ' . number_format($km->DonToiThieu, 0, ',', '.') . 'đ mới được áp dụng mã này!');
            }

            // Tính số tiền giảm (theo % hoặc theo số tiền cố định)
            if (!empty($km->PhanTramGiam) && $km->PhanTramGiam > 0) {
                $tienGiam = $tamTinh * ($km->PhanTramGiam / 100);
                if (!empty($km->GiamToiDa) && $km->GiamToiDa > 0) {
                    $tienGiam = min($tienGiam, $km->GiamToiDa);
                }
            } else {
                $tienGiam = $km->SoTienGiam ?? 0;
            }

            $tienGiam = min($tamTinh, max(0, round($tienGiam)));
            $maKM = $km->MaKM;
        }

        $tongTien = max(0, $tamTinh - $tienGiam);

        // 4. Tạo đơn đặt lịch ở trạng thái 'Chờ thanh toán'
        $don = DonDatLich::create([
            'MaVe'        => 'NV-' . date('Ymd') . '-' . strtoupper(Str::random(4)),
            'MaKH'        => $kh->MaKH,
            'MaLich'      => $lich->MaLich,
            'MaKM'        => $maKM,
            'SLNguoiLon'  => $slNguoiLon,
            'SLTreEm'     => $slTreEm,
            'GiaNguoiLon' => $giaNL,
            'GiaTreEm'    => $giaTE,
            'TongTien'    => $tongTien,
            'ThoiGianDat' => now(),
            'GhiChu'      => $request->GhiChu,
            'TrangThai'   => 'Chờ thanh toán',
        ]);
        $lich->syncAvailabilityStatus();

        return redirect()->route('thanhtoan.show', $don->MaDon);
    }

    // ================= 4. THANH TOÁN TRỰC TUYẾN (VNPAY SANDBOX & VIETQR) =================
    public function trangThanhToan($maDon)
    {
        $kh = Auth::guard('web')->user();
        $don = DonDatLich::with(['lich.hoatDong.diaDiem', 'lich.huongDanVien', 'khuyenMai'])
            ->where('MaKH', $kh->MaKH)
            ->where('MaDon', $maDon)
            ->firstOrFail();

        return view('khach-hang.thanh-toan', compact('don'));
    }

    // Tạo URL chuyển hướng sang cổng thanh toán thật VNPay Sandbox
    public function thanhToanVNPay(Request $request, $maDon)
    {
        $don = DonDatLich::where('MaKH', Auth::guard('web')->id())->where('MaDon', $maDon)->firstOrFail();

        // Cấu hình VNPay Sandbox (có thể đưa vào .env hoặc dùng thông số test chuẩn của VNPay)
        $vnp_TmnCode    = env('VNP_TMN_CODE', 'CGXZLS0Z');
        $vnp_HashSecret = env('VNP_HASH_SECRET', 'XNBCJFAKAZQSGTARRLGCHVZWCIOIGSHN');
        $vnp_Url        = 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html';
        $vnp_Returnurl  = route('thanhtoan.vnpay.return');

        $maVe = $don->MaVe ?: ('NV-' . $don->MaDon);
        $tenHD = $don->lich?->hoatDong?->TenTN ?? '';
        $tenHDSach = trim(preg_replace('/\s+/', ' ', preg_replace('/[^A-Za-z0-9 ]/', '', \Illuminate\Support\Str::ascii($tenHD))));

        $vnp_TxnRef    = $maVe . '_' . time(); 
        $vnp_OrderInfo = 'Thanh toan ve ' . $maVe;
        $vnp_Amount    = (int) $don->TongTien * 100; 
        $vnp_Locale    = 'vn';
        $vnp_IpAddr    = $request->ip();

        $inputData = [
            'vnp_Version'    => '2.1.0',
            'vnp_TmnCode'    => $vnp_TmnCode,
            'vnp_Amount'     => $vnp_Amount,
            'vnp_Command'    => 'pay',
            'vnp_CreateDate' => date('YmdHis'),
            'vnp_CurrCode'   => 'VND',
            'vnp_IpAddr'     => $vnp_IpAddr,
            'vnp_Locale'     => $vnp_Locale,
            'vnp_OrderInfo'  => $vnp_OrderInfo,
            'vnp_OrderType'  => 'other',
            'vnp_ReturnUrl'  => $vnp_Returnurl,
            'vnp_TxnRef'     => $vnp_TxnRef,
        ];

        ksort($inputData);
        $query = '';
        $hashdata = '';
        $i = 0;
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . '=' . urlencode($value);
            } else {
                $hashdata .= urlencode($key) . '=' . urlencode($value);
                $i = 1;
            }
            $query .= urlencode($key) . '=' . urlencode($value) . '&';
        }

        $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);
        $vnp_Url = $vnp_Url . '?' . $query . 'vnp_SecureHash=' . $vnpSecureHash;

        return redirect()->away($vnp_Url);
    }

    // Nhận kết quả VNPay trả về sau khi khách thanh toán xong
   public function ketQuaVNPay(Request $request)
    {
        $vnp_TxnRef = (string) $request->get('vnp_TxnRef', ''); // Dạng: NV-20261211-FYKN_timestamp
        $maVe = str_contains($vnp_TxnRef, '_')
            ? substr($vnp_TxnRef, 0, strrpos($vnp_TxnRef, '_'))
            : $vnp_TxnRef;

        $don = DonDatLich::where('MaVe', $maVe)
            ->orWhere(function ($q) use ($maVe) {
                if (str_starts_with($maVe, 'NV-')) {
                    $q->where('MaDon', (int) substr($maVe, 3));
                }
            })
            ->first();

        if (!$don) {
            return redirect()->route('khachhang.dondat')->with('loi', 'Không tìm thấy đơn đặt lịch!');
        }

        // Mã '00' là giao dịch thành công trên VNPay
        if ($request->get('vnp_ResponseCode') === '00') {
            $don->TrangThai = 'Đã thanh toán';
            $don->ThoiGianTT = now();
            $don->save();

            $this->guiEmailVe($don);

            return redirect()->route('datlich.ve', $don->MaDon)
                ->with('thanh_cong', 'Thanh toán VNPay thành công cho vé ' . $don->MaVe . '! Hẹn gặp bạn tại làng nghề.');
        }

        return redirect()->route('thanhtoan.show', $don->MaDon)
            ->with('loi', 'Giao dịch VNPay chưa hoàn tất hoặc đã bị hủy. Bạn có thể thanh toán lại.');
    }

    // Xác nhận thanh toán qua mã VietQR
    public function xacNhanQR($maDon)
    {
        $don = DonDatLich::where('MaKH', Auth::guard('web')->id())->where('MaDon', $maDon)->firstOrFail();

        // Chỉ xác nhận cho đơn đang chờ thanh toán (không cho đơn đã hủy, đã hoàn tiền...)
        if ($don->TrangThai !== 'Chờ thanh toán') {
            return redirect()->route('khachhang.dondat')
                ->with('loi', 'Đơn ' . $don->MaVe . ' không ở trạng thái chờ thanh toán nên không thể xác nhận.');
        }

        $don->TrangThai = 'Đã thanh toán';
        $don->ThoiGianTT = now();
        $don->save();

        $this->guiEmailVe($don);

        return redirect()->route('datlich.ve', $don->MaDon)
            ->with('thanh_cong', 'Xác nhận thanh toán QR thành công cho vé ' . $don->MaVe . '!');
    }

    public function xemVeThanhCong($maDon)
    {
        $don = \App\Models\DonDatLich::with([
            'lich.hoatDong.danhMuc',
            'lich.hoatDong.diaDiem',
            'lich.huongDanVien',
            'khachHang',
        ])->where('MaKH', Auth::guard('web')->id()) // chỉ xem được vé của chính mình
          ->where('MaDon', $maDon)->firstOrFail();

        self::capNhatVeHetHieuLuc($don);

        return view('khach-hang.ve-thanh-cong', compact('don'));
    }

    
    private function guiEmailVe(DonDatLich $don): void
    {
        $don->load([
            'lich.hoatDong.danhMuc',
            'lich.hoatDong.diaDiem',
            'lich.huongDanVien',
            'khachHang',
        ]);

        $emailNhan = $don->khachHang?->Email ?? Auth::guard('web')->user()?->email;

        if (empty($emailNhan)) {
            return;
        }

        try {
            \Illuminate\Support\Facades\Mail::send('khach-hang.gui-ve-qua-email', ['don' => $don], function ($message) use ($emailNhan, $don) {
                $message->to($emailNhan)
                    ->subject('[Nét Việt] Vé điện tử trải nghiệm - ' . $don->MaVe);
            });
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Gửi email vé thất bại (' . $don->MaVe . '): ' . $e->getMessage());
        }
    }
    
    public function guiLaiVeEmail($maDon)
    {
        $don = DonDatLich::with([
            'lich.hoatDong.diaDiem',
            'khachHang',
        ])->where('MaKH', Auth::guard('web')->id())
          ->where('MaDon', $maDon)
          ->firstOrFail();

        $emailNhan = $don->khachHang?->Email ?? Auth::guard('web')->user()?->email;

        if (empty($emailNhan)) {
            return response()->json([
                'message' => 'Tài khoản này chưa có địa chỉ email.'
            ], 422);
        }

       try {
            \Illuminate\Support\Facades\Mail::send('khach-hang.gui-ve-qua-email', ['don' => $don], function ($message) use ($emailNhan, $don) {
                $message->to($emailNhan)
                    ->subject('[Nét Việt] Vé điện tử trải nghiệm - ' . $don->MaVe);
            });

            return response()->json([
                'message' => 'Đã gửi vé điện tử tới email ' . $emailNhan . '.'
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Lỗi gửi mail: ' . $e->getMessage()
            ], 500);
        }
    }

    // ================= 5. ĐÁNH GIÁ TRẢI NGHIỆM (SAU KHI ĐÃ CHECK-IN) =================
    public function luuDanhGia(Request $request, $maDon)
    {
        $kh = Auth::guard('web')->user();
        $don = DonDatLich::with('lich')->where('MaKH', $kh->MaKH)->where('MaDon', $maDon)->firstOrFail();

        // Cho phép đánh giá khi đã check-in (hoặc dữ liệu cũ là 'Đã tham gia')
        $trangThaiLower = mb_strtolower(trim((string) $don->TrangThai));
        if (!in_array($trangThaiLower, ['đã check-in', 'đã checkin', 'đã tham gia'], true)) {
            return back()->with('loi', 'Bạn chỉ có thể đánh giá sau khi đã check-in trải nghiệm!');
        }

        $request->validate([
            'SoSao'   => 'required|integer|min:1|max:5',
            'NoiDung' => 'required|string|max:1000',
        ], [
            'SoSao.required'   => 'Vui lòng chọn số sao đánh giá.',
            'NoiDung.required' => 'Vui lòng nhập nhận xét của bạn.',
        ]);

        $maTN = $don->lich?->MaTN;
        if (!$maTN) {
            return back()->with('loi', 'Không tìm thấy thông tin hoạt động trải nghiệm.');
        }

        // Mỗi lần tham gia chỉ đánh giá một lần: bảng DANH_GIA không có MaDon nên coi là trùng
        // nếu khách đã đánh giá hoạt động này sau thời điểm check-in của đơn
        $mocDanhGia = $don->TGCheckin ?? $don->lich?->NgayDienRa;
        $daDanhGia = DanhGia::where('MaKH', $kh->MaKH)
            ->where('MaTN', $maTN)
            ->when($mocDanhGia, fn ($q) => $q->where('TGDanhGia', '>=', $mocDanhGia))
            ->exists();
        if ($daDanhGia) {
            return back()->with('loi', 'Bạn đã gửi đánh giá cho lần tham gia này rồi.');
        }

        DanhGia::create([
            'MaKH'      => $kh->MaKH,
            'MaTN'      => $maTN,
            'MaNV'      => null,
            'SoSao'     => (int) $request->SoSao,
            'NoiDung'   => trim($request->NoiDung),
            'TGDanhGia' => now(),
            'TrangThai' => 'Chờ duyệt',
        ]);

        return back()->with('thanh_cong', 'Cảm ơn bạn đã gửi đánh giá! Đánh giá sẽ hiển thị sau khi được Nét Việt kiểm duyệt.');
    }
    public static function capNhatVeHetHieuLuc(DonDatLich $don): DonDatLich
{
    if ($don->TrangThaiXacNhanDoi === 'ChoXacNhan') {
        return $don;
    }

    // Nếu đã check-in hoặc đã hủy / hoàn tiền / hoàn tất thì không đổi thành hết hiệu lực
    if ($don->TGCheckin !== null || !in_array($don->TrangThai, ['Chờ thanh toán', 'Đã thanh toán', 'Sắp diễn ra'])) {
        return $don;
    }

    $lich = $don->lich;
    if (!$lich || !$lich->NgayDienRa) {
        return $don;
    }

    $ngayStr = Carbon::parse($lich->NgayDienRa)->format('Y-m-d');
    $gioBDStr = $lich->GioBD ? substr((string) $lich->GioBD, 0, 8) : '00:00:00';
    $tBatDau = Carbon::parse($ngayStr . ' ' . $gioBDStr);

    // Tính thời điểm kết thúc dựa trên ThoiLuong của hoạt động (mặc định 120 phút nếu không có)
    $thoiLuongPhut = 120;
    $thoiLuongRaw = $lich->hoatDong?->ThoiLuong;
    if ($thoiLuongRaw !== null && trim((string) $thoiLuongRaw) !== '') {
        $chuoi = trim((string) $thoiLuongRaw);
        if (is_numeric($chuoi)) {
            $so = (float) $chuoi;
            $thoiLuongPhut = $so > 0 ? ($so <= 24 ? (int) round($so * 60) : (int) round($so)) : 120;
        } elseif (str_contains($chuoi, ':')) {
            [$gio, $phut] = array_pad(explode(':', $chuoi), 2, 0);
            $tong = (int) $gio * 60 + (int) $phut;
            $thoiLuongPhut = $tong > 0 ? $tong : 120;
        }
    }

    $tKetThuc = $tBatDau->copy()->addMinutes($thoiLuongPhut);

    if (Carbon::now()->gte($tKetThuc)) {
        try {
            if (Schema::hasColumn('don_dat_lich', 'TrangThai')) {
                $col = DB::selectOne("SHOW COLUMNS FROM don_dat_lich LIKE 'TrangThai'");
                $type = (string) ($col->Type ?? '');
                if (preg_match('/^enum\((.*)\)$/i', $type, $m) && mb_stripos($type, 'Đã hết hiệu lực') === false) {
                    $nullSql = (($col->Null ?? 'YES') === 'NO') ? 'NOT NULL' : 'NULL';
                    $defaultSql = ($col->Default !== null) ? 'DEFAULT ' . DB::getPdo()->quote((string) $col->Default) : '';
                    DB::statement("ALTER TABLE don_dat_lich MODIFY COLUMN TrangThai ENUM({$m[1]}, 'Đã hết hiệu lực') {$nullSql} {$defaultSql}");
                }
            }
        } catch (\Throwable $e) {
            // Bỏ qua nếu không đủ quyền sửa enum
        }

        $don->update(['TrangThai' => 'Đã hết hiệu lực']);
        $lich->syncAvailabilityStatus();
    }

    return $don;
}
}
