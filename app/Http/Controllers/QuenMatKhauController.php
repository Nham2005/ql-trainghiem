<?php

namespace App\Http\Controllers;

use App\Mail\MaXacThucMail;
use App\Models\KhachHang;
use App\Models\NhanVien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Throwable;

// Quên mật khẩu bằng mã OTP gửi qua email, gồm 3 bước:
// B1 nhập email -> B2 nhập mã OTP -> B3 đặt mật khẩu mới.
// Thông tin tạm (mã đã mã hóa, hạn dùng, số lần sai) lưu trong session 'quen_mk'.
class QuenMatKhauController extends Controller
{
    private const SO_PHUT_HET_HAN = 5;      // Mã có hiệu lực 5 phút
    private const SO_LAN_SAI_TOI_DA = 5;    // Sai 5 lần phải gửi lại mã

    // B1: hiển thị form nhập email
    public function formEmail()
    {
        return view('taikhoan.quen-mat-khau.email');
    }

    // B1: kiểm tra tài khoản, tạo mã và gửi email
    public function guiMa(Request $request)
    {
        $data = $request->validate([
            'Email'  => ['required', 'email', 'max:100'],
            // Chỉ gửi lên khi email có ở cả 2 loại tài khoản và người dùng đã chọn
            'LoaiTK' => ['nullable', Rule::in(['khach', 'nhanvien'])],
        ], [
            'Email.required' => 'Vui lòng nhập email.',
            'Email.email'    => 'Email không đúng định dạng.',
            'Email.max'      => 'Email tối đa 100 ký tự.',
            'LoaiTK.in'      => 'Loại tài khoản không hợp lệ.',
        ]);

        $loai = $data['LoaiTK'] ?? null;

        // Tự nhận diện loại tài khoản nếu người dùng chưa chọn
        if ($loai === null) {
            $laKhach = $this->timTaiKhoan('khach', $data['Email']) !== null;
            $laNhanVien = $this->timTaiKhoan('nhanvien', $data['Email']) !== null;

            if ($laKhach && $laNhanVien) {
                // Email có ở cả 2 bảng: quay lại để người dùng chọn loại tài khoản
                return back()
                    ->withInput()
                    ->with('can_chon_loai', true)
                    ->with('status', 'Email này có cả tài khoản khách hàng và nhân viên. Vui lòng chọn tài khoản cần đặt lại mật khẩu.');
            }

            $loai = $laNhanVien ? 'nhanvien' : 'khach';
        }

        $taiKhoan = $this->timTaiKhoan($loai, $data['Email']);

        if (! $taiKhoan) {
            return back()
                ->withErrors(['Email' => 'Không tìm thấy tài khoản đang hoạt động với email này.'])
                ->withInput();
        }

        // Mã ngẫu nhiên 6 chữ số
        $ma = (string) random_int(100000, 999999);

        try {
            Mail::to($taiKhoan->Email)->send(new MaXacThucMail($taiKhoan->HoTen, $ma, self::SO_PHUT_HET_HAN));
        } catch (Throwable $e) {
            Log::error('Gửi email OTP thất bại: ' . $e->getMessage());

            return back()
                ->withErrors(['Email' => 'Không gửi được email lúc này, vui lòng thử lại sau.'])
                ->withInput();
        }

        // Chỉ lưu mã đã mã hóa, không lưu mã gốc
        session(['quen_mk' => [
            'email'       => $taiKhoan->Email,
            'loai'        => $loai,
            'ma'          => Hash::make($ma),
            'het_han'     => now()->addMinutes(self::SO_PHUT_HET_HAN)->timestamp,
            'so_lan_sai'  => 0,
            'da_xac_thuc' => false,
        ]]);

        return redirect()->route('quenmk.nhap-ma')
            ->with('status', 'Mã xác thực đã được gửi tới email của bạn.');
    }

    // B2: hiển thị form nhập mã
    public function formNhapMa()
    {
        $qmk = session('quen_mk');

        if (! $qmk) {
            return redirect()->route('password.request');
        }

        return view('taikhoan.quen-mat-khau.nhap-ma', [
            'email'  => $qmk['email'],
            'soPhut' => self::SO_PHUT_HET_HAN,
        ]);
    }

    // B2: kiểm tra mã người dùng nhập
    public function xacThucMa(Request $request)
    {
        $request->validate([
            'MaOTP' => ['required', 'digits:6'],
        ], [
            'MaOTP.required' => 'Vui lòng nhập mã xác thực.',
            'MaOTP.digits'   => 'Mã xác thực gồm 6 chữ số.',
        ]);

        $qmk = session('quen_mk');

        if (! $qmk) {
            return redirect()->route('password.request');
        }

        if (now()->timestamp > $qmk['het_han']) {
            session()->forget('quen_mk');

            return redirect()->route('password.request')
                ->withErrors(['Email' => 'Mã xác thực đã hết hạn, vui lòng gửi lại mã.']);
        }

        if (! Hash::check($request->MaOTP, $qmk['ma'])) {
            $qmk['so_lan_sai']++;

            if ($qmk['so_lan_sai'] >= self::SO_LAN_SAI_TOI_DA) {
                session()->forget('quen_mk');

                return redirect()->route('password.request')
                    ->withErrors(['Email' => 'Bạn đã nhập sai mã quá ' . self::SO_LAN_SAI_TOI_DA . ' lần, vui lòng gửi lại mã.']);
            }

            session(['quen_mk' => $qmk]);
            $conLai = self::SO_LAN_SAI_TOI_DA - $qmk['so_lan_sai'];

            return back()->withErrors(['MaOTP' => "Mã xác thực không đúng. Bạn còn {$conLai} lần thử."]);
        }

        $qmk['da_xac_thuc'] = true;
        session(['quen_mk' => $qmk]);

        return redirect()->route('quenmk.dat-lai');
    }

    // B3: hiển thị form đặt mật khẩu mới (chỉ vào được khi đã nhập đúng mã)
    public function formDatLai()
    {
        if (! session('quen_mk.da_xac_thuc')) {
            return redirect()->route('password.request');
        }

        return view('taikhoan.quen-mat-khau.dat-lai');
    }

    // B3: lưu mật khẩu mới
    public function datLai(Request $request)
    {
        $qmk = session('quen_mk');

        if (! $qmk || ! $qmk['da_xac_thuc']) {
            return redirect()->route('password.request');
        }

        // Cùng quy tắc mật khẩu với trang đăng ký
        $thongBaoMatKhau = 'Mật khẩu phải từ 8-50 ký tự, gồm chữ hoa, chữ thường, số và không chứa khoảng trắng.';

        $request->validate([
            'MatKhau' => [
                'required',
                'min:8',
                'max:50',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
                'regex:/^\S*$/',
            ],
            'NhapLaiMatKhau' => ['required', 'same:MatKhau'],
        ], [
            'MatKhau.required'        => 'Vui lòng nhập mật khẩu mới.',
            'MatKhau.min'             => $thongBaoMatKhau,
            'MatKhau.max'             => $thongBaoMatKhau,
            'MatKhau.regex'           => $thongBaoMatKhau,
            'NhapLaiMatKhau.required' => 'Vui lòng nhập lại mật khẩu.',
            'NhapLaiMatKhau.same'     => 'Mật khẩu nhập lại không khớp.',
        ]);

        $taiKhoan = $this->timTaiKhoan($qmk['loai'], $qmk['email']);

        if (! $taiKhoan) {
            session()->forget('quen_mk');

            return redirect()->route('password.request')
                ->withErrors(['Email' => 'Tài khoản không còn hoạt động.']);
        }

        $taiKhoan->update(['MatKhau' => Hash::make($request->MatKhau)]);
        session()->forget('quen_mk');

        return redirect()->route('login')
            ->with('status', 'Đặt lại mật khẩu thành công! Mời bạn đăng nhập.');
    }

    // Tìm tài khoản đang hoạt động theo loại và email
    private function timTaiKhoan(string $loai, string $email): KhachHang|NhanVien|null
    {
        $model = $loai === 'nhanvien' ? NhanVien::class : KhachHang::class;

        return $model::where('Email', $email)
            ->where('TrangThai', 'Hoạt động')
            ->first();
    }
}
