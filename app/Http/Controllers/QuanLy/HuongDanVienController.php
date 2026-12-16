<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Models\HuongDanVien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

// Quản lý hướng dẫn viên (bảng huong_dan_vien).
// Theo biểu đồ hoạt động trong báo cáo: Thêm, Sửa, Ngừng hoạt động (không xóa vì lịch tổ chức đang tham chiếu tới HDV).
// Phân công / đổi HDV cho từng ca làm ở mục Lịch tổ chức (theo thống nhất của nhóm).
class HuongDanVienController extends Controller
{
    private const DANG_HOAT_DONG = 'Đang hoạt động';
    private const NGUNG_HOAT_DONG = 'Ngừng hoạt động';

    // Danh sách có tìm kiếm, lọc trạng thái, phân trang
    public function index(Request $request)
    {
        $tuKhoa = trim((string) $request->query('tu_khoa'));
        $trangThai = $request->query('trang_thai');

        $huongDanViens = HuongDanVien::query()
            ->withCount(['lichs as ca_sap_toi_count' => fn ($q) => $this->locCaSapToi($q)])
            ->when($tuKhoa !== '', function ($q) use ($tuKhoa) {
                $q->where(function ($q) use ($tuKhoa) {
                    $q->where('TenHDV', 'like', "%{$tuKhoa}%")
                      ->orWhere('SDT', 'like', "%{$tuKhoa}%")
                      ->orWhere('Email', 'like', "%{$tuKhoa}%");
                });
            })
            ->when(in_array($trangThai, [self::DANG_HOAT_DONG, self::NGUNG_HOAT_DONG], true),
                fn ($q) => $q->where('TrangThai', $trangThai))
            ->orderBy('MaHDV')
            ->paginate(10)
            ->withQueryString();

        return view('quan-ly.huong-dan-vien.danh-sach', [
            'huongDanViens' => $huongDanViens,
            'tongSo'        => HuongDanVien::count(),
            'soDangHD'      => HuongDanVien::where('TrangThai', self::DANG_HOAT_DONG)->count(),
            'soNgungHD'     => HuongDanVien::where('TrangThai', self::NGUNG_HOAT_DONG)->count(),
        ]);
    }

    // Form thêm mới
    public function create()
    {
        return view('quan-ly.huong-dan-vien.bieu-mau', ['huongDanVien' => null]);
    }

    // Lưu HDV mới
    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['TrangThai'] = self::DANG_HOAT_DONG;

        if ($request->hasFile('HinhAnh')) {
            // Lưu vào storage/app/public/hdv, trong CSDL chỉ lưu đường dẫn "hdv/ten-file.jpg"
            $data['HinhAnh'] = $request->file('HinhAnh')->store('hdv', 'public');
        }

        $huongDanVien = HuongDanVien::create($data);

        return redirect()->route('quanly.huong-dan-vien.show', $huongDanVien)
            ->with('status', "Đã thêm hướng dẫn viên {$huongDanVien->TenHDV}.");
    }

    // Chi tiết HDV + các ca sắp tới được phân công
    public function show(HuongDanVien $huongDanVien)
    {
        $caSapToi = $huongDanVien->lichs()
            ->with('hoatDong')
            ->withSum(['donDatLichs as so_nguoi_lon' => fn ($q) => $this->locDonGiuCho($q)], 'SLNguoiLon')
            ->withSum(['donDatLichs as so_tre_em' => fn ($q) => $this->locDonGiuCho($q)], 'SLTreEm')
            ->where(fn ($q) => $this->locCaSapToi($q))
            ->orderBy('NgayDienRa')
            ->orderBy('GioBD')
            ->get();

        return view('quan-ly.huong-dan-vien.chi-tiet', compact('huongDanVien', 'caSapToi'));
    }

    // Form sửa
    public function edit(HuongDanVien $huongDanVien)
    {
        return view('quan-ly.huong-dan-vien.bieu-mau', compact('huongDanVien'));
    }

    // Cập nhật HDV
    public function update(Request $request, HuongDanVien $huongDanVien)
    {
        $data = $this->validated($request, $huongDanVien);
        unset($data['HinhAnh']);

        if ($request->hasFile('HinhAnh')) {
            $this->xoaAnh($huongDanVien->HinhAnh);
            $data['HinhAnh'] = $request->file('HinhAnh')->store('hdv', 'public');
        } elseif ($request->boolean('XoaAnh')) {
            $this->xoaAnh($huongDanVien->HinhAnh);
            $data['HinhAnh'] = null;
        }

        $huongDanVien->update($data);

        return redirect()->route('quanly.huong-dan-vien.show', $huongDanVien)
            ->with('status', "Đã cập nhật thông tin {$huongDanVien->TenHDV}.");
    }

    // Ngừng hoạt động / Hoạt động lại (biểu đồ "Ngừng hoạt động hướng dẫn viên")
    public function doiTrangThai(HuongDanVien $huongDanVien)
    {
        if ($huongDanVien->TrangThai === self::NGUNG_HOAT_DONG) {
            $huongDanVien->update(['TrangThai' => self::DANG_HOAT_DONG]);

            return back()->with('status', "{$huongDanVien->TenHDV} đã hoạt động trở lại.");
        }

        // Tác vụ 5–6: còn lịch sắp diễn ra thì không cho ngừng, yêu cầu phân công HDV khác trước
        $soCa = $huongDanVien->lichs()->where(fn ($q) => $this->locCaSapToi($q))->count();
        if ($soCa > 0) {
            return redirect()->route('quanly.huong-dan-vien.show', $huongDanVien)
                ->with('error', "Chưa thể ngừng hoạt động: {$huongDanVien->TenHDV} còn {$soCa} ca sắp diễn ra. Hãy đổi hướng dẫn viên khác cho các ca này trong mục Lịch tổ chức trước.");
        }

        // Tác vụ 9–11
        $huongDanVien->update(['TrangThai' => self::NGUNG_HOAT_DONG]);

        return back()->with('status', "Đã ngừng hoạt động hướng dẫn viên {$huongDanVien->TenHDV}.");
    }

    // Ca sắp tới: từ hôm nay trở đi và chưa bị hủy
    private function locCaSapToi($q)
    {
        return $q->whereDate('NgayDienRa', '>=', today())->where('TrangThai', '!=', 'Đã hủy');
    }

    // Đơn đang giữ chỗ trong ca (đã thanh toán hoặc đang chờ thanh toán)
    private function locDonGiuCho($q)
    {
        return $q->whereIn('TrangThai', ['Đã thanh toán', 'Chờ thanh toán']);
    }

    private function xoaAnh(?string $duongDan): void
    {
        if ($duongDan && Storage::disk('public')->exists($duongDan)) {
            Storage::disk('public')->delete($duongDan);
        }
    }

    // Kiểm tra dữ liệu dùng chung cho thêm và sửa (giống LAB 05)
    private function validated(Request $request, ?HuongDanVien $huongDanVien = null): array
    {
        // Số điện thoại và email chưa tồn tại (tác vụ 6 của biểu đồ "Thêm hướng dẫn viên")
        $emailRule = Rule::unique('huong_dan_vien', 'Email');
        $sdtRule = Rule::unique('huong_dan_vien', 'SDT');

        if ($huongDanVien) {
            $emailRule->ignore($huongDanVien->MaHDV, 'MaHDV');
            $sdtRule->ignore($huongDanVien->MaHDV, 'MaHDV');
        }

        return $request->validate([
            'TenHDV'    => ['required', 'string', 'max:50'],
            'SDT'       => ['required', 'regex:/^0[0-9]{9}$/', $sdtRule],
            'Email'     => ['required', 'email', 'max:100', $emailRule],
            'GioiThieu' => ['nullable', 'string', 'max:1000'],
            'HinhAnh'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'TenHDV.required' => 'Vui lòng nhập tên hướng dẫn viên.',
            'TenHDV.max'      => 'Tên tối đa 50 ký tự.',
            'SDT.required'    => 'Vui lòng nhập số điện thoại.',
            'SDT.regex'       => 'Số điện thoại phải gồm 10 chữ số, bắt đầu bằng số 0.',
            'SDT.unique'      => 'Số điện thoại này đã được dùng cho hướng dẫn viên khác.',
            'Email.required'  => 'Vui lòng nhập email.',
            'Email.email'     => 'Email không đúng định dạng.',
            'Email.unique'    => 'Email này đã được dùng cho hướng dẫn viên khác.',
            'GioiThieu.max'   => 'Giới thiệu tối đa 1000 ký tự.',
            'HinhAnh.image'   => 'Tệp tải lên phải là ảnh.',
            'HinhAnh.mimes'   => 'Ảnh phải có định dạng JPG, PNG hoặc WEBP.',
            'HinhAnh.max'     => 'Ảnh tối đa 2MB.',
        ]);
    }
}
