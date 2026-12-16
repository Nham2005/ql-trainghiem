@extends('giao-dien.nhan-vien')

@section('title', 'Tổng quan nhân viên')

@php
    $statIcons = [
        ['mau' => 'do',   'svg' => '<path d="M3 7V5a2 2 0 0 1 2-2h2m10 0h2a2 2 0 0 1 2 2v2m0 10v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2M7 12h10"/>'],
        ['mau' => 'vang', 'svg' => '<path d="M12 3l2.8 5.7 6.2.9-4.5 4.4 1.1 6.2L12 17.3l-5.6 2.9 1.1-6.2L3 9.6l6.2-.9L12 3z"/>'],
        ['mau' => 'xanh', 'svg' => '<path d="M3 12a9 9 0 1 0 3-6.7L3 8m0-5v5h5"/>'],
    ];
    $linkDanhGia = Route::has('nhanvien.danhgia.index') ? route('nhanvien.danhgia.index') : null;
@endphp

@section('content')
    <div class="page-head">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('employee.dashboard') }}">Nhân viên</a><span>›</span><span class="hien-tai">Tổng quan</span>
            </div>
            <h1>Xin chào, {{ $name }}</h1>
            <p>Các mục cần chú ý trong công việc hỗ trợ khách hàng hôm nay.</p>
        </div>
    </div>

    {{-- 3 thẻ thống kê công việc cần xử lý --}}
    <div class="stats">
        @foreach ($stats as $index => $stat)
            @php $ic = $statIcons[$index % count($statIcons)]; @endphp
            <div class="stat">
                <div>
                    <div class="stat-label">{{ $stat['label'] }}</div>
                    <div class="stat-value">{{ $stat['value'] }}</div>
                    <div class="xu-huong">{{ $stat['note'] }}</div>
                </div>
                <span class="stat-icon {{ $ic['mau'] }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $ic['svg'] !!}</svg>
                </span>
            </div>
        @endforeach
    </div>

    {{-- Bảng đánh giá gần đây --}}
    <section class="card">
        <div class="the-dau" style="padding-bottom: 14px;">
            <div>
                <h2>Đánh giá gần đây</h2>
                <p>Ưu tiên các đánh giá đang chờ duyệt</p>
            </div>
            @if ($linkDanhGia)
                <a class="btn btn-primary" href="{{ $linkDanhGia }}">Quản lý tất cả ({{ $reviews->count() }})</a>
            @else
                <span class="pill vang">{{ $reviews->count() }} đánh giá</span>
            @endif
        </div>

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
                    @forelse ($reviews as $review)
                        <tr>
                            <td>
                                <div class="nguoi">
                                    <span class="ql-avatar-sm" style="width: 32px; height: 32px; font-size: 13px;">
                                        {{ mb_strtoupper(mb_substr($review->khachHang?->HoTen ?? 'K', 0, 1)) }}
                                    </span>
                                    <strong>{{ $review->khachHang?->HoTen ?? 'Khách hàng' }}</strong>
                                </div>
                            </td>
                            <td>{{ $review->hoatDong?->TenTN ?? 'Trải nghiệm' }}</td>
                            <td class="so" style="color: #d4a017; white-space: nowrap;">
                                {{ str_repeat('★', (int) $review->SoSao) }}{{ str_repeat('☆', 5 - (int) $review->SoSao) }}
                            </td>
                            <td>{{ $review->NoiDung ?: 'Khách hàng chưa ghi nội dung.' }}</td>
                            <td class="so">{{ $review->TGDanhGia?->format('d/m/Y') }}</td>
                            <td>
                                <span @class([
                                    'pill',
                                    'vang' => $review->TrangThai === 'Chờ duyệt',
                                    'xanh' => $review->TrangThai === 'Hiển thị',
                                    'xam'  => !in_array($review->TrangThai, ['Chờ duyệt', 'Hiển thị']),
                                ])>
                                    {{ $review->TrangThai }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">Chưa có đánh giá trong cơ sở dữ liệu.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection