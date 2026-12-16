<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Nét Việt - Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        nv: {
                            red: '#8B1E1E',
                            'red-dark': '#661212',
                            'red-light': '#A62B2B',
                            cream: '#FAF6F0',
                            gold: '#D4A017',
                        }
                    },
                    fontFamily: {
                        sans: ['"Be Vietnam Pro"', 'sans-serif'],
                        serif: ['"Playfair Display"', 'serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-nv-cream text-gray-800 font-sans antialiased">
<div class="min-h-screen flex">
    <!-- SIDEBAR TRÁI -->
    <aside id="adminSidebar" class="w-64 bg-nv-red text-white flex flex-col justify-between shrink-0 relative overflow-hidden transition-all duration-200">
        <svg class="absolute -bottom-16 -left-16 w-72 h-72 text-amber-300/10 pointer-events-none" viewBox="0 0 200 200" fill="none">
            <circle cx="100" cy="100" r="95" stroke="currentColor" stroke-width="2" stroke-dasharray="4 4"/>
            <circle cx="100" cy="100" r="75" stroke="currentColor" stroke-width="1.5"/>
            <circle cx="100" cy="100" r="55" stroke="currentColor" stroke-width="2" stroke-dasharray="2 6"/>
            <circle cx="100" cy="100" r="32" stroke="currentColor" stroke-width="1.5"/>
            <polygon points="100,72 106,92 127,92 110,104 116,124 100,112 84,124 90,104 73,92 94,92" fill="currentColor"/>
        </svg>

        <div class="relative z-10 p-5">
            <!-- Logo Nét Việt (Đã bỏ dòng Khu quản trị · Admin) -->
            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 pb-4 border-b border-white/10">
                <div class="w-10 h-10 rounded-full bg-nv-gold/20 border border-nv-gold flex items-center justify-center text-nv-gold shrink-0">
                    <i class="fa-solid fa-dharmachakra text-xl"></i>
                </div>
                <div>
                    <span class="font-serif text-xl font-bold tracking-wide block leading-none">Nét Việt</span>
                    <span class="text-[9px] tracking-[0.18em] text-amber-200/80 uppercase block mt-1.5">Trải nghiệm làng nghề</span>
                </div>
            </a>

            <div class="mt-6">
                <p class="text-[10px] font-bold uppercase tracking-widest text-white/50 px-3 mb-2">Menu chính</p>
                <nav class="space-y-1 text-sm">
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-white/15 text-white font-semibold border-l-4 border-nv-gold' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid fa-table-cells-large w-4 text-center"></i>
                        <span>Tổng quan</span>
                    </a>

                    <a href="{{ route('admin.tai-khoan.index') }}"
                       class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.tai-khoan.*') ? 'bg-white/15 text-white font-semibold border-l-4 border-nv-gold' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid fa-users-gear w-4 text-center"></i>
                        <span>Tài khoản nhân viên</span>
                    </a>

                    <a href="{{ route('admin.khach-hang.index') }}"
                       class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.khach-hang.*') ? 'bg-white/15 text-white font-semibold border-l-4 border-nv-gold' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-regular fa-user w-4 text-center"></i>
                        <span>Tài khoản khách hàng</span>
                    </a>

                    <a href="{{ route('admin.vai-tro.index') }}"
                       class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.vai-tro.*') ? 'bg-white/15 text-white font-semibold border-l-4 border-nv-gold' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid fa-shield-halved w-4 text-center"></i>
                        <span>Vai trò & phân quyền</span>
                    </a>

                    <a href="{{ route('taikhoan.hoso') }}"
                       class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('taikhoan.hoso', 'admin.ho-so*') ? 'bg-white/15 text-white font-semibold border-l-4 border-nv-gold' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-regular fa-id-card w-4 text-center"></i>
                        <span>Thông tin cá nhân</span>
                    </a>
                </nav>
            </div>
        </div>

        <div class="relative z-10 p-4">
            <a href="{{ route('admin.vai-tro.index') }}" class="flex items-center space-x-3 bg-white/10 hover:bg-white/15 border border-white/10 rounded-xl p-3 transition">
                <div class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-amber-200 shrink-0">
                    <i class="fa-regular fa-life-ring"></i>
                </div>
                <div class="text-xs">
                    <strong class="block text-white font-semibold">Cần hỗ trợ?</strong>
                    <span class="text-white/70 text-[11px]">Tài liệu hướng dẫn quản trị</span>
                </div>
            </a>
        </div>
    </aside>

    <!-- KHUNG NỘI DUNG BÊN PHẢI -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 bg-nv-cream border-b border-amber-900/10 px-6 flex items-center justify-between sticky top-0 z-20">
            <div class="flex items-center space-x-3 flex-1 max-w-lg">
                <button type="button" onclick="document.getElementById('adminSidebar').classList.toggle('hidden')"
                        class="w-9 h-9 rounded-lg border border-gray-200 bg-white flex items-center justify-center text-gray-600 hover:text-nv-red shrink-0">
                    <i class="fa-solid fa-table-columns"></i>
                </button>

                <!-- Ô Tìm kiếm nhanh hoạt động thực tế (chọn tìm Nhân viên hoặc Khách hàng + gõ Enter) -->
                <form id="quickSearchForm" method="GET" action="{{ request()->routeIs('admin.khach-hang.*') ? route('admin.khach-hang.index') : route('admin.tai-khoan.index') }}"
                      class="flex items-center flex-1 bg-white border border-gray-200 focus-within:border-nv-red rounded-xl overflow-hidden shadow-2xs">
                    <select onchange="document.getElementById('quickSearchForm').action = this.value"
                            class="bg-gray-50 border-r border-gray-200 text-[11px] font-semibold text-gray-600 px-2.5 py-2 focus:outline-none cursor-pointer">
                        <option value="{{ route('admin.tai-khoan.index') }}" {{ !request()->routeIs('admin.khach-hang.*') ? 'selected' : '' }}>Nhân viên</option>
                        <option value="{{ route('admin.khach-hang.index') }}" {{ request()->routeIs('admin.khach-hang.*') ? 'selected' : '' }}>Khách hàng</option>
                    </select>
                    <input type="text" name="tu_khoa" value="{{ request('tu_khoa') }}" placeholder="Nhập tên, email, SĐT rồi nhấn Enter..."
                           class="w-full px-3 py-2 text-xs text-gray-800 focus:outline-none">
                    <button type="submit" class="px-3 py-2 text-gray-400 hover:text-nv-red transition" title="Tìm kiếm">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </button>
                </form>
            </div>

            <div class="flex items-center space-x-4">
                <a href="{{ route('home') }}" target="_blank" title="Xem trang chủ khách hàng"
                   class="w-9 h-9 rounded-full hover:bg-black/5 flex items-center justify-center text-gray-600">
                    <i class="fa-solid fa-globe"></i>
                </a>

                <div class="h-6 w-px bg-gray-300"></div>

                <?php
                    $adminUser = auth('staff')->user();
                    $parts = explode(' ', trim($adminUser->HoTen ?? 'AD'));
                    $initials = mb_strtoupper(mb_substr($parts[0], 0, 1) . mb_substr(end($parts), 0, 1));
                ?>
                <a href="{{ route('taikhoan.hoso') }}" class="flex items-center space-x-2.5 group">
                    <div class="w-9 h-9 rounded-full bg-nv-red text-white font-bold text-xs flex items-center justify-center">
                        {{ $initials }}
                    </div>
                    <div class="text-left hidden sm:block">
                        <strong class="text-xs font-bold text-gray-900 block group-hover:text-nv-red">{{ $adminUser->HoTen }}</strong>
                        <span class="inline-flex items-center text-[10px] font-semibold bg-red-100 text-nv-red px-2 py-0.5 rounded-full">
                            ● Admin
                        </span>
                    </div>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Đăng xuất"
                            class="w-9 h-9 rounded-xl border border-gray-200 bg-white hover:bg-red-50 hover:text-nv-red hover:border-red-200 text-gray-500 flex items-center justify-center transition">
                        <i class="fa-solid fa-right-from-bracket text-xs"></i>
                    </button>
                </form>
            </div>
        </header>

        <main class="flex-1 p-6 lg:p-8 max-w-[1400px] w-full mx-auto">
            <?php if (session('status')): ?>
                <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-xs font-medium flex items-center justify-between">
                    <span><i class="fa-solid fa-circle-check mr-2 text-emerald-600"></i>{{ session('status') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900">✕</button>
                </div>
            <?php endif; ?>

            <?php if ($errors->any()): ?>
                <div class="mb-5 bg-red-50 border border-red-200 text-nv-red px-4 py-3 rounded-xl text-xs">
                    <strong class="block mb-1">Vui lòng kiểm tra lại dữ liệu:</strong>
                    <ul class="list-disc list-inside space-y-0.5">
                        <?php foreach ($errors->all() as $err): ?>
                            <li>{{ $err }}</li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>