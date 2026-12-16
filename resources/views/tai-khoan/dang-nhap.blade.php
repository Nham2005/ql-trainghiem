<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#7f1015">
    <title>Đăng nhập | {{ config('app.name') }}</title>

    @include('thanh-phan-chung.font-chu')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .back-home {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: #e2a927;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 12px;
            transition: color 0.2s, opacity 0.2s;
        }
        .back-home:hover { opacity: 0.8; }
        .auth-wrapper {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            width: min(100%, 480px);
        }
    </style>
</head>
<body class="auth-page">
    <main class="auth-shell">
        <div class="auth-wrapper">
            <a href="{{ url('/') }}" class="back-home">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Về trang chủ
            </a>
            <section class="auth-card" aria-labelledby="login-title">
            <div class="brand-lockup" aria-label="Nét Việt, Trải nghiệm làng nghề">
                <span class="brand-seal" aria-hidden="true"><span>✦</span></span>
                <span class="brand-copy"><strong>Nét Việt</strong><small>TRẢI NGHIỆM VĂN HÓA</small></span>
            </div>

            <h1 id="login-title">Đăng nhập hệ thống</h1>

            @if (session('status'))
                <div class="auth-message auth-message--success" role="status">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="auth-message auth-message--error" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="login-form">
                @csrf
                <input type="hidden" name="redirect" value="{{ request('redirect', old('redirect')) }}">
                <div class="form-field">
                    <label for="email">Email</label>
                    <div class="input-wrap">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3.75 6.75h16.5v10.5H3.75zM4.5 7.5l7.5 6 7.5-6" /></svg>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" maxlength="100" placeholder="ten@email.com" required autofocus>
                    </div>
                </div>

                <div class="form-field">
                    <label for="password">Mật khẩu</label>
                    <div class="input-wrap">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="10" width="14" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3" /></svg>
                        <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Nhập mật khẩu" required>
                        <button class="password-toggle" type="button" data-password-toggle aria-label="Hiện mật khẩu" aria-pressed="false">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.2-6 9.5-6 9.5 6 9.5 6-3.2 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5"/><path class="eye-slash" d="m4 4 16 16"/></svg>
                        </button>
                    </div>
                </div>

                <div class="form-options">
                    <label class="remember-option" for="remember">
                        <input id="remember" type="checkbox" name="remember" value="1" @checked(old('remember'))>
                        <span>Ghi nhớ đăng nhập</span>
                    </label>
                    <a href="{{ route('password.request') }}">Quên mật khẩu?</a>
                </div>

                <div class="form-actions">
                    <button class="login-button" type="submit">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 5h4a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-4M10 16l4-4-4-4m4 4H3" /></svg>
                        <span>Đăng nhập</span>
                    </button>

                    <a class="register-button" href="{{ route('dangky', array_filter(['redirect' => request('redirect', old('redirect'))])) }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 19v-1a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v1M9 10a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7ZM19 8v6m3-3h-6" /></svg>
                        <span>Đăng ký</span>
                    </a>
                </div>
            </form>

        </section>
        </div>
    </main>

    <footer class="auth-footer">© {{ now()->year }} Nét Việt · Trải nghiệm văn hóa</footer>
</body>
</html>