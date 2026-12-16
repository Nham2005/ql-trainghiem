<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Nét Việt - Tinh hoa làng nghề Việt')</title>

    <!-- Font chữ & Icon -->
    @include('thanh-phan-chung.font-chu')
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('/css/chat-widget.css') }}">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'nv-red': '#9E1B1E',
                        'nv-red-dark': '#6E1113',
                        'nv-gold': '#D99B26',
                        'nv-cream': '#FDFBF7',
                        'nv-cream-dark': '#F5EFE6',
                    },
                    fontFamily: {
                        sans: ['"Be Vietnam Pro"', 'sans-serif'],
                        serif: ['"Lora"', 'serif'],
                    }
                }
            }
        }
    </script>
    @stack('styles')
</head>
<body class="bg-nv-cream text-gray-800 font-sans flex flex-col min-h-screen">

    <!-- 1. Thanh thông báo trên cùng -->
    <div class="bg-nv-red-dark text-white/90 text-xs py-2 px-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <p class="truncate">✦ Khám phá tinh hoa làng nghề truyền thống Việt Nam</p>
            <div class="hidden sm:flex items-center space-x-4 shrink-0">
                <span><i class="fa-solid fa-phone mr-1"></i> Hotline: 1900 6868</span>
                <span>|</span>
                <a href="#lien-he" class="hover:text-nv-gold">Hỗ trợ</a>
            </div>
        </div>
    </div>

    <!-- 2. Header chính (Responsive Điện thoại & Máy tính) -->
    <header class="bg-white shadow-sm sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 md:h-20">

                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center space-x-2.5">
                    <div class="w-9 h-9 rounded-full bg-nv-red flex items-center justify-center text-nv-gold font-serif font-bold text-lg shadow">
                        NV
                    </div>
                    <div>
                        <span class="font-serif font-bold text-xl text-nv-red block leading-none">Nét Việt</span>
                        <span class="text-[10px] text-gray-500 uppercase tracking-wider">Tinh hoa làng nghề Việt</span>
                    </div>
                </a>

@php
                    $laTrangChu    = request()->routeIs('home') || request()->is('/');
                    $laTinTuc      = request()->routeIs('tintuc.*') || request()->is('tin-tuc*');
                    $laTraiNghiem  = request()->routeIs('trainghiem.*') || request()->routeIs('datlich.*');

                    $navBaseClass   = 'nv-nav-item pb-1 border-b-2 transition ';
                    $navActiveClass = 'text-nv-red font-semibold border-nv-red';
                    $navNormalClass = 'text-gray-700 hover:text-nv-red border-transparent';
                @endphp

                <!-- Menu trên Máy tính -->
                <nav id="nvMainNavbar" data-is-home="{{ $laTrangChu ? '1' : '0' }}" class="hidden md:flex items-center space-x-7 text-sm font-medium text-gray-700">
                    <a href="{{ route('home') }}"
                       data-nav-target="top"
                       class="{{ $navBaseClass }} {{ $laTrangChu ? $navActiveClass : $navNormalClass }}">
                        Trang chủ
                    </a>
                    <a href="{{ $laTrangChu ? '#trai-nghiem' : route('home') . '#trai-nghiem' }}"
                       data-nav-target="trai-nghiem"
                       class="{{ $navBaseClass }} {{ $laTraiNghiem ? $navActiveClass : $navNormalClass }}">
                        Trải nghiệm
                    </a>
                    <a href="{{ $laTrangChu ? '#vung-mien' : route('home') . '#vung-mien' }}"
                       data-nav-target="vung-mien"
                       class="{{ $navBaseClass }} {{ $navNormalClass }}">
                        Điểm đến
                    </a>
                    <a href="{{ route('tintuc.index') }}"
                       data-nav-target="tin-tuc"
                       class="{{ $navBaseClass }} {{ $laTinTuc ? $navActiveClass : $navNormalClass }}">
                        Tin tức
                    </a>
                    <a href="{{ $laTrangChu ? '#lien-he' : route('home') . '#lien-he' }}"
                       data-nav-target="lien-he"
                       class="{{ $navBaseClass }} {{ $navNormalClass }}">
                        Liên hệ
                    </a>
                </nav>

                <!-- Khu vực Tài khoản -->
                <div class="hidden md:flex items-center space-x-3">
                    @if(Auth::guard('web')->check())
                        <a href="{{ route('customer.dashboard') }}" class="inline-flex items-center text-xs font-semibold text-nv-red bg-red-50 px-3 py-2 rounded-lg hover:bg-red-100">
                            <i class="fa-solid fa-user mr-1"></i> {{ Auth::guard('web')->user()->HoTen }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="m-0 inline-flex items-center">
                            @csrf
                            <button type="submit" class="text-xs text-gray-500 hover:text-nv-red px-2 py-2 cursor-pointer">Đăng xuất</button>
                        </form>
                    @elseif(Auth::guard('staff')->check())
                        @php
                            $staff = Auth::guard('staff')->user();
                            $tenVaiTro = mb_strtolower(trim((string) $staff->vaiTro?->TenVT));
                            $routeDashboard = match ($tenVaiTro) {
                                'admin', 'quản trị viên' => 'admin.dashboard',
                                'quản lý' => 'manager.dashboard',
                                default => 'employee.dashboard',
                            };
                        @endphp
                        <a href="{{ \Illuminate\Support\Facades\Route::has($routeDashboard) ? route($routeDashboard) : url('/') }}"
                           class="inline-flex items-center text-xs font-semibold text-white bg-nv-red px-3.5 py-2 rounded-lg hover:bg-nv-red-dark transition">
                            <i class="fa-solid fa-gauge mr-1"></i> Trang quản trị ({{ $staff->HoTen }})
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="m-0 inline-flex items-center">
                            @csrf
                            <button type="submit" class="text-xs text-gray-500 hover:text-nv-red px-2 py-2 cursor-pointer">Đăng xuất</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 hover:text-nv-red px-2">Đăng nhập</a>
                        <a href="{{ route('dangky') }}" class="bg-nv-red hover:bg-nv-red-dark text-white text-sm font-medium px-4 py-2 rounded-lg transition shadow-sm">Đăng ký</a>
                    @endif
                </div>

                <!-- Nút mở Menu trên Điện thoại -->
                <button id="mobile-menu-btn" class="md:hidden text-gray-700 hover:text-nv-red p-2">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
            </div>
        </div>

        <!-- Menu xổ xuống trên Điện thoại -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100 px-4 pt-3 pb-5 space-y-3 shadow-lg">
            <a href="{{ route('home') }}" class="block py-1.5 {{ $laTrangChu ? 'text-nv-red font-semibold' : 'text-gray-700' }}">Trang chủ</a>
            <a href="{{ $laTrangChu ? '#trai-nghiem' : route('home') . '#trai-nghiem' }}" class="block py-1.5 {{ $laTraiNghiem ? 'text-nv-red font-semibold' : 'text-gray-700' }}">Trải nghiệm</a>
            <a href="{{ $laTrangChu ? '#vung-mien' : route('home') . '#vung-mien' }}" class="block text-gray-700 py-1.5">Điểm đến</a>
            <a href="{{ route('tintuc.index') }}" class="block py-1.5 {{ $laTinTuc ? 'text-nv-red font-semibold' : 'text-gray-700' }}">Tin tức</a>
            <a href="{{ $laTrangChu ? '#lien-he' : route('home') . '#lien-he' }}" class="block text-gray-700 py-1.5">Liên hệ</a>

            <div class="pt-3 border-t border-gray-100">
                @if(Auth::guard('web')->check())
                    <a href="{{ route('customer.dashboard') }}" class="block text-center bg-red-50 text-nv-red font-semibold py-2 rounded-lg text-sm mb-2">
                        Tài khoản: {{ Auth::guard('web')->user()->HoTen }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="w-full text-center border border-gray-300 py-2 rounded-lg text-sm">Đăng xuất</button>
                    </form>
                @elseif(Auth::guard('staff')->check())
                    <a href="{{ \Illuminate\Support\Facades\Route::has($routeDashboard) ? route($routeDashboard) : url('/') }}"
                       class="block text-center bg-nv-red text-white font-semibold py-2 rounded-lg text-sm mb-2">
                        Vào trang quản trị
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="w-full text-center border border-gray-300 py-2 rounded-lg text-sm">Đăng xuất</button>
                    </form>
                @else
                    <div class="flex space-x-3">
                        <a href="{{ route('login') }}" class="flex-1 text-center border border-nv-red text-nv-red py-2 rounded-lg text-sm font-medium">Đăng nhập</a>
                        <a href="{{ route('dangky') }}" class="flex-1 text-center bg-nv-red text-white py-2 rounded-lg text-sm font-medium">Đăng ký</a>
                    </div>
                @endif
            </div>
        </div>
    </header>

    <!-- 3. Nội dung trang con -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- 4. Footer -->
    <footer id="lien-he" class="bg-nv-red-dark text-white/85 pt-12 pb-8 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 pb-8 border-b border-white/15">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-8 h-8 rounded-full bg-nv-gold text-nv-red-dark flex items-center justify-center font-serif font-bold">NV</div>
                        <span class="font-serif font-bold text-xl text-white">Nét Việt</span>
                    </div>
                    <p class="text-xs leading-relaxed text-white/75">
                        Nền tảng đặt lịch trải nghiệm làng nghề thủ công truyền thống trên khắp Việt Nam.
                    </p>
                </div>
                <div>
                    <h4 class="text-white font-semibold text-sm mb-4">Khám phá</h4>
                    <ul class="space-y-2 text-xs text-white/75">
                        <li><a href="{{ $laTrangChu ? '#trai-nghiem' : route('home') . '#trai-nghiem' }}" data-footer-target="trai-nghiem" class="hover:text-nv-gold">Trải nghiệm nổi bật</a></li>
                        <li><a href="{{ $laTrangChu ? '#vung-mien' : route('home') . '#vung-mien' }}" data-footer-target="vung-mien" class="hover:text-nv-gold">Điểm đến văn hóa</a></li>
                        <li><a href="{{ $laTrangChu ? '#tin-tuc' : route('home') . '#tin-tuc' }}" data-footer-target="tin-tuc" class="hover:text-nv-gold">Câu chuyện làng nghề</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold text-sm mb-4">Tài khoản</h4>
                    <ul class="space-y-2 text-xs text-white/75">
                        <li><a href="{{ route('login') }}" class="hover:text-nv-gold">Đăng nhập hệ thống</a></li>
                        <li><a href="{{ route('dangky') }}" class="hover:text-nv-gold">Đăng ký thành viên</a></li>
                        <li><a href="{{ route('password.request') }}" class="hover:text-nv-gold">Quên mật khẩu</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold text-sm mb-4">Liên hệ</h4>
                    <ul class="space-y-2 text-xs text-white/75">
                        <li><i class="fa-solid fa-location-dot text-nv-gold mr-2"></i> Hà Nội, Việt Nam</li>
                        <li><i class="fa-solid fa-phone text-nv-gold mr-2"></i> 1900 6868</li>
                        <li><i class="fa-solid fa-envelope text-nv-gold mr-2"></i> hotro@netviet.vn</li>
                    </ul>
                </div>
            </div>
            <div class="pt-6 text-center text-xs text-white/60">
                © 2026 Nét Việt - Hệ thống Quản lý Trải nghiệm Văn hóa.
            </div>
        </div>
    </footer>

    <!-- ================= 5. NÚT BONG BÓNG NHẮN TIN GÓC PHẢI DƯỚI ================= -->
    <div class="fixed bottom-5 right-5 z-40">
        <!-- Nút tròn mở khung chat -->
        <button type="button"
                onclick="moKhungChat(event)"
                class="w-14 h-14 rounded-full bg-nv-red hover:bg-nv-red-dark text-white shadow-xl flex items-center justify-center text-2xl transition transform hover:scale-105"
                title="Nhắn tin tư vấn với Nét Việt">
            <i class="fa-solid fa-comment-dots"></i>
        </button>

        <!-- Hộp chat 2 chiều (Chỉ hiển thị khi Khách hàng đã đăng nhập) -->
        @if(Auth::guard('web')->check())
            @php
                $maKH = Auth::guard('web')->id();
                $lichSuChat = \App\Models\TinNhan::where('MaKH', $maKH)
                    ->orderBy('ThoiGian', 'asc')
                    ->get();
            @endphp

            <div id="chat-box"
                 data-send-url="{{ route('tinnhan.gui') }}"
                 data-poll-url="{{ route('tinnhan.moi') }}"
                 data-csrf-token="{{ csrf_token() }}"
                 class="nv-chat-box {{ session('mo_chat') ? '' : 'hidden' }} fixed right-5 w-80 sm:w-96 bg-white rounded-2xl shadow-2xl border border-gray-200 overflow-hidden z-50">
                <div class="bg-nv-red text-white px-4 py-3 flex items-center justify-between">
                    <div class="flex items-center space-x-2.5">
                        <div class="w-8 h-8 rounded-full bg-nv-gold text-nv-red-dark font-serif font-bold flex items-center justify-center text-sm">NV</div>
                        <div>
                            <h4 class="font-bold text-sm leading-none">Hỗ trợ Nét Việt</h4>
                            <span class="text-[11px] text-white/80">● Sẵn sàng tư vấn</span>
                        </div>
                    </div>
                    <button type="button" onclick="dongKhungChat()" class="text-white/80 hover:text-white">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>

                <!-- Danh sách hội thoại 2 chiều -->
                <div id="chat-messages" class="nv-chat-messages p-4 h-72 overflow-y-auto bg-nv-cream space-y-3 text-xs">
                    <div class="flex justify-start">
                        <div class="bg-white border border-gray-100 rounded-2xl rounded-tl-none p-3 shadow-xs text-gray-700 max-w-[82%]">
                            Xin chào <strong>{{ Auth::guard('web')->user()->HoTen }}</strong>! Bạn cần tư vấn về lịch trình hay đặt vé trải nghiệm làng nghề nào ạ?
                        </div>
                    </div>

                    @foreach($lichSuChat as $tn)
                        @if(mb_strtolower(trim($tn->NguoiGui)) === 'khách hàng' || $tn->NguoiGui === 'KhachHang')
                            <div class="chat-item flex flex-col items-end" data-id="{{ $tn->MaTinNhan }}">
                                <div class="nv-chat-bubble-user bg-nv-red text-white rounded-2xl rounded-tr-none px-3.5 py-2.5 max-w-[82%] shadow-xs">
                                    {{ $tn->NoiDung }}
                                </div>
                                <span class="text-[10px] text-gray-400 mt-1">
                                    {{ $tn->ThoiGian ? $tn->ThoiGian->format('H:i d/m') : '' }}
                                </span>
                            </div>
                        @else
                            <div class="chat-item flex flex-col items-start" data-id="{{ $tn->MaTinNhan }}">
                                <div class="nv-chat-bubble-staff bg-white border border-gray-100 text-gray-800 rounded-2xl rounded-tl-none px-3.5 py-2.5 max-w-[82%] shadow-xs">
                                    <span class="block text-[10px] font-bold text-nv-red mb-0.5">Nhân viên hỗ trợ</span>
                                    {{ $tn->NoiDung }}
                                </div>
                                <span class="text-[10px] text-gray-400 mt-1">
                                    {{ $tn->ThoiGian ? $tn->ThoiGian->format('H:i d/m') : '' }}
                                </span>
                            </div>
                        @endif
                    @endforeach
                </div>

                <form id="chat-form" action="{{ route('tinnhan.gui') }}" method="POST" class="p-3 bg-white border-t border-gray-100 flex items-center space-x-2">
                    @csrf
                    <input type="text" name="NoiDung" required maxlength="500" placeholder="Nhập tin nhắn cần hỗ trợ..."
                           class="flex-1 bg-gray-100 rounded-xl px-3.5 py-2 text-xs focus:outline-none focus:ring-1 focus:ring-nv-red">
                    <button type="submit" class="bg-nv-red hover:bg-nv-red-dark text-white w-9 h-9 rounded-xl flex items-center justify-center shrink-0 transition">
                        <i class="fa-solid fa-paper-plane text-xs"></i>
                    </button>
                </form>
            </div>
        @endif
    </div>

    <!-- 6. Hộp thoại (Modal) Yêu cầu đăng nhập khi bấm tác vụ -->
    <div id="login-modal" class="hidden fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-sm w-full p-6 text-center shadow-2xl relative">
            <button onclick="dongModalDangNhap()" class="absolute top-3.5 right-3.5 text-gray-400 hover:text-gray-700 w-8 h-8">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
            <div class="w-14 h-14 rounded-full bg-red-50 text-nv-red mx-auto flex items-center justify-center text-2xl mb-4">
                <i class="fa-solid fa-user-lock"></i>
            </div>
            <h3 class="font-serif text-xl font-bold text-gray-900 mb-2">Yêu cầu đăng nhập</h3>
            <p id="login-modal-text" class="text-xs sm:text-sm text-gray-500 mb-6 leading-relaxed">
                Bạn cần đăng nhập tài khoản Khách hàng để thực hiện chức năng này.
            </p>
            <div class="space-y-2.5">
                <a href="{{ route('login') }}" class="block w-full bg-nv-red hover:bg-nv-red-dark text-white font-semibold py-2.5 rounded-xl text-sm transition">
                    Đăng nhập ngay
                </a>
                <a href="{{ route('dangky') }}" class="block w-full border border-gray-200 hover:border-nv-red text-gray-700 hover:text-nv-red font-medium py-2.5 rounded-xl text-sm transition">
                    Chưa có tài khoản? Đăng ký
                </a>
            </div>
        </div>
    </div>

    <script>
        // Bật/tắt menu trên điện thoại
        document.getElementById('mobile-menu-btn').addEventListener('click', function () {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });

        // Kiểm tra đăng nhập từ PHP truyền sang JS
        const daDangNhapKhach = @json(Auth::guard('web')->check());
        const daDangNhapNhanVien = @json(Auth::guard('staff')->check());

        function yeuCauDangNhap(event, hanhDong) {
            if (!daDangNhapKhach) {
                event.preventDefault();
                if (daDangNhapNhanVien) {
                    document.getElementById('login-modal-text').innerText =
                        'Bạn đang đăng nhập bằng tài khoản Nhân viên/Quản trị. Vui lòng đăng nhập tài khoản Khách hàng để ' + hanhDong + '.';
                } else {
                    document.getElementById('login-modal-text').innerText =
                        'Bạn cần đăng nhập tài khoản Nét Việt để ' + hanhDong + '.';
                }
                document.getElementById('login-modal').classList.remove('hidden');
                return false;
            }
            return true;
        }

        function dongModalDangNhap() {
            document.getElementById('login-modal').classList.add('hidden');
        }
    </script>
    <script src="{{ asset('js/chat-widget.js') }}" defer></script>
    @stack('scripts')

    <script>
document.addEventListener('DOMContentLoaded', function () {
    const navbar = document.getElementById('nvMainNavbar');
    if (!navbar || navbar.dataset.isHome !== '1') return;

    const navItems = Array.from(navbar.querySelectorAll('.nv-nav-item'));
    const activeClasses = ['text-nv-red', 'font-semibold', 'border-nv-red'];
    const normalClasses = ['text-gray-700', 'hover:text-nv-red', 'border-transparent'];

    function setActiveItem(targetKey) {
        navItems.forEach(link => {
            const isMatch = link.dataset.navTarget === targetKey;
            activeClasses.forEach(cls => link.classList.toggle(cls, isMatch));
            normalClasses.forEach(cls => link.classList.toggle(cls, !isMatch));
        });
    }

    const sectionOrder = ['trai-nghiem', 'vung-mien', 'tin-tuc', 'lien-he'];
    const availableSections = sectionOrder
        .map(id => document.getElementById(id))
        .filter(Boolean);

    function cuonDenMuc(targetKey) {
        const targetEl = document.getElementById(targetKey);
        if (!targetEl) return;
        const offsetTop = targetEl.getBoundingClientRect().top + window.scrollY - 90;
        window.scrollTo({ top: offsetTop, behavior: 'smooth' });
        history.replaceState(null, '', '#' + targetKey);
        setActiveItem(targetKey);
    }

    // 1. Khi bấm vào mục trên trang chủ -> cuộn mượt & đổi màu đỏ ngay
    navItems.forEach(link => {
        link.addEventListener('click', function (e) {
            const targetKey = this.dataset.navTarget;

            if (targetKey === 'top' && availableSections.length > 0) {
                e.preventDefault();
                window.scrollTo({ top: 0, behavior: 'smooth' });
                history.replaceState(null, '', window.location.pathname + window.location.search);
                setActiveItem('top');
                return;
            }

            if (targetKey !== 'tin-tuc' && document.getElementById(targetKey)) {
                e.preventDefault();
                cuonDenMuc(targetKey);
            }
        });
    });

    document.querySelectorAll('footer a[data-footer-target]').forEach(link => {
        link.addEventListener('click', function (e) {
            const targetKey = this.dataset.footerTarget;
            if (document.getElementById(targetKey)) {
                e.preventDefault();
                cuonDenMuc(targetKey);
            }
        });
    });

    // 2. Khi bấm từ trang khác về trang chủ kèm #hash -> tô đỏ đúng mục đó
    if (window.location.hash) {
        const initialKey = window.location.hash.replace('#', '');
        if (document.getElementById(initialKey)) {
            setActiveItem(initialKey);
        }
    }

    // 3. Tự động dịch màu đỏ & gạch chân khi trượt chuột qua từng khu vực trên trang chủ
    if (availableSections.length > 0) {
        let ticking = false;

        function updateActiveOnScroll() {
            const scrollY = window.scrollY;
            const windowBottom = scrollY + window.innerHeight;
            const docHeight = document.documentElement.scrollHeight;

            if (windowBottom >= docHeight - 40) {
                const lastSection = availableSections[availableSections.length - 1];
                setActiveItem(lastSection.id);
                return;
            }

            if (scrollY < 280) {
                setActiveItem('top');
                return;
            }

            const checkLine = scrollY + 180;
            let currentKey = 'top';

            availableSections.forEach(sec => {
                if (checkLine >= sec.offsetTop) {
                    currentKey = sec.id;
                }
            });

            setActiveItem(currentKey);
        }

        window.addEventListener('scroll', function () {
            if (!ticking) {
                window.requestAnimationFrame(function () {
                    updateActiveOnScroll();
                    ticking = false;
                });
                ticking = true;
            }
        }, { passive: true });
    }
});
</script>
</body>
</html>