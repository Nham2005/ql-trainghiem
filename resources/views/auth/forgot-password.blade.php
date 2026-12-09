<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Khôi phục mật khẩu | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-page">
    <main class="auth-shell">
        <section class="auth-card recovery-card">
            <div class="brand-lockup" aria-label="Nét Việt, Trải nghiệm làng nghề">
                <span class="brand-seal" aria-hidden="true"><span>✦</span></span>
                <span class="brand-copy"><strong>Nét Việt</strong><small>TRẢI NGHIỆM VĂN HÓA</small></span>
            </div>
            <span class="auth-badge">HỖ TRỢ TÀI KHOẢN</span>
            <h1>Quên mật khẩu?</h1>
            <p class="auth-subtitle recovery-copy">Vui lòng liên hệ quản trị viên để xác minh và hỗ trợ khôi phục tài khoản.</p>
            <a class="login-button recovery-back" href="{{ route('login') }}">Quay lại đăng nhập</a>
        </section>
    </main>
    <footer class="auth-footer">© {{ now()->year }} Nét Việt · Trải nghiệm văn hóa</footer>
</body>
</html>
