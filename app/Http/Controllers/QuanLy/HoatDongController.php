<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Models\DiaDiem;
use App\Models\DMTraiNghiem;
use App\Models\HDTraiNghiem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

// Quản lý hoạt động trải nghiệm (bảng hd_trai_nghiem).
// - Thêm, sửa, xem chi tiết (ca sắp tới, đánh giá của khách)
// - Tạm ngưng / Mở bán lại: hoạt động "Tạm ngưng" không hiện ở trang chủ và khách không đặt được
// - Xóa: chỉ khi chưa có lịch tổ chức và đánh giá nào (các bảng này tham chiếu tới hoạt động)
// Ảnh lưu ở storage/app/public/hoat-dong, hiển thị bằng asset('storage/' . HinhAnh).
class HoatDongController extends Controller
{
    private const DANG_MO = 'Đang mở';
    private const TAM_NGUNG = 'Tạm ngưng';

    // Danh sách: tìm theo tên, lọc danh mục / địa điểm / trạng thái, phân trang
    public function index(Request $request)
    {
        $tuKhoa = trim((string) $request->query('tu_khoa'));
        $trangThai = $request->query('trang_thai');

        $hoatDongs = HDTraiNghiem::query()
            ->with(['danhMuc', 'diaDiem'])
            ->withCount(['lichs as ca_sap_toi' => fn ($q) => $this->locCaSapToi($q)])
            ->withAvg(['danhGias as sao_tb' => fn ($q) => $q->where('TrangThai', 'Hiển thị')], 'SoSao')
            ->when($tuKhoa !== '', fn ($q) => $q->where('TenTN', 'like', "%{$tuKhoa}%"))
            ->when($request->filled('MaDM'), fn ($q) => $q->where('MaDM', $request->query('MaDM')))
            ->when($request->filled('MaDD'), fn ($q) => $q->where('MaDD', $request->query('MaDD')))
            ->when(in_array($trangThai, [self::DANG_MO, self::TAM_NGUNG], true), fn ($q) => $q->where('TrangThai', $trangThai))
            ->orderBy('MaTN')
            ->paginate(10)
            ->withQueryString();

        return view('quan-ly.hoat-dong.danh-sach', [
            'hoatDongs' => $hoatDongs,
            'danhMucs'  => DMTraiNghiem::orderBy('TenDM')->get(),
            'diaDiems'  => DiaDiem::orderBy('TenTinh')->orderBy('TenDD')->get(),
            'tongSo'    => HDTraiNghiem::count(),
            'soDangMo'  => HDTraiNghiem::where('TrangThai', self::DANG_MO)->count(),
            'soTamNgung' => HDTraiNghiem::where('TrangThai', self::TAM_NGUNG)->count(),
        ]);
    }

    // Form thêm mới (có thể chọn sẵn danh mục qua ?MaDM=)
    public function create(Request $request)
    {
        return view('quan-ly.hoat-dong.bieu-mau', $this->duLieuForm(null) + ['maDMChon' => $request->query('MaDM')]);
    }

    // Lưu hoạt động mới: mặc định "Đang mở"
    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['TrangThai'] = self::DANG_MO;

        if ($request->hasFile('HinhAnh')) {
            $data['HinhAnh'] = $request->file('HinhAnh')->store('hoat-dong', 'public');
        }

        $hoatDong = HDTraiNghiem::create($data);

        return redirect()->route('quanly.hoat-dong.show', $hoatDong)
            ->with('status', "Đã thêm hoạt động \"{$hoatDong->TenTN}\".");
    }

    // Chi tiết: thông tin, các ca sắp tới, đánh giá gần đây
    public function show(HDTraiNghiem $hoatDong)
    {
        $hoatDong->load(['danhMuc', 'diaDiem'])
            ->loadCount(['lichs', 'danhGias'])
            ->loadAvg(['danhGias as sao_tb' => fn ($q) => $q->where('TrangThai', 'Hiển thị')], 'SoSao');

        $caSapToi = $hoatDong->lichs()
            ->with('huongDanVien')
            ->withSum(['donDatLichs as so_nguoi_lon' => fn ($q) => $this->locDonGiuCho($q)], 'SLNguoiLon')
            ->withSum(['donDatLichs as so_tre_em' => fn ($q) => $this->locDonGiuCho($q)], 'SLTreEm')
            ->where(fn ($q) => $this->locCaSapToi($q))
            ->orderBy('NgayDienRa')
            ->orderBy('GioBD')
            ->get();

        $danhGias = $hoatDong->danhGias()
            ->with('khachHang')
            ->orderByDesc('TGDanhGia')
            ->limit(5)
            ->get();

        return view('quan-ly.hoat-dong.chi-tiet', compact('hoatDong', 'caSapToi', 'danhGias'));
    }

    // Form sửa
    public function edit(HDTraiNghiem $hoatDong)
    {
        return view('quan-ly.hoat-dong.bieu-mau', $this->duLieuForm($hoatDong) + ['maDMChon' => null]);
    }

    // Cập nhật hoạt động (trạng thái đổi bằng nút Tạm ngưng / Mở bán lại)
    public function update(Request $request, HDTraiNghiem $hoatDong)
    {
        $data = $this->validated($request);
        unset($data['HinhAnh']);

        if ($request->hasFile('HinhAnh')) {
            $this->xoaAnh($hoatDong->HinhAnh);
            $data['HinhAnh'] = $request->file('HinhAnh')->store('hoat-dong', 'public');
        } elseif ($request->boolean('XoaAnh')) {
            $this->xoaAnh($hoatDong->HinhAnh);
            $data['HinhAnh'] = null;
        }

        $hoatDong->update($data);

        return redirect()->route('quanly.hoat-dong.show', $hoatDong)
            ->with('status', "Đã cập nhật hoạt động \"{$hoatDong->TenTN}\".");
    }

    // Tạm ngưng mở bán / Mở bán lại
    public function doiTrangThai(HDTraiNghiem $hoatDong)
    {
        if ($hoatDong->TrangThai === self::TAM_NGUNG) {
            $hoatDong->update(['TrangThai' => self::DANG_MO]);

            return back()->with('status', "Đã mở bán lại \"{$hoatDong->TenTN}\".");
        }

        $hoatDong->update(['TrangThai' => self::TAM_NGUNG]);
        $soCa = $hoatDong->lichs()->where(fn ($q) => $this->locCaSapToi($q))->count();

        return back()->with('status', "Đã tạm ngưng \"{$hoatDong->TenTN}\": khách không thể đặt mới."
            . ($soCa > 0 ? " Lưu ý còn {$soCa} ca sắp tới, các đơn đã đặt vẫn giữ nguyên (xử lý trong Lịch tổ chức nếu cần hủy ca)." : ''));
    }

    // Xóa: chỉ khi chưa có lịch tổ chức và đánh giá
    public function destroy(HDTraiNghiem $hoatDong)
    {
        if ($hoatDong->lichs()->exists() || $hoatDong->danhGias()->exists()) {
            return back()->with('error', "Không thể xóa \"{$hoatDong->TenTN}\" vì đã có lịch tổ chức hoặc đánh giá (cần giữ để đối soát). Hãy dùng nút \"Tạm ngưng\".");
        }

        $this->xoaAnh($hoatDong->HinhAnh);
        $hoatDong->delete();

        return redirect()->route('quanly.hoat-dong.index')
            ->with('status', "Đã xóa hoạt động \"{$hoatDong->TenTN}\".");
    }

    private function duLieuForm(?HDTraiNghiem $hoatDong): array
    {
        return [
            'hoatDong' => $hoatDong,
            'danhMucs' => DMTraiNghiem::orderBy('TenDM')->get(),
            'diaDiems' => DiaDiem::orderBy('TenTinh')->orderBy('TenDD')->get(),
        ];
    }

    // Ca sắp tới: từ hôm nay trở đi và chưa bị hủy
    private function locCaSapToi($q)
    {
        return $q->whereDate('NgayDienRa', '>=', today())->where('TrangThai', '!=', 'Đã hủy');
    }

    // Đơn đang giữ chỗ trong ca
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

    // Kiểm tra dữ liệu dùng chung cho thêm và sửa
    private function validated(Request $request): array
    {
        return $request->validate([
            'TenTN'       => ['required', 'string', 'max:200'],
            'MaDM'        => ['required', Rule::exists('dm_trai_nghiem', 'MaDM')],
            'MaDD'        => ['required', Rule::exists('dia_diem', 'MaDD')],
            'GiaNguoiLon' => ['required', 'numeric', 'min:1000', 'max:100000000'],
            'GiaTreEm'    => ['required', 'numeric', 'min:0', 'lte:GiaNguoiLon'],
            'ThoiLuong'   => ['required', 'integer', 'min:15', 'max:1440'],
            'NgayBD'      => ['nullable', 'date'],
            'NgayKT'      => ['nullable', 'date', 'after_or_equal:NgayBD'],
            'MoTa'        => ['required', 'string', 'min:20'],
            'HinhAnh'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'TenTN.required'       => 'Vui lòng nhập tên hoạt động.',
            'TenTN.max'            => 'Tên hoạt động tối đa 200 ký tự.',
            'MaDM.required'        => 'Vui lòng chọn danh mục.',
            'MaDM.exists'          => 'Danh mục đã chọn không tồn tại.',
            'MaDD.required'        => 'Vui lòng chọn địa điểm.',
            'MaDD.exists'          => 'Địa điểm đã chọn không tồn tại.',
            'GiaNguoiLon.required' => 'Vui lòng nhập giá vé người lớn.',
            'GiaNguoiLon.numeric'  => 'Giá vé người lớn phải là số.',
            'GiaNguoiLon.min'      => 'Giá vé người lớn ít nhất 1.000đ.',
            'GiaNguoiLon.max'      => 'Giá vé người lớn quá lớn.',
            'GiaTreEm.required'    => 'Vui lòng nhập giá vé trẻ em (nhập 0 nếu miễn phí).',
            'GiaTreEm.numeric'     => 'Giá vé trẻ em phải là số.',
            'GiaTreEm.min'         => 'Giá vé trẻ em không được âm.',
            'GiaTreEm.lte'         => 'Giá vé trẻ em không được lớn hơn giá người lớn.',
            'ThoiLuong.required'   => 'Vui lòng nhập thời lượng.',
            'ThoiLuong.integer'    => 'Thời lượng phải là số phút (số nguyên).',
            'ThoiLuong.min'        => 'Thời lượng tối thiểu 15 phút.',
            'ThoiLuong.max'        => 'Thời lượng tối đa 1440 phút (24 giờ).',
            'NgayBD.date'          => 'Ngày bắt đầu không hợp lệ.',
            'NgayKT.date'          => 'Ngày kết thúc không hợp lệ.',
            'NgayKT.after_or_equal' => 'Ngày kết thúc phải từ ngày bắt đầu trở đi.',
            'MoTa.required'        => 'Vui lòng nhập mô tả hoạt động.',
            'MoTa.min'             => 'Mô tả quá ngắn (tối thiểu 20 ký tự).',
            'HinhAnh.image'        => 'Tệp tải lên phải là ảnh.',
            'HinhAnh.mimes'        => 'Ảnh chỉ nhận JPG, PNG hoặc WEBP.',
            'HinhAnh.max'          => 'Ảnh tối đa 2MB.',
        ]);
    }
}
