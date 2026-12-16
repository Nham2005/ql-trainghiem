<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tạo tài khoản - Trải nghiệm văn hóa</title>
    @include('thanh-phan-chung.font-chu')
    <link rel="stylesheet" href="{{ asset('css/dang-ky.css') }}">
</head>
<body>
    <div class="container">
        <a href="{{ url('/') }}" class="back-home">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            Về trang chủ
        </a>

        <div class="auth-card">
            <h1 class="auth-title">Tạo tài khoản</h1>
            <p class="auth-subtitle">Đăng ký để đặt lịch, nhận vé QR và ưu đãi riêng.</p>

            @if (session('success'))
                <div class="alert-success" role="alert">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                    <div>
                        {{ session('success') }}
                        <a href="{{ url('/dang-nhap') }}">Đăng nhập ngay</a>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('dangky.xuly') }}" novalidate>
                @csrf

                <!-- 1. HỌ VÀ TÊN -->
                <div class="form-group">
                    <label for="HoTen" class="field-label">Họ và tên <span class="req">*</span></label>
                    <div class="input-wrapper">
                        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        <input type="text" id="HoTen" name="HoTen"
                               class="form-control @error('HoTen') is-invalid @enderror"
                               placeholder="Trần Minh Anh"
                               value="{{ old('HoTen') }}">
                    </div>
                    @error('HoTen')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <!-- 2. EMAIL & SỐ ĐIỆN THOẠI -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="Email" class="field-label">Email <span class="req">*</span></label>
                        <div class="input-wrapper">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="4" width="20" height="16" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path></svg>
                            <input type="email" id="Email" name="Email"
                                   class="form-control @error('Email') is-invalid @enderror"
                                   placeholder="minhanh@gmail.com"
                                   value="{{ old('Email') }}">
                        </div>
                        @error('Email')
                            <span class="error-msg">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="SDT" class="field-label">Số điện thoại <span class="req">*</span></label>
                        <div class="input-wrapper">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                            <input type="text" id="SDT" name="SDT"
                                   class="form-control @error('SDT') is-invalid @enderror"
                                   placeholder="0912 345 678"
                                   value="{{ old('SDT') }}">
                        </div>
                        @error('SDT')
                            <span class="error-msg">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- 3. MẬT KHẨU -->
                <div class="form-group">
                    <label for="MatKhau" class="field-label">Mật khẩu <span class="req">*</span></label>
                    <div class="input-wrapper">
                        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                        <input type="password" id="MatKhau" name="MatKhau"
                               class="form-control has-toggle @error('MatKhau') is-invalid @enderror"
                               placeholder="••••••••">

                        <button type="button" class="toggle-password" data-target="MatKhau" title="Ẩn/Hiện mật khẩu">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        </button>
                    </div>

                    @error('MatKhau')
                        <span class="error-msg">{{ $message }}</span>
                    @else
                        <span class="hint-msg">Từ 8–50 ký tự, gồm chữ hoa, chữ thường, số và không chứa khoảng trắng</span>
                    @enderror
                </div>

                <!-- 4. NHẬP LẠI MẬT KHẨU -->
                <div class="form-group">
                    <label for="NhapLaiMatKhau" class="field-label">Nhập lại mật khẩu <span class="req">*</span></label>
                    <div class="input-wrapper">
                        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                        <input type="password" id="NhapLaiMatKhau" name="NhapLaiMatKhau"
                               class="form-control has-toggle @error('NhapLaiMatKhau') is-invalid @enderror"
                               placeholder="••••••••">

                        <button type="button" class="toggle-password" data-target="NhapLaiMatKhau" title="Ẩn/Hiện mật khẩu">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        </button>
                    </div>
                    @error('NhapLaiMatKhau')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <!-- 5. ĐIỀU KHOẢN -->
                <div class="terms-group">
                    <input type="checkbox" id="DongY" name="DongY" {{ old('DongY') ? 'checked' : '' }}>
                    <label for="DongY" class="terms-label">
                        Tôi đồng ý với <a href="#">Điều khoản sử dụng</a> và <a href="#">Chính sách hủy – hoàn tiền</a>
                    </label>
                </div>
                @error('DongY')
                    <span class="error-msg terms-error">{{ $message }}</span>
                @enderror

                <button type="submit" class="btn-register">Đăng ký</button>
            </form>

            <div class="login-redirect">
                Đã có tài khoản? <a href="{{ url('/dang-nhap') }}">Đăng nhập</a>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/dang-ky.js') }}"></script>
</body>
</html>