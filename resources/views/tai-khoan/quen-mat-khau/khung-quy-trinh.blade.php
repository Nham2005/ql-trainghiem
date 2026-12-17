{{-- Khung chung cho 3 bước quên mật khẩu, cùng giao diện với trang đăng nhập --}}
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#7f1015">
    <title>@yield('title', 'Quên mật khẩu') | {{ config('app.name') }}</title>

    @include('thanh-phan-chung.font-chu')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-page">
    <main class="auth-shell">
        <section class="auth-card" aria-labelledby="page-title">
            <div class="brand-lockup" aria-label="Nét Việt, Trải nghiệm văn hóa">
                <img class="brand-logo" src="{{ asset('images/logo.png') }}" alt="Nét Việt — Trải nghiệm văn hóa">
                <span class="brand-tagline"><span>Trải nghiệm</span><span>văn hóa</span></span>
            </div>

            <span class="auth-badge">@yield('buoc')</span>
            <h1 id="page-title">@yield('heading')</h1>
            <p class="auth-subtitle">@yield('subtitle')</p>

            @if (session('status'))
                <div class="auth-message auth-message--success" role="status">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="auth-message auth-message--error" role="alert">{{ $errors->first() }}</div>
            @endif

            @yield('content')

            <div class="form-options" style="justify-content: center; margin-top: 18px;">
                <a href="{{ route('login') }}">← Quay lại đăng nhập</a>
            </div>
        </section>
    </main>

    <footer class="auth-footer">© {{ now()->year }} Nét Việt · Trải nghiệm văn hóa</footer>
</body>
</html>
