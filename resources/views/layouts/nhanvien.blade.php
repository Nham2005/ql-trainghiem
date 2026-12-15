@php
    $nhanVien = Auth::guard('staff')->user();
    $homNay = mb_convert_case(now()->translatedFormat('l'), MB_CASE_TITLE, 'UTF-8') . ', ' . now()->format('d/m/Y');

    // Menu bám sát 4 chức năng của Nhân viên; tự gỡ nhãn "Sắp có" ngay khi cậu thêm route tương ứng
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
                    'nhan' => 'Đối soát hoàn tiền',
                    'route' => 'nhanvien.hoan-tien.index',
                    'active' => 'nhanvien.hoan-tien.*',
                    'svg' => '<path d="M3 12a9 9 0 1 0 3-6.7L3 8m0-5v5h5m4-1v10m-2.5-7.5c0-1.1 1.1-2 2.5-2s2.5.9 2.5 2-1.1 2-2.5 2-2.5.9-2.5 2 1.1 2 2.5 2 2.5-.9 2.5-2"/>',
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

    @include('partials.font-chu')
    <link rel="stylesheet" href="{{ asset('css/quan-ly.css') }}">
    @stack('styles')
</head>
<body class="ql">
    <aside class="ql-sidebar">
        <a class="ql-brand" href="{{ route('employee.dashboard') }}">
            <span class="ql-brand-seal">✦</span>
            <span><strong>Nét Việt</strong><small>TRẢI NGHIỆM LÀNG NGHỀ</small></span>
        </a>
        <span class="ql-badge">KHU VẬN HÀNH · NHÂN VIÊN</span>

        <nav class="ql-nav" aria-label="Menu nhân viên">
            @foreach ($menuNhanVien as $nhom)
                <div class="ql-caption">{{ $nhom['tieu_de'] }}</div>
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

        <a class="ql-ho-tro" href="{{ route('home') }}" target="_blank">
            @include('quanly.partials.icon', ['ten' => 'ho-tro'])
            <span><strong>Trang chủ Nét Việt</strong><small>Mở giao diện khách hàng</small></span>
        </a>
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
                        @include('quanly.partials.icon', ['ten' => 'dang-xuat'])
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
                        @include('quanly.partials.icon', ['ten' => $laLoi ? 'canh-bao' : 'ok'])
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
                <span class="hop-thoai-icon">@include('quanly.partials.icon', ['ten' => 'canh-bao'])</span>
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
</body>
</html>