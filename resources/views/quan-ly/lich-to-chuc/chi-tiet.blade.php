@extends('giao-dien.quan-ly')
@section('title', 'Chi tiết lịch #' . $lich->MaLich)

@section('content')

@php
    $conCho = $lich->SoChoToiDa - $daDat;
    $pill   = match ($lich->TrangThai) {
        'Còn chỗ' => 'xanh',
        'Hết chỗ' => 'vang',
        default   => 'xam',
    };
    $donDatHopLe = $lich->donDatLichs->whereIn('TrangThai', ['Đã thanh toán','Chờ thanh toán']);
@endphp

{{-- Tiêu đề --}}
<div class="page-head">
    <div style="display:flex;align-items:center;gap:14px;">
        <span class="ct-icon-tieu-de">
            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'lich'])
        </span>
        <div>
            <div class="breadcrumb">
                <a href="{{ route('manager.dashboard') }}">Quản lý</a><span>›</span>
                <a href="{{ route('quanly.lich-to-chuc.index') }}">Lịch tổ chức</a><span>›</span>
                <span class="hien-tai">Lịch #{{ $lich->MaLich }}</span>
            </div>
            <h1>Chi tiết lịch tổ chức</h1>
        </div>
    </div>
    <a class="btn btn-light" href="{{ route('quanly.lich-to-chuc.index') }}">
        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'quay-lai'])
        Danh sách
    </a>
</div>

{{-- Layout 2 cột --}}
<div class="chia-cot">

    {{-- Cột trái: thông tin ca --}}
    <section class="card ct-card-info">
        {{-- Nền trang trí --}}
        <div class="ct-bg-deco" aria-hidden="true">
            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'lich'])
        </div>

        <div class="card-body" style="position:relative;z-index:1;">
            <div class="ct-info-grid">

                <div class="ct-info-item">
                    <span class="ct-info-icon">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'danh-muc'])</span>
                    <div>
                        <div class="ct-info-label">Mã lịch</div>
                        <div class="ct-info-value"><strong>#{{ $lich->MaLich }}</strong></div>
                    </div>
                </div>

                <div class="ct-info-item">
                    <span class="ct-info-icon">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'hoat-dong'])</span>
                    <div>
                        <div class="ct-info-label">Hoạt động trải nghiệm</div>
                        <div class="ct-info-value">{{ $lich->hoatDong?->TenTN ?? '—' }}</div>
                    </div>
                </div>

                <div class="ct-info-item">
                    <span class="ct-info-icon">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'dia-diem'])</span>
                    <div>
                        <div class="ct-info-label">Địa điểm</div>
                        <div class="ct-info-value">{{ $lich->hoatDong?->diaDiem?->TenDD ?? '—' }}</div>
                    </div>
                </div>

                <div class="ct-info-item">
                    <span class="ct-info-icon">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'lich'])</span>
                    <div>
                        <div class="ct-info-label">Ngày diễn ra</div>
                        <div class="ct-info-value">{{ $lich->NgayDienRa?->format('d/m/Y') }}</div>
                    </div>
                </div>

                <div class="ct-info-item">
                    <span class="ct-info-icon">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'dong-ho'])</span>
                    <div>
                        <div class="ct-info-label">Giờ bắt đầu</div>
                        <div class="ct-info-value">{{ substr((string) $lich->GioBD, 0, 5) }}</div>
                    </div>
                </div>

                <div class="ct-info-item">
                    <span class="ct-info-icon">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'hdv'])</span>
                    <div>
                        <div class="ct-info-label">Hướng dẫn viên</div>
                        <div class="ct-info-value">{{ $lich->huongDanVien?->TenHDV ?? '—' }}</div>
                    </div>
                </div>

                <div class="ct-info-item">
                    <span class="ct-info-icon">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'nhan-vien'])</span>
                    <div>
                        <div class="ct-info-label">Nhân viên phụ trách</div>
                        <div class="ct-info-value">{{ $lich->nhanVien?->HoTen ?? '—' }}</div>
                    </div>
                </div>

                <div class="ct-info-item">
                    <span class="ct-info-icon">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'khach'])</span>
                    <div>
                        <div class="ct-info-label">Số chỗ tối đa</div>
                        <div class="ct-info-value">{{ $lich->SoChoToiDa }} chỗ</div>
                    </div>
                </div>

                <div class="ct-info-item">
                    <span class="ct-info-icon">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'don'])</span>
                    <div>
                        <div class="ct-info-label">Dự kiến / Còn lại</div>
                        <div class="ct-info-value" style="display:flex;align-items:center;gap:8px;">
                            {{ $daDat }} đợt –
                            <span class="pill {{ $conCho > 0 ? 'vang' : 'do' }}">
                                {{ $conCho > 0 ? 'Còn ' . $conCho : 'Hết chỗ' }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="ct-info-item">
                    <span class="ct-info-icon">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'ok'])</span>
                    <div>
                        <div class="ct-info-label">Trạng thái</div>
                        <div class="ct-info-value">
                            <span class="pill {{ $pill }}">{{ $lich->TrangThai }}</span>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Nút thao tác --}}
            <div class="ct-actions">
                <form method="POST" action="{{ route('quanly.lich-to-chuc.gui-email-hdv', $lich) }}">
                    @csrf
                    <button class="btn btn-light" type="submit">Gửi lại email cho HDV</button>
                </form>
                <a class="btn btn-light" href="{{ route('quanly.lich-to-chuc.edit', $lich) }}">
                    @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'sua'])
                    Sửa lịch
                </a>
                @if (!in_array($lich->TrangThai, ['Đã hủy', 'Đã dời']))
                    <a class="btn btn-outline" href="{{ route('quanly.lich-to-chuc.doi-lich', $lich) }}"
                       style="border-color:var(--vang);color:#8a6400;">
                        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'chuyen'])
                        Dời lịch
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- Cột phải: danh sách đơn --}}
    <section class="card">
        <div class="ct-don-header">
            <div style="display:flex;align-items:center;gap:8px;">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'don'])
                <strong>Danh sách trong ca này</strong>
            </div>
            <span class="pill do">{{ $donDatHopLe->count() }} đơn</span>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Mã vé</th>
                        <th>Khách hàng</th>
                        <th>Người lớn</th>
                        <th>Trẻ em</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($donDatHopLe as $don)
                        <tr>
                            <td><strong>{{ $don->MaVe }}</strong></td>
                            <td>{{ $don->khachHang?->HoTen ?? '—' }}</td>
                            <td class="so">{{ $don->SLNguoiLon }}</td>
                            <td class="so">{{ $don->SLTreEm }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty">Ca này chưa có đơn nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lich-to-chuc.css') }}">
@endpush
