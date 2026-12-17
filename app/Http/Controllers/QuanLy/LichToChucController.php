<?php

namespace App\Http\Controllers\QuanLy;

use Carbon\Carbon;

use App\Http\Controllers\Controller;
use App\Mail\CapNhatPhanCongLichMail;
use App\Mail\DoiLichMail;
use App\Models\HDTraiNghiem;
use App\Models\HuongDanVien;
use App\Models\LichTraiNghiem;
use App\Models\NhanVien;
use App\Models\VaiTro;
use App\Services\GoogleMailException;
use App\Services\GoogleMailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

// Quản lý lịch tổ chức trải nghiệm (bảng lich_trai_nghiem).
// Admin + Quản lý: xem, thêm, sửa, đổi trạng thái, xóa (khi chưa có đơn).
// Nhân viên: chỉ được xem (phân quyền ở route).
class LichToChucController extends Controller
{
    private const TRANG_THAI = ['Còn chỗ', 'Hết chỗ', 'Đã hủy'];
    private const TRANG_THAI_LOC = ['Còn chỗ', 'Hết chỗ', 'Đã hủy', 'Đã dời'];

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
                'donDatLichs as so_don' => fn ($q) => $q->whereNotIn(
                    'TrangThai',
                    ['Đã hủy', 'Chờ hoàn tiền', 'Đã hoàn tiền', 'Đã hết hiệu lực']
                ),
            ])
            ->withSum([
                'donDatLichs as da_dat_nl' => fn ($q) => $q->whereNotIn(
                    'TrangThai',
                    ['Đã hủy', 'Chờ hoàn tiền', 'Đã hoàn tiền', 'Đã hết hiệu lực']
                ),
            ], 'SLNguoiLon')
            ->withSum([
                'donDatLichs as da_dat_te' => fn ($q) => $q->whereNotIn(
                    'TrangThai',
                    ['Đã hủy', 'Chờ hoàn tiền', 'Đã hoàn tiền', 'Đã hết hiệu lực']
                ),
            ], 'SLTreEm')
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
            'nhanViens'     => NhanVien::with('vaiTro')
                ->whereHas('vaiTro', fn ($query) => $query->where('TenVT', 'Nhân viên'))
                ->orderBy('HoTen')
                ->get(),
            'dsTrangThai' => self::TRANG_THAI,
            'coDonHieuLuc' => false,
            'soKhachDaDat' => 0,
        ]);
    }

    // Lưu lịch mới
    public function store(Request $request, GoogleMailService $googleMail)
    {
        try {
            $googleMail->assertConfigured();
        } catch (GoogleMailException $exception) {
            return back()->withInput()->withErrors([
                'gmail' => $exception->getMessage(),
            ]);
        }

        $data = $this->validated($request);

        $lich = LichTraiNghiem::create($data);
        $lich->load(['hoatDong', 'huongDanVien', 'nhanVien']);

        $nguoiNhan = [
            [
                'email' => $lich->huongDanVien->Email,
                'ten' => $lich->huongDanVien->TenHDV,
                'vaiTro' => 'Hướng dẫn viên',
            ],
            [
                'email' => $lich->nhanVien->Email,
                'ten' => $lich->nhanVien->HoTen,
                'vaiTro' => 'Nhân viên phụ trách',
            ],
        ];
        $soGuiThanhCong = 0;
        $guiThatBai = [];

        foreach ($nguoiNhan as $nguoi) {
            if (! filter_var($nguoi['email'], FILTER_VALIDATE_EMAIL)) {
                $guiThatBai[] = $nguoi['vaiTro'];
                Log::warning('Không thể gửi email lịch mới do địa chỉ email không hợp lệ.', [
                    'MaLich' => $lich->MaLich,
                    'vaiTro' => $nguoi['vaiTro'],
                ]);
                continue;
            }

            try {
                $googleMail->sendScheduleEmail(
                    $lich,
                    $nguoi['email'],
                    $nguoi['ten'],
                    $nguoi['vaiTro'],
                );
                $soGuiThanhCong++;
            } catch (GoogleMailException $exception) {
                $guiThatBai[] = $nguoi['vaiTro'];
                Log::error('Không thể gửi email lịch mới cho người được phân công.', [
                    'MaLich' => $lich->MaLich,
                    'vaiTro' => $nguoi['vaiTro'],
                    'reason' => $exception->getMessage(),
                ]);
            }
        }

        if ($guiThatBai !== []) {
            $vaiTroThatBai = implode(' và ', $guiThatBai);
            return redirect()
                ->route('quanly.lich-to-chuc.show', $lich)
                ->with('toast_loi', "Lịch đã được lưu. Gửi thành công {$soGuiThanhCong}/2 email; chưa gửi được cho {$vaiTroThatBai}.");
        }

        return redirect()
            ->route('quanly.lich-to-chuc.index')
            ->with('toast_ok', 'Đã thêm lịch tổ chức mới và gửi email cho hướng dẫn viên, nhân viên phụ trách.');
    }

    public function guiLaiEmailHDV(LichTraiNghiem $lich, GoogleMailService $googleMail)
    {
        try {
            $lich->loadMissing('huongDanVien');
            $googleMail->sendScheduleEmail(
                $lich,
                $lich->huongDanVien->Email,
                $lich->huongDanVien->TenHDV,
                'Hướng dẫn viên',
            );
        } catch (GoogleMailException $exception) {
            Log::error('Không thể gửi lại email lịch cho hướng dẫn viên.', [
                'MaLich' => $lich->MaLich,
                'reason' => $exception->getMessage(),
            ]);

            return back()->with('toast_loi', 'Chưa gửi được email. Hãy kiểm tra Gmail và thử lại.');
        }

        return back()->with('toast_ok', 'Đã gửi lại thông tin lịch đến hướng dẫn viên.');
    }

    // Xem chi tiết 1 ca
    public function show(LichTraiNghiem $lich)
    {
        $lich->load(['hoatDong.diaDiem', 'huongDanVien', 'nhanVien', 'donDatLichs.khachHang']);

        $daDat = $lich->soChoDaDat();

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

        $lich->load(['hoatDong.diaDiem', 'huongDanVien', 'nhanVien']);
        $lich->syncAvailabilityStatus();

        return view('quan-ly.lich-to-chuc.bieu-mau', [
            'lich'          => $lich,
            'hoatDongs'     => HDTraiNghiem::where('TrangThai', 'Đang mở')->orderBy('TenTN')->get(),
            'huongDanViens' => HuongDanVien::where('TrangThai', 'Đang hoạt động')->orderBy('TenHDV')->get(),
            'nhanViens'     => NhanVien::with('vaiTro')
                ->whereHas('vaiTro', fn ($query) => $query->where('TenVT', 'Nhân viên'))
                ->orderBy('HoTen')
                ->get(),
            'dsTrangThai'   => self::TRANG_THAI,
            'coDonHieuLuc'  => $lich->hasActiveBookings(),
            'soKhachDaDat'  => $lich->soChoDaDat(),
        ]);
    }

    // Cập nhật lịch
    public function update(Request $request, LichTraiNghiem $lich, GoogleMailService $googleMail)
    {
        // Không cho update lịch đã qua
        if ($lich->NgayDienRa->isPast() && !$lich->NgayDienRa->isToday()) {
            return redirect()
                ->route('quanly.lich-to-chuc.show', $lich)
                ->with('toast_loi', "Không thể cập nhật lịch #{$lich->MaLich} vì đã diễn ra.");
        }

        $lich->load(['huongDanVien', 'nhanVien']);
        $huongDanVienCu = $lich->huongDanVien;
        $nhanVienCu = $lich->nhanVien;
        $maHDVCu = (int) $lich->MaHDV;
        $maNVCu = (int) $lich->MaNV;
        $soChoCu = (int) $lich->SoChoToiDa;
        $trangThaiCu = $lich->TrangThai;

        $request->merge([
            'MaTN' => $lich->MaTN,
            'NgayDienRa' => $lich->NgayDienRa->format('Y-m-d'),
            'GioBD' => substr((string) $lich->GioBD, 0, 5),
        ]);
        $data = $this->validated($request, $lich);

        if ($lich->hasActiveBookings() && $data['TrangThai'] === 'Đã hủy') {
            return back()->withInput()->withErrors([
                'TrangThai' => 'Không thể hủy lịch vì đã có khách đặt chỗ.',
            ]);
        }

        if (!in_array($data['TrangThai'], ['Đã hủy', 'Đã dời'], true)) {
            $data['TrangThai'] = $lich->soChoDaDat() >= (int) $data['SoChoToiDa']
                ? 'Hết chỗ'
                : 'Còn chỗ';
        }

        $data = array_intersect_key($data, array_flip(['MaHDV', 'MaNV', 'SoChoToiDa', 'TrangThai']));
        $huongDanVienMoi = HuongDanVien::findOrFail($data['MaHDV']);
        $nhanVienMoi = NhanVien::findOrFail($data['MaNV']);
        $coThayDoi = $maHDVCu !== (int) $data['MaHDV']
            || $maNVCu !== (int) $data['MaNV']
            || $soChoCu !== (int) $data['SoChoToiDa']
            || $trangThaiCu !== $data['TrangThai'];
        $nguoiNhan = [];
        $emailKhongHopLe = [];

        if ($coThayDoi) {
            $cacPhanCong = [
                [
                    'cu' => $huongDanVienCu,
                    'moi' => $huongDanVienMoi,
                    'maCu' => $maHDVCu,
                    'maMoi' => (int) $data['MaHDV'],
                    'vaiTro' => 'Hướng dẫn viên',
                ],
                [
                    'cu' => $nhanVienCu,
                    'moi' => $nhanVienMoi,
                    'maCu' => $maNVCu,
                    'maMoi' => (int) $data['MaNV'],
                    'vaiTro' => 'Nhân viên phụ trách',
                ],
            ];

            foreach ($cacPhanCong as $phanCong) {
                if ($phanCong['maCu'] === $phanCong['maMoi']) {
                    $nguoiNhan[] = [
                        'nguoi' => $phanCong['moi'],
                        'vaiTro' => $phanCong['vaiTro'],
                        'thongBao' => 'Lịch bạn đang phụ trách đã được cập nhật.',
                    ];
                    continue;
                }

                if ($phanCong['cu']) {
                    $nguoiNhan[] = [
                        'nguoi' => $phanCong['cu'],
                        'vaiTro' => $phanCong['vaiTro'],
                        'thongBao' => 'Bạn không còn được phân công cho lịch này sau khi cập nhật.',
                    ];
                }

                $nguoiNhan[] = [
                    'nguoi' => $phanCong['moi'],
                    'vaiTro' => $phanCong['vaiTro'],
                    'thongBao' => 'Bạn được phân công phụ trách lịch này sau khi cập nhật.',
                ];
            }

            foreach ($nguoiNhan as $index => $thongTin) {
                $email = trim((string) $thongTin['nguoi']->Email);
                $ten = $thongTin['nguoi'] instanceof NhanVien
                    ? $thongTin['nguoi']->HoTen
                    : $thongTin['nguoi']->TenHDV;

                if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
                    $emailKhongHopLe[] = $thongTin['vaiTro'] . ': ' . $ten;
                    unset($nguoiNhan[$index]);
                    continue;
                }

                $nguoiNhan[$index]['email'] = $email;
                $nguoiNhan[$index]['ten'] = $ten;
            }

            $nguoiNhan = array_values($nguoiNhan);
            if ($nguoiNhan !== []) {
                try {
                    $googleMail->assertConfigured();
                } catch (GoogleMailException $exception) {
                    Log::error('Không thể cập nhật phân công lịch vì chưa cấu hình email thông báo.', [
                        'MaLich' => $lich->MaLich,
                        'reason' => $exception->getMessage(),
                    ]);

                    return back()->withInput()->with(
                        'toast_loi',
                        'Chưa lưu thay đổi phân công vì email thông báo chưa được cấu hình.'
                    );
                }
            }
        }

        $lichCu = clone $lich;
        $khachCanThongBao = collect();
        if ($coThayDoi) {
            $khachCanThongBao = $lich->donDatLichs()
                ->whereIn('TrangThai', ['Chờ thanh toán', 'Đã thanh toán', 'Sắp diễn ra'])
                ->with('khachHang')->get()->pluck('khachHang')->filter()->unique('MaKH');
        }

        DB::transaction(function () use ($lich, $data, $coThayDoi) {
            $lich->update($data);
            if ($coThayDoi) {
                $lich->donDatLichs()
                    ->whereIn('TrangThai', ['Chờ thanh toán', 'Đã thanh toán', 'Sắp diễn ra'])
                    ->update([
                        'MaLichDeXuat' => $lich->MaLich,
                        'TrangThaiXacNhanDoi' => 'ChoXacNhan',
                    ]);
            }
        });
        $lich->syncAvailabilityStatus();
        $lich->unsetRelation('huongDanVien');
        $lich->unsetRelation('nhanVien');
        $lich->load(['hoatDong', 'huongDanVien', 'nhanVien']);

        $soGuiThanhCong = 0;
        $soGuiThatBai = 0;
        foreach ($nguoiNhan as $thongTin) {
            try {
                $googleMail->sendScheduleAssignmentUpdateEmail(new CapNhatPhanCongLichMail(
                    emailNhan: $thongTin['email'],
                    emailGui: (string) config('mail.mailers.schedule.username'),
                    hoTen: $thongTin['ten'],
                    vaiTro: $thongTin['vaiTro'],
                    thongBao: $thongTin['thongBao'],
                    lich: $lich,
                ));
                $soGuiThanhCong++;
            } catch (GoogleMailException $exception) {
                $soGuiThatBai++;
                Log::error('Không thể gửi email cập nhật phân công lịch.', [
                    'MaLich' => $lich->MaLich,
                    'email' => $thongTin['email'],
                    'reason' => $exception->getMessage(),
                ]);
            }
        }

        foreach ($khachCanThongBao as $khach) {
            if (!filter_var($khach->Email, FILTER_VALIDATE_EMAIL)) {
                $emailKhongHopLe[] = 'Khách hàng: ' . $khach->HoTen;
                continue;
            }
            try {
                $googleMail->sendScheduleChangeEmail(new DoiLichMail(
                    emailNhan: $khach->Email,
                    emailGui: (string) config('mail.mailers.schedule.username'),
                    hoTen: $khach->HoTen,
                    lichCu: $lichCu,
                    lichMoi: $lich,
                    lyDo: 'Quản lý đã cập nhật thông tin ca trải nghiệm.',
                ));
                $soGuiThanhCong++;
            } catch (GoogleMailException $exception) {
                $soGuiThatBai++;
                Log::error('Không thể gửi email cập nhật ca cho khách hàng.', [
                    'MaKH' => $khach->MaKH,
                    'reason' => $exception->getMessage(),
                ]);
            }
        }

        if ($emailKhongHopLe !== []) {
            Log::warning('Người bị ảnh hưởng bởi cập nhật phân công không có email hợp lệ.', [
                'MaLich' => $lich->MaLich,
                'nguoiNhan' => $emailKhongHopLe,
            ]);
        }

        if ($soGuiThatBai > 0 || $emailKhongHopLe !== []) {
            $thongBao = "Đã cập nhật lịch #{$lich->MaLich}. Gửi thành công {$soGuiThanhCong} email, thất bại {$soGuiThatBai} email.";
            if ($emailKhongHopLe !== []) {
                $thongBao .= ' Một số người bị ảnh hưởng không có email hợp lệ.';
            }

            return redirect()->route('quanly.lich-to-chuc.index')->with('toast_loi', $thongBao);
        }

        $thongBao = "Đã cập nhật lịch #{$lich->MaLich} thành công.";
        if ($soGuiThanhCong > 0) {
            $thongBao .= " Đã gửi email thông báo đến {$soGuiThanhCong} người bị ảnh hưởng.";
        }

        return redirect()
            ->route('quanly.lich-to-chuc.index')
            ->with('toast_ok', $thongBao);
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

        $coaDon = $lich->hasActiveBookings();

        if ($coaDon) {
            return back()->with('error', "Không thể xóa lịch #{$lich->MaLich} vì đã có khách đặt lịch.");
        }

        $maLich = $lich->MaLich;
        $lich->delete();

        return redirect()
            ->route('quanly.lich-to-chuc.index')
            ->with('status', "Đã xóa lịch #{$maLich}.");
    }

    // Calendar: lịch theo tháng
    // Calendar: lịch theo tháng
    private function lichThang(Request $request)
    {
        $thang = (int) ($request->query('thang') ?: now()->month);
        $nam   = (int) ($request->query('nam')   ?: now()->year);
        $maTN  = $request->query('MaTN'); // Lọc hoạt động
        $trangThai = $request->query('trang_thai'); // Lọc trạng thái (MỚI)

        // Clamp tháng hợp lệ
        if ($thang < 1) { $thang = 12; $nam--; }
        if ($thang > 12){ $thang = 1;  $nam++; }

        $dauThang = \Carbon\Carbon::createFromDate($nam, $thang, 1)->startOfMonth();
        $cuoiThang = $dauThang->copy()->endOfMonth();

        $lichs = LichTraiNghiem::query()
            ->with(['hoatDong', 'huongDanVien', 'lichMoi'])
            ->withSum([
                'donDatLichs as da_dat' => fn ($q) =>
                    $q->whereNotIn('TrangThai', ['Đã hủy', 'Chờ hoàn tiền', 'Đã hoàn tiền', 'Đã hết hiệu lực']),
            ], 'SLNguoiLon')
            ->withSum([
                'donDatLichs as da_dat_tre_em' => fn ($q) =>
                    $q->whereNotIn('TrangThai', ['Đã hủy', 'Chờ hoàn tiền', 'Đã hoàn tiền', 'Đã hết hiệu lực']),
            ], 'SLTreEm')
            ->withCount([
                'donDatLichs as so_don_hieu_luc' => fn ($q) =>
                    $q->whereNotIn('TrangThai', ['Đã hủy', 'Chờ hoàn tiền', 'Đã hoàn tiền', 'Đã hết hiệu lực']),
            ])
            ->whereDate('NgayDienRa', '>=', $dauThang)
            ->whereDate('NgayDienRa', '<=', $cuoiThang)
            ->when($maTN, fn ($q) => $q->where('MaTN', $maTN)) // Lọc theo hoạt động
            ->when($trangThai, fn ($q) => $q->where('TrangThai', $trangThai)) // Lọc theo trạng thái (MỚI)
            ->orderBy('NgayDienRa')
            ->orderBy('GioBD')
            ->get()
            ->groupBy(fn ($l) => $l->NgayDienRa->format('Y-m-d'));

        $lichThangFlatten = $lichs->flatten();
        $choDangDoiTheoLich = collect();
        $maLichTrongThang = $lichThangFlatten->pluck('MaLich')->all();

        if ($maLichTrongThang !== []
            && Schema::hasColumn('don_dat_lich', 'MaLichDeXuat')
            && Schema::hasColumn('don_dat_lich', 'TrangThaiXacNhanDoi')) {
            $choDangDoiTheoLich = DB::table('don_dat_lich')
                ->select('MaLichDeXuat')
                ->selectRaw('SUM(SLNguoiLon + SLTreEm) as cho_dang_doi')
                ->selectRaw('COUNT(*) as don_dang_doi')
                ->whereIn('MaLichDeXuat', $maLichTrongThang)
                ->where('TrangThaiXacNhanDoi', 'ChoXacNhan')
                ->whereNotIn('TrangThai', ['Đã hủy', 'Chờ hoàn tiền', 'Đã hoàn tiền', 'Đã hết hiệu lực'])
                ->groupBy('MaLichDeXuat')
                ->get()
                ->keyBy('MaLichDeXuat');
        }

        $lichThangFlatten->each(function ($l) use ($choDangDoiTheoLich) {
            $donDangDoi = $choDangDoiTheoLich->get($l->MaLich);
            $choDangDoi = (int) ($donDangDoi->cho_dang_doi ?? 0);

            $l->setAttribute('cho_dang_doi', $choDangDoi);
            $l->setAttribute('don_dang_doi', (int) ($donDangDoi->don_dang_doi ?? 0));
            $l->setAttribute(
                'da_dat_hien_thi',
                (int) ($l->da_dat ?? 0) + (int) ($l->da_dat_tre_em ?? 0) + $choDangDoi
            );
        });

        $lichsJson = $lichThangFlatten->map(function ($l) {
            return [
                'id'         => $l->MaLich,
                'ten'        => $l->hoatDong?->TenTN ?? '—',
                'ngay'       => $l->NgayDienRa?->format('d/m/Y'),
                'gio'        => substr((string)$l->GioBD, 0, 5),
                'hdv'        => $l->huongDanVien?->TenHDV ?? '—',
                'da_dat'     => (int) $l->da_dat_hien_thi,
                'cho_dang_doi' => (int) $l->cho_dang_doi,
                'co_don'     => (int) ($l->so_don_hieu_luc ?? 0) > 0 || (int) $l->don_dang_doi > 0,
                'toi_da'     => $l->SoChoToiDa,
                'trang_thai' => $l->TrangThai,
                'ngay_doi_den' => $l->lichMoi?->NgayDienRa?->format('d/m/Y'),
                'gio_doi_den' => $l->lichMoi ? substr((string) $l->lichMoi->GioBD, 0, 5) : null,
                'da_qua'     => $l->NgayDienRa->isPast() && !$l->NgayDienRa->isToday(),
                'url_chi_tiet' => route('quanly.lich-to-chuc.show', $l),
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
            'dsTrangThai'   => self::TRANG_THAI_LOC,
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
    public function xuLyDoiLich(Request $request, LichTraiNghiem $lich, GoogleMailService $googleMail)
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

        if ((int) $lichMoi->MaTN !== (int) $lich->MaTN
            || !in_array($lichMoi->TrangThai, ['Còn chỗ', 'Hết chỗ'], true)
            || Carbon::parse($lichMoi->NgayDienRa->toDateString() . ' ' . $lichMoi->GioBD)->lte(now())) {
            return back()->withInput()->withErrors(['MaLichMoi' => 'Hãy chọn một ca còn hiệu lực của cùng hoạt động.']);
        }

        if (\App\Models\DonDatLich::where('MaLichDeXuat', $lich->MaLich)
            ->whereColumn('MaLich', '<>', 'MaLichDeXuat')
            ->where('TrangThaiXacNhanDoi', 'ChoXacNhan')->exists()) {
            return back()->withInput()->withErrors(['MaLichMoi' => 'Ca này đang được đề xuất cho khách khác. Hãy chờ họ phản hồi trước khi dời ca.']);
        }

        $donAnhHuong = $lich->donDatLichs()
            ->whereIn('TrangThai', ['Đã thanh toán', 'Chờ thanh toán'])
            ->with('khachHang')
            ->get();

        // Kiểm tra lịch mới còn đủ chỗ
        $soKhachCan = $donAnhHuong->sum(fn ($don) => $don->SLNguoiLon + $don->SLTreEm);

        $daDatMoi = $lichMoi->soChoDaDat();

        if (($lichMoi->SoChoToiDa - $daDatMoi) < $soKhachCan) {
            return back()
                ->withInput()
                ->withErrors(['MaLichMoi' => "Lịch thay thế không đủ chỗ. Cần {$soKhachCan} chỗ, còn " . ($lichMoi->SoChoToiDa - $daDatMoi) . " chỗ."]);
        }

        $khachHangAnhHuong = $donAnhHuong
            ->map(fn ($don) => $don->khachHang)
            ->filter()
            ->unique('MaKH')
            ->values();
        $nguoiNhan = $khachHangAnhHuong
            ->filter(fn ($khachHang) => filter_var(trim((string) $khachHang->Email), FILTER_VALIDATE_EMAIL))
            ->unique(fn ($khachHang) => strtolower(trim($khachHang->Email)))
            ->values();
        $khachHangThieuEmail = $khachHangAnhHuong
            ->filter(fn ($khachHang) => !filter_var(trim((string) $khachHang->Email), FILTER_VALIDATE_EMAIL))
            ->values();

        if ($nguoiNhan->isNotEmpty()) {
            try {
                $googleMail->assertConfigured();
            } catch (GoogleMailException $exception) {
                Log::error('Không thể dời lịch vì chưa cấu hình được email thông báo.', [
                    'MaLich' => $lich->MaLich,
                    'reason' => $exception->getMessage(),
                ]);

                return back()->withInput()
                    ->with('toast_loi', 'Chưa dời lịch vì email thông báo chưa được cấu hình. Hãy kiểm tra cấu hình hệ thống.');
            }
        }

        $maDonAnhHuong = $donAnhHuong->pluck('MaDon');
        DB::transaction(function () use ($lich, $lichMoi, $request, $maDonAnhHuong) {
            // 1. Chuyển tất cả đơn hợp lệ sang lịch mới
            $lich->donDatLichs()
                ->whereIn('MaDon', $maDonAnhHuong)
                ->whereIn('TrangThai', ['Đã thanh toán', 'Chờ thanh toán'])
                ->update([
                    'MaLichDeXuat' => $lichMoi->MaLich,
                    'TrangThaiXacNhanDoi' => 'ChoXacNhan',
                ]);

            // 2. Đánh dấu lịch cũ là "Đã dời"
            $lich->update([
                'TrangThai' => 'Đã dời',
                'LyDoDoi'   => $request->LyDoDoi,
                'MaLichMoi' => $lichMoi->MaLich,
            ]);
        });
        $lichMoi->syncAvailabilityStatus();

        $lichCuFull = $lich->fresh(['hoatDong.diaDiem']);
        $lichMoiFull = $lichMoi->fresh(['hoatDong.diaDiem']);
        $soGuiThanhCong = 0;
        $soGuiThatBai = 0;

        foreach ($nguoiNhan as $khachHang) {
            try {
                $googleMail->sendScheduleChangeEmail(new DoiLichMail(
                    emailNhan: $khachHang->Email,
                    emailGui: (string) config('mail.mailers.schedule.username'),
                    hoTen: $khachHang->HoTen,
                    lichCu: $lichCuFull,
                    lichMoi: $lichMoiFull,
                    lyDo: $request->LyDoDoi,
                ));
                $soGuiThanhCong++;
            } catch (GoogleMailException $exception) {
                $soGuiThatBai++;
                Log::error('Không thể gửi email thông báo dời lịch cho khách hàng.', [
                    'MaLich' => $lich->MaLich,
                    'MaKH' => $khachHang->MaKH,
                    'reason' => $exception->getMessage(),
                ]);
            }
        }

        if ($khachHangThieuEmail->isNotEmpty()) {
            Log::warning('Một số khách bị ảnh hưởng bởi việc dời lịch không có email hợp lệ.', [
                'MaLich' => $lich->MaLich,
                'MaKH' => $khachHangThieuEmail->pluck('MaKH')->all(),
            ]);
        }

        $thongBaoDoiLich = "Đã dời lịch #{$lich->MaLich} sang lịch #{$request->MaLichMoi}.";
        if ($soGuiThatBai > 0 || $khachHangThieuEmail->isNotEmpty()) {
            $chiTietEmail = " Gửi thành công {$soGuiThanhCong} email, thất bại {$soGuiThatBai} email.";
            if ($khachHangThieuEmail->isNotEmpty()) {
                $chiTietEmail .= " {$khachHangThieuEmail->count()} khách hàng không có email hợp lệ.";
            }

            return redirect()
                ->route('quanly.lich-to-chuc.index')
                ->with('toast_loi', $thongBaoDoiLich . $chiTietEmail);
        }

        if ($soGuiThanhCong === 0) {
            $thongBaoDoiLich .= ' Không có khách hàng cần gửi email thông báo.';
        } else {
            $thongBaoDoiLich .= " Đã gửi email thông báo tới {$soGuiThanhCong} khách hàng.";
        }

        return redirect()
            ->route('quanly.lich-to-chuc.index')
            ->with('toast_ok', $thongBaoDoiLich);
    }

    // Validate dùng chung cho store và update
    private function validated(Request $request, ?LichTraiNghiem $lich = null): array
    {
        $minCho = max(1, $lich?->soChoDaDat() ?? 0);

        return $request->validate(
            [
                'MaTN'        => ['required', 'integer', Rule::exists('hd_trai_nghiem', 'MaTN')],
                'MaHDV'       => [
                    // Chỉ phân công HDV đang hoạt động (HDV "Ngừng hoạt động" không nhận ca mới)
                    'required', 'integer', Rule::exists('huong_dan_vien', 'MaHDV')->where('TrangThai', 'Đang hoạt động'),
                    // Hướng dẫn viên không được trùng ca (cùng ngày + giờ), trừ ca đang sửa
                    function ($attr, $val, $fail) use ($request, $lich) {
                        if (!preg_match('/^\d{2}:\d{2}$/', (string) $request->GioBD)) {
                            return;
                        }

                        $gioBD = $request->GioBD . ':00';
                        $trung = LichTraiNghiem::where('MaHDV', $val)
                            ->whereDate('NgayDienRa', $request->NgayDienRa)
                            ->where('GioBD', $gioBD)
                            ->whereNotIn('TrangThai', ['Đã hủy', 'Đã dời'])
                            ->when($lich, fn ($q) => $q->where('MaLich', '!=', $lich->MaLich))
                            ->exists();
                        if ($trung) {
                            $fail('Hướng dẫn viên này đã có ca vào ngày và giờ đó.');
                        }
                    },
                ],
                'MaNV'        => [
                    'required', 'integer', Rule::exists('nhan_vien', 'MaNV')->whereIn(
                        'MaVT',
                        VaiTro::where('TenVT', 'Nhân viên')->pluck('MaVT')
                    ),
                    // Nhân viên không được trùng ca, trừ ca đang sửa.
                    function ($attr, $val, $fail) use ($request, $lich) {
                        if (!preg_match('/^\d{2}:\d{2}$/', (string) $request->GioBD)) {
                            return;
                        }

                        $gioBD = $request->GioBD . ':00';
                        $trung = LichTraiNghiem::where('MaNV', $val)
                            ->whereDate('NgayDienRa', $request->NgayDienRa)
                            ->where('GioBD', $gioBD)
                            ->whereNotIn('TrangThai', ['Đã hủy', 'Đã dời'])
                            ->when($lich, fn ($q) => $q->where('MaLich', '!=', $lich->MaLich))
                            ->exists();
                        if ($trung) {
                            $fail('Nhân viên này đã có ca vào ngày và giờ đó.');
                        }
                    },
                ],
                'NgayDienRa'  => [
                    'required', 'date', 'after_or_equal:today',
                    // Kiểm tra ngày diễn ra phải nằm trong thời gian hoạt động (NgayBD - NgayKT)
                    function ($attr, $val, $fail) use ($request) {
                        $hoatDong = HDTraiNghiem::find($request->MaTN);
                        if ($hoatDong && $hoatDong->NgayBD && $hoatDong->NgayKT) {
                            $ngayDienRa = \Carbon\Carbon::parse($val);
                            if ($ngayDienRa->lt($hoatDong->NgayBD) || $ngayDienRa->gt($hoatDong->NgayKT)) {
                                $fail('Ngày diễn ra phải trong thời gian hoạt động (' . 
                                      $hoatDong->NgayBD->format('d/m/Y') . ' - ' . 
                                      $hoatDong->NgayKT->format('d/m/Y') . ').');
                            }
                        }
                    },
                ],
                'GioBD'       => ['required', 'date_format:H:i'],
                'SoChoToiDa'  => ['required', 'integer', "min:{$minCho}", 'max:500'],
                'TrangThai'   => [
                    'required',
                    Rule::in($lich && $lich->TrangThai === 'Đã dời'
                        ? [...self::TRANG_THAI, 'Đã dời']
                        : self::TRANG_THAI),
                ],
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
