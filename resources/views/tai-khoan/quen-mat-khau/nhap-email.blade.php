@extends('tai-khoan.quen-mat-khau.khung-quy-trinh')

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

        <button class="login-button" type="submit">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m22 2-7 20-4-9-9-4Z" /><path d="M22 2 11 13" /></svg>
            <span>Gửi mã xác thực</span>
        </button>
    </form>
@endsection
