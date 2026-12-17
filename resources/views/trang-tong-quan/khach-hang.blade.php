@extends('giao-dien.cong-thong-tin')

@section('title', 'Trang chủ khách hàng')

@php
    $menuItems = [
        ['label' => 'Khám phá trải nghiệm', 'icon' => '✦'],
        ['label' => 'Đơn đặt lịch của tôi', 'icon' => '▦'],
        ['label' => 'Đánh giá của tôi', 'icon' => '☆'],
        ['label' => 'Tin nhắn hỗ trợ', 'icon' => '✉'],
    ];
@endphp

@section('content')
    <section class="customer-hero">
        <div class="hero-copy"><span class="eyebrow">TRẢI NGHIỆM VĂN HÓA</span><h1>Chào {{ $name }}!</h1><p>Khám phá những câu chuyện làng nghề và lưu lại trải nghiệm đáng nhớ cùng Nét Việt.</p></div>
        <img class="hero-medallion" src="{{ asset('images/logo.png') }}" alt="Nét Việt">
    </section>

    <section class="stats-grid stats-grid--three customer-stats" aria-label="Tài khoản khách hàng">
        @foreach ($stats as $index => $stat)
            <article class="stat-card">
                <div class="stat-top"><span class="stat-icon stat-icon--{{ $index }}">{{ ['▦', '☆', '✦'][$index] }}</span><span class="stat-kicker">TÀI KHOẢN CỦA BẠN</span></div>
                <div class="stat-label">{{ $stat['label'] }}</div>
                <div class="stat-value">{{ $stat['value'] }}</div>
                <div class="stat-note">{{ $stat['note'] }}</div>
            </article>
        @endforeach
    </section>

    <section class="panel-card">
        <div class="panel-heading"><div><h2>Đơn đặt lịch gần đây</h2><p>Thông tin đặt chỗ trong tài khoản của bạn</p></div><span class="soft-tag">{{ $bookings->count() }} đơn mới nhất</span></div>
        <div class="table-scroll"><table class="portal-table">
            <thead><tr><th>Mã vé</th><th>Trải nghiệm</th><th>Ngày diễn ra</th><th>Trạng thái</th></tr></thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr><td><strong>{{ $booking->MaVe }}</strong></td><td>{{ $booking->lich?->hoatDong?->TenTN ?? 'Trải nghiệm' }}</td><td>{{ $booking->lich?->NgayDienRa?->format('d/m/Y') ?? 'Chưa xác định' }}</td><td><span class="status-pill {{ $booking->TrangThai === 'Đã thanh toán' ? 'status-pill--good' : 'status-pill--muted' }}">{{ $booking->TrangThai }}</span></td></tr>
                @empty
                    <tr><td colspan="4" class="empty-state">Bạn chưa có đơn đặt lịch nào. Hãy xem thử các trải nghiệm bên dưới.</td></tr>
                @endforelse
            </tbody>
        </table></div>
    </section>

    <section class="experience-section">
        <div class="panel-heading"><div><h2>Gợi ý trải nghiệm</h2><p>Một vài hoạt động đang mở đăng ký</p></div></div>
        <div class="experience-grid">
            @forelse ($experiences as $experience)
                <article class="experience-card"><span class="experience-mark">✦</span><div class="experience-location">{{ $experience->diaDiem?->TenDD ?? 'Nét Việt' }}</div><h3>{{ $experience->TenTN }}</h3><p>{{ \Illuminate\Support\Str::limit($experience->MoTa, 105) }}</p><div class="experience-price">{{ number_format((float) $experience->GiaNguoiLon, 0, ',', '.') }} đ <small>/ người lớn</small></div></article>
            @empty
                <div class="empty-state">Chưa có hoạt động đang mở để giới thiệu.</div>
            @endforelse
        </div>
    </section>
@endsection
