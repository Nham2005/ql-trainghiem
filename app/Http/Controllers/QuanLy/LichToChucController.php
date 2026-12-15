<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Models\HDTraiNghiem;
use App\Models\HuongDanVien;
use App\Models\LichTraiNghiem;
use App\Models\NhanVien;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// Quản lý lịch tổ chức trải nghiệm (bảng lich_trai_nghiem).
// Admin + Quản lý: xem, thêm, sửa, đổi trạng thái, xóa (khi chưa có đơn).
// Nhân viên: chỉ được xem (phân quyền ở route).
class LichToChucController extends Controller
{
    private const TRANG_THAI = ['Còn chỗ', 'Hết chỗ', 'Đã hủy'];

    // Danh sách lịch có tìm kiếm, lọc, phân trang
    public function index(Request $request)
    {
        $tuKhoa   = trim((string) $request->query('tu_khoa'));
        $trangThai = $request->query('trang_thai');
        $maTN     = $request->query('MaTN');
        $tuNgay   = $request->query('tu_ngay');
        $denNgay  = $request->query('den_ngay');

        $lichs = LichTraiNghiem::query()
            ->with(['hoatDong', 'huongDanVien', 'nhanVien'])
            ->withCount([
                'donDatLichs as so_don' => fn ($q) => $q->whereIn('TrangThai', ['Đã thanh toán', 'Chờ thanh toán']),
            ])
            ->withSum([
                'donDatLichs as da_dat' => fn ($q) => $q->whereIn('TrangThai', ['Đã thanh toán', 'Chờ thanh toán']),
            ], 'SLNguoiLon')
            ->when($tuKhoa !== '', fn ($q) =>
                $q->whereHas('hoatDong', fn ($q) => $q->where('TenTN', 'like', "%{$tuKhoa}%"))
            )
            ->when($trangThai, fn ($q) => $q->where('TrangThai', $trangThai))
            ->when($maTN, fn ($q) => $q->where('MaTN', $maTN))
            ->when($tuNgay,  fn ($q) => $q->whereDate('NgayDienRa', '>=', $tuNgay))
            ->when($denNgay, fn ($q) => $q->whereDate('NgayDienRa', '<=', $denNgay))
            ->orderBy('NgayDienRa', 'desc')
            ->orderBy('MaLich', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('quanly.lich-to-chuc.index', [
            'lichs'      => $lichs,
            'tongSo'     => LichTraiNghiem::count(),
            'soConCho'   => LichTraiNghiem::where('TrangThai', 'Còn chỗ')->count(),
            'soHetCho'   => LichTraiNghiem::where('TrangThai', 'Hết chỗ')->count(),
            'soSapToi'   => LichTraiNghiem::whereDate('NgayDienRa', '>=', today())
                                ->where('TrangThai', '!=', 'Đã hủy')->count(),
            'hoatDongs'  => HDTraiNghiem::where('TrangThai', 'Đang mở')->orderBy('TenTN')->get(),
        ]);
    }

    // Form thêm mới
    public function create()
    {
        return view('quanly.lich-to-chuc.form', [
            'lich'        => null,
            'hoatDongs'   => HDTraiNghiem::where('TrangThai', 'Đang mở')->orderBy('TenTN')->get(),
            'huongDanViens' => HuongDanVien::where('TrangThai', 'Đang hoạt động')->orderBy('TenHDV')->get(),
            'nhanViens'   => NhanVien::orderBy('HoTen')->get(),
            'dsTrangThai' => self::TRANG_THAI,
        ]);
    }

    // Lưu lịch mới
    public function store(Request $request)
    {
        $data = $this->validated($request);

        LichTraiNghiem::create($data);

        return redirect()
            ->route('quanly.lich-to-chuc.index')
            ->with('toast_ok', 'Đã thêm lịch tổ chức mới thành công.');
    }

    // Xem chi tiết 1 ca
    public function show(LichTraiNghiem $lich)
    {
        $lich->load(['hoatDong.diaDiem', 'huongDanVien', 'nhanVien', 'donDatLichs.khachHang']);

        $daDat = $lich->donDatLichs
            ->whereIn('TrangThai', ['Đã thanh toán', 'Chờ thanh toán'])
            ->sum(fn ($d) => $d->SLNguoiLon + $d->SLTreEm);

        return view('quanly.lich-to-chuc.show', compact('lich', 'daDat'));
    }

    // Form sửa
    public function edit(LichTraiNghiem $lich)
    {
        return view('quanly.lich-to-chuc.form', [
            'lich'          => $lich,
            'hoatDongs'     => HDTraiNghiem::where('TrangThai', 'Đang mở')->orderBy('TenTN')->get(),
            'huongDanViens' => HuongDanVien::where('TrangThai', 'Đang hoạt động')->orderBy('TenHDV')->get(),
            'nhanViens'     => NhanVien::orderBy('HoTen')->get(),
            'dsTrangThai'   => self::TRANG_THAI,
        ]);
    }

    // Cập nhật lịch
    public function update(Request $request, LichTraiNghiem $lich)
    {
        $data = $this->validated($request, $lich);

        $lich->update($data);

        return redirect()
            ->route('quanly.lich-to-chuc.index')
            ->with('toast_ok', "Đã cập nhật lịch #{$lich->MaLich} thành công.");
    }

    // Xóa lịch (chỉ khi chưa có đơn hợp lệ)
    public function destroy(LichTraiNghiem $lich)
    {
        $coaDon = $lich->donDatLichs()
            ->whereIn('TrangThai', ['Đã thanh toán', 'Chờ thanh toán'])
            ->exists();

        if ($coaDon) {
            return back()->with('loi', "Không thể xóa lịch #{$lich->MaLich} vì đã có đơn đặt chỗ.");
        }

        $maLich = $lich->MaLich;
        $lich->delete();

        return redirect()
            ->route('quanly.lich-to-chuc.index')
            ->with('status', "Đã xóa lịch #{$maLich}.");
    }

    // Validate dùng chung cho store và update
    private function validated(Request $request, ?LichTraiNghiem $lich = null): array
    {
        // Nếu đang sửa và giảm SoChoToiDa: không được nhỏ hơn số chỗ đã đặt
        $minCho = 1;
        if ($lich) {
            $daDat = $lich->donDatLichs()
                ->whereIn('TrangThai', ['Đã thanh toán', 'Chờ thanh toán'])
                ->sum(\Illuminate\Support\Facades\DB::raw('SLNguoiLon + SLTreEm'));
            $minCho = max(1, (int) $daDat);
        }

        return $request->validate(
            [
                'MaTN'        => ['required', 'integer', Rule::exists('hd_trai_nghiem', 'MaTN')],
                'MaHDV'       => [
                    // Chỉ phân công HDV đang hoạt động (HDV "Ngừng hoạt động" không nhận ca mới)
                    'required', 'integer', Rule::exists('huong_dan_vien', 'MaHDV')->where('TrangThai', 'Đang hoạt động'),
                    // Hướng dẫn viên không được trùng ca (cùng ngày + giờ), trừ ca đang sửa
                    function ($attr, $val, $fail) use ($request, $lich) {
                        $trung = LichTraiNghiem::where('MaHDV', $val)
                            ->where('NgayDienRa', $request->NgayDienRa)
                            ->where('GioBD', $request->GioBD)
                            ->when($lich, fn ($q) => $q->where('MaLich', '!=', $lich->MaLich))
                            ->exists();
                        if ($trung) {
                            $fail('Hướng dẫn viên này đã có ca vào ngày và giờ đó.');
                        }
                    },
                ],
                'MaNV'        => ['required', 'integer', Rule::exists('nhan_vien', 'MaNV')],
                'NgayDienRa'  => ['required', 'date', 'after_or_equal:today'],
                'GioBD'       => ['required', 'date_format:H:i'],
                'SoChoToiDa'  => ['required', 'integer', "min:{$minCho}", 'max:500'],
                'TrangThai'   => ['required', Rule::in(self::TRANG_THAI)],
            ],
            [
                'MaTN.required'       => 'Vui lòng chọn hoạt động trải nghiệm.',
                'MaHDV.required'      => 'Vui lòng chọn hướng dẫn viên.',
                'MaHDV.exists'        => 'Hướng dẫn viên này đã ngừng hoạt động, hãy chọn người khác.',
                'MaNV.required'       => 'Vui lòng chọn nhân viên phụ trách.',
                'NgayDienRa.required' => 'Vui lòng chọn ngày diễn ra.',
                'NgayDienRa.after_or_equal' => 'Ngày diễn ra phải từ hôm nay trở đi.',
                'GioBD.required'      => 'Vui lòng nhập giờ bắt đầu.',
                'GioBD.date_format'   => 'Giờ bắt đầu không hợp lệ (định dạng HH:MM).',
                'SoChoToiDa.required' => 'Vui lòng nhập số chỗ tối đa.',
                'SoChoToiDa.min'      => "Số chỗ tối đa không được nhỏ hơn số chỗ đã đặt ({$minCho}).",
                'TrangThai.required'  => 'Vui lòng chọn trạng thái.',
            ]
        );
    }
}
