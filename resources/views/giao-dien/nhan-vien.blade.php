@php
    $nhanVien = Auth::guard('staff')->user();$homNay = mb_convert_case(now()->translatedFormat('l'), MB_CASE_TITLE, 'UTF-8') . ', ' . now()->format('d/m/Y');

    // Menu bám sát các chức năng của Nhân viên; tự gỡ nhãn "Sắp có" ngay khi thêm route tương ứng
    $menuNhanVien = [
        [
            'tieu_de' => 'BÀN LÀM VIỆC',
            'muc' => [
                [
                    'nhan' => 'Trang chủ',
                    'route' => 'employee.dashboard',
                    'active' => 'employee.dashboard',
                    'svg' => '<path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V9.5z"/>',
                ],
                [
                    'nhan' => 'Check-in khách hàng',
                    'route' => 'nhanvien.checkin.index',
                    'active' => 'nhanvien.checkin.*',
                    'svg' => '<path d="M3 7V5a2 2 0 0 1 2-2h2m10 0h2a2 2 0 0 1 2 2v2m0 10v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2M7 12h10"/>',
                ],
            ],
        ],
        [
            'tieu_de' => 'CHĂM SÓC & ĐỐI SOÁT',
            'muc' => [
                [
                    'nhan' => 'Đánh giá khách hàng',
                    'route' => 'nhanvien.danhgia.index',
                    'active' => 'nhanvien.danhgia.*',
                    'svg' => '<path d="M12 3l2.8 5.7 6.2.9-4.5 4.4 1.1 6.2L12 17.3l-5.6 2.9 1.1-6.2L3 9.6l6.2-.9L12 3z"/>',
                ],
                [
                    'nhan'   => 'Hỗ trợ khách hàng',
                    'route'  => 'nhanvien.ho-tro.index',
                    'active' => 'nhanvien.ho-tro.*',
                    'svg' => '<path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5c-1.5 0-2.9-.4-4.1-1L3 20.5l1.5-5.4A8.5 8.5 0 1 1 21 11.5z"/>',
                ],
                [
                    'nhan' => 'Xử lý hoàn tiền',
                    'route' => 'nhanvien.hoan-tien.index',
                    'active' => 'nhanvien.hoan-tien.*',
                    'svg' => '<path d="M3 12a9 9 0 1 0 3-6.7L3 8m0-5v5h5m4-1v10m-2.5-7.5c0-1.1 1.1-2 2.5-2s2.5.9 2.5 2-1.1 2-2.5 2-2.5.9-2.5 2 1.1 2 2.5 2 2.5-.9 2.5-2"/>',
                ],
            ],
        ],
        [
            'tieu_de' => 'TÀI KHOẢN',
            'muc' => [
                [
                    'nhan' => 'Tài khoản cá nhân',
                    'route' => 'taikhoan.hoso',
                    'active' => 'taikhoan.*',
                    'svg' => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
                ],
            ],
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#7f0e12">
    <title>@yield('title', 'Nhân viên') | {{ config('app.name') }}</title>

    @include('thanh-phan-chung.font-chu')
    <link rel="stylesheet" href="{{ asset('css/quan-ly.css') }}">

    <style>
        /* 1. Chống tràn ngang toàn trang trên điện thoại */
        html, body {
            max-width: 100%;
            overflow-x: hidden;
        }

        @media (max-width: 768px) {
            /* 2. Ép tất cả popup/modal (kể cả khung camera Check-in QR) nằm gọn trong màn hình */
            [id*="modal" i] > div,
            [class*="modal-box" i],
            [class*="modal-content" i],
            [class*="dialog" i] {
                width: 100% !important;
                max-width: calc(100vw - 24px) !important;
                max-height: 90vh !important;
                overflow-y: auto !important;
                margin-left: auto !important;
                margin-right: auto !important;
                box-sizing: border-box !important;
            }

            /* Khung camera quét QR bên trong modal Check-in tự co theo chiều rộng hộp thoại */
            #reader,
            #qr-reader,
            #qr-reader__scan_region,
            #reader video,
            #qr-reader video {
                width: 100% !important;
                max-width: 100% !important;
                height: auto !important;
            }

            /* 3. Tự động cho phép cuộn ngang gọn gàng với mọi bảng danh sách (Check-in, Hoàn tiền, Đánh giá...) */
            main table,
            .nv-card table,
            table {
                display: block;
                width: 100%;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                white-space: nowrap;
            }

            /* 4. Làm gọn thanh điều hướng cuộn ngang & thanh thông tin nhân viên phía trên */
            nav,
            [class*="nav-scroll"],
            [class*="sidebar-nav"] {
                scrollbar-width: none;
                -ms-overflow-style: none;
            }
            nav::-webkit-scrollbar {
                display: none;
            }

            /* Gọn chữ ngày tháng và tên nhân viên ở thanh trắng phía trên */
            header [class*="date"],
            .topbar-date {
                font-size: 11px !important;
                line-height: 1.3 !important;
            }
        }
    </style>

    @stack('styles')
</head>
<body class="ql">
    @include('tai-khoan.thanh-phan.toast-thanh-cong', ['message' => session('auth_toast')])
    <aside class="ql-sidebar" id="nvStaffSidebar">
        <div class="nv-staff-top-row">
            <a class="ql-brand" href="{{ route('employee.dashboard') }}">
                <img class="ql-brand-logo" src="{{ asset('images/logo.png') }}" alt="Nét Việt">
                <span class="ql-brand-copy"><small>TRẢI NGHIỆM</small><small>VĂN HÓA</small></span>
            </a>

            <button type="button"
                    id="nvStaffMenuBtn"
                    class="nv-staff-burger"
                    aria-label="Mở menu chức năng"
                    aria-controls="nvStaffNav"
                    aria-expanded="false">
                <svg class="nv-burger-bars" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                    <line x1="3" y1="6" x2="21" y2="6" />
                    <line x1="3" y1="12" x2="21" y2="12" />
                    <line x1="3" y1="18" x2="21" y2="18" />
                </svg>
                <svg class="nv-burger-close" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true" style="display: none;">
                    <line x1="18" y1="6" x2="6" y2="18" />
                    <line x1="6" y1="6" x2="18" y2="18" />
                </svg>
            </button>
        </div>

        <nav id="nvStaffNav" class="ql-nav" aria-label="Menu nhân viên">
            @foreach ($menuNhanVien as $nhom)
                @foreach ($nhom['muc'] as $muc)
                    @if (Route::has($muc['route']))
                        <a href="{{ route($muc['route']) }}" @class(['ql-nav-item', 'is-active' => request()->routeIs($muc['active'])])>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $muc['svg'] !!}</svg>
                            <span>{{ $muc['nhan'] }}</span>
                        </a>
                    @else
                        <span class="ql-nav-item is-disabled" title="Chức năng đang xây dựng">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $muc['svg'] !!}</svg>
                            <span>{{ $muc['nhan'] }}</span>
                            <small>Sắp có</small>
                        </span>
                    @endif
                @endforeach
            @endforeach
        </nav>
    </aside>

    <div class="ql-main">
        <header class="ql-topbar">
            <div class="ql-topbar-title">{{ $homNay }}</div>
            <div class="ql-user">
                <a class="ql-user-link" href="{{ route('taikhoan.hoso') }}" title="Thông tin cá nhân">
                    <span class="ql-avatar-sm">{{ mb_strtoupper(mb_substr($nhanVien->HoTen, 0, 1)) }}</span>
                    <span>
                        <strong>{{ $nhanVien->HoTen }}</strong>
                        <span class="vai-tro">{{ $nhanVien->vaiTro?->TenVT ?? 'Nhân viên' }}</span>
                    </span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="ql-logout" type="submit" title="Đăng xuất" aria-label="Đăng xuất">
                        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'dang-xuat'])
                    </button>
                </form>
            </div>
        </header>

        <main class="ql-content">
            @if (session('status') || session('error'))
                @php $laLoi = session()->has('error'); @endphp
                <div id="nv-toast"
                     role="{{ $laLoi ? 'alert' : 'status' }}"
                     style="position: fixed; top: 20px; right: 24px; z-index: 9999; display: flex; align-items: center; gap: 10px; max-width: 420px; padding: 13px 16px; border-radius: 12px; background: {{ $laLoi ? '#fef2f2' : '#f0fdf4' }}; border: 1px solid {{ $laLoi ? '#fecaca' : '#bbf7d0' }}; color: {{ $laLoi ? '#991b1b' : '#166534' }}; box-shadow: 0 10px 25px rgba(0,0,0,.12); font-size: 14px; font-weight: 500; transition: opacity .35s ease, transform .35s ease;">
                    <span style="display: flex; flex-shrink: 0;">
                        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => $laLoi ? 'canh-bao' : 'ok'])
                    </span>
                    <span style="flex: 1; line-height: 1.4;">{{ session('error') ?? session('status') }}</span>
                    <button type="button"
                            onclick="dongToast()"
                            aria-label="Đóng thông báo"
                            style="background: none; border: none; color: inherit; opacity: .65; cursor: pointer; font-size: 18px; line-height: 1; padding: 0 2px;">×</button>
                </div>
                <script>
                    function dongToast() {
                        const t = document.getElementById('nv-toast');
                        if (!t) return;
                        t.style.opacity = '0';
                        t.style.transform = 'translateY(-10px)';
                        setTimeout(() => t.remove(), 350);
                    }
                    setTimeout(dongToast, 3000);
                </script>
            @endif

            @yield('content')
        </main>

        <footer class="ql-footer">© {{ now()->year }} Nét Việt · Khu vận hành dành cho Nhân viên</footer>
    </div>

    {{-- Hộp thoại xác nhận dùng chung --}}
    <dialog class="hop-thoai" id="hop-xac-nhan">
        <form method="dialog">
            <div class="hop-thoai-dau">
                <span class="hop-thoai-icon">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'canh-bao'])</span>
                <h2 id="hop-xac-nhan-tieu-de">Xác nhận</h2>
            </div>
            <p id="hop-xac-nhan-noi-dung"></p>
            <div class="hop-thoai-nut">
                <button class="btn btn-light" value="khong">Không</button>
                <button class="btn btn-danger" value="dong-y" id="hop-xac-nhan-nut">Đồng ý</button>
            </div>
        </form>
    </dialog>

    <script>
        (() => {
            const hop = document.getElementById('hop-xac-nhan');
            const nut = document.getElementById('hop-xac-nhan-nut');
            let formCho = null;

            document.addEventListener('submit', (e) => {
                const form = e.target;
                if (!form.dataset.xacNhan || form.dataset.daXacNhan) return;
                e.preventDefault();
                formCho = form;
                document.getElementById('hop-xac-nhan-tieu-de').textContent = form.dataset.tieuDe || 'Xác nhận thao tác';
                document.getElementById('hop-xac-nhan-noi-dung').textContent = form.dataset.xacNhan;
                nut.textContent = form.dataset.nut || 'Đồng ý';
                nut.className = 'btn ' + (form.dataset.kieu === 'xanh' ? 'btn-primary' : 'btn-danger');
                hop.showModal();
            });

            hop.addEventListener('close', () => {
                if (hop.returnValue === 'dong-y' && formCho) {
                    formCho.dataset.daXacNhan = '1';
                    formCho.requestSubmit();
                }
                formCho = null;
            });
        })();
    </script>

    @stack('scripts')

    <style>
        /* Trên máy tính: giữ nguyên cấu trúc sidebar gốc */
        #nvStaffNav {
            margin-top: 60px;
        }
        .nv-staff-top-row {
            display: contents;
        }
        .nv-staff-burger {
            display: none;
        }

        @media (max-width: 991px) {
            /* Chuyển sidebar thành thanh đầu trang gọn trên màn hình nhỏ (kể cả 861px–991px) */
            #nvStaffSidebar {
                position: static !important;
                width: 100% !important;
                height: auto !important;
                padding: 12px 16px !important;
                overflow: visible !important;
            }
            .ql-main {
                margin-left: 0 !important;
            }
            .ql-topbar {
                position: static !important;
                padding: 8px 16px !important;
                min-height: 56px !important;
                flex-wrap: wrap;
                gap: 8px !important;
            }
            .ql-content {
                padding: 20px 16px 32px !important;
            }

            /* Hàng trên cùng của mobile: cụm Logo + chữ giữ bên trái, nút 3 gạch nằm bên phải */
            .nv-staff-top-row {
                display: flex !important;
                align-items: center !important;
                justify-content: space-between !important;
                width: 100% !important;
                gap: 12px;
            }

            .nv-staff-top-row > .ql-brand {
                display: inline-flex !important;
                align-items: center !important;
                justify-content: flex-start !important;
                gap: 10px !important;
                width: auto !important;
                flex: 0 1 auto !important;
                min-width: 0;
                margin: 0 !important;
            }
            .nv-staff-top-row .ql-brand-logo {
                flex: 0 0 46px !important;
                width: 46px !important;
                height: 42px !important;
            }
            .nv-staff-top-row .ql-brand small {
                font-size: 12px !important;
                line-height: 1.35 !important;
            }

            .nv-staff-burger {
                display: inline-flex !important;
                align-items: center;
                justify-content: center;
                width: 40px;
                height: 40px;
                border-radius: 10px;
                border: 1px solid rgba(255, 255, 255, 0.28);
                background: rgba(255, 255, 255, 0.12);
                color: #ffffff;
                cursor: pointer;
                flex-shrink: 0;
                margin-left: auto;
                transition: background 0.2s ease;
            }
            .nv-staff-burger:hover {
                background: rgba(255, 255, 255, 0.22);
            }

            #nvStaffSidebar.is-menu-open .nv-burger-bars {
                display: none !important;
            }
            #nvStaffSidebar.is-menu-open .nv-burger-close {
                display: block !important;
            }

            /* Ẩn danh sách chức năng khi chưa bấm 3 gạch */
            #nvStaffSidebar #nvStaffNav {
                display: none !important;
                margin-top: 0 !important;
            }

            /* Xổ dọc danh sách chức năng khi bấm mở */
            #nvStaffSidebar.is-menu-open #nvStaffNav {
                display: flex !important;
                flex-direction: column !important;
                align-items: stretch !important;
                gap: 6px !important;
                width: 100% !important;
                margin-top: 12px !important;
                padding-top: 12px !important;
                border-top: 1px solid rgba(255, 255, 255, 0.16) !important;
                overflow: visible !important;
            }

            #nvStaffSidebar.is-menu-open #nvStaffNav a,
            #nvStaffSidebar.is-menu-open #nvStaffNav span.ql-nav-item {
                display: flex !important;
                align-items: center !important;
                width: 100% !important;
                min-height: 42px !important;
                padding: 8px 12px !important;
                border-radius: 9px !important;
                font-size: 14px !important;
                white-space: normal !important;
            }
        }
    </style>

    <script>
        (() => {
            const sidebar = document.getElementById('nvStaffSidebar');
            const burgerBtn = document.getElementById('nvStaffMenuBtn');
            const nav = document.getElementById('nvStaffNav');
            if (!sidebar || !burgerBtn || !nav) return;

            function setMenuOpen(isOpen) {
                sidebar.classList.toggle('is-menu-open', isOpen);
                burgerBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                burgerBtn.setAttribute('aria-label', isOpen ? 'Đóng menu chức năng' : 'Mở menu chức năng');
            }

            burgerBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                setMenuOpen(!sidebar.classList.contains('is-menu-open'));
            });

            nav.querySelectorAll('a').forEach((link) => {
                link.addEventListener('click', () => setMenuOpen(false));
            });

            document.addEventListener('click', (e) => {
                if (sidebar.classList.contains('is-menu-open') && !sidebar.contains(e.target)) {
                    setMenuOpen(false);
                }
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && sidebar.classList.contains('is-menu-open')) {
                    setMenuOpen(false);
                }
            });

            window.addEventListener('resize', () => {
                if (window.innerWidth > 991 && sidebar.classList.contains('is-menu-open')) {
                    setMenuOpen(false);
                }
            });
        })();
    </script>
</body>
</html>