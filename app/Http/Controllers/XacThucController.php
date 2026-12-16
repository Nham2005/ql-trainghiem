<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KhachHang;
use App\Models\NhanVien;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class XacThucController extends Controller
{
    // Hàm mở giao diện trang đăng ký
    public function hienThiDangKy()
    {
        return view('tai-khoan.dang-ky');
    }

    // Hàm nhận dữ liệu từ form, kiểm tra hợp lệ và lưu vào CSDL
    public function xuLyDangKy(Request $request)
    {
        // Mảng validate dữ liệu
        $request->validate(
            [
                // HoTen: bắt buộc nhập và tối đa 50 ký tự
                'HoTen' => 'required|max:50',

                // Email: bắt buộc nhập | phải đúng định dạng email | không được trùng với cột Email trong bảng khach_hang
                'Email' => 'required|email|unique:khach_hang,Email|unique:nhan_vien,Email',

                // SDT: bắt buộc nhập | Bắt đầu bằng số 0, theo sau là đúng 9 chữ số (tổng 10 số)
                'SDT' => ['required', 'regex:/^0[0-9]{9}$/'],

                'MatKhau' => [
                    'required',
                    'min:8',              // Ít nhất 8 ký tự
                    'max:50',             // Tối đa 50 ký tự
                    'regex:/[A-Z]/',      // Phải có ít nhất 1 chữ in hoa
                    'regex:/[a-z]/',      // Phải có ít nhất 1 chữ thường
                    'regex:/[0-9]/',      // Phải có ít nhất 1 chữ số
                    'regex:/^\S*$/',      // Không chứa bất kỳ khoảng trắng nào
                ],

                // NhapLaiMatKhau: bắt buộc | giá trị phải giống hệt ô MatKhau
                'NhapLaiMatKhau' => 'required|same:MatKhau',
                

                // DongY (đồng ý điều khoản chính sách): ô checkbox bắt buộc phải được người dùng tick chọn
                'DongY' => 'accepted',
            ],
            // Mảng chứa các câu thông báo lỗi hiển thị dưới các ô nhập
            [
                'HoTen.required'          => 'Vui lòng nhập vào họ tên của bạn.',
                'Email.required'          => 'Vui lòng nhập vào email của bạn.',
                'Email.email'             => 'Email không đúng định dạng.',
                'Email.unique'            => 'Email này đã được đăng ký',
                'SDT.required'            => 'Vui lòng nhập vào số điện thoại của bạn.',
                'SDT.regex'               => 'Số điện thoại phải gồm 10 chữ số, bắt đầu bằng số 0.',
                'MatKhau.required'        => 'Vui lòng nhập mật khẩu.',
                'MatKhau.min'             => 'Mật khẩu phải từ 8-50 ký tự, gồm chữ hoa, chữ thường, số và không chứa khoảng trắng.',
                'MatKhau.max'             => 'Mật khẩu phải từ 8-50 ký tự, gồm chữ hoa, chữ thường, số và không chứa khoảng trắng.',
                'MatKhau.regex'           => 'Mật khẩu phải từ 8-50 ký tự, gồm chữ hoa, chữ thường, số và không chứa khoảng trắng.',
                'NhapLaiMatKhau.required' => 'Vui lòng nhập lại mật khẩu.',
                'NhapLaiMatKhau.same'     => 'Mật khẩu nhập lại không khớp',
                'DongY.accepted'          => 'Bạn cần đồng ý với điều khoản sử dụng.',
            ]
        );

        // Lưu thông tin vào CSDL (Khi phần trên không có lỗi, lấy thông tin từ form gán vào CSDL)
       $token = Str::random(40);
        $cacheKey = 'dangky_khach_' . $token;

        Cache::put($cacheKey, [
            'HoTen'     => $request->HoTen,
            'Email'     => $request->Email,
            'MatKhau'   => Hash::make($request->MatKhau),
            'SDT'       => $request->SDT,
            'TrangThai' => 'Hoạt động',
        ], now()->addMinutes(30));

        $linkXacNhan = route('dangky.xacnhan', $token);

        try {
            Mail::send('tai-khoan.xac-nhan-dang-ky', [
                'hoTen'       => $request->HoTen,
                'linkXacNhan' => $linkXacNhan,
            ], function ($message) use ($request) {
                $message->to($request->Email)
                        ->subject('[Nét Việt] Xác nhận đăng ký tài khoản');
            });
        } catch (\Throwable $e) {
            Cache::forget($cacheKey);
            Log::error('Gửi mail xác nhận đăng ký thất bại: ' . $e->getMessage());

            return back()->withInput()->withErrors([
                'Email' => 'Không thể gửi email xác nhận lúc này. Vui lòng thử lại sau.',
            ]);
        }

        return back()->with(
            'success',
            'Đã gửi liên kết xác nhận tới ' . $request->Email . '. Vui lòng mở email để hoàn tất đăng ký trong vòng 30 phút.'
        );
    }

    public function xacNhanEmail($token)
    {
        $data = Cache::pull('dangky_khach_' . $token);

        if (!$data) {
            return redirect('/dang-nhap')->withErrors(['email' => 'Liên kết xác nhận không hợp lệ hoặc đã hết hạn. Vui lòng đăng ký lại.']);
        }

        $daTonTai = KhachHang::where('Email', $data['Email'])->exists()
            || \App\Models\NhanVien::where('Email', $data['Email'])->exists();

        if ($daTonTai) {
            return redirect('/dang-nhap')->with('status', 'Email này đã được xác nhận trước đó. Bạn có thể đăng nhập ngay.');
        }

        KhachHang::create($data);

        return redirect('/dang-nhap')->with('status', 'Xác nhận email thành công! Mời bạn đăng nhập.');
    }
}