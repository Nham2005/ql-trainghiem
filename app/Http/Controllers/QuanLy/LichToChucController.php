<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Mail\DoiLichMail;
use App\Models\HDTraiNghiem;
use App\Models\HuongDanVien;
use App\Models\LichTraiNghiem;
use App\Models\NhanVien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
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
        // Mặc định hiển thị dạng lịch, chuyển sang bảng khi xem=bang
        if ($request->query('xem') !== 'bang') {
            return $this->lichThang($request);
        }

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

        return view('quan-ly.lich-to-chuc.danh-sach', [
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
        return view('quan-ly.lich-to-chuc.bieu-mau', [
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

        return view('quan-ly.lich-to-chuc.chi-tiet', compact('lich', 'daDat'));
    }

    // Form sửa
    public function edit(LichTraiNghiem $lich)
    {
        // Không cho sửa lịch đã qua
        if ($lich->NgayDienRa->isPast() && !$lich->NgayDienRa->isToday()) {
            return redirect()
                ->route('quanly.lich-to-chuc.show', $lich)
                ->with('toast_loi', "Không thể sửa lịch #{$lich->MaLich} vì đã diễn ra.");
        }

        return view('quan-ly.lich-to-chuc.bieu-mau', [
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
        // Không cho update lịch đã qua
        if ($lich->NgayDienRa->isPast() && !$lich->NgayDienRa->isToday()) {
            return redirect()
                ->route('quanly.lich-to-chuc.show', $lich)
                ->with('toast_loi', "Không thể cập nhật lịch #{$lich->MaLich} vì đã diễn ra.");
        }

        $data = $this->validated($request, $lich);
        $lich->update($data);

        return redirect()
            ->route('quanly.lich-to-chuc.index')
            ->with('toast_ok', "Đã cập nhật lịch #{$lich->MaLich} thành công.");
    }

    // Xóa lịch (chỉ khi chưa có đơn hợp lệ)
    public function destroy(LichTraiNghiem $lich)
    {
        // Không cho xóa lịch đã qua
        if ($lich->NgayDienRa->isPast() && !$lich->NgayDienRa->isToday()) {
            return redirect()
                ->route('quanly.lich-to-chuc.index')
                ->with('toast_loi', "Không thể xóa lịch #{$lich->MaLich} vì đã diễn ra.");
        }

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

    // Calendar: lịch theo tháng
    private function lichThang(Request $request)
    {
        $thang = (int) ($request->query('thang') ?: now()->month);
        $nam   = (int) ($request->query('nam')   ?: now()->year);

        // Clamp tháng hợp lệ
        if ($thang < 1) { $thang = 12; $nam--; }
        if ($thang > 12){ $thang = 1;  $nam++; }

        $dauThang = \Carbon\Carbon::createFromDate($nam, $thang, 1)->startOfMonth();
        $cuoiThang = $dauThang->copy()->endOfMonth();

        $lichs = LichTraiNghiem::query()
            ->with(['hoatDong', 'huongDanVien'])
            ->withSum([
                'donDatLichs as da_dat' => fn ($q) =>
                    $q->whereIn('TrangThai', ['Đã thanh toán', 'Chờ thanh toán']),
            ], 'SLNguoiLon')
            ->whereDate('NgayDienRa', '>=', $dauThang)
            ->whereDate('NgayDienRa', '<=', $cuoiThang)
            ->orderBy('NgayDienRa')
            ->orderBy('GioBD')
            ->get()
            ->groupBy(fn ($l) => $l->NgayDienRa->format('Y-m-d'));

        $lichsJson = $lichs->flatten()->map(function ($l) {
            return [
                'id'         => $l->MaLich,
                'ten'        => $l->hoatDong?->TenTN ?? '—',
                'ngay'       => $l->NgayDienRa?->format('d/m/Y'),
                'gio'        => substr((string)$l->GioBD, 0, 5),
                'hdv'        => $l->huongDanVien?->TenHDV ?? '—',
                'da_dat'     => (int)($l->da_dat ?? 0),
                'toi_da'     => $l->SoChoToiDa,
                'trang_thai' => $l->TrangThai,
                'da_qua'     => $l->NgayDienRa->isPast() && !$l->NgayDienRa->isToday(),
                'url_sua'    => route('quanly.lich-to-chuc.edit', $l),
                'url_doi'    => route('quanly.lich-to-chuc.doi-lich', $l),
                'url_xoa'    => route('quanly.lich-to-chuc.destroy', $l),
            ];
        })->keyBy('id');

        return view('quan-ly.lich-to-chuc.lich-theo-thang', [
            'lichs'         => $lichs,
            'lichsJson'     => $lichsJson,
            'thang'         => $thang,
            'nam'           => $nam,
            'dauThang'      => $dauThang,
            'hoatDongs'     => HDTraiNghiem::orderBy('TenTN')->get(['MaTN','TenTN']),
            'huongDanViens' => HuongDanVien::where('TrangThai','Đang hoạt động')->orderBy('TenHDV')->get(['MaHDV','TenHDV']),
        ]);
    }

    // Form dời lịch
    public function formDoiLich(LichTraiNghiem $lich)
    {
        // Không cho dời lịch đã qua
        if ($lich->NgayDienRa->isPast() && !$lich->NgayDienRa->isToday()) {
            return redirect()
                ->route('quanly.lich-to-chuc.show', $lich)
                ->with('toast_loi', "Không thể dời lịch #{$lich->MaLich} vì đã diễn ra.");
        }
        $lich->load(['hoatDong.diaDiem', 'donDatLichs']);

        // Số khách đang có đơn hợp lệ trong ca này
        $soKhachHienCo = $lich->donDatLichs()
            ->whereIn('TrangThai', ['Đã thanh toán', 'Chờ thanh toán'])
            ->sum(DB::raw('SLNguoiLon + SLTreEm'));

        // Lịch thay thế: cùng danh mục (MaDM), cùng địa điểm (MaDD), ngày khác, còn đủ chỗ
        $lichThayThe = LichTraiNghiem::query()
            ->with(['hoatDong.diaDiem'])
            ->whereHas('hoatDong', function ($q) use ($lich) {
                $q->where('MaDM', $lich->hoatDong?->MaDM)
                  ->where('MaDD', $lich->hoatDong?->MaDD);
            })
            ->where('MaLich', '!=', $lich->MaLich)
            ->where('TrangThai', '!=', 'Đã hủy')
            ->where('TrangThai', '!=', 'Đã dời')
            ->whereDate('NgayDienRa', '>=', today())
            ->whereDate('NgayDienRa', '!=', $lich->NgayDienRa)
            ->get()
            ->filter(function ($l) use ($soKhachHienCo) {
                // Còn đủ chỗ cho số khách cần chuyển
                $daDat = $l->donDatLichs()
                    ->whereIn('TrangThai', ['Đã thanh toán', 'Chờ thanh toán'])
                    ->sum(DB::raw('SLNguoiLon + SLTreEm'));
                return ($l->SoChoToiDa - $daDat) >= $soKhachHienCo;
            });

        return view('quan-ly.lich-to-chuc.doi-lich', compact('lich', 'lichThayThe', 'soKhachHienCo'));
    }

    // Xử lý dời lịch
    public function xuLyDoiLich(Request $request, LichTraiNghiem $lich)
    {
        $request->validate([
            'MaLichMoi' => ['required', 'integer',
                Rule::exists('lich_trai_nghiem', 'MaLich'),
                Rule::notIn([$lich->MaLich]),
            ],
            'LyDoDoi' => ['required', 'string', 'min:10', 'max:500'],
        ], [
            'MaLichMoi.required' => 'Vui lòng chọn lịch thay thế.',
            'MaLichMoi.exists'   => 'Lịch thay thế không tồn tại.',
            'MaLichMoi.not_in'   => 'Lịch thay thế phải khác lịch hiện tại.',
            'LyDoDoi.required'   => 'Vui lòng nhập lý do dời lịch.',
            'LyDoDoi.min'        => 'Lý do phải có ít nhất 10 ký tự.',
        ]);

        $lichMoi = LichTraiNghiem::with(['hoatDong.diaDiem'])->findOrFail($request->MaLichMoi);
        $lich->load(['hoatDong.diaDiem', 'donDatLichs.khachHang']);

        // Kiểm tra lịch mới còn đủ chỗ
        $soKhachCan = $lich->donDatLichs()
            ->whereIn('TrangThai', ['Đã thanh toán', 'Chờ thanh toán'])
            ->sum(DB::raw('SLNguoiLon + SLTreEm'));

        $daDatMoi = $lichMoi->donDatLichs()
            ->whereIn('TrangThai', ['Đã thanh toán', 'Chờ thanh toán'])
            ->sum(DB::raw('SLNguoiLon + SLTreEm'));

        if (($lichMoi->SoChoToiDa - $daDatMoi) < $soKhachCan) {
            return back()
                ->withInput()
                ->withErrors(['MaLichMoi' => "Lịch thay thế không đủ chỗ. Cần {$soKhachCan} chỗ, còn " . ($lichMoi->SoChoToiDa - $daDatMoi) . " chỗ."]);
        }

        DB::transaction(function () use ($lich, $lichMoi, $request) {
            // 1. Chuyển tất cả đơn hợp lệ sang lịch mới
            $lich->donDatLichs()
                ->whereIn('TrangThai', ['Đã thanh toán', 'Chờ thanh toán'])
                ->update([
                    'MaLich'   => $lichMoi->MaLich,
                    'LyDoHuy'  => 'Dời lịch: ' . $request->LyDoDoi,
                ]);

            // 2. Đánh dấu lịch cũ là "Đã dời"
            $lich->update([
                'TrangThai' => 'Đã dời',
                'LyDoDoi'   => $request->LyDoDoi,
                'MaLichMoi' => $lichMoi->MaLich,
            ]);

            // 3. Gửi email thông báo cho từng khách hàng có đơn
            $daDatKhach = $lich->donDatLichs()
                ->with('khachHang')
                ->whereIn('TrangThai', ['Đã thanh toán', 'Chờ thanh toán'])
                ->get();

            // Load lại lich với relation sau khi update
            $lichCuFull = LichTraiNghiem::with(['hoatDong.diaDiem'])->find($lich->MaLich);
            $lichMoiFull = LichTraiNghiem::with(['hoatDong.diaDiem'])->find($lichMoi->MaLich);

            $daDatKhach->unique('MaKH')->each(function ($don) use ($lichCuFull, $lichMoiFull, $request) {
                $kh = $don->khachHang;
                if ($kh && $kh->Email) {
                    try {
                        Mail::to($kh->Email)->send(new DoiLichMail(
                            hoTen: $kh->HoTen,
                            lichCu: $lichCuFull,
                            lichMoi: $lichMoiFull,
                            lyDo: $request->LyDoDoi,
                        ));
                    } catch (\Throwable) {
                        // Không để lỗi mail làm hỏng toàn bộ transaction
                    }
                }
            });
        });

        return redirect()
            ->route('quanly.lich-to-chuc.index')
            ->with('toast_ok', "Đã dời lịch #{$lich->MaLich} sang lịch #{$request->MaLichMoi} thành công.");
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
