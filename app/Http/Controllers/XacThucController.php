<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KhachHang;
use Illuminate\Support\Facades\Hash;

class XacThucController extends Controller
{
    // Hàm mở giao diện trang đăng ký
    public function hienThiDangKy()
    {
        return view('taikhoan.dangky');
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
        KhachHang::create([
            'HoTen'     => $request->HoTen,
            'Email'     => $request->Email,
            'MatKhau'   => Hash::make($request->MatKhau),
            'SDT'       => $request->SDT,
            'TrangThai' => 'Hoạt động',
        ]);

        // Chuyển hướng sang trang đăng nhập
        return redirect('/dang-nhap')->with('thanh_cong', 'Đăng ký tài khoản thành công! Mời bạn đăng nhập.');
    }
}