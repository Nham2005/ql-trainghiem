<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Models\KhuyenMai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

// Quản lý chương trình khuyến mãi (bảng khuyen_mai).
// - LoaiKM "Phần trăm": dùng PhanTramGiam (+ GiamToiDa nếu có)
// - LoaiKM "Số tiền cố định": dùng SoTienGiam
// - TrangThai tự tính theo NgayKT: còn hạn là "Đang áp dụng", quá hạn là "Hết hạn"
class KhuyenMaiController extends Controller
{
    private const PHAN_TRAM = 'Phần trăm';
    private const SO_TIEN = 'Số tiền cố định';
    private const DANG_AP_DUNG = 'Đang áp dụng';
    private const HET_HAN = 'Hết hạn';

    // Danh sách có tìm kiếm, lọc loại / tình trạng, phân trang
    public function index(Request $request)
    {
        // Mã nào đã quá ngày kết thúc thì chuyển sang "Hết hạn"
        KhuyenMai::where('TrangThai', self::DANG_AP_DUNG)
            ->where('NgayKT', '<', now())
            ->update(['TrangThai' => self::HET_HAN]);

        $tuKhoa = trim((string) $request->query('tu_khoa'));
        $loai = $request->query('loai');
        $tinhTrang = $request->query('tinh_trang');

        $khuyenMais = KhuyenMai::query()
            ->withCount('donDatLichs')
            ->when($tuKhoa !== '', function ($q) use ($tuKhoa) {
                $q->where(function ($q) use ($tuKhoa) {
                    $q->where('MaCode', 'like', "%{$tuKhoa}%")
                      ->orWhere('TenKM', 'like', "%{$tuKhoa}%");
                });
            })
            ->when(in_array($loai, [self::PHAN_TRAM, self::SO_TIEN], true), fn ($q) => $q->where('LoaiKM', $loai))
            ->when($tinhTrang === 'dang', fn ($q) => $q->where('TrangThai', self::DANG_AP_DUNG)->where('NgayBD', '<=', now()))
            ->when($tinhTrang === 'sap', fn ($q) => $q->where('TrangThai', self::DANG_AP_DUNG)->where('NgayBD', '>', now()))
            ->when($tinhTrang === 'het', fn ($q) => $q->where('TrangThai', self::HET_HAN))
            ->orderByDesc('NgayBD')
            ->paginate(10)
            ->withQueryString();

        return view('quan-ly.khuyen-mai.danh-sach', [
            'khuyenMais' => $khuyenMais,
            'soDangApDung' => KhuyenMai::where('TrangThai', self::DANG_AP_DUNG)->where('NgayBD', '<=', now())->count(),
            'soSapDienRa'  => KhuyenMai::where('TrangThai', self::DANG_AP_DUNG)->where('NgayBD', '>', now())->count(),
            'soHetHan'     => KhuyenMai::where('TrangThai', self::HET_HAN)->count(),
            'tongLuotDung' => KhuyenMai::withCount('donDatLichs')->get()->sum('don_dat_lichs_count'),
        ]);
    }

    // Form thêm mới
    public function create()
    {
        return view('quan-ly.khuyen-mai.bieu-mau', ['khuyenMai' => null]);
    }

    // Lưu khuyến mãi mới
    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['MaNV'] = Auth::guard('staff')->id();   // người tạo

        $khuyenMai = KhuyenMai::create($data);

        return redirect()->route('quanly.khuyen-mai.index')
            ->with('status', "Đã tạo mã khuyến mãi {$khuyenMai->MaCode}.");
    }

    // Chi tiết: thông tin mã, hiệu quả sử dụng và các đơn đã dùng mã
    public function show(KhuyenMai $khuyenMai)
    {
        $khuyenMai->load('nhanVien');

        // Tiền giảm của 1 đơn = giá gốc (vé người lớn + trẻ em) - tổng tiền thực trả
        $tienGiam = '(GiaNguoiLon * SLNguoiLon + GiaTreEm * SLTreEm - TongTien)';

        $thongKe = $khuyenMai->donDatLichs()
            ->selectRaw('COUNT(*) as so_don')
            ->selectRaw("SUM(CASE WHEN TrangThai = 'Đã thanh toán' THEN 1 ELSE 0 END) as so_don_tt")
            ->selectRaw("SUM(CASE WHEN TrangThai = 'Đã thanh toán' THEN {$tienGiam} ELSE 0 END) as tong_giam")
            ->selectRaw("SUM(CASE WHEN TrangThai = 'Đã thanh toán' THEN TongTien ELSE 0 END) as doanh_thu")
            ->first();

        $donHangs = $khuyenMai->donDatLichs()
            ->with(['khachHang', 'lich.hoatDong'])
            ->select('*')
            ->selectRaw("{$tienGiam} as tien_giam")
            ->orderByDesc('ThoiGianDat')
            ->paginate(10);

        return view('quan-ly.khuyen-mai.chi-tiet', compact('khuyenMai', 'thongKe', 'donHangs'));
    }

    // Form sửa
    public function edit(KhuyenMai $khuyenMai)
    {
        $khuyenMai->loadCount('donDatLichs');

        return view('quan-ly.khuyen-mai.bieu-mau', compact('khuyenMai'));
    }

    // Cập nhật khuyến mãi
    public function update(Request $request, KhuyenMai $khuyenMai)
    {
        $khuyenMai->update($this->validated($request, $khuyenMai));

        return redirect()->route('quanly.khuyen-mai.index')
            ->with('status', "Đã cập nhật mã khuyến mãi {$khuyenMai->MaCode}.");
    }

    // Xóa: chỉ xóa được mã chưa có đơn nào sử dụng
    public function destroy(KhuyenMai $khuyenMai)
    {
        if ($khuyenMai->donDatLichs()->exists()) {
            return back()->with('error', "Không thể xóa mã {$khuyenMai->MaCode} vì đã có đơn đặt lịch sử dụng (cần giữ lại để đối soát). Hãy dùng nút \"Kết thúc\" để ngừng áp dụng.");
        }

        $khuyenMai->delete();

        return redirect()->route('quanly.khuyen-mai.index')
            ->with('status', "Đã xóa mã khuyến mãi {$khuyenMai->MaCode}.");
    }

    // Kết thúc sớm: ngừng áp dụng ngay từ bây giờ
    public function ketThuc(KhuyenMai $khuyenMai)
    {
        $khuyenMai->update([
            'NgayBD'    => $khuyenMai->NgayBD->min(now()),
            'NgayKT'    => now(),
            'TrangThai' => self::HET_HAN,
        ]);

        return back()->with('status', "Đã kết thúc mã khuyến mãi {$khuyenMai->MaCode}.");
    }

    // Kiểm tra dữ liệu dùng chung cho thêm và sửa (giống LAB 05)
    private function validated(Request $request, ?KhuyenMai $khuyenMai = null): array
    {
        // Mã code luôn viết hoa, bỏ khoảng trắng 2 đầu
        $request->merge(['MaCode' => mb_strtoupper(trim((string) $request->input('MaCode')))]);

        $maRule = Rule::unique('khuyen_mai', 'MaCode');
        if ($khuyenMai) {
            $maRule->ignore($khuyenMai->MaKM, 'MaKM');
        }

        $data = $request->validate([
            'MaCode'       => ['required', 'max:20', 'regex:/^[A-Z0-9]+$/', $maRule],
            'TenKM'        => ['required', 'string', 'max:150'],
            'LoaiKM'       => ['required', Rule::in([self::PHAN_TRAM, self::SO_TIEN])],
            // exclude_unless: chỉ kiểm tra (và chỉ lấy) trường đúng với loại khuyến mãi đang chọn
            'PhanTramGiam' => ['exclude_unless:LoaiKM,' . self::PHAN_TRAM, 'required', 'integer', 'between:1,100'],
            'GiamToiDa'    => ['exclude_unless:LoaiKM,' . self::PHAN_TRAM, 'nullable', 'numeric', 'min:1000'],
            'SoTienGiam'   => ['exclude_unless:LoaiKM,' . self::SO_TIEN, 'required', 'numeric', 'min:1000'],
            'DonToiThieu'  => ['required', 'numeric', 'min:0'],
            'NgayBD'       => ['required', 'date'],
            'NgayKT'       => ['required', 'date', 'after:NgayBD'],
        ], [
            'MaCode.required'       => 'Vui lòng nhập mã code.',
            'MaCode.max'            => 'Mã code tối đa 20 ký tự.',
            'MaCode.regex'          => 'Mã code chỉ gồm chữ in hoa không dấu và số, không có khoảng trắng.',
            'MaCode.unique'         => 'Mã code này đã tồn tại.',
            'TenKM.required'        => 'Vui lòng nhập tên chương trình.',
            'TenKM.max'             => 'Tên chương trình tối đa 150 ký tự.',
            'LoaiKM.required'       => 'Vui lòng chọn loại giảm giá.',
            'LoaiKM.in'             => 'Loại giảm giá không hợp lệ.',
            'PhanTramGiam.required' => 'Vui lòng nhập phần trăm giảm.',
            'PhanTramGiam.integer'  => 'Phần trăm giảm phải là số nguyên.',
            'PhanTramGiam.between'  => 'Phần trăm giảm từ 1 đến 100.',
            'GiamToiDa.numeric'     => 'Giảm tối đa phải là số.',
            'GiamToiDa.min'         => 'Giảm tối đa ít nhất 1.000đ.',
            'SoTienGiam.required'   => 'Vui lòng nhập số tiền giảm.',
            'SoTienGiam.numeric'    => 'Số tiền giảm phải là số.',
            'SoTienGiam.min'        => 'Số tiền giảm ít nhất 1.000đ.',
            'DonToiThieu.required'  => 'Vui lòng nhập giá trị đơn tối thiểu (nhập 0 nếu không yêu cầu).',
            'DonToiThieu.numeric'   => 'Giá trị đơn tối thiểu phải là số.',
            'DonToiThieu.min'       => 'Giá trị đơn tối thiểu không được âm.',
            'NgayBD.required'       => 'Vui lòng chọn thời gian bắt đầu.',
            'NgayBD.date'           => 'Thời gian bắt đầu không hợp lệ.',
            'NgayKT.required'       => 'Vui lòng chọn thời gian kết thúc.',
            'NgayKT.date'           => 'Thời gian kết thúc không hợp lệ.',
            'NgayKT.after'          => 'Thời gian kết thúc phải sau thời gian bắt đầu.',
        ]);

        // Giảm cố định không được lớn hơn đơn tối thiểu (nếu có yêu cầu đơn tối thiểu)
        if ($data['LoaiKM'] === self::SO_TIEN && $data['DonToiThieu'] > 0 && $data['SoTienGiam'] > $data['DonToiThieu']) {
            throw ValidationException::withMessages([
                'SoTienGiam' => 'Số tiền giảm không được lớn hơn giá trị đơn tối thiểu.',
            ]);
        }

        // Trường không thuộc loại đang chọn thì để trống
        if ($data['LoaiKM'] === self::PHAN_TRAM) {
            $data['SoTienGiam'] = null;
            $data['GiamToiDa'] = $data['GiamToiDa'] ?? null;
        } else {
            $data['PhanTramGiam'] = null;
            $data['GiamToiDa'] = null;
        }

        $data['TrangThai'] = now()->greaterThan($data['NgayKT']) ? self::HET_HAN : self::DANG_AP_DUNG;

        return $data;
    }
}
