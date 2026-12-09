@extends('layouts.portal')

@section('title', 'Tổng quan nhân viên')

@php
    $menuItems = [
        ['label' => 'Check-in khách hàng', 'icon' => '⌖'],
        ['label' => 'Đánh giá khách hàng', 'icon' => '☆'],
        ['label' => 'Hỗ trợ khách hàng', 'icon' => '✉'],
        ['label' => 'Đối soát hoàn tiền', 'icon' => '↺'],
    ];
@endphp

@section('content')
    <div class="welcome-row">
        <div>
            <span class="eyebrow">BÀN LÀM VIỆC NHÂN VIÊN</span>
            <h1>Xin chào, {{ $name }}</h1>
            <p>Các mục cần chú ý trong công việc hỗ trợ khách hàng hôm nay.</p>
        </div>
        <div class="date-chip">{{ now()->translatedFormat('l, d/m/Y') }}</div>
    </div>

    <section class="stats-grid stats-grid--three" aria-label="Công việc cần xử lý">
        @foreach ($stats as $index => $stat)
            <article class="stat-card">
                <div class="stat-top"><span class="stat-icon stat-icon--{{ $index }}">{{ ['⌖', '☆', '↺'][$index] }}</span><span class="stat-kicker">CẦN XỬ LÝ</span></div>
                <div class="stat-label">{{ $stat['label'] }}</div>
                <div class="stat-value">{{ $stat['value'] }}</div>
                <div class="stat-note">{{ $stat['note'] }}</div>
            </article>
        @endforeach
    </section>

    <section class="panel-card">
        <div class="panel-heading"><div><h2>Đánh giá gần đây</h2><p>Ưu tiên các đánh giá đang chờ duyệt</p></div><span class="soft-tag">{{ $reviews->count() }} đánh giá</span></div>
        <div class="review-list">
            @forelse ($reviews as $review)
                <article class="review-row">
                    <div class="review-avatar">{{ mb_substr($review->khachHang?->HoTen ?? 'K', 0, 1) }}</div>
                    <div class="review-main"><div class="review-title"><strong>{{ $review->khachHang?->HoTen ?? 'Khách hàng' }}</strong><span class="stars">{{ str_repeat('★', (int) $review->SoSao) }}<span>{{ str_repeat('★', 5 - (int) $review->SoSao) }}</span></span></div><p>{{ $review->NoiDung ?: 'Khách hàng chưa ghi nội dung.' }}</p><small>{{ $review->hoatDong?->TenTN ?? 'Trải nghiệm' }} · {{ $review->TGDanhGia?->format('d/m/Y') }}</small></div>
                    <span class="status-pill {{ $review->TrangThai === 'Chờ duyệt' ? 'status-pill--wait' : 'status-pill--good' }}">{{ $review->TrangThai }}</span>
                </article>
            @empty
                <div class="empty-state">Chưa có đánh giá trong cơ sở dữ liệu.</div>
            @endforelse
        </div>
    </section>
@endsection
