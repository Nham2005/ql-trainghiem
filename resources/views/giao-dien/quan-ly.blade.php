{{--
    LAYOUT CHUNG CHO KHU QUẢN LÝ
    Trang con dùng:  @extends('giao-dien.quan-ly')
                     @section('title', '...')      tiêu đề tab trình duyệt
                     @section('content') ... @endsection
    Menu bên trái lấy từ config/menu_quanly.php (đủ 8 chức năng của Quản lý, chia 3 nhóm):
    mục nào đã có route thì thành link, chưa có thì hiện "Sắp có".
    Mục có menu con (Tổng quan & Báo cáo, Trải nghiệm, Tin tức) thì xổ xuống giống mockup B15.
    Form nào cần hỏi lại trước khi gửi (xóa, ngừng hoạt động...) thì thêm data-xac-nhan="Câu hỏi"
    (tùy chọn data-tieu-de, data-nut, data-kieu="do|xanh") để hiện hộp thoại xác nhận dùng chung.
--}}
@php
    $nhanVien = Auth::guard('staff')->user();
    $menu = \App\Support\MenuQuanLy::lay();
    $linkCaNhan = route('quanly.ca-nhan.index');
    // Ngày trên thanh trên cùng, viết hoa chữ cái đầu mỗi từ: "Thứ Năm, 10/12/2026"
    $homNay = mb_convert_case(now()->translatedFormat('l'), MB_CASE_TITLE, 'UTF-8') . ', ' . now()->format('d/m/Y');
@endphp
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#7f0e12">
    <title>@yield('title', 'Quản lý') | {{ config('app.name') }}</title>

    @include('thanh-phan-chung.font-chu')
    <link rel="stylesheet" href="{{ asset('css/quan-ly.css') }}">
    @stack('styles')
</head>
<body class="ql">
    @include('tai-khoan.thanh-phan.toast-thanh-cong', ['message' => session('auth_toast')])
    <aside class="ql-sidebar">
        <a class="ql-brand" href="{{ route('manager.dashboard') }}">
            <img class="ql-brand-logo" src="{{ asset('images/logo.png') }}" alt="Nét Việt">
            <span class="ql-brand-copy"><small>TRẢI NGHIỆM</small><small>VĂN HÓA</small></span>
        </a>
        <span class="ql-badge">KHU QUẢN TRỊ · QUẢN LÝ</span>

        <nav class="ql-nav" aria-label="Menu quản lý">
            @foreach ($menu as $nhom)
                <div class="ql-caption">{{ $nhom['tieu_de'] }}</div>
                @foreach ($nhom['muc'] as $muc)
                    @if ($muc['con'])
                        {{-- Mục có menu con: dùng thẻ <details> để xổ xuống, đang mở trang con nào thì tự mở sẵn --}}
                        <details class="ql-nav-nhom" @if ($muc['dang_mo']) open @endif>
                            <summary @class(['ql-nav-item', 'is-active' => $muc['dang_mo']])>
                                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => $muc['icon']])
                                <span>{{ $muc['nhan'] }}</span>
                                <span class="ql-nav-mui-ten">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'mui-ten'])</span>
                            </summary>
                            <div class="ql-nav-con">
                                @foreach ($muc['con'] as $con)
                                    @if ($con['link'])
                                        <a href="{{ $con['link'] }}" @class(['is-active' => $con['dang_mo']])>{{ $con['nhan'] }}</a>
                                    @else
                                        <span class="is-disabled" title="Chức năng đang được nhóm xây dựng">{{ $con['nhan'] }} <small>Sắp có</small></span>
                                    @endif
                                @endforeach
                            </div>
                        </details>
                    @elseif ($muc['link'])
                        <a href="{{ $muc['link'] }}" @class(['ql-nav-item', 'is-active' => $muc['dang_mo']])>
                            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => $muc['icon']])
                            <span>{{ $muc['nhan'] }}</span>
                        </a>
                    @else
                        <span class="ql-nav-item is-disabled" title="Chức năng đang được nhóm xây dựng">
                            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => $muc['icon']])
                            <span>{{ $muc['nhan'] }}</span>
                            <small>Sắp có</small>
                        </span>
                    @endif
                @endforeach
            @endforeach
        </nav>

        <a @class(['ql-ho-tro', 'is-active' => request()->routeIs('quanly.huong-dan')]) href="{{ route('quanly.huong-dan') }}">
            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'ho-tro'])
            <span><strong>Cần hỗ trợ?</strong><small>Tài liệu hướng dẫn quản trị</small></span>
        </a>
    </aside>

    <div class="ql-main">
        <header class="ql-topbar">
            <div class="ql-topbar-title">{{ $homNay }}</div>
            <div class="ql-user">
                {{-- Bấm vào tên để mở "Thông tin cá nhân" (khi chức năng đó đã có) --}}
                <a class="ql-user-link" @if ($linkCaNhan) href="{{ $linkCaNhan }}" title="Thông tin cá nhân" @endif>
                    <span class="ql-avatar-sm">{{ mb_strtoupper(mb_substr($nhanVien->HoTen, 0, 1)) }}</span>
                    <span>
                        <strong>{{ $nhanVien->HoTen }}</strong>
                        <span class="vai-tro">{{ $nhanVien->vaiTro?->TenVT ?? 'Quản lý' }}</span>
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
            @php
                $laTrangLich = request()->routeIs('quanly.lich-to-chuc.*');
                $laTrangDiaDiem = request()->routeIs('quanly.dia-diem.*');
                $thongBaoLich = session('toast_loi') ?? session('error') ?? session('loi')
                    ?? session('toast_ok') ?? session('status');
                $thongBaoDiaDiem = session('loi') ?? session('error') ?? session('status');
                $thongBao = $laTrangLich ? $thongBaoLich : ($laTrangDiaDiem ? $thongBaoDiaDiem : null);
                $thongBaoLichLoi = session()->has('toast_loi') || session()->has('error') || session()->has('loi');
            @endphp

            @if (($laTrangLich || $laTrangDiaDiem) && $thongBao)
                <div id="toast-thongbao" class="toast-thongbao {{ $thongBaoLichLoi ? 'toast-loi' : 'toast-ok' }}"
                     role="{{ $thongBaoLichLoi ? 'alert' : 'status' }}">
                    @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => $thongBaoLichLoi ? 'canh-bao' : 'ok'])
                    <span>{{ $thongBao }}</span>
                    <button type="button" class="toast-dong" aria-label="Đóng thông báo"
                            onclick="this.parentElement.remove()">×</button>
                </div>
            @elseif (! $laTrangLich && ! $laTrangDiaDiem)
                @if (session('status'))
                    <div class="alert success flash" role="status">
                        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'ok'])
                        <p>{{ session('status') }}</p>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert error flash" role="alert">
                        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'canh-bao'])
                        <p>{{ session('error') }}</p>
                    </div>
                @endif
            @endif

            @yield('content')
        </main>

        <footer class="ql-footer">© {{ now()->year }} Nét Việt · Khu quản trị dành cho Quản lý</footer>
    </div>

    {{-- Hộp thoại xác nhận dùng chung (thay cho confirm() mặc định của trình duyệt) --}}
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
        // Form có data-xac-nhan: chặn gửi, hiện hộp thoại, bấm "Đồng ý" mới gửi thật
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

            const toast = document.getElementById('toast-thongbao');
            if (toast) {
                window.setTimeout(() => {
                    toast.style.transition = 'opacity .2s, transform .2s';
                    toast.style.opacity = '0';
                    toast.style.transform = 'translateX(20px)';
                    window.setTimeout(() => toast.remove(), 200);
                }, 2800);
            }
        })();
    </script>

    @stack('scripts')
</body>
</html>
