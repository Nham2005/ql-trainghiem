@extends('tai-khoan.quen-mat-khau.khung-quy-trinh')

@section('title', 'Đặt lại mật khẩu')
@section('buoc', 'BƯỚC 3/3')
@section('heading', 'Đặt mật khẩu mới')
@section('subtitle', 'Mật khẩu 8-50 ký tự, gồm chữ hoa, chữ thường, số và không chứa khoảng trắng.')

@section('content')
    <form method="POST" action="{{ route('quenmk.luu') }}" class="login-form">
        @csrf

        <div class="form-field">
            <label for="password">Mật khẩu mới</label>
            <div class="input-wrap">
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="10" width="14" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3" /></svg>
                {{-- id="password" để dùng lại nút hiện/ẩn mật khẩu trong resources/js/app.js --}}
                <input id="password" name="MatKhau" type="password" autocomplete="new-password" maxlength="50" placeholder="Nhập mật khẩu mới" required autofocus>
                <button class="password-toggle" type="button" data-password-toggle aria-label="Hiện mật khẩu" aria-pressed="false">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.2-6 9.5-6 9.5 6 9.5 6-3.2 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5"/><path class="eye-slash" d="m4 4 16 16"/></svg>
                </button>
            </div>
        </div>

        <div class="form-field">
            <label for="NhapLaiMatKhau">Nhập lại mật khẩu</label>
            <div class="input-wrap">
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="10" width="14" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3" /></svg>
                <input id="NhapLaiMatKhau" name="NhapLaiMatKhau" type="password" autocomplete="new-password" maxlength="50" placeholder="Nhập lại mật khẩu mới" required>
            </div>
        </div>

        <button class="login-button" type="submit">
            <span>Lưu mật khẩu mới</span>
        </button>
    </form>
@endsection
