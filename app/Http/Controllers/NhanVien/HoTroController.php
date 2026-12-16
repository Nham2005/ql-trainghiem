<?php

namespace App\Http\Controllers\NhanVien;

use App\Http\Controllers\Controller;
use App\Models\DonDatLich;
use App\Models\KhachHang;
use App\Models\NhanVien;
use App\Models\TinNhan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HoTroController extends Controller
{
    /**
     * Trang danh sách hội thoại khách hàng cần hỗ trợ
     */
    public function index(Request $request): View
    {
        $loc = $request->query('loc', 'tat-ca');
        $tuKhoa = trim((string) $request->query('tu_khoa', ''));

        $nhomKhach = TinNhan::select('MaKH')
            ->selectRaw('MAX(ThoiGian) as thoi_gian_cuoi')
            ->selectRaw('MAX(MaTinNhan) as ma_tin_cuoi')
            ->selectRaw('COUNT(*) as tong_tin')
            ->whereNotNull('MaKH')
            ->groupBy('MaKH')
            ->orderByDesc('thoi_gian_cuoi')
            ->orderByDesc('ma_tin_cuoi')
            ->get();

        $dsMaKH = $nhomKhach->pluck('MaKH')->all();
        $dsMaTinCuoi = $nhomKhach->pluck('ma_tin_cuoi')->all();

        $khachHangsMap = KhachHang::whereIn('MaKH', $dsMaKH)->get()->keyBy('MaKH');
        $tinCuoiMap = TinNhan::with('nhanVien')->whereIn('MaTinNhan', $dsMaTinCuoi)->get()->keyBy('MaTinNhan');

        // Đếm số đơn đặt lịch của từng khách để hiển thị nhanh trên bảng
        $soDonMap = DonDatLich::select('MaKH')
            ->selectRaw('COUNT(*) as tong_don')
            ->whereIn('MaKH', $dsMaKH)
            ->groupBy('MaKH')
            ->pluck('tong_don', 'MaKH');

        $tatCaHoiThoai = collect();
        foreach ($nhomKhach as $item) {
            $khach = $khachHangsMap->get($item->MaKH);
            $tinCuoi = $tinCuoiMap->get($item->ma_tin_cuoi);

            if (! $khach) {
                continue;
            }

            $choPhanHoi = $tinCuoi ? (! $this->laTinNhanNhanVien($tinCuoi)) : false;

            $tatCaHoiThoai->push([
                'khach_hang'   => $khach,
                'tin_cuoi'     => $tinCuoi,
                'tong_tin'     => (int) $item->tong_tin,
                'tong_don'     => (int) ($soDonMap[$khach->MaKH] ?? 0),
                'cho_phan_hoi' => $choPhanHoi,
            ]);
        }

        $dem = [
            'tong_hoi_thoai' => $tatCaHoiThoai->count(),
            'cho_phan_hoi'   => $tatCaHoiThoai->where('cho_phan_hoi', true)->count(),
            'tin_hom_nay'    => TinNhan::whereDate('ThoiGian', today())->count(),
            'da_phan_hoi'    => $tatCaHoiThoai->where('cho_phan_hoi', false)->count(),
        ];

        $danhSachLoc = $tatCaHoiThoai->filter(function (array $ht) use ($loc, $tuKhoa) {
            if ($loc === 'cho-phan-hoi' and ! $ht['cho_phan_hoi']) {
                return false;
            }

            if ($tuKhoa !== '') {
                $kw = mb_strtolower($tuKhoa);
                $ten = mb_strtolower((string) ($ht['khach_hang']->HoTen ?? ''));
                $sdt = mb_strtolower((string) ($ht['khach_hang']->SDT ?? ''));
                $email = mb_strtolower((string) ($ht['khach_hang']->Email ?? ''));
                $noiDung = mb_strtolower((string) ($ht['tin_cuoi'] ? $ht['tin_cuoi']->NoiDung : ''));

                if (! str_contains($ten, $kw) and ! str_contains($sdt, $kw) and ! str_contains($email, $kw) and ! str_contains($noiDung, $kw)) {
                    return false;
                }
            }

            return true;
        })->values();

        // Phân trang danh sách hội thoại (10 khách / trang)
        $perPage = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $hoiThoais = new LengthAwarePaginator(
            $danhSachLoc->forPage($currentPage, $perPage)->values(),
            $danhSachLoc->count(),
            $perPage,
            $currentPage,
            [
                'path'  => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('nhan-vien.ho-tro.danh-sach', [
            'hoiThoais' => $hoiThoais,
            'loc'       => $loc,
            'tuKhoa'    => $tuKhoa,
            'dem'       => $dem,
        ]);
    }

    /**
     * Trang chi tiết: Cột trái hiển thị thông tin & danh sách đơn đặt lịch, cột phải là khung chat
     */
    public function show(int $maKH): View
    {
        $khachHang = KhachHang::findOrFail($maKH);

        $tinNhans = TinNhan::with('nhanVien')
            ->where('MaKH', $khachHang->MaKH)
            ->orderBy('ThoiGian')
            ->orderBy('MaTinNhan')
            ->get()
            ->map(function (TinNhan $tn) {
                $tn->setAttribute('la_nhan_vien', $this->laTinNhanNhanVien($tn));
                return $tn;
            });

        $tinCuoi = $tinNhans->last();
        $choPhanHoi = $tinCuoi ? (! $tinCuoi->la_nhan_vien) : false;

        $donDatLichs = DonDatLich::with('lich.hoatDong')
            ->where('MaKH', $khachHang->MaKH)
            ->orderByDesc('MaDon')
            ->get();

        return view('nhan-vien.ho-tro.chi-tiet', [
            'khachHang'   => $khachHang,
            'tinNhans'    => $tinNhans,
            'donDatLichs' => $donDatLichs,
            'choPhanHoi'  => $choPhanHoi,
        ]);
    }

    /**
     * Nhân viên gửi tin nhắn phản hồi cho khách hàng
     */
    public function guiTinNhan(Request $request, int $maKH)
    {
        $khach = KhachHang::findOrFail($maKH);

        $validated = $request->validate(
            [
                'NoiDung' => ['required', 'string', 'max:2000'],
            ],
            [
                'NoiDung.required' => 'Vui lòng nhập nội dung tin nhắn phản hồi.',
                'NoiDung.max'      => 'Nội dung tin nhắn tối đa 2000 ký tự.',
            ]
        );

        $tinNhan = TinNhan::create([
            'MaNV'     => $this->layMaNVHienTai(),
            'MaKH'     => $khach->MaKH,
            'NguoiGui' => 'Nhân viên',
            'NoiDung'  => trim((string) $validated['NoiDung']),
            'ThoiGian' => now(),
        ]);

        $tinNhan->load('nhanVien');

        if ($request->expectsJson()) {
            return response()->json([
                'ok'       => true,
                'tin_nhan' => $this->dinhDangTinNhan($tinNhan),
            ]);
        }

        return redirect()->route('nhanvien.ho-tro.show', $khach->MaKH);
    }

    /**
     * API lấy tin nhắn mới (phục vụ tự động cập nhật khung chat mà không cần F5)
     */
    public function layTinNhanMoi(Request $request, int $maKH): JsonResponse
    {
        $sauId = (int) $request->query('sau_id', 0);

        $dsTin = TinNhan::with('nhanVien')
            ->where('MaKH', $maKH)
            ->where('MaTinNhan', '>', $sauId)
            ->orderBy('MaTinNhan')
            ->get()
            ->map(fn (TinNhan $tn) => $this->dinhDangTinNhan($tn))
            ->values();

        return response()->json([
            'tin_nhans' => $dsTin,
        ]);
    }

    private function dinhDangTinNhan(TinNhan $tn): array
    {
        $laNhanVien = $this->laTinNhanNhanVien($tn);
        $tenNV = $tn->nhanVien ? $tn->nhanVien->HoTen : 'Nhân viên hỗ trợ';

        return [
            'id'            => (int) $tn->MaTinNhan,
            'la_nhan_vien'  => $laNhanVien,
            'nguoi_gui_ten' => $laNhanVien ? $tenNV : 'Khách hàng',
            'noi_dung'      => (string) $tn->NoiDung,
            'thoi_gian'     => $tn->ThoiGian ? $tn->ThoiGian->format('H:i d/m/Y') : '',
        ];
    }

    private function laTinNhanNhanVien(TinNhan $tn): bool
    {
        $nguoiGui = mb_strtolower(trim((string) $tn->NguoiGui));

        if (in_array($nguoiGui, ['nhân viên', 'nhanvien', 'nhan vien', 'nv', 'staff', '1'], true)) {
            return true;
        }

        if ($nguoiGui === '' and $tn->MaNV !== null) {
            return true;
        }

        return false;
    }

    private function layMaNVHienTai(): ?int
    {
        if (Auth::guard('staff')->check()) {
            return (int) Auth::guard('staff')->id();
        }

        if (Auth::guard('nhanvien')->check()) {
            return (int) Auth::guard('nhanvien')->id();
        }

        $user = Auth::user();
        if ($user instanceof NhanVien) {
            return (int) $user->MaNV;
        }

        if (session()->has('MaNV')) {
            return (int) session('MaNV');
        }

        $maNV = NhanVien::value('MaNV');
        return $maNV ? (int) $maNV : null;
    }
}