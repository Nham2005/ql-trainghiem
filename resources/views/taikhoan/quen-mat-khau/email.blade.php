@extends('taikhoan.quen-mat-khau.khung')

@section('title', 'Quên mật khẩu')
@section('buoc', 'BƯỚC 1/3')
@section('heading', 'Quên mật khẩu?')
@section('subtitle', 'Nhập email đã đăng ký, chúng tôi sẽ gửi mã xác thực gồm 6 chữ số.')

@section('content')
    <form method="POST" action="{{ route('quenmk.gui-ma') }}" class="login-form">
        @csrf

        <div class="form-field">
            <label for="Email">Email</label>
            <div class="input-wrap">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3.75 6.75h16.5v10.5H3.75zM4.5 7.5l7.5 6 7.5-6" /></svg>
                <input id="Email" name="Email" type="email" value="{{ old('Email') }}" autocomplete="email" maxlength="100" placeholder="ten@email.com" required autofocus>
            </div>
        </div>

        {{-- Chỉ hiện khi email có cả tài khoản khách hàng và nhân viên --}}
        @if (session('can_chon_loai') || old('LoaiTK'))
            <div class="form-field">
                <label>Đặt lại mật khẩu cho tài khoản</label>
                <div style="display: flex; gap: 22px; font-size: 14px;">
                    <label class="remember-option" for="LoaiTK-khach">
                        <input id="LoaiTK-khach" type="radio" name="LoaiTK" value="khach" required @checked(old('LoaiTK') === 'khach')>
                        <span>Khách hàng</span>
                    </label>
                    <label class="remember-option" for="LoaiTK-nhanvien">
                        <input id="LoaiTK-nhanvien" type="radio" name="LoaiTK" value="nhanvien" @checked(old('LoaiTK') === 'nhanvien')>
                        <span>Nhân viên</span>
                    </label>
                </div>
            </div>
        @endif

        <button class="login-button" type="submit">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m22 2-7 20-4-9-9-4Z" /><path d="M22 2 11 13" /></svg>
            <span>Gửi mã xác thực</span>
        </button>
    </form>
@endsection
