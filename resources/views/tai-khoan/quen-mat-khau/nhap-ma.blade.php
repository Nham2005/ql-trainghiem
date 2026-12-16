@extends('tai-khoan.quen-mat-khau.khung-quy-trinh')

@section('title', 'Nhập mã xác thực')
@section('buoc', 'BƯỚC 2/3')
@section('heading', 'Nhập mã xác thực')
@section('subtitle')
    Mã gồm 6 chữ số đã được gửi tới <strong>{{ $email }}</strong>. Mã có hiệu lực trong {{ $soPhut }} phút.
@endsection

@section('content')
    <form method="POST" action="{{ route('quenmk.xac-thuc') }}" class="login-form">
        @csrf

        <div class="form-field">
            <label for="MaOTP">Mã xác thực</label>
            <div class="input-wrap">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 4.5 6v5.5c0 4.5 3.2 8.3 7.5 9.5 4.3-1.2 7.5-5 7.5-9.5V6Z" /><path d="m9 12 2 2 4-4" /></svg>
                <input id="MaOTP" name="MaOTP" type="text" inputmode="numeric" pattern="[0-9]{6}" maxlength="6"
                       autocomplete="one-time-code" placeholder="______" required autofocus
                       style="letter-spacing: 8px; font-size: 20px; font-weight: 700;">
            </div>
        </div>

        <button class="login-button" type="submit">
            <span>Xác nhận</span>
        </button>
    </form>

    <div class="form-options" style="justify-content: center; margin-top: 14px;">
        <span>Không nhận được mã?</span>
        <a href="{{ route('password.request') }}">Gửi lại mã</a>
    </div>
@endsection
