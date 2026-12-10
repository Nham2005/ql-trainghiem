{{--
    LAYOUT CHUNG CHO KHU QUẢN LÝ
    Trang con dùng:  @extends('layouts.quanly')
                     @section('title', '...')      tiêu đề tab trình duyệt
                     @section('content') ... @endsection
    Menu bên trái: mục nào đã có route thì tự sáng lên, chưa có thì hiện "Sắp có".
    Bạn nào làm chức năng mới chỉ cần đặt đúng tên route trong bảng $menu bên dưới.
--}}
@php
    $nhanVien = Auth::guard('staff')->user();

    $menu = [
        ['nhan' => 'Tổng quan',             'route' => 'manager.dashboard',                  'icon' => 'tong-quan',  'nhom' => 'manager.dashboard'],
        ['nhan' => 'Hướng dẫn viên',        'route' => 'quanly.huong-dan-vien.index',        'icon' => 'hdv',        'nhom' => 'quanly.huong-dan-vien.*'],
        ['nhan' => 'Danh mục trải nghiệm',  'route' => 'quanly.danh-muc-trai-nghiem.index',  'icon' => 'danh-muc',   'nhom' => 'quanly.danh-muc-trai-nghiem.*'],
        ['nhan' => 'Địa điểm',              'route' => 'quanly.dia-diem.index',              'icon' => 'dia-diem',   'nhom' => 'quanly.dia-diem.*'],
        ['nhan' => 'Hoạt động trải nghiệm', 'route' => 'quanly.hoat-dong.index',             'icon' => 'hoat-dong',  'nhom' => 'quanly.hoat-dong.*'],
        ['nhan' => 'Lịch tổ chức',          'route' => 'quanly.lich-to-chuc.index',          'icon' => 'lich',       'nhom' => 'quanly.lich-to-chuc.*'],
        ['nhan' => 'Khuyến mãi',            'route' => 'quanly.khuyen-mai.index',            'icon' => 'khuyen-mai', 'nhom' => 'quanly.khuyen-mai.*'],
        ['nhan' => 'Danh mục tin tức',      'route' => 'quanly.danh-muc-tin-tuc.index',      'icon' => 'danh-muc',   'nhom' => 'quanly.danh-muc-tin-tuc.*'],
        ['nhan' => 'Tin tức',               'route' => 'quanly.tin-tuc.index',               'icon' => 'tin-tuc',    'nhom' => 'quanly.tin-tuc.*'],
        ['nhan' => 'Báo cáo thống kê',      'route' => 'quanly.bao-cao.index',               'icon' => 'bao-cao',    'nhom' => 'quanly.bao-cao.*'],
    ];
@endphp
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#7f0e12">
    <title>@yield('title', 'Quản lý') | {{ config('app.name') }}</title>

    @include('partials.font-chu')
    <link rel="stylesheet" href="{{ asset('css/quan-ly.css') }}">
</head>
<body class="ql">
    <aside class="ql-sidebar">
        <a class="ql-brand" href="{{ route('manager.dashboard') }}">
            <span class="ql-brand-seal">✦</span>
            <span><strong>Nét Việt</strong><small>TRẢI NGHIỆM LÀNG NGHỀ</small></span>
        </a>
        <span class="ql-badge">KHU QUẢN TRỊ · QUẢN LÝ</span>

        <div class="ql-caption">MENU CHÍNH</div>
        <nav class="ql-nav" aria-label="Menu quản lý">
            @foreach ($menu as $muc)
                @if (Route::has($muc['route']))
                    <a href="{{ route($muc['route']) }}" @class(['ql-nav-item', 'is-active' => request()->routeIs($muc['nhom'])])>
                        @include('quanly.partials.icon', ['ten' => $muc['icon']])
                        <span>{{ $muc['nhan'] }}</span>
                    </a>
                @else
                    <span class="ql-nav-item is-disabled" title="Chức năng đang được nhóm xây dựng">
                        @include('quanly.partials.icon', ['ten' => $muc['icon']])
                        <span>{{ $muc['nhan'] }}</span>
                        <small>Sắp có</small>
                    </span>
                @endif
            @endforeach
        </nav>

        <div class="ql-sidebar-foot"><span class="cham"></span>Phiên đăng nhập đang hoạt động</div>
    </aside>

    <div class="ql-main">
        <header class="ql-topbar">
            <div class="ql-topbar-title">{{ now()->translatedFormat('l, d/m/Y') }}</div>
            <div class="ql-user">
                <div class="ql-avatar-sm">{{ mb_strtoupper(mb_substr($nhanVien->HoTen, 0, 1)) }}</div>
                <div>
                    <strong>{{ $nhanVien->HoTen }}</strong>
                    <span class="vai-tro">{{ $nhanVien->vaiTro?->TenVT ?? 'Quản lý' }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="ql-logout" type="submit" title="Đăng xuất" aria-label="Đăng xuất">
                        @include('quanly.partials.icon', ['ten' => 'dang-xuat'])
                    </button>
                </form>
            </div>
        </header>

        <main class="ql-content">
            {{-- Thông báo sau khi thêm / sửa / xóa (flash session, giống LAB 05) --}}
            @if (session('status'))
                <div class="alert success flash" role="status">
                    @include('quanly.partials.icon', ['ten' => 'ok'])
                    <p>{{ session('status') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div class="alert error flash" role="alert">
                    @include('quanly.partials.icon', ['ten' => 'canh-bao'])
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="ql-footer">© {{ now()->year }} Nét Việt · Khu quản trị dành cho Quản lý</footer>
    </div>

    @stack('scripts')
</body>
</html>
