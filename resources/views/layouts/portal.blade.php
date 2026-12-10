<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#7f1015">
    <title>@yield('title') | {{ config('app.name') }}</title>
    @include('partials.font-chu')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="portal-layout">
    <aside class="portal-sidebar">
        <a class="portal-brand" href="{{ route($roleKey === 'customer' ? 'customer.dashboard' : $roleKey . '.dashboard') }}">
            <span class="portal-brand-seal">✦</span>
            <span><strong>Nét Việt</strong><small>TRẢI NGHIỆM VĂN HÓA</small></span>
        </a>
        <div class="sidebar-caption">KHÔNG GIAN LÀM VIỆC</div>
        <nav class="portal-nav" aria-label="Điều hướng chính">
            <a class="portal-nav-item is-active" href="{{ route($roleKey === 'customer' ? 'customer.dashboard' : $roleKey . '.dashboard') }}">
                <span class="nav-symbol">⌂</span><span>Trang chủ</span>
            </a>
            @foreach ($menuItems as $item)
                @if (! empty($item['route']) && Route::has($item['route']))
                    {{-- Mục đã làm xong thì thành link --}}
                    <a class="portal-nav-item" href="{{ route($item['route']) }}">
                        <span class="nav-symbol">{{ $item['icon'] }}</span><span>{{ $item['label'] }}</span>
                    </a>
                    @continue
                @endif
                <span class="portal-nav-item is-disabled" aria-disabled="true" title="Chức năng sẽ được triển khai ở bước tiếp theo">
                    <span class="nav-symbol">{{ $item['icon'] }}</span><span>{{ $item['label'] }}</span>
                    <small>Sắp có</small>
                </span>
            @endforeach
        </nav>
        <div class="sidebar-bottom">
            <span class="online-dot"></span> Phiên đăng nhập đang hoạt động
        </div>
    </aside>

    <div class="portal-main">
        <header class="portal-topbar">
            <div class="breadcrumb">Nét Việt <span>/</span> @yield('title')</div>
            <div class="profile-area">
                <div class="profile-avatar">{{ mb_substr($name, 0, 1) }}</div>
                <div class="profile-copy"><strong>{{ $name }}</strong><small>{{ $role }}</small></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout-button" type="submit" title="Đăng xuất" aria-label="Đăng xuất">↗</button>
                </form>
            </div>
        </header>

        <main class="portal-content">
            @yield('content')
        </main>
        <footer class="portal-footer">Nét Việt · Trải nghiệm văn hóa</footer>
    </div>
</body>
</html>
