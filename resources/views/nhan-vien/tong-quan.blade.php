@extends('giao-dien.nhan-vien')

@section('title', 'Trang chủ nhân viên')

@push('styles')
<style>
    /* 4 thẻ chỉ số bấm được để mở nhanh chức năng */
    .db-stat-link {
        text-decoration: none;
        color: inherit;
        transition: transform .15s, box-shadow .15s, border-color .15s;
    }
    .db-stat-link:hover {
        transform: translateY(-2px);
        border-color: #cbb5a4;
        box-shadow: 0 8px 20px rgba(45, 34, 30, .06);
    }

    /* Hàng 2: Điều phối công việc trong ngày (2 cột) */
    .db-ops-grid {
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        gap: 20px;
        margin-top: 20px;
        align-items: stretch;
    }
    @media (max-width: 980px) {
        .db-ops-grid { grid-template-columns: 1fr; }
    }

    .db-panel {
        padding: 0;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }
    .db-panel-head {
        padding: 16px 20px;
        border-bottom: 1px solid #f0e6de;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }
    .db-panel-head h2 {
        margin: 0;
        font-size: 16px;
        color: #2d221e;
    }
    .db-panel-head p {
        margin: 2px 0 0;
        font-size: 12.5px;
        color: #7a6a64;
    }
    .db-link-all {
        font-size: 13px;
        font-weight: 600;
        color: #7f0e12;
        text-decoration: none;
        white-space: nowrap;
    }
    .db-link-all:hover {
        text-decoration: underline;
    }

    /* Danh sách tin nhắn chờ trả lời */
    .db-chat-list {
        display: grid;
    }
    .db-chat-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 13px 20px;
        border-bottom: 1px solid #f2e8e0;
    }
    .db-chat-item:last-child {
        border-bottom: none;
    }
    .db-chat-left {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
        flex: 1;
    }
    .db-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #9a6700;
        color: #fff;
        font-weight: 700;
        font-size: 13.5px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .db-chat-info {
        min-width: 0;
        flex: 1;
    }
    .db-chat-top {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 2px;
    }
    .db-chat-name {
        font-weight: 700;
        font-size: 13.5px;
        color: #2d221e;
    }
    .db-chat-time {
        font-size: 11.5px;
        color: #8c7a72;
    }
    .db-chat-msg {
        font-size: 13px;
        color: #5c4b45;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .db-btn-sm {
        height: 30px;
        padding: 0 12px;
        font-size: 12.5px;
        font-weight: 600;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        white-space: nowrap;
        text-decoration: none;
        color: #fff !important;
    }

    /* Hàng 3: Tiêu đề + nút tách rời bên ngoài khung bảng đánh giá */
    .db-section-bar {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin: 26px 0 12px;
    }
    .db-section-bar h2 {
        margin: 0;
        font-size: 18px;
        color: #2d221e;
    }
    .db-section-bar p {
        margin: 3px 0 0;
        font-size: 13px;
        color: #7a6a64;
    }
    .db-btn-manage {
        height: 38px;
        padding: 0 16px;
        border-radius: 9px;
        font-size: 13.5px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        background: #7f0e12;
        color: #ffffff !important;
        border: 1px solid #7f0e12;
        transition: .15s;
    }
    .db-btn-manage:hover {
        background: #991318;
        color: #ffffff !important;
    }

    .db-table-card {
        padding: 0;
        overflow: hidden;
    }
    .db-table-card .table th:first-child,
    .db-table-card .table td:first-child { padding-left: 20px; }
    .db-table-card .table th:last-child,
    .db-table-card .table td:last-child { padding-right: 20px; }

    .db-stars {
        color: #d9820b;
        letter-spacing: 1px;
        font-size: 13.5px;
        white-space: nowrap;
    }
</style>
@endpush

@section('content')
    @php
        $nvHienTai = auth('staff')->user() ?? auth('nhanvien')->user() ?? auth()->user();
        $tenNhanVien = $nvHienTai && isset($nvHienTai->HoTen) ? $nvHienTai->HoTen : 'Nhân viên';
    @endphp

    <div class="page-head">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('employee.dashboard') }}">Nhân viên</a><span>›</span><span class="hien-tai">Tổng quan</span>
            </div>
            <h1>Xin chào, {{ $tenNhanVien }}</h1>
        </div>
    </div>

    {{-- HÀNG 1: 4 thẻ chỉ số cần xử lý ngay --}}
    <div class="stats bon">
        <a href="{{ route('nhanvien.checkin.index', ['trang_thai' => 'hom-nay']) }}" class="stat db-stat-link">
            <div>
                <div class="stat-label">Chờ check-in hôm nay</div>
                <div class="stat-value">{{ $dem['cho_checkin_hom_nay'] }}</div>
                <div class="xu-huong">Tổng {{ $dem['tong_cho_checkin'] }} đơn chờ check-in</div>
            </div>
            <span class="stat-icon do">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'ok'])</span>
        </a>

        <a href="{{ route('nhanvien.ho-tro.index', ['loc' => 'cho-phan-hoi']) }}" class="stat db-stat-link">
            <div>
                <div class="stat-label">Tin nhắn chờ phản hồi</div>
                <div class="stat-value">{{ $dem['tin_cho_phan_hoi'] }}</div>
                <div class="xu-huong">Hội thoại khách chưa trả lời</div>
            </div>
            <span class="stat-icon vang">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'canh-bao'])</span>
        </a>

        <a href="{{ route('nhanvien.hoan-tien.index') }}" class="stat db-stat-link">
            <div>
                <div class="stat-label">Yêu cầu chờ hoàn tiền</div>
                <div class="stat-value">{{ $dem['cho_hoan_tien'] }}</div>
                <div class="xu-huong">Tổng {{ number_format($dem['tong_tien_cho_hoan'], 0, ',', '.') }} đ</div>
            </div>
            <span class="stat-icon xanh">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'don'])</span>
        </a>

        @php
            $urlDanhGia = '#';
            foreach (['nhanvien.danh-gia.index', 'nhanvien.danhgia.index', 'nhanvien.reviews.index', 'employee.danh-gia.index'] as $tenRoute) {
                if (Route::has($tenRoute)) {
                    $urlDanhGia = route($tenRoute);
                    break;
                }
            }
        @endphp

        <a href="{{ $urlDanhGia }}" class="stat db-stat-link">
            <div>
                <div class="stat-label">Đánh giá chờ duyệt</div>
                <div class="stat-value">{{ $dem['danh_gia_cho_duyet'] }}</div>
                <div class="xu-huong">Cần kiểm duyệt hiển thị</div>
            </div>
            <span class="stat-icon vang">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'khach'])</span>
        </a>
    </div>

    {{-- HÀNG 2: Bảng điều phối công việc trong ngày --}}
    <div class="db-ops-grid">
        {{-- Cột trái: Lịch ca trải nghiệm hôm nay --}}
        <section class="card db-panel">
            <div class="db-panel-head">
                <div>
                    <h2>Lịch trải nghiệm hôm nay - {{ today()->format('d/m/Y') }}</h2>
                </div>
                <a href="{{ route('nhanvien.checkin.index', ['trang_thai' => 'hom-nay']) }}" class="db-link-all">Vào Check-in ›</a>
            </div>

            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Thời gian</th>
                            <th>Hoạt động trải nghiệm</th>
                            <th>Đã check-in</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($lichHomNay as $ca)
                            @php
                                $l = $ca['lich'];
                                $gioBD = $l->GioBD ? substr((string) $l->GioBD, 0, 5) : '—';
                                $duKhach = $ca['tong_khach'] > 0 and $ca['da_checkin'] >= $ca['tong_khach'];
                            @endphp
                            <tr>
                                <td class="so" style="white-space: nowrap;"><strong>{{ $gioBD }}</strong></td>
                                <td>{{ $l->hoatDong ? $l->hoatDong->TenTN : '—' }}</td>
                                <td class="so" style="white-space: nowrap;">
                                    <strong>{{ $ca['da_checkin'] }} / {{ $ca['tong_khach'] }}</strong> khách
                                    <span class="nho">{{ $ca['da_checkin_don'] }}/{{ $ca['tong_don'] }} đơn</span>
                                </td>
                                <td>
                                    @if ($ca['tong_khach'] === 0)
                                        <span class="pill vang">Chưa có khách</span>
                                    @elseif ($duKhach)
                                        <span class="pill xanh">Đủ khách</span>
                                    @else
                                        <span class="pill vang">Đang đón khách</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty">Hôm nay không có ca trải nghiệm nào được tổ chức.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Cột phải: Hộp thư khách hàng chờ trả lời --}}
        <section class="card db-panel">
            <div class="db-panel-head">
                <div>
                    <h2>Hộp thư khách hàng chờ trả lời</h2>
                </div>
                <a href="{{ route('nhanvien.ho-tro.index') }}" class="db-link-all">Tất cả ({{ $dem['tin_cho_phan_hoi'] }}) ›</a>
            </div>

            <div class="db-chat-list">
                @forelse ($tinChoTraLoi as $item)
                    @php
                        $kh = $item['khach_hang'];
                        $tin = $item['tin_cuoi'];
                        $chuCai = mb_strtoupper(mb_substr(trim((string) ($kh->HoTen ?? 'K')), 0, 1));
                    @endphp
                    <div class="db-chat-item">
                        <div class="db-chat-left">
                            <span class="db-avatar">{{ $chuCai }}</span>
                            <div class="db-chat-info">
                                <div class="db-chat-top">
                                    <span class="db-chat-name">{{ $kh->HoTen ?? 'Khách hàng #' . $kh->MaKH }}</span>
                                    <span class="db-chat-time">{{ $tin->ThoiGian ? $tin->ThoiGian->format('H:i d/m') : '' }}</span>
                                </div>
                                <div class="db-chat-msg" title="{{ $tin->NoiDung }}">{{ $tin->NoiDung }}</div>
                            </div>
                        </div>
                        <a href="{{ route('nhanvien.ho-tro.show', $kh->MaKH) }}" class="btn btn-primary db-btn-sm">Trả lời</a>
                    </div>
                @empty
                    <div class="empty" style="padding: 36px 20px;">
                        Tất cả tin nhắn của khách hàng đều đã được phản hồi.
                    </div>
                @endforelse
            </div>
        </section>
    </div>

    {{-- HÀNG 3: Tiêu đề + nút tách rời khỏi bảng Đánh giá gần đây --}}
    <div class="db-section-bar">
        <div>
            <h2>Đánh giá gần đây</h2>
        </div>
        @if (Route::has('nhanvien.danh-gia.index'))
            <a href="{{ route('nhanvien.danh-gia.index') }}" class="db-btn-manage">
                Quản lý tất cả ({{ $dem['tong_danh_gia'] }})
            </a>
        @endif
    </div>

    <section class="card db-table-card">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Khách hàng</th>
                        <th>Trải nghiệm</th>
                        <th>Số sao</th>
                        <th>Nội dung đánh giá</th>
                        <th>Ngày gửi</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($danhGiaGanDay as $dg)
                        @php
                            $chuCaiDG = mb_strtoupper(mb_substr(trim($dg['khach_hang']), 0, 1));
                            $choDuyet = $dg['trang_thai'] === 'Chờ duyệt';
                        @endphp
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <span class="db-avatar" style="width: 32px; height: 32px; font-size: 12.5px;">{{ $chuCaiDG }}</span>
                                    <strong>{{ $dg['khach_hang'] }}</strong>
                                </div>
                            </td>
                            <td>{{ $dg['trai_nghiem'] }}</td>
                            <td>
                                <span class="db-stars">{{ str_repeat('★', $dg['so_sao']) }}{{ str_repeat('☆', 5 - $dg['so_sao']) }}</span>
                            </td>
                            <td style="max-width: 340px;">{{ $dg['noi_dung'] }}</td>
                            <td class="so" style="white-space: nowrap;">{{ $dg['ngay_gui'] }}</td>
                            <td>
                                @if ($choDuyet)
                                    <span class="pill vang">Chờ duyệt</span>
                                @else
                                    <span class="pill xanh">{{ $dg['trang_thai'] }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">Chưa có đánh giá nào từ khách hàng.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection