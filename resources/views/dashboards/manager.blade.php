@extends('layouts.portal')

@section('title', 'Tổng quan quản lý')

@php
    $menuItems = [
        ['label' => 'Danh mục trải nghiệm', 'icon' => '▧', 'route' => 'quanly.danh-muc-trai-nghiem.index'],
        ['label' => 'Hoạt động trải nghiệm', 'icon' => '✦'],
        ['label' => 'Lịch tổ chức', 'icon' => '▦'],
        ['label' => 'Hướng dẫn viên', 'icon' => '♧', 'route' => 'quanly.huong-dan-vien.index'],
        ['label' => 'Khuyến mãi', 'icon' => '%', 'route' => 'quanly.khuyen-mai.index'],
        ['label' => 'Danh mục tin tức', 'icon' => '▤', 'route' => 'quanly.danh-muc-tin-tuc.index'],
        ['label' => 'Tin tức', 'icon' => '✎'],
        ['label' => 'Báo cáo kinh doanh', 'icon' => '↗'],
    ];
@endphp

@section('content')
    <div class="welcome-row">
        <div>
            <span class="eyebrow">KHÔNG GIAN QUẢN LÝ</span>
            <h1>Chào {{ $name }}</h1>
            <p>Tổng quan hoạt động trải nghiệm và lịch tổ chức sắp tới.</p>
        </div>
        <div class="date-chip">{{ now()->translatedFormat('l, d/m/Y') }}</div>
    </div>

    <section class="stats-grid stats-grid--four" aria-label="Chỉ số vận hành">
        @foreach ($stats as $index => $stat)
            <article class="stat-card">
                <div class="stat-top"><span class="stat-icon stat-icon--{{ $index }}">{{ ['✦', '▦', '▤', '₫'][$index] }}</span><span class="stat-kicker">VẬN HÀNH</span></div>
                <div class="stat-label">{{ $stat['label'] }}</div>
                <div class="stat-value">{{ $stat['value'] }}</div>
                <div class="stat-note">{{ $stat['note'] }}</div>
            </article>
        @endforeach
    </section>

    <section class="panel-card">
        <div class="panel-heading"><div><h2>Lịch trải nghiệm sắp tới</h2><p>Các ca tổ chức từ hôm nay trở đi</p></div><span class="soft-tag">{{ $schedules->count() }} ca gần nhất</span></div>
        <div class="table-scroll"><table class="portal-table">
            <thead><tr><th>Ngày & giờ</th><th>Hoạt động</th><th>Hướng dẫn viên</th><th>Trạng thái</th></tr></thead>
            <tbody>
                @forelse ($schedules as $schedule)
                    <tr><td><strong>{{ $schedule->NgayDienRa?->format('d/m/Y') }}</strong><small class="cell-sub">{{ substr((string) $schedule->GioBD, 0, 5) }}</small></td><td>{{ $schedule->hoatDong?->TenTN ?? 'Hoạt động đã xóa' }}</td><td>{{ $schedule->huongDanVien?->TenHDV ?? 'Chưa phân công' }}</td><td><span class="status-pill {{ $schedule->TrangThai === 'Còn chỗ' ? 'status-pill--good' : 'status-pill--muted' }}">{{ $schedule->TrangThai }}</span></td></tr>
                @empty
                    <tr><td colspan="4" class="empty-state">Chưa có lịch sắp tới trong cơ sở dữ liệu.</td></tr>
                @endforelse
            </tbody>
        </table></div>
    </section>
@endsection
