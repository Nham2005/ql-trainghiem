<?php

namespace App\Http\Controllers\NhanVien;

use App\Http\Controllers\Controller;
use App\Models\DonDatLich;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class CheckInController extends Controller
{
    public function index(Request $request): View
    {
        $trangThai = $request->query('trang_thai', 'cho-checkin');
        $tuKhoa = trim((string) $request->query('tu_khoa', ''));
        $ngay = trim((string) $request->query('ngay', ''));

        // Tra cứu chính xác theo mã vé khi nhân viên nhập hoặc quét QR
        $veTimThay = null;
        $kiemTraVe = null;
        if ($tuKhoa !== '') {
            $veTimThay = DonDatLich::with(['khachHang', 'lich.hoatDong'])
                ->where('MaVe', $tuKhoa)
                ->first();

            if ($veTimThay) {
                $kiemTraVe = $this->danhGiaDieuKienCheckIn($veTimThay);
            }
        }

        $query = DonDatLich::with(['khachHang', 'lich.hoatDong']);

        if ($trangThai === 'hom-nay') {
            $query->whereIn('TrangThai', ['Đã thanh toán', 'Đã check-in'])
                ->whereHas('lich', function ($q) {
                    $q->whereDate('NgayDienRa', today());
                });
        } elseif ($trangThai === 'da-checkin') {
            $query->where(function ($q) {
                $q->whereNotNull('TGCheckin')
                    ->orWhere('TrangThai', 'Đã check-in');
            });
        } else {
            $query->where('TrangThai', 'Đã thanh toán')
                ->whereNull('TGCheckin');
        }

        if ($ngay !== '') {
            $query->whereHas('lich', function ($q) use ($ngay) {
                $q->whereDate('NgayDienRa', $ngay);
            });
        }

        if ($tuKhoa !== '') {
            $query->where(function ($q) use ($tuKhoa) {
                $q->where('MaVe', 'like', '%' . $tuKhoa . '%')
                    ->orWhereHas('khachHang', function ($kh) use ($tuKhoa) {
                        $kh->where('HoTen', 'like', '%' . $tuKhoa . '%');
                    });
            });
        }

        if ($trangThai === 'da-checkin') {
            $query->orderByDesc('TGCheckin');
        } else {
            $query->orderByRaw('CASE WHEN TGCheckin IS NULL THEN 0 ELSE 1 END')
                ->orderByDesc('MaDon');
        }

        $donDatLichs = $query->paginate(10)
            ->withQueryString()
            ->through(function (DonDatLich $don) {
                $don->setAttribute('kiem_tra', $this->danhGiaDieuKienCheckIn($don));
                return $don;
            });

        $dem = [
            'cho_checkin'     => DonDatLich::where('TrangThai', 'Đã thanh toán')->whereNull('TGCheckin')->count(),
            'hom_nay'         => DonDatLich::whereIn('TrangThai', ['Đã thanh toán', 'Đã check-in'])
                ->whereHas('lich', function ($q) {
                    $q->whereDate('NgayDienRa', today());
                })
                ->count(),
            'checkin_hom_nay' => DonDatLich::whereDate('TGCheckin', today())->count(),
            'da_checkin'      => DonDatLich::where(function ($q) {
                $q->whereNotNull('TGCheckin')->orWhere('TrangThai', 'Đã check-in');
            })->count(),
        ];

        return view('nhan-vien.kiem-tra-ve', [
            'donDatLichs' => $donDatLichs,
            'veTimThay'   => $veTimThay,
            'kiemTraVe'   => $kiemTraVe,
            'trangThai'   => $trangThai,
            'tuKhoa'      => $tuKhoa,
            'ngay'        => $ngay,
            'dem'         => $dem,
        ]);
    }

    public function xacNhan(int $id): RedirectResponse
    {
        $don = DonDatLich::with(['khachHang', 'lich.hoatDong'])->findOrFail($id);
        $ketQua = $this->danhGiaDieuKienCheckIn($don);

        // Chặn nếu thuộc trường hợp 1 (không hợp lệ), 2 (quá sớm), hoặc 4 (hết hạn)
        if ($ketQua['trang_thai'] !== 'hop_le') {
            return back()->with('error', $ketQua['thong_bao']);
        }

        // Đảm bảo cột TrangThai nhận được giá trị 'Đã check-in' (kể cả khi DB dùng kiểu ENUM)
        $this->damBaoCotTrangThaiCoDaCheckIn();

        // Trường hợp 3: Hợp lệ -> Lưu TGCheckin = NOW() và cập nhật TrangThai = 'Đã check-in'
        $don->update([
            'TGCheckin' => now(),
            'TrangThai' => 'Đã check-in',
        ]);

        $tenKhach = $don->khachHang ? $don->khachHang->HoTen : 'khách hàng';

        return back()->with('status', 'Check-in thành công cho ' . $tenKhach . ' (Mã vé: ' . $don->MaVe . ').');
    }

    /**
     * Đối chiếu 4 trường hợp điều kiện check-in so với NOW()
     */
    private function danhGiaDieuKienCheckIn(DonDatLich $don): array
    {
        if ($don->TrangThaiXacNhanDoi === 'ChoXacNhan') {
            return [
                'trang_thai' => 'chan',
                'gio_bd' => null,
                'gio_kt' => null,
                'thong_bao' => 'Khách cần phản hồi lịch đề xuất trước khi check-in.',
            ];
        }

        $lich = $don->lich;
        $tBatDau = null;
        $tKetThuc = null;
        $gioBD = null;
        $gioKT = null;

        if ($lich && $lich->NgayDienRa) {
            $ngayStr = $lich->NgayDienRa->format('Y-m-d');
            $gioBDStr = $lich->GioBD ? substr((string) $lich->GioBD, 0, 8) : '00:00:00';

            $tBatDau = Carbon::parse($ngayStr . ' ' . $gioBDStr);
            $thoiLuongRaw = $lich->hoatDong ? $lich->hoatDong->ThoiLuong : null;
            $thoiLuongPhut = $this->tinhThoiLuongPhut($thoiLuongRaw);
            $tKetThuc = $tBatDau->copy()->addMinutes($thoiLuongPhut);

            $gioBD = $tBatDau->format('H:i');
            $gioKT = $tKetThuc->format('H:i');
        }

        // 1. Vé không hợp lệ: TrangThai != 'Đã thanh toán' hoặc TGCheckin IS NOT NULL
        if ($don->TGCheckin !== null) {
            $luc = ' lúc ' . $don->TGCheckin->format('H:i d/m/Y');
            return [
                'trang_thai' => 'chan',
                'gio_bd'     => $gioBD,
                'gio_kt'     => $gioKT,
                'thong_bao'  => 'Vé ' . $don->MaVe . ' đã được sử dụng trước đó' . $luc . ', không thể check-in lại.',
            ];
        }

        if ($don->TrangThai === 'Đã check-in') {
            return [
                'trang_thai' => 'chan',
                'gio_bd'     => $gioBD,
                'gio_kt'     => $gioKT,
                'thong_bao'  => 'Vé ' . $don->MaVe . ' đã được check-in trước đó, không thể check-in lại.',
            ];
        }

        if ($don->TrangThai !== 'Đã thanh toán') {
            return [
                'trang_thai' => 'chan',
                'gio_bd'     => $gioBD,
                'gio_kt'     => $gioKT,
                'thong_bao'  => 'Vé ' . $don->MaVe . ' chưa thanh toán hoặc đã hủy (trạng thái: ' . $don->TrangThai . ').',
            ];
        }

        if (! $tBatDau) {
            return [
                'trang_thai' => 'chan',
                'gio_bd'     => $gioBD,
                'gio_kt'     => $gioKT,
                'thong_bao'  => 'Không tìm thấy thông tin lịch tổ chức của vé này.',
            ];
        }

        $now = now();
        $tMoCua = $tBatDau->copy()->subMinutes(30);

        // 2. Đến quá sớm: NOW() < T_BatDau - 30 phút
        if ($now->lt($tMoCua)) {
            $gioMoCua = $tMoCua->isSameDay($now)
                ? $tMoCua->format('H:i')
                : $tMoCua->format('H:i \n\g\à\y d/m/Y');

            return [
                'trang_thai' => 'chan',
                'gio_bd'     => $gioBD,
                'gio_kt'     => $gioKT,
                'thong_bao'  => 'Chưa đến giờ mở cửa đón khách (mở check-in từ ' . $gioMoCua . ').',
            ];
        }

        // 4. Hết hạn: NOW() >= T_KetThuc (hoặc sai ngày đã qua)
        if ($now->gte($tKetThuc)) {
            return [
                'trang_thai' => 'chan',
                'gio_bd'     => $gioBD,
                'gio_kt'     => $gioKT,
                'thong_bao'  => 'Ca trải nghiệm đã kết thúc, vé hết hạn sử dụng.',
            ];
        }

        // 3. Hợp lệ: T_BatDau - 30 phút <= NOW() < T_KetThuc
        return [
            'trang_thai' => 'hop_le',
            'gio_bd'     => $gioBD,
            'gio_kt'     => $gioKT,
            'thong_bao'  => 'Vé hợp lệ, sẵn sàng check-in.',
        ];
    }

    private function tinhThoiLuongPhut(mixed $thoiLuong): int
    {
        if ($thoiLuong === null) {
            return 120;
        }

        $chuoi = trim((string) $thoiLuong);
        if ($chuoi === '') {
            return 120;
        }

        if (is_numeric($chuoi)) {
            $so = (float) $chuoi;
            if ($so <= 0) {
                return 120;
            }
            return $so <= 24 ? (int) round($so * 60) : (int) round($so);
        }

        // Dạng TIME (VD: 02:30:00 hoặc 01:30)
        if (str_contains($chuoi, ':')) {
            $phan = explode(':', $chuoi);
            $gio = (int) ($phan[0] ?? 0);
            $phut = (int) ($phan[1] ?? 0);
            $tong = $gio * 60 + $phut;
            return $tong > 0 ? $tong : 120;
        }

        // Dạng chuỗi tiếng Việt (VD: "2 giờ 30 phút", "2 tiếng", "90 phút", "1.5 giờ")
        $chuoiThuong = mb_strtolower($chuoi);
        preg_match_all('/\d+(?:[.,]\d+)?/', $chuoiThuong, $matches);
        $cacSo = $matches[0] ?? [];

        $coGio = false;
        if (str_contains($chuoiThuong, 'giờ')) {
            $coGio = true;
        }
        if (str_contains($chuoiThuong, 'tiếng')) {
            $coGio = true;
        }
        if (preg_match('/\d\s*h\b/', $chuoiThuong)) {
            $coGio = true;
        }

        $coPhut = false;
        if (str_contains($chuoiThuong, 'phút')) {
            $coPhut = true;
        }
        if (preg_match('/\d\s*p\b/', $chuoiThuong)) {
            $coPhut = true;
        }

        if ($coGio && $coPhut && count($cacSo) >= 2) {
            $gio = (float) str_replace(',', '.', $cacSo[0]);
            $phut = (int) $cacSo[1];
            return (int) round($gio * 60) + $phut;
        }

        if ($coGio && count($cacSo) >= 1) {
            $tong = (int) round((float) str_replace(',', '.', $cacSo[0]) * 60);
            if (str_contains($chuoiThuong, 'rưỡi')) {
                $tong += 30;
            }
            return $tong > 0 ? $tong : 120;
        }

        if ($coPhut && count($cacSo) >= 1) {
            $tong = (int) $cacSo[0];
            return $tong > 0 ? $tong : 120;
        }

        if (count($cacSo) >= 1) {
            $so = (float) str_replace(',', '.', $cacSo[0]);
            return $so <= 24 ? (int) round($so * 60) : (int) round($so);
        }

        return 120;
    }

    private function damBaoCotTrangThaiCoDaCheckIn(): void
    {
        try {
            if (! Schema::hasColumn('don_dat_lich', 'TrangThai')) {
                return;
            }

            $col = DB::selectOne("SHOW COLUMNS FROM don_dat_lich LIKE 'TrangThai'");
            $type = (string) ($col->Type ?? '');

            if (preg_match('/^enum\((.*)\)$/i', $type, $m)) {
                if (mb_stripos($type, 'Đã check-in') === false) {
                    $nullSql = (($col->Null ?? 'YES') === 'NO') ? 'NOT NULL' : 'NULL';
                    $defaultSql = ($col->Default !== null) ? 'DEFAULT ' . DB::getPdo()->quote((string) $col->Default) : '';
                    DB::statement("ALTER TABLE don_dat_lich MODIFY COLUMN TrangThai ENUM({$m[1]}, 'Đã check-in') {$nullSql} {$defaultSql}");
                }
            }
        } catch (\Throwable $e) {
            // Bỏ qua nếu không đủ quyền ALTER TABLE
        }
    }
}
