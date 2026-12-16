@extends('giao-dien.khach-hang')

@section('title', 'Đặt lịch trải nghiệm - Nét Việt')

@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&subset=vietnamese&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/dat-lich-trai-nghiem.css') }}">

@php
    $userAuth = auth('web')->user();
    $fileAnhTN = preg_replace('#^storage/#', '', ltrim($traiNghiem->HinhAnh ?? '', '/'));
    $srcAnhTN  = $fileAnhTN !== '' ? \Illuminate\Support\Facades\Storage::url($fileAnhTN) : null;

    $lichChonDau = $cacLich->firstWhere('MaLich', $maLichChon ?? old('MaLich'))
        ?? $cacLich->first(fn($l) => (int) ($l->cho_trong ?? 0) > 0)
        ?? $cacLich->first();

    $slNLMacDinh = max(1, (int) old('SLNguoiLon', request('SLNguoiLon', 1)));
    $slTEMacDinh = max(0, (int) old('SLTreEm', request('SLTreEm', 0)));

    $formatNgayThu = function ($ngayRaw) {
        if (empty($ngayRaw)) return '';
        try {
            $c = \Carbon\Carbon::parse($ngayRaw);
            $thuMap = [0 => 'CN', 1 => 'T2', 2 => 'T3', 3 => 'T4', 4 => 'T5', 5 => 'T6', 6 => 'T7'];
            return ($thuMap[$c->dayOfWeek] ?? '') . ', ' . $c->format('d/m/Y');
        } catch (\Throwable $e) {
            return (string) $ngayRaw;
        }
    };

    $formatKhungGio = function ($lich) {
        if (!$lich) return '';
        $bd = substr((string) ($lich->GioBD ?? ''), 0, 5);
        $kt = substr((string) ($lich->GioKT ?? ''), 0, 5);
        return $kt !== '' ? "{$bd} – {$kt}" : $bd;
    };
@endphp

<div id="nvK10DatLich"
     class="nv-k10-page"
     data-gia-nl="{{ (int) $traiNghiem->GiaNguoiLon }}"
     data-gia-te="{{ (int) ($traiNghiem->GiaTreEm ?? 0) }}">
    <div class="nv-k10-container">

        {{-- Thanh tiến trình 3 bước --}}
        <div class="nv-k10-stepper">
            <div class="nv-k10-step is-active">
                <span class="nv-k10-step-num">1</span>
                <span>Thông tin đặt chỗ</span>
            </div>
            <span class="nv-k10-step-line"></span>
            <div class="nv-k10-step">
                <span class="nv-k10-step-num">2</span>
                <span>Thanh toán</span>
            </div>
            <span class="nv-k10-step-line"></span>
            <div class="nv-k10-step">
                <span class="nv-k10-step-num">3</span>
                <span>Nhận vé</span>
            </div>
        </div>

        @if(session('loi'))
            <div class="nv-k10-alert">
                <svg class="nv-k10-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>
                </svg>
                <span>{{ session('loi') }}</span>
            </div>
        @endif

        <form action="{{ route('datlich.store', $traiNghiem->MaTN) }}" method="POST" class="nv-k10-grid">
            @csrf

            {{-- CỘT TRÁI --}}
            <div class="nv-k10-left">

                {{-- 1. Ca trải nghiệm đã chọn --}}
                <div class="nv-k10-card">
                    <h1 class="nv-k10-card-title nv-k10-mb-16">Ca trải nghiệm đã chọn</h1>

                    <div class="nv-k10-exp-row">
                        <div class="nv-k10-exp-main">
                            @if($srcAnhTN)
                                <img src="{{ $srcAnhTN }}" alt="{{ $traiNghiem->TenTN }}" class="nv-k10-thumb" onerror="this.style.display='none'">
                            @else
                                <div class="nv-k10-thumb nv-k10-thumb-fallback">
                                    <svg class="nv-k10-ico-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                        <path d="M9 3h6l1 4c2 2 2 7 0 11l-1 3H9l-1-3c-2-4-2-9 0-11l1-4z"/>
                                    </svg>
                                </div>
                            @endif

                            <div class="nv-k10-exp-info">
                                <h2 class="nv-k10-exp-name">{{ $traiNghiem->TenTN }}</h2>
                                @if($lichChonDau)
                                    <div class="nv-k10-exp-meta">
                                        <span class="nv-k10-meta-item">
                                            <svg class="nv-k10-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                                            </svg>
                                            <span id="k10_ca_date">{{ $formatNgayThu($lichChonDau->NgayDienRa) }}</span>
                                        </span>
                                        <span class="nv-k10-meta-item">
                                            <svg class="nv-k10-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                <circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/>
                                            </svg>
                                            <span id="k10_ca_time">{{ $formatKhungGio($lichChonDau) }}</span>
                                        </span>
                                        <span class="nv-k10-meta-item">
                                            <svg class="nv-k10-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                                            </svg>
                                            <span id="k10_ca_hdv">{{ $lichChonDau->huongDanVien?->TenHDV ?? 'Nghệ nhân bản địa' }}</span>
                                        </span>
                                    </div>
                                    <p class="nv-k10-seats-line">
                                        <svg class="nv-k10-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <circle cx="12" cy="12" r="9"/><polyline points="8.5 12.5 11 15 15.5 9.5"/>
                                        </svg>
                                        <span id="k10_ca_seats">{{ (int) ($lichChonDau->cho_trong ?? 0) > 0 ? 'Còn ' . $lichChonDau->cho_trong . ' chỗ trống' : 'Hết chỗ' }}</span>
                                    </p>
                                @else
                                    <p class="nv-k10-sub">Chưa có ca mở đăng ký cho hoạt động này.</p>
                                @endif
                            </div>
                        </div>

                        <button type="button" id="k10_btn_doi_ca" class="nv-k10-btn-outline-sm">
                            <svg class="nv-k10-ico-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                <path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                            </svg>
                            <span>Đổi ca</span>
                        </button>
                    </div>

                    <div id="k10_slot_picker" class="nv-k10-slot-picker is-collapsed">
                        @foreach($cacLich as $lich)
                            @php
                                $conCho  = (int) ($lich->cho_trong ?? 0) > 0;
                                $daChon  =$lichChonDau && ((string) $lichChonDau->MaLich === (string)$lich->MaLich);
                                $ngayStr =$formatNgayThu($lich->NgayDienRa);$gioStr  = $formatKhungGio($lich);
                                $hdvStr  =$lich->huongDanVien?->TenHDV ?? 'Nghệ nhân bản địa';
                                $choStr  = $conCho ? 'Còn ' . $lich->cho_trong . ' chỗ trống' : 'Hết chỗ';
                            @endphp
                            <label data-k10-slot
                                   class="nv-k10-slot-row {{ $conCho ? ($daChon ? 'is-selected' : '') : 'is-disabled' }}">
                                <span class="nv-k10-slot-left">
                                    <input type="radio"
                                           name="MaLich"
                                           value="{{ $lich->MaLich }}"
                                           data-date="{{ $ngayStr }}"
                                           data-time="{{ $gioStr }}"
                                           data-hdv="{{ $hdvStr }}"
                                           data-seats="{{ $choStr }}"
                                           {{ ($daChon &&$conCho) ? 'checked' : '' }}
                                           {{ $conCho ? 'required' : 'disabled' }}>
                                    <span>
                                        <strong>{{ $ngayStr }} • {{$gioStr }}</strong>
                                        <span class="nv-k10-slot-hdv">HDV: {{ $hdvStr }}</span>
                                    </span>
                                </span>
                                <span class="nv-k10-badge {{ $conCho ? 'is-ok' : 'is-full' }}">
                                    {{ $conCho ? 'Còn ' . $lich->cho_trong . ' chỗ' : 'Hết chỗ' }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- 2. Số lượng vé --}}
                <div class="nv-k10-card">
                    <h2 class="nv-k10-card-title nv-k10-mb-8">Số lượng vé</h2>

                    <div class="nv-k10-ticket-row">
                        <div>
                            <p class="nv-k10-ticket-title">Người lớn</p>
                            <p class="nv-k10-ticket-sub">Từ 13 tuổi trở lên</p>
                        </div>
                        <div class="nv-k10-ticket-right">
                            <span class="nv-k10-unit-price">{{ number_format($traiNghiem->GiaNguoiLon, 0, ',', '.') }}đ/vé</span>
                            <div class="nv-k10-stepper-qty">
                                <button type="button" class="nv-k10-qty-btn k10-qty-step" data-target="nl" data-delta="-1" aria-label="Giảm người lớn">
                                    <svg class="nv-k10-ico-xs" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                </button>
                                <span id="k10_val_nl" class="nv-k10-qty-val">{{ $slNLMacDinh }}</span>
                                <button type="button" class="nv-k10-qty-btn k10-qty-step" data-target="nl" data-delta="1" aria-label="Tăng người lớn">
                                    <svg class="nv-k10-ico-xs" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                </button>
                            </div>
                            <input type="hidden" id="sl_nl" name="SLNguoiLon" value="{{ $slNLMacDinh }}">
                            <span id="k10_sum_nl" class="nv-k10-line-total">
                                {{ number_format($traiNghiem->GiaNguoiLon * $slNLMacDinh, 0, ',', '.') }}đ
                            </span>
                        </div>
                    </div>

                    <div class="nv-k10-ticket-row">
                        <div>
                            <p class="nv-k10-ticket-title">Trẻ em</p>
                            <p class="nv-k10-ticket-sub">Từ 5 đến 12 tuổi</p>
                        </div>
                        <div class="nv-k10-ticket-right">
                            <span class="nv-k10-unit-price">{{ number_format($traiNghiem->GiaTreEm ?? 0, 0, ',', '.') }}đ/vé</span>
                            <div class="nv-k10-stepper-qty">
                                <button type="button" class="nv-k10-qty-btn k10-qty-step" data-target="te" data-delta="-1" aria-label="Giảm trẻ em">
                                    <svg class="nv-k10-ico-xs" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                </button>
                                <span id="k10_val_te" class="nv-k10-qty-val">{{ $slTEMacDinh }}</span>
                                <button type="button" class="nv-k10-qty-btn k10-qty-step" data-target="te" data-delta="1" aria-label="Tăng trẻ em">
                                    <svg class="nv-k10-ico-xs" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                </button>
                            </div>
                            <input type="hidden" id="sl_te" name="SLTreEm" value="{{ $slTEMacDinh }}">
                            <span id="k10_sum_te" class="nv-k10-line-total">
                                {{ number_format(($traiNghiem->GiaTreEm ?? 0) * $slTEMacDinh, 0, ',', '.') }}đ
                            </span>
                        </div>
                    </div>
                </div>

                {{-- 3. Thông tin liên hệ & Ghi chú --}}
                <div class="nv-k10-card">
                    <h2 class="nv-k10-card-title">Thông tin liên hệ</h2>
                    <p class="nv-k10-sub nv-k10-mb-16">Vé điện tử sẽ được gửi về email này</p>

                    <div class="nv-k10-info-grid">
                        <div>
                            <span class="nv-k10-label">Họ và tên <span class="nv-k10-req">*</span></span>
                            <div class="nv-k10-readonly-box">{{ $userAuth?->HoTen ?? $userAuth?->name ?? 'Khách hàng Nét Việt' }}</div>
                        </div>
                        <div>
                            <span class="nv-k10-label">Email <span class="nv-k10-req">*</span></span>
                            <div class="nv-k10-readonly-box">{{ $userAuth?->Email ?? $userAuth?->email ?? '—' }}</div>
                        </div>
                        <div>
                            <span class="nv-k10-label">Số điện thoại <span class="nv-k10-req">*</span></span>
                            <div class="nv-k10-readonly-box">{{ $userAuth?->SDT ?? $userAuth?->SoDienThoai ?? '—' }}</div>
                        </div>
                    </div>

                    <label for="GhiChu" class="nv-k10-label">Ghi chú yêu cầu đặc biệt</label>
                    <textarea id="GhiChu"
                              name="GhiChu"
                              maxlength="500"
                              class="nv-k10-textarea"
                              placeholder="Ví dụ: Có trẻ nhỏ đi cùng, cần hỗ trợ thêm...">{{ old('GhiChu') }}</textarea>
                    <div id="k10_char_count" class="nv-k10-char-count">0/500</div>
                </div>
            </div>

            {{-- CỘT PHẢI: CHI TIẾT THANH TOÁN --}}
            <aside class="nv-k10-right">
                <div class="nv-k10-card">
                    <h2 class="nv-k10-card-title nv-k10-mb-16">Chi tiết thanh toán</h2>

                    <label for="ma_code" class="nv-k10-label">Mã khuyến mãi</label>
                    <div class="nv-k10-promo-row">
                        <div class="nv-k10-promo-wrap">
                            <span class="nv-k10-promo-icon" aria-hidden="true">
                                <svg class="nv-k10-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><line x1="13" y1="5" x2="13" y2="19" stroke-dasharray="2 2"/>
                                </svg>
                            </span>
                            <input type="text"
                                   id="ma_code"
                                   name="MaCode"
                                   value="{{ old('MaCode') }}"
                                   placeholder="Nhập mã giảm giá"
                                   class="nv-k10-promo-input">
                            <button type="button" id="k10_promo_clear" class="nv-k10-promo-clear" title="Xóa mã" aria-label="Xóa mã">
                                <svg class="nv-k10-ico-xs" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                            </button>
                        </div>
                        <button type="button" id="k10_promo_apply" class="nv-k10-promo-apply">Áp dụng</button>
                    </div>

                    <div id="k10_promo_msg" class="nv-k10-promo-msg" style="display:none;"></div>

                    {{-- Hộp cuộn danh sách mã khuyến mãi --}}
                    @if($dsKhuyenMai->isNotEmpty())
                        <div class="nv-k10-promo-box">
                            <div class="nv-k10-promo-box-head">
                                <span>Ưu đãi dành cho bạn ({{ $dsKhuyenMai->count() }})</span>
                                <span id="k10_eligible_count" class="nv-k10-eligible-badge">0 mã dùng được</span>
                            </div>

                            <div class="nv-k10-promo-scroll">
                                @foreach($dsKhuyenMai as $km)
                                    @php
                                        $now = \Carbon\Carbon::now();
                                        $phanTram = (float) ($km->PhanTramGiam ?? 0);
                                        $soTien   = (float) ($km->SoTienGiam ?? 0);
                                        $giamMax  = (float) ($km->GiamToiDa ?? 0);
                                        $donMin   = (float) ($km->DonToiThieu ?? 0);
                                        $loaiKM   = (string) ($km->LoaiKM ?? '');

                                        $laPhanTram =$phanTram > 0 && ($soTien <= 0 || str_contains(mb_strtolower($loaiKM), 'phần trăm') || str_contains(mb_strtolower($loaiKM), 'phan_tram') || str_contains($loaiKM, '%'));

                                        if ($laPhanTram) {
                                            $moTaMucGiam = 'Giảm ' . rtrim(rtrim(number_format($phanTram, 1, '.', ''), '0'), '.') . '%'
                                                . ($giamMax > 0 ? ' (tối đa ' . number_format($giamMax, 0, ',', '.') . 'đ)' : '');
                                        } elseif ($soTien > 0) {
                                            $moTaMucGiam = 'Giảm trực tiếp ' . number_format($soTien, 0, ',', '.') . 'đ';
                                        } else {
                                            $moTaMucGiam =$km->TenKM;
                                        }

                                        $chuaBatDau =$km->NgayBD && $now->lt($km->NgayBD);
                                        $daHetHan   =$km->NgayKT && $now->gt($km->NgayKT->copy()->endOfDay());
                                        $trangThaiLower = mb_strtolower(trim((string) ($km->TrangThai ?? '')));
                                        $ngungHoatDong = in_array($trangThaiLower, [
                                            'hết hạn', 'ngừng áp dụng', 'tạm ngừng', 'ngừng hoạt động', 'ngưng hoạt động',
                                            'hết hiệu lực', 'đã hủy', 'không hoạt động', '0', 'inactive', 'disabled'
                                        ], true);
                                    @endphp

                                    <button type="button"
                                            data-k10-voucher
                                            data-code="{{ $km->MaCode }}"
                                            data-desc="{{ $moTaMucGiam }}"
                                            data-loai="{{ $laPhanTram ? 'phan_tram' : 'tien_mat' }}"
                                            data-phan-tram="{{ $phanTram }}"
                                            data-so-tien="{{ $soTien }}"
                                            data-giam-toi-da="{{ $giamMax }}"
                                            data-min-order="{{ $donMin }}"
                                            data-not-started="{{ $chuaBatDau ? '1' : '0' }}"
                                            data-start-date="{{ $km->NgayBD ? $km->NgayBD->format('d/m/Y') : '' }}"
                                            data-expired="{{ $daHetHan ? '1' : '0' }}"
                                            data-inactive="{{ $ngungHoatDong ? '1' : '0' }}"
                                            class="nv-k10-voucher">
                                        <div class="nv-k10-voucher-top">
                                            <span class="nv-k10-voucher-code">{{ $km->MaCode }}</span>
                                            <span data-voucher-status class="nv-k10-voucher-status">Dùng ngay</span>
                                        </div>
                                        <div class="nv-k10-voucher-name">{{ $km->TenKM }}</div>
                                        <div class="nv-k10-voucher-cond">
                                            {{ $moTaMucGiam }} • Đơn tối thiểu <strong>{{ number_format($donMin, 0, ',', '.') }}đ</strong>
                                            @if($km->NgayKT)
                                                • HSD: {{ $km->NgayKT->format('d/m/Y') }}
                                            @endif
                                        </div>
                                        <div data-voucher-reason class="nv-k10-voucher-reason" style="display:none;"></div>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="nv-k10-summary-lines">
                        <div class="nv-k10-line">
                            <span id="k10_label_nl">Người lớn × {{ $slNLMacDinh }}</span>
                            <span id="k10_sum_nl">{{ number_format($traiNghiem->GiaNguoiLon * $slNLMacDinh, 0, ',', '.') }}đ</span>
                        </div>
                        <div id="k10_row_te" class="nv-k10-line" style="display:{{ $slTEMacDinh > 0 ? 'flex' : 'none' }};">
                            <span id="k10_label_te">Trẻ em × {{ $slTEMacDinh }}</span>
                            <span id="k10_summary_sum_te">{{ number_format(($traiNghiem->GiaTreEm ?? 0) * $slTEMacDinh, 0, ',', '.') }}đ</span>
                        </div>
                        <div class="nv-k10-line">
                            <span>Tạm tính</span>
                            <strong id="text_tam_tinh" class="nv-k10-subtotal-val">
                                {{ number_format(($traiNghiem->GiaNguoiLon * $slNLMacDinh) + (($traiNghiem->GiaTreEm ?? 0) * $slTEMacDinh), 0, ',', '.') }}đ
                            </strong>
                        </div>
                        <div id="k10_row_giam_gia" class="nv-k10-line nv-k10-discount" style="display:none;">
                            <span id="k10_label_giam_gia">Giảm giá</span>
                            <span id="k10_sum_giam_gia">-0đ</span>
                        </div>

                        <div class="nv-k10-total-row">
                            <span class="nv-k10-total-label">Tổng cộng</span>
                            <span id="k10_tong_cong" class="nv-k10-total-val">
                                {{ number_format(($traiNghiem->GiaNguoiLon * $slNLMacDinh) + (($traiNghiem->GiaTreEm ?? 0) * $slTEMacDinh), 0, ',', '.') }}đ
                            </span>
                        </div>
                    </div>

                    <div class="nv-k10-hold-box">
                        <svg class="nv-k10-ico nv-k10-hold-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                            <circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/>
                        </svg>
                        <span>Sau khi bấm tiếp tục, bạn có <strong>10 phút</strong> để thanh toán. Quá hạn đơn sẽ tự động hủy.</span>
                    </div>

                    <label class="nv-k10-agree">
                        <input type="checkbox" required checked>
                        <span>Tôi đã đọc và đồng ý chính sách hủy – hoàn tiền</span>
                    </label>

                    <button type="submit" class="nv-k10-submit-btn">
                        <span>Tiếp tục thanh toán</span>
                        <svg class="nv-k10-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <line x1="5" y1="12" x2="19" y2="12"/><polyline points="13 6 19 12 13 18"/>
                        </svg>
                    </button>
                </div>

                <div class="nv-k10-card nv-k10-policy-card">
                    <h3 class="nv-k10-policy-title">
                        <svg class="nv-k10-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="9"/><polyline points="8.5 12.5 11 15 15.5 9.5"/>
                        </svg>
                        <span>Chính sách hủy</span>
                    </h3>
                    <p class="nv-k10-policy-text">
                        Hủy trước ngày diễn ra ít nhất 7 ngày: hoàn tiền theo chính sách. Dưới 7 ngày: không hỗ trợ hủy, có thể đổi sang ca khác.
                    </p>
                </div>
            </aside>
        </form>
    </div>
</div>

<script src="{{ asset('js/dat-lich-trai-nghiem.js') }}"></script>
@endsection