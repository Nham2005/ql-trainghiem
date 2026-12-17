<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#7f1015">
    <title>@yield('title') | {{ config('app.name') }}</title>
    @include('thanh-phan-chung.font-chu')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="portal-layout">
    @include('tai-khoan.thanh-phan.toast-thanh-cong', ['message' => session('auth_toast')])
    <aside class="portal-sidebar">
        <a class="portal-brand" href="{{ route($roleKey === 'customer' ? 'customer.dashboard' : $roleKey . '.dashboard') }}">
            <img class="portal-brand-logo" src="{{ asset('images/logo.png') }}" alt="Nét Việt">
            <span class="portal-brand-copy"><small>TRẢI NGHIỆM</small><small>VĂN HÓA</small></span>
        </a>
        <nav class="portal-nav" aria-label="Điều hướng chính">
            <a class="portal-nav-item {{ request()->routeIs($roleKey === 'customer' ? 'customer.dashboard' : $roleKey . '.dashboard') ? 'is-active' : '' }}" href="{{ route($roleKey === 'customer' ? 'customer.dashboard' : $roleKey . '.dashboard') }}">
                <span class="nav-symbol">⌂</span><span>Trang chủ</span>
            </a>
            @foreach ($menuItems as $item)
                @if (!empty($item['url']))
                    <a class="portal-nav-item {{ !empty($item['active']) && request()->routeIs($item['active']) ? 'is-active' : '' }}" href="{{ $item['url'] }}">
                        <span class="nav-symbol">{{ $item['icon'] }}</span><span>{{ $item['label'] }}</span>
                    </a>
                @endif
            @endforeach
        </nav>
    </aside>

    <div class="portal-main">
        <header class="portal-topbar">
            <div class="topbar-left">
                <button class="sidebar-toggle" type="button" aria-label="Bộ điều hướng">☰</button>
                @if($roleKey === 'admin')
                    <form class="topbar-search" method="GET" action="{{ route('admin.tai-khoan.index') }}">
                        <span>⌕</span><input name="tu_khoa" value="{{ request('tu_khoa') }}" placeholder="Tìm kiếm nhanh...">
                    </form>
                @else
                    <div class="breadcrumb">Nét Việt <span>/</span> @yield('title')</div>
                @endif
            </div>
            <div class="profile-area">
                <div class="profile-avatar">{{ mb_substr($name, 0, 1) }}</div>
                <div class="profile-copy"><strong>{{ $name }}</strong>@if($roleKey === 'admin')<small>Admin</small>@else<small>{{ $role }}</small>@endif</div>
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
