@php
    $adminUser = Auth::guard('staff')->user();
    $parts = explode(' ', trim($adminUser->HoTen ?? 'AD'));
    $initials = mb_strtoupper(mb_substr($parts[0], 0, 1) . mb_substr(end($parts), 0, 1));
    $homNay = mb_convert_case(now()->translatedFormat('l'), MB_CASE_TITLE, 'UTF-8') . ', ' . now()->format('d/m/Y');
@endphp
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#7f0e12">
    <title>@yield('title') | Nét Việt - Admin</title>

    @include('thanh-phan-chung.font-chu')
    <link rel="stylesheet" href="{{ asset('css/quan-ly.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        nv: {
                            red: '#b3141b',
                            'red-dark': '#7f0e12',
                            'red-light': '#a82026',
                            cream: '#fffaf2',
                            gold: '#d4a017',
                        }
                    },
                    fontFamily: {
                        sans: ['"Be Vietnam Pro"', 'sans-serif'],
                        serif: ['Lora', 'Georgia', 'serif'],
                    }
                }
            }
        }
    </script>
    <style>
        .ql-admin-search {
            display: flex;
            flex: 1;
            min-width: 0;
            max-width: 560px;
            overflow: hidden;
            border: 1px solid var(--vien);
            border-radius: 10px;
            background: #fff;
        }
        .ql-admin-search:focus-within {
            border-color: var(--do);
            box-shadow: 0 0 0 3px #b3141b1a;
        }
        .ql-admin-search select,
        .ql-admin-search input,
        .ql-admin-search button {
            min-height: 40px;
            border: 0;
            background: transparent;
            font: inherit;
        }
        .ql-admin-search select {
            padding: 0 10px;
            border-right: 1px solid var(--vien);
            color: var(--chu-phu);
            font-size: 12px;
        }
        .ql-admin-search input {
            width: 100%;
            min-width: 0;
            padding: 0 12px;
            outline: 0;
            font-size: 12px;
        }
        .ql-admin-search button {
            padding: 0 14px;
            color: var(--chu-phu);
            cursor: pointer;
        }
        .ql-admin-search button:hover { color: var(--do); }
        .ql-nav .fa-solid,
        .ql-nav .fa-regular { flex: 0 0 19px; width: 19px; text-align: center; }
        @media (max-width: 640px) {
            .ql-admin-search select { max-width: 95px; padding: 0 6px; font-size: 11px; }
            .ql-admin-search input { font-size: 11px; }
            .ql-topbar { gap: 8px; }
        }
    </style>
    @stack('styles')
</head>
<body class="ql">
    @include('tai-khoan.thanh-phan.toast-thanh-cong', ['message' => session('auth_toast')])
    <aside class="ql-sidebar">
        <a href="{{ route('admin.dashboard') }}" class="ql-brand">
            <img class="ql-brand-logo" src="{{ asset('images/logo.png') }}" alt="Nét Việt">
            <span class="ql-brand-copy"><small>TRẢI NGHIỆM</small><small>VĂN HÓA</small></span>
        </a>
        <span class="ql-badge">KHU QUẢN TRỊ · ADMIN</span>

        <nav class="ql-nav" aria-label="Menu quản trị viên">
            <div class="ql-caption">TỔNG QUAN</div>
            <a href="{{ route('admin.dashboard') }}" @class(['ql-nav-item', 'is-active' => request()->routeIs('admin.dashboard')])>
                <i class="fa-solid fa-table-cells-large" aria-hidden="true"></i>
                <span>Tổng quan</span>
            </a>

            <div class="ql-caption">QUẢN TRỊ HỆ THỐNG</div>
            <a href="{{ route('admin.tai-khoan.index') }}" @class(['ql-nav-item', 'is-active' => request()->routeIs('admin.tai-khoan.*')])>
                <i class="fa-solid fa-users-gear" aria-hidden="true"></i>
                <span>Tài khoản nhân viên</span>
            </a>
            <a href="{{ route('admin.khach-hang.index') }}" @class(['ql-nav-item', 'is-active' => request()->routeIs('admin.khach-hang.*')])>
                <i class="fa-regular fa-user" aria-hidden="true"></i>
                <span>Tài khoản khách hàng</span>
            </a>
            <a href="{{ route('admin.vai-tro.index') }}" @class(['ql-nav-item', 'is-active' => request()->routeIs('admin.vai-tro.*')])>
                <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                <span>Vai trò & phân quyền</span>
            </a>

            <div class="ql-caption">TÀI KHOẢN</div>
            <a href="{{ route('admin.ho-so') }}" @class(['ql-nav-item', 'is-active' => request()->routeIs('admin.ho-so*', 'taikhoan.hoso')])>
                <i class="fa-regular fa-id-card" aria-hidden="true"></i>
                <span>Thông tin cá nhân</span>
            </a>
        </nav>

        <a href="{{ route('admin.vai-tro.index') }}" class="ql-ho-tro">
            <i class="fa-regular fa-life-ring" aria-hidden="true"></i>
            <span><strong>Cần hỗ trợ?</strong><small>Tài liệu hướng dẫn quản trị</small></span>
        </a>
    </aside>

    <div class="ql-main">
        <header class="ql-topbar">
            <div class="flex items-center gap-5 flex-1 min-w-0">
                <div class="ql-topbar-title hidden xl:block">{{ $homNay }}</div>
                <form id="quickSearchForm" method="GET"
                      action="{{ request()->routeIs('admin.khach-hang.*') ? route('admin.khach-hang.index') : route('admin.tai-khoan.index') }}"
                      class="ql-admin-search">
                    <select aria-label="Tìm trong">
                        <option value="{{ route('admin.tai-khoan.index') }}" {{ !request()->routeIs('admin.khach-hang.*') ? 'selected' : '' }}>Nhân viên</option>
                        <option value="{{ route('admin.khach-hang.index') }}" {{ request()->routeIs('admin.khach-hang.*') ? 'selected' : '' }}>Khách hàng</option>
                    </select>
                    <input type="text" name="tu_khoa" value="{{ request('tu_khoa') }}" placeholder="Tìm tên, email, số điện thoại...">
                    <button type="submit" title="Tìm kiếm" aria-label="Tìm kiếm">
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    </button>
                </form>
            </div>

            <div class="ql-user">
                <a href="{{ route('home') }}" target="_blank" rel="noopener" title="Xem trang chủ" class="ql-logout">
                    <i class="fa-solid fa-globe" aria-hidden="true"></i>
                </a>
                <a href="{{ route('admin.ho-so') }}" class="ql-user-link" title="Thông tin cá nhân">
                    <span class="ql-avatar-sm">{{ $initials }}</span>
                    <span>
                        <strong>{{ $adminUser->HoTen }}</strong>
                        <span class="vai-tro">{{ $adminUser->vaiTro?->TenVT ?? 'Admin' }}</span>
                    </span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="ql-logout" title="Đăng xuất" aria-label="Đăng xuất">
                        <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
                    </button>
                </form>
            </div>
        </header>

        <main class="ql-content">
            @if (session('status'))
                <div class="alert success flash" role="status">
                    <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                    <p>{{ session('status') }}</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert error flash" role="alert">
                    <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
                    <div>
                        <strong>Vui lòng kiểm tra lại dữ liệu:</strong>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="ql-footer">© {{ now()->year }} Nét Việt · Khu quản trị dành cho Quản trị viên</footer>
    </div>

    @stack('scripts')
    <script>
        document.querySelector('#quickSearchForm select').addEventListener('change', function () {
            document.getElementById('quickSearchForm').action = this.value;
        });
    </script>
</body>
</html>
