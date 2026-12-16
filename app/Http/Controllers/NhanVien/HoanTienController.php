<?php

namespace App\Http\Controllers\NhanVien;

use App\Http\Controllers\Controller;
use App\Models\DonDatLich;
use App\Models\GDHoanTien;
use App\Models\NhanVien;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use App\Mail\XacNhanHoanTienMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class HoanTienController extends Controller
{
    public function index(Request $request): View
    {
        $trangThai = $request->query('trang_thai', 'cho-hoan');
        $tuKhoa = trim((string) $request->query('tu_khoa', ''));
        $ngay = trim((string) $request->query('ngay', ''));

        $query = DonDatLich::with(['khachHang', 'lich.hoatDong', 'hoanTien.nhanVien']);

        if ($trangThai === 'da-hoan') {
            $query->where(function ($q) {
                $q->where('TrangThai', 'Đã hoàn tiền')
                    ->orWhereHas('hoanTien');
            });
        } else {
            $trangThai = 'cho-hoan';
            $query->where('TrangThai', 'Chờ hoàn tiền')
                ->whereDoesntHave('hoanTien');
        }

        if ($ngay !== '') {
            $query->whereHas('lich', function ($q) use ($ngay) {
                $q->whereDate('NgayDienRa', $ngay);
            });
        }

        if ($tuKhoa !== '') {
            $query->where(function ($q) use ($tuKhoa) {
                $q->where('MaVe', 'like', '%' . $tuKhoa . '%')
                    ->orWhere('MaDon', 'like', '%' . $tuKhoa . '%')
                    ->orWhereHas('khachHang', function ($kh) use ($tuKhoa) {
                        $kh->where('HoTen', 'like', '%' . $tuKhoa . '%')
                            ->orWhere('SDT', 'like', '%' . $tuKhoa . '%');
                    })
                    ->orWhereHas('hoanTien', function ($ht) use ($tuKhoa) {
                        $ht->where('MaGDHoan', 'like', '%' . $tuKhoa . '%');
                    });
            });
        }

        if ($trangThai === 'da-hoan') {
            $query->orderByDesc('MaDon');
        } else {
            $query->orderBy('MaDon');
        }

        $donDatLichs = $query->paginate(10)->withQueryString();

        $dem = [
            'cho_hoan'      => DonDatLich::where('TrangThai', 'Chờ hoàn tiền')->whereDoesntHave('hoanTien')->count(),
            'tong_tien_cho' => (float) DonDatLich::where('TrangThai', 'Chờ hoàn tiền')->whereDoesntHave('hoanTien')->sum('TongTien'),
            'hoan_hom_nay'  => GDHoanTien::whereDate('TGHoanTien', today())->count(),
            'da_hoan'       => DonDatLich::where(function ($q) {
                $q->where('TrangThai', 'Đã hoàn tiền')->orWhereHas('hoanTien');
            })->count(),
        ];

        return view('nhan-vien.hoan-tien.danh-sach', [
            'donDatLichs' => $donDatLichs,
            'trangThai'   => $trangThai,
            'tuKhoa'      => $tuKhoa,
            'ngay'        => $ngay,
            'dem'         => $dem,
        ]);
    }

    /**
     * Bước 3 & 4: Hiển thị trang chi tiết đơn đặt lịch + biểu mẫu đối soát xác nhận hoàn tiền
     */
    public function show(int $id): View
    {
        $don = DonDatLich::with(['khachHang', 'lich.hoatDong', 'khuyenMai', 'hoanTien.nhanVien'])
            ->findOrFail($id);

        return view('nhan-vien.hoan-tien.chi-tiet', [
            'don' => $don,
        ]);
    }

    /**
     * Bước 5 - 8: Kiểm tra hợp lệ, lưu GD_HOAN_TIEN và cập nhật DON_DAT_LICH
     */
    public function xacNhan(Request $request, int $id): RedirectResponse
    {
        $don = DonDatLich::with(['khachHang', 'hoanTien'])->findOrFail($id);

        // Luồng phụ 6b: Đơn không còn ở trạng thái Chờ hoàn tiền hoặc đã hoàn trước đó
        if (trim((string) $don->TrangThai) !== 'Chờ hoàn tiền' or $don->hoanTien !== null) {
            return redirect()
                ->route('nhanvien.hoan-tien.show', $don->MaDon)
                ->with('error', 'Đơn #' . $don->MaDon . ' hiện đang ở trạng thái "' . $don->TrangThai . '" hoặc đã được hoàn tiền trước đó.');
        }

        if ($don->TGCheckin !== null) {
            return redirect()
                ->route('nhanvien.hoan-tien.show', $don->MaDon)
                ->with('error', 'Đơn #' . $don->MaDon . ' đã check-in tham gia trải nghiệm nên không đủ điều kiện hoàn tiền.');
        }

        $soTienHoan = (float) $don->TongTien;
        if ($soTienHoan <= 0) {
            return redirect()
                ->route('nhanvien.hoan-tien.show', $don->MaDon)
                ->with('error', 'Đơn #' . $don->MaDon . ' có tổng tiền bằng 0 đ nên không thể thực hiện hoàn tiền.');
        }

        $maGDHoan = trim((string) $request->input('MaGDHoan', ''));
        $request->merge([
            'MaGDHoan' => $maGDHoan,
        ]);

        // Luồng phụ 6a: Kiểm tra dữ liệu nhập và ảnh minh chứng
        $validator = Validator::make(
            $request->all(),
            [
                'MaGDHoan'  => ['required', 'string', 'max:100', 'regex:/^[A-Za-z0-9._\/-]+$/', 'unique:gd_hoan_tien,MaGDHoan'],
                'AnhGDHoan' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ],
            [
                'MaGDHoan.required'  => 'Vui lòng nhập mã giao dịch hoàn tiền từ ngân hàng / ví điện tử.',
                'MaGDHoan.max'       => 'Mã giao dịch hoàn tối đa 100 ký tự.',
                'MaGDHoan.regex'     => 'Mã giao dịch không được chứa khoảng trắng hoặc ký tự đặc biệt (chỉ gồm chữ, số, -, _, ., /).',
                'MaGDHoan.unique'    => 'Mã giao dịch hoàn này đã tồn tại trên hệ thống, vui lòng kiểm tra lại.',
                'AnhGDHoan.required' => 'Vui lòng tải lên ảnh chụp biên lai giao dịch chuyển khoản.',
                'AnhGDHoan.image'    => 'Tệp tải lên phải là định dạng hình ảnh.',
                'AnhGDHoan.mimes'    => 'Ảnh chứng từ chỉ hỗ trợ định dạng JPG, JPEG, PNG hoặc WEBP.',
                'AnhGDHoan.max'      => 'Dung lượng ảnh chứng từ không được vượt quá 2MB.',
                'AnhGDHoan.uploaded' => 'Tải ảnh lên thất bại (ảnh vượt quá 2MB giới hạn của máy chủ). Vui lòng chọn ảnh nhẹ hơn.',
            ]
        );

        if ($validator->fails()) {
            return redirect()
                ->route('nhanvien.hoan-tien.show', $don->MaDon)
                ->withErrors($validator)
                ->withInput();
        }

        $this->damBaoCotTrangThaiCoDaHoanTien();

        $duongDanAnh = $request->file('AnhGDHoan')->store('hoan-tien', 'public');
        $maNV = $this->layMaNVHienTai();

        try {
            $gdHoanTien = DB::transaction(function () use ($don, $maNV, $maGDHoan, $duongDanAnh) {
                $donKhoa = DonDatLich::where('MaDon', $don->MaDon)->lockForUpdate()->firstOrFail();
                $daTonTai = GDHoanTien::where('MaDon', $donKhoa->MaDon)->exists();

                if (trim((string) $donKhoa->TrangThai) !== 'Chờ hoàn tiền' or $daTonTai) {
                    throw new \RuntimeException('DON_DA_XU_LY');
                }

                $gdMoi = GDHoanTien::create([
                    'MaDon'      => $donKhoa->MaDon,
                    'MaNV'       => $maNV,
                    'SoTienHoan' => (float) $donKhoa->TongTien,
                    'MaGDHoan'   => $maGDHoan,
                    'AnhGDHoan'  => $duongDanAnh,
                    'TGHoanTien' => now(),
                ]);

                $donKhoa->update([
                    'TrangThai' => 'Đã hoàn tiền',
                ]);

                return $gdMoi;
            });
        } catch (\RuntimeException $e) {
            Storage::disk('public')->delete($duongDanAnh);

            if ($e->getMessage() === 'DON_DA_XU_LY') {
                return redirect()
                    ->route('nhanvien.hoan-tien.index')
                    ->with('error', 'Đơn #' . $don->MaDon . ' vừa được nhân viên khác xử lý hoàn tiền trước đó.');
            }

            return redirect()
                ->route('nhanvien.hoan-tien.show', $don->MaDon)
                ->withInput()
                ->with('error', 'Lỗi xử lý hoàn tiền: ' . $e->getMessage());
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($duongDanAnh);

            return redirect()
                ->route('nhanvien.hoan-tien.show', $don->MaDon)
                ->withInput()
                ->with('error', 'Không thể lưu giao dịch hoàn tiền vào CSDL: ' . $e->getMessage());
        }

        // Gửi email thông báo + đính kèm ảnh biên lai cho khách hàng
        $don->load(['khachHang', 'lich.hoatDong']);
        $don->lich?->syncAvailabilityStatus();
        $tenKhach = $don->khachHang ? $don->khachHang->HoTen : 'khách hàng';
        $emailKhach = trim((string) ($don->khachHang?->Email ?? ''));
        $ghiChuMail = '';

        if ($emailKhach !== '' && filter_var($emailKhach, FILTER_VALIDATE_EMAIL)) {
            try {
                Mail::to($emailKhach)->send(new XacNhanHoanTienMail($don, $gdHoanTien));
                $ghiChuMail = ' Đã gửi email chứng từ tới ' . $emailKhach . '.';
            } catch (\Throwable $e) {
                Log::warning('Không gửi được email xác nhận hoàn tiền đơn #' . $don->MaDon . ': ' . $e->getMessage());
                $ghiChuMail = ' (Chưa gửi được email tự động, vui lòng kiểm tra cấu hình MAIL trong .env).';
            }
        }

        return redirect()
            ->route('nhanvien.hoan-tien.index')
            ->with('status', 'Xác nhận hoàn tiền thành công cho ' . $tenKhach . ' (Mã vé: ' . $don->MaVe . ', Mã GD: ' . $maGDHoan . ').' . $ghiChuMail);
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

    private function damBaoCotTrangThaiCoDaHoanTien(): void
    {
        try {
            if (! Schema::hasColumn('don_dat_lich', 'TrangThai')) {
                return;
            }

            $col = DB::selectOne("SHOW COLUMNS FROM don_dat_lich LIKE 'TrangThai'");
            $type = (string) ($col->Type ?? '');

            if (preg_match('/^enum\((.*)\)$/i', $type, $m)) {
                if (mb_stripos($type, 'Đã hoàn tiền') === false) {
                    $nullSql = (($col->Null ?? 'YES') === 'NO') ? 'NOT NULL' : 'NULL';
                    $defaultSql = ($col->Default !== null) ? 'DEFAULT ' . DB::getPdo()->quote((string) $col->Default) : '';
                    DB::statement("ALTER TABLE don_dat_lich MODIFY COLUMN TrangThai ENUM({$m[1]}, 'Đã hoàn tiền') {$nullSql} {$defaultSql}");
                }
            }
        } catch (\Throwable $e) {
            // Bỏ qua nếu không đủ quyền ALTER TABLE
        }
    }
}