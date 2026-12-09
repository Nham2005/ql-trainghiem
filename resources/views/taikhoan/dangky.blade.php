<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tạo tài khoản - Trải nghiệm văn hóa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Be Vietnam Pro', sans-serif;
            background-color: #faf6ee;
            color: #1f1a17;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 24px 16px;
        }
        .container { width: 100%; max-width: 540px; }

        .back-home {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: #4a443f;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 16px;
            transition: color 0.2s;
        }
        .back-home:hover { color: #a81c1c; }

        .auth-card {
            background: #ffffff;
            border-radius: 18px;
            padding: 40px 44px;
            box-shadow: 0 12px 36px rgba(31, 26, 23, 0.06);
        }

        .auth-title {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 34px;
            font-weight: 700;
            color: #1f1a17;
            margin-bottom: 8px;
        }

        .auth-subtitle { font-size: 14.5px; color: #6e6761; margin-bottom: 28px; }

        .form-group { margin-bottom: 18px; }

        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

        @media (max-width: 520px) {
            .form-row { grid-template-columns: 1fr; }
            .auth-card { padding: 28px 24px; }
        }

        label.field-label {
            display: block;
            font-size: 13.5px;
            font-weight: 600;
            color: #292421;
            margin-bottom: 7px;
        }
        label.field-label .req { color: #c81e1e; }

        .input-wrapper { position: relative; display: flex; align-items: center; }

        .input-icon {
            position: absolute;
            left: 14px;
            color: #8c847e;
            width: 17px;
            height: 17px;
            pointer-events: none; 
        }

        .form-control {
            width: 100%;
            height: 44px;
            padding: 10px 14px 10px 40px;
            border: 1.5px solid #e0d9d1;
            border-radius: 10px;
            font-family: inherit;
            font-size: 14px;
            color: #1f1a17;
            background-color: #fff;
            transition: all 0.2s;
            outline: none;
        }
        .form-control::placeholder { color: #a39c96; }

        .form-control:focus {
            border-color: #a81c1c;
            box-shadow: 0 0 0 3px rgba(168, 28, 28, 0.08);
        }

        .form-control.is-invalid { border-color: #c81e1e; }

        .toggle-password {
            position: absolute;
            right: 12px;
            background: none;
            border: none;
            cursor: pointer;
            color: #78716c;
            display: flex;
            align-items: center;
            padding: 4px;
        }
        .toggle-password:hover { color: #1f1a17; }

        .error-msg { display: block; color: #c81e1e; font-size: 12.5px; margin-top: 6px; }

        .hint-msg { display: block; color: #78716c; font-size: 12.5px; margin-top: 6px; }

        .terms-group { display: flex; align-items: flex-start; gap: 10px; margin: 20px 0 24px 0; }
        .terms-group input[type="checkbox"] {
            width: 17px;
            height: 17px;
            margin-top: 2px;
            accent-color: #a81c1c; 
            cursor: pointer;
            flex-shrink: 0;
        }
        .terms-label { font-size: 13.5px; line-height: 1.45; color: #3f3a36; cursor: pointer; }
        .terms-label a { color: #a81c1c; font-weight: 600; text-decoration: none; }
        .terms-label a:hover { text-decoration: underline; }

        .btn-register {
            width: 100%;
            height: 46px;
            background-color: #a81c1c;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-family: inherit;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        .btn-register:hover { background-color: #8c1515; }

        .login-redirect { text-align: center; margin-top: 20px; font-size: 14px; color: #57524e; }
        .login-redirect a { color: #a81c1c; font-weight: 600; text-decoration: none; }
        .login-redirect a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
    <a href="{{ url('/') }}" class="back-home">
        <!-- mũi tên quay lại -->
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
        Về trang chủ
    </a>

    <div class="auth-card">
        <h1 class="auth-title">Tạo tài khoản</h1>
        <p class="auth-subtitle">Đăng ký để đặt lịch, nhận vé QR và ưu đãi riêng.</p>

        <form method="POST" action="{{ route('dangky.xuly') }}" novalidate>

            <!-- @csrf: BẮT BUỘC trong mọi form POST của Laravel -->
            @csrf

            <!-- ==================== 1. Ô NHẬP HỌ VÀ TÊN ==================== -->
            <div class="form-group">
                <label for="HoTen" class="field-label">Họ và tên <span class="req">*</span></label>
                <div class="input-wrapper">
                    <!-- Icon hình người -->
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

            <!-- ==================== 2. EMAIL & SỐ ĐIỆN THOẠI ==================== -->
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

            <!-- ==================== 3. Ô NHẬP MẬT KHẨU ==================== -->
            <div class="form-group">
                <label for="MatKhau" class="field-label">Mật khẩu <span class="req">*</span></label>
                <div class="input-wrapper">
                    <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                    <input type="password" id="MatKhau" name="MatKhau"
                           class="form-control @error('MatKhau') is-invalid @enderror"
                           style="padding-right: 40px;"
                           placeholder="••••••••">

                    <button type="button" class="toggle-password" onclick="togglePass('MatKhau')" title="Ẩn/Hiện mật khẩu">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                    </button>
                </div>

                @error('MatKhau')
                    <span class="error-msg">{{ $message }}</span>
                @else
                    <span class="hint-msg">Từ 8–50 ký tự, gồm chữ hoa, chữ thường, số và không chứa khoảng trắng</span>
                @enderror
            </div>

            <!-- ==================== 4. Ô NHẬP LẠI MẬT KHẨU ==================== -->
            <div class="form-group">
                <label for="NhapLaiMatKhau" class="field-label">Nhập lại mật khẩu <span class="req">*</span></label>
                <div class="input-wrapper">
                    <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                    <input type="password" id="NhapLaiMatKhau" name="NhapLaiMatKhau"
                           class="form-control @error('NhapLaiMatKhau') is-invalid @enderror"
                           placeholder="••••••">
                </div>
                @error('NhapLaiMatKhau')
                    <span class="error-msg">{{ $message }}</span>
                @enderror
            </div>

            <!-- ==================== 5. CHECKBOX ĐỒNG Ý ĐIỀU KHOẢN ==================== -->
            <div class="terms-group">
                <input type="checkbox" id="DongY" name="DongY" {{ old('DongY') ? 'checked' : '' }}>
                <label for="DongY" class="terms-label">
                    Tôi đồng ý với <a href="#">Điều khoản sử dụng</a> và <a href="#">Chính sách hủy – hoàn tiền</a>
                </label>
            </div>
            @error('DongY')
                <span class="error-msg" style="margin-top: -16px; margin-bottom: 16px;">{{ $message }}</span>
            @enderror
            <button type="submit" class="btn-register">Đăng ký</button>
        </form>

        <div class="login-redirect">
            Đã có tài khoản? <a href="{{ url('/dang-nhap') }}">Đăng nhập</a>
        </div>
    </div>
</div>
</body>
<script>
    // Hàm bật/tắt chế độ ẩn/hiện mật khẩu khi bấm vào icon con mắt
    function togglePass(inputId) {
        const input = document.getElementById(inputId);
        input.type = (input.type === 'password') ? 'text' : 'password';
    }
</script>
</html>