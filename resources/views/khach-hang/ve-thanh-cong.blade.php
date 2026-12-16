@extends('giao-dien.khach-hang')

@section('title', 'Đặt lịch thành công - Nét Việt')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/ve-dien-tu.css') }}">
@endpush

@section('content')
@php
    $hoatDong = $don->lich?->hoatDong;
    $ngayDienRa = $don->lich?->NgayDienRa;
    $thuMap = ['CN', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7'];
    $ngayHienThi = $ngayDienRa
        ? ($thuMap[$ngayDienRa->dayOfWeek] ?? '') . ', ' . $ngayDienRa->format('d/m/Y')
        : 'Chưa cập nhật';

    $gioHienThi = (!empty($don->lich?->GioBD) && !empty($don->lich?->GioKT))
        ? substr($don->lich->GioBD, 0, 5) . ' – ' . substr($don->lich->GioKT, 0, 5)
        : ($don->lich?->GioBD ?? 'Chưa cập nhật');

    $tenHDV = $don->lich?->huongDanVien?->TenHDV ?? 'Đang phân công';
    $diaDiemText = collect([
        $hoatDong?->diaDiem?->TenDD,
        $hoatDong?->diaDiem?->TenTinh,
    ])->filter()->implode(', ');
    $diaDiemText = $diaDiemText !== '' ? $diaDiemText : 'Chưa cập nhật';

    $tenKhach = $don->khachHang?->HoTen ?? auth()->user()?->name ?? 'Khách hàng';
    $emailKhach = $don->khachHang?->Email ?? auth()->user()?->email ?? 'email của bạn';

    $soVeParts = [];
    if ((int) $don->SLNguoiLon > 0) $soVeParts[] = (int) $don->SLNguoiLon . ' người lớn';
    if ((int) $don->SLTreEm > 0)    $soVeParts[] = (int) $don->SLTreEm . ' trẻ em';
    $soVeText = !empty($soVeParts) ? implode(' · ', $soVeParts) : 'Chưa cập nhật';

    $hanHuyText = $ngayDienRa
        ? $ngayDienRa->copy()->subDays(7)->format('d/m/Y')
        : 'trước ngày diễn ra';
@endphp

<div class="nv-ve-page" id="nv-ve-dien-tu" data-ma-ve="{{ $don->MaVe }}">
    <div class="nv-ve-container">

        {{-- Thanh tiến trình 3 bước --}}
        <div class="nv-stepper" aria-label="Tiến trình đặt lịch">
            <div class="nv-step-item is-done">
                <span class="nv-step-badge">✓</span>
                <span>Thông tin đặt chỗ</span>
            </div>
            <span class="nv-step-line"></span>
            <div class="nv-step-item is-done">
                <span class="nv-step-badge">✓</span>
                <span>Thanh toán</span>
            </div>
            <span class="nv-step-line"></span>
            <div class="nv-step-item is-active">
                <span class="nv-step-badge">3</span>
                <span>Nhận vé</span>
            </div>
        </div>

        {{-- Thông báo thành công --}}
        <div class="nv-ve-header">
            <div class="nv-ve-check-circle" aria-hidden="true">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>
            <h1 class="nv-ve-title font-playfair-nv">Đặt lịch thành công!</h1>
            <p class="nv-ve-subtitle">
                Vé điện tử đã được gửi tới <strong>{{ $emailKhach }}</strong>. Hẹn gặp bạn tại điểm trải nghiệm nhé!
            </p>
        </div>

        {{-- Thẻ vé điện tử + mã QR --}}
        <div class="nv-ticket-card">
            <div class="nv-ticket-main">
                <div class="nv-ticket-banner">
                    <div class="nv-ticket-brand">
                        <span>✦</span>
                        <div>
                            <strong>Nét Việt</strong>
                            <small>TRẢI NGHIỆM LÀNG NGHỀ</small>
                        </div>
                    </div>
                    <div class="nv-ticket-code-box">
                        <span>VÉ ĐIỆN TỬ</span>
                        <strong>{{ $don->MaVe }}</strong>
                    </div>
                </div>

                @if($hoatDong?->danhMuc?->TenDM)
                    <span class="nv-ticket-cat">{{ $hoatDong->danhMuc->TenDM }}</span>
                @endif

                <h2 class="nv-ticket-name font-playfair-nv">
                    {{ $hoatDong?->TenTN ?? 'Trải nghiệm làng nghề' }}
                </h2>

                <div class="nv-ticket-meta">
                    <div>
                        <small>Ngày</small>
                        <strong>{{ $ngayHienThi }}</strong>
                    </div>
                    <div>
                        <small>Giờ</small>
                        <strong>{{ $gioHienThi }}</strong>
                    </div>
                    <div>
                        <small>Hướng dẫn viên</small>
                        <strong>{{ $tenHDV }}</strong>
                    </div>
                    <div>
                        <small>Địa điểm</small>
                        <strong>{{ $diaDiemText }}</strong>
                    </div>
                    <div>
                        <small>Khách hàng</small>
                        <strong>{{ $tenKhach }}</strong>
                    </div>
                    <div>
                        <small>Số vé</small>
                        <strong>{{ $soVeText }}</strong>
                    </div>
                </div>

                <div class="nv-ticket-footer">
                    <div>
                        <small>Đã thanh toán</small>
                        <span class="nv-ticket-price">{{ number_format((int) $don->TongTien, 0, ',', '.') }}đ</span>
                    </div>
                    <span class="nv-status-paid">● {{ $don->TrangThai ?? 'Đã thanh toán' }}</span>
                </div>
            </div>

            <div class="nv-ticket-qr">
                <div id="nv-qr-checkin" class="nv-qr-frame"></div>
                <div class="nv-qr-code-text">{{ $don->MaVe }}</div>
                <p class="nv-qr-note">Xuất trình mã QR này cho nhân viên khi check-in</p>
            </div>
        </div>

        {{-- Phản hồi gửi lại email --}}
        <p id="nv-email-feedback" class="hidden text-center text-xs text-emerald-700 font-medium mt-3"></p>

        {{-- Các nút thao tác --}}
        <div class="nv-ve-actions">
            <button type="button" id="btn-tai-ve-pdf" class="nv-btn-primary">
                <span>↓</span>
                <span>Tải vé (PDF)</span>
            </button>

            <button type="button"
                    id="btn-gui-lai-email"
                    data-url="{{ route('datlich.guilaive', $don->MaDon) }}"
                    class="nv-btn-secondary">
                <span>✉</span>
                <span>Gửi lại email</span>
            </button>

            <a href="{{ route('khachhang.dondat') }}" class="nv-btn-outline">
                <span>▣</span>
                <span>Xem lịch đã đặt</span>
            </a>
        </div>

        {{-- Lưu ý check-in / hủy đổi --}}
        <div class="nv-ve-notice">
            <span>ⓘ</span>
            <span>
                Vui lòng có mặt trước giờ bắt đầu 15 phút. Bạn có thể hủy trước <strong>{{ $hanHuyText }}</strong> hoặc đổi sang ca khác trong mục <strong>Lịch đã đặt</strong>.
            </span>
        </div>

    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/ve-dien-tu.js') }}"></script>
@endpush