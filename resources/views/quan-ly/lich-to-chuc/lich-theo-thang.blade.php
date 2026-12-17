@extends('giao-dien.quan-ly')
@section('title', 'Lịch tổ chức — Tháng ' . $thang . '/' . $nam)

@section('content')

@php
    $tenThang = ['','Tháng 1','Tháng 2','Tháng 3','Tháng 4','Tháng 5','Tháng 6',
                 'Tháng 7','Tháng 8','Tháng 9','Tháng 10','Tháng 11','Tháng 12'];
    $thangTruoc = $thang - 1 < 1  ? ['thang'=>12,'nam'=>$nam-1] : ['thang'=>$thang-1,'nam'=>$nam];
    $thangSau   = $thang + 1 > 12 ? ['thang'=>1, 'nam'=>$nam+1] : ['thang'=>$thang+1,'nam'=>$nam];
    $thuDau      = ($dauThang->dayOfWeek + 6) % 7;
    $soNgayThang = $dauThang->daysInMonth;
    $homNay      = now()->format('Y-m-d');

    // Thống kê tháng
    $caThang  = $lichs->flatten()->count();
    $conCho   = $lichs->flatten()->where('TrangThai','Còn chỗ')->count();
    $hetCho   = $lichs->flatten()->where('TrangThai','Hết chỗ')->count();
    $daHuy    = $lichs->flatten()->whereIn('TrangThai',['Đã hủy','Đã dời'])->count();
@endphp

{{-- Tiêu đề --}}
<div class="page-head">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('manager.dashboard') }}">Quản lý</a><span>›</span>
            <span class="hien-tai">Lịch tổ chức</span>
        </div>
        <h1>Lịch tổ chức</h1>
    </div>
    <a class="btn btn-primary" href="{{ route('quanly.lich-to-chuc.create') }}">
        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'them']) Thêm ca
    </a>
</div>

{{-- 4 thẻ thống kê tháng --}}
<div class="stats" style="grid-template-columns:repeat(4,minmax(0,1fr))!important;">
    <div class="stat">
        <div>
            <div class="stat-label">Ca trong tháng</div>
            <div class="stat-value">{{ $caThang }}</div>
        </div>
        <span class="stat-icon do">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'lich'])</span>
    </div>
    <div class="stat">
        <div>
            <div class="stat-label">Còn chỗ</div>
            <div class="stat-value">{{ $conCho }}</div>
        </div>
        <span class="stat-icon xanh">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'ok'])</span>
    </div>
    <div class="stat">
        <div>
            <div class="stat-label">Hết chỗ</div>
            <div class="stat-value">{{ $hetCho }}</div>
        </div>
        <span class="stat-icon xam">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'tam-dung'])</span>
    </div>
    <div class="stat">
        <div>
            <div class="stat-label">Đã hủy / Đã dời</div>
            <div class="stat-value">{{ $daHuy }}</div>
        </div>
        <span class="stat-icon do">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'huy'])</span>
    </div>
</div>

{{-- Thanh điều hướng --}}
<div class="cal-toolbar">
    {{-- Tháng trước / sau / hôm nay --}}
    <div class="cal-toolbar__nav">
        <a class="btn btn-light cal-nav__btn"
           href="{{ route('quanly.lich-to-chuc.index', $thangTruoc) }}">
            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'quay-lai'])
        </a>
        <span class="cal-nav__title">{{ $tenThang[$thang] }} {{ $nam }}</span>
        <a class="btn btn-light cal-nav__btn"
           href="{{ route('quanly.lich-to-chuc.index', $thangSau) }}">
            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'tiep'])
        </a>
        <a class="btn btn-light"
           href="{{ route('quanly.lich-to-chuc.index', ['thang'=>now()->month,'nam'=>now()->year]) }}">
            Hôm nay
        </a>
    </div>

    {{-- Bộ lọc + chế độ xem --}}
    <div class="cal-toolbar__right">
        {{-- Dropdown lọc hoạt động --}}
        <div class="cus-select" data-name="MaTN" style="min-width:170px;">
            <button type="button" class="cus-select__btn" aria-haspopup="listbox" aria-expanded="false">
                <span class="cus-select__label">{{ request('MaTN') ? ($hoatDongs->firstWhere('MaTN', request('MaTN'))?->TenTN ?? 'Hoạt động: Tất cả') : 'Hoạt động: Tất cả' }}</span>
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'mui-ten'])
            </button>
            <ul class="cus-select__list" role="listbox">
                @foreach ($hoatDongs as $hd)
                    <li class="cus-select__item @if(request('MaTN') == $hd->MaTN) is-selected @endif"
                        data-value="{{ $hd->MaTN }}" role="option">{{ $hd->TenTN }}</li>
                @endforeach
            </ul>
            <input type="hidden" id="filter-maTN" value="{{ request('MaTN') }}">
        </div>

        {{-- Dropdown lọc TRẠNG THÁI (MỚI - thay thế HDV) --}}
        <div class="cus-select" data-name="trang_thai" style="min-width:150px;">
            <button type="button" class="cus-select__btn" aria-haspopup="listbox" aria-expanded="false">
                <span class="cus-select__label">{{ request('trang_thai') ?: 'Trạng thái: Tất cả' }}</span>
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'mui-ten'])
            </button>
            <ul class="cus-select__list" role="listbox">
                <li class="cus-select__item @if(!request('trang_thai')) is-selected @endif" data-value="">Trạng thái: Tất cả</li>
                @foreach ($dsTrangThai as $tt)
                    <li class="cus-select__item @if(request('trang_thai') === $tt) is-selected @endif"
                        data-value="{{ $tt }}" role="option">{{ $tt }}</li>
                @endforeach
            </ul>
            <input type="hidden" id="filter-trang-thai" value="{{ request('trang_thai') }}">
        </div>

        {{-- Nút xem Danh sách (bỏ tab) --}}
        <a class="btn btn-light" href="{{ route('quanly.lich-to-chuc.index', array_merge(['xem'=>'bang'], request()->only(['thang','nam','MaTN','trang_thai']))) }}">
            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'don']) Danh sách
        </a>
    </div>
</div>

{{-- Lưới lịch --}}
<div class="cal-wrap">
    <div class="cal-header">
        @foreach (['Thứ 2','Thứ 3','Thứ 4','Thứ 5','Thứ 6','Thứ 7','Chủ nhật'] as $thu)
            <div class="cal-dow">{{ $thu }}</div>
        @endforeach
    </div>
    <div class="cal-grid">
        @for ($i = 0; $i < $thuDau; $i++)
            <div class="cal-cell cal-cell--other">
                @php $prevDay = $dauThang->copy()->subDays($thuDau - $i); @endphp
                <div class="cal-cell__so">{{ $prevDay->day }}</div>
            </div>
        @endfor

        @for ($d = 1; $d <= $soNgayThang; $d++)
            @php
                $ymd     = $dauThang->copy()->setDay($d)->format('Y-m-d');
                $lichHom = $lichs->get($ymd, collect());
                $laHomNay = $ymd === $homNay;
            @endphp
            <div class="cal-cell {{ $laHomNay ? 'cal-cell--today' : '' }}">
                <div class="cal-cell__so">
                    <span class="{{ $laHomNay ? 'cal-day-badge' : '' }}">{{ $d }}</span>
                </div>
                <div class="cal-cell__lichs">
                    @foreach ($lichHom as $lich)
                        @php
                            $daDat  = (int) ($lich->da_dat_hien_thi ?? 0);
                            $mau = match($lich->TrangThai) {
                                'Còn chỗ' => 'xanh',
                                'Hết chỗ' => 'cam',
                                'Đã dời'  => 'tim',
                                default   => 'do',
                            };
                        @endphp
                        <button type="button"
                                class="cal-event cal-event--{{ $mau }}"
                                onclick="moPopup({{ $lich->MaLich }})"
                                title="{{ $lich->MaLichMoi && $lich->lichMoi
                                    ? 'Đã dời sang ' . $lich->lichMoi->NgayDienRa->format('d/m/Y') . ' lúc ' . substr((string) $lich->lichMoi->GioBD, 0, 5)
                                    : ($lich->hoatDong?->TenTN ?? '—') }}">
                            <span class="cal-event__gio">{{ substr((string)$lich->GioBD, 0, 5) }}</span>
                            <span class="cal-event__ten">{{ Str::limit($lich->hoatDong?->TenTN ?? '—', 15) }}</span>
                            <span class="cal-event__cho">{{ $daDat }}/{{ $lich->SoChoToiDa }} chỗ</span>
                            @if ((int) ($lich->cho_dang_doi ?? 0) > 0)
                                <span class="cal-event__cho-doi">{{ $lich->cho_dang_doi }} chỗ chờ xác nhận</span>
                            @endif
                            @if ($lich->MaLichMoi && $lich->lichMoi)
                                <span class="cal-event__moved-to">
                                    Sang {{ $lich->lichMoi->NgayDienRa->format('d/m/Y') }} · {{ substr((string) $lich->lichMoi->GioBD, 0, 5) }}
                                </span>
                            @endif
                        </button>
                    @endforeach
                </div>
            </div>
        @endfor

        @php $cuoi = ($thuDau + $soNgayThang) % 7; @endphp
        @if ($cuoi > 0)
            @for ($i = 0; $i < 7 - $cuoi; $i++)
                <div class="cal-cell cal-cell--other">
                    <div class="cal-cell__so">{{ $i + 1 }}</div>
                </div>
            @endfor
        @endif
    </div>
</div>

{{-- Chú thích --}}
<div class="cal-legend">
    <span class="cal-legend__item"><i class="cal-dot cal-dot--xanh"></i> Còn chỗ</span>
    <span class="cal-legend__item"><i class="cal-dot cal-dot--cam"></i> Hết chỗ</span>
    <span class="cal-legend__item"><i class="cal-dot cal-dot--do"></i> Đã hủy</span>
    <span class="cal-legend__item"><i class="cal-dot cal-dot--tim"></i> Đã dời</span>
</div>

{{-- Popup chi tiết --}}
<div id="cal-popup-overlay" class="cal-popup-overlay" onclick="dongPopup()"></div>
<div id="cal-popup" class="cal-popup" role="dialog" aria-modal="true">
    <button class="cal-popup__dong" onclick="dongPopup()" aria-label="Đóng">×</button>
    <div class="cal-popup__header">
        <span id="pp-trang-thai" class="pill"></span>
        <strong id="pp-ten"></strong>
    </div>
    <dl class="cal-popup__info">
        <div><dt>Ngày</dt><dd id="pp-ngay"></dd></div>
        <div><dt>Giờ</dt><dd id="pp-gio"></dd></div>
        <div><dt>HDV</dt><dd id="pp-hdv"></dd></div>
        <div><dt>Chỗ đã đặt</dt><dd id="pp-cho"></dd></div>
        <div id="pp-lich-doi-row" hidden><dt>Lịch thay thế</dt><dd id="pp-lich-doi"></dd></div>
        <div id="pp-cho-doi-row" hidden><dt>Chỗ chờ xác nhận chuyển</dt><dd id="pp-cho-doi"></dd></div>
    </dl>
    <div class="cal-popup__actions">
        <a id="pp-btn-chi-tiet" class="btn btn-light btn-sm" href="#">
            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'xem']) Chi tiết
        </a>
        <a id="pp-btn-sua" class="btn btn-outline btn-sm" href="#">
            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'sua']) Sửa
        </a>
        <a id="pp-btn-doi" class="btn btn-light btn-sm" href="#"
           style="border-color:var(--vang);color:#8a6400;">
            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'chuyen']) Dời lịch
        </a>
        <form id="pp-form-xoa" method="POST"
              data-xac-nhan="Xóa lịch này? Thao tác này không thể hoàn tác."
              style="display:inline;">
            @csrf @method('DELETE')
            <button type="button" class="btn btn-light btn-sm"
                    style="border-color:var(--do);color:var(--do);"
                    onclick="xacNhanXoa()">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'xoa']) Xóa
            </button>
        </form>
    </div>
    <p id="pp-xoa-canh-bao" class="cal-delete-warning" role="alert" hidden></p>
</div>

<script>window.CAL_LICHS = @json($lichsJson);</script>

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lich-to-chuc.css') }}">
<style>
/* Toolbar điều hướng */
.cal-toolbar {
    display: flex; align-items: center;
    justify-content: space-between; flex-wrap: wrap;
    gap: 12px; margin-bottom: 14px;
    background: #fff; border: 1.5px solid var(--vien);
    border-radius: 10px; padding: 10px 16px;
}
.cal-toolbar__nav { display: flex; align-items: center; gap: 8px; }
.cal-toolbar__right { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.cal-nav__title { font-size: 17px; font-weight: 700; color: var(--chu); min-width: 150px; text-align: center; }
.cal-nav__btn { width: 34px; height: 34px; padding: 0; display: grid; place-items: center; }

/* Tab chế độ xem */
.cal-view-tabs {
    display: flex; border: 1.5px solid var(--vien);
    border-radius: 8px; overflow: hidden;
}
.cal-view-tab {
    padding: 7px 14px; font-size: 13px; font-weight: 600;
    color: var(--chu-phu); cursor: pointer; text-decoration: none;
    transition: background .15s, color .15s;
    border: none; background: none;
}
.cal-view-tab:hover { background: var(--kem); color: var(--chu); }
.cal-view-tab.is-active { background: var(--do); color: #fff; }

/* Custom dropdown trong toolbar */
.cus-select { position: relative; }
.cus-select__btn {
    display: inline-flex; align-items: center; gap: 6px;
    height: 36px; padding: 0 10px;
    background: #fff; border: 1.5px solid var(--vien);
    border-radius: 8px; font-size: 13px; color: var(--chu);
    cursor: pointer; white-space: nowrap; transition: border-color .15s;
}
.cus-select__btn svg { width: 14px; height: 14px; color: var(--chu-phu); flex-shrink: 0; transition: transform .2s; }
.cus-select__btn:hover, .cus-select[data-open] .cus-select__btn { border-color: var(--do); }
.cus-select[data-open] .cus-select__btn svg { transform: rotate(180deg); }
.cus-select__label { flex: 1; overflow: hidden; text-overflow: ellipsis; }
.cus-select__list {
    display: none; position: absolute; top: calc(100% + 4px); left: 0;
    min-width: 100%; max-height: 240px; overflow-y: auto;
    background: var(--kem); border: 1.5px solid var(--vien);
    border-radius: 10px; box-shadow: 0 8px 24px rgba(43,26,24,.13);
    z-index: 400; padding: 5px; list-style: none; margin: 0;
}
.cus-select[data-open] .cus-select__list { display: block; }
.cus-select__item {
    padding: 8px 12px; font-size: 13px; color: var(--chu);
    border-radius: 7px; cursor: pointer; transition: background .1s;
}
.cus-select__item:hover { background: var(--do-nhat); color: var(--do); }
.cus-select__item.is-selected { background: var(--do); color: #fff; font-weight: 600; }

/* Khung lịch */
.cal-wrap { background: #fff; border: 1.5px solid var(--vien); border-radius: 10px; overflow: hidden; }
.cal-header { display: grid; grid-template-columns: repeat(7, 1fr); background: #fff; border-bottom: 1.5px solid var(--vien); }
.cal-dow { padding: 10px 8px; text-align: center; font-size: 13px; font-weight: 600; color: var(--chu-phu); }
.cal-grid { display: grid; grid-template-columns: repeat(7, 1fr); }

/* Ô ngày */
.cal-cell {
    min-height: 108px; border-right: 1px solid var(--vien); border-bottom: 1px solid var(--vien);
    padding: 6px 5px; vertical-align: top;
}
.cal-cell:nth-child(7n) { border-right: none; }
.cal-cell--other { background: #faf8f5; }
.cal-cell--other .cal-cell__so { color: #ccc; }
.cal-cell--today { background: #fff9f0; }
.cal-cell__so { font-size: 13px; font-weight: 500; color: var(--chu-phu); margin-bottom: 4px; padding: 1px 2px; }
.cal-day-badge {
    display: inline-flex; align-items: center; justify-content: center;
    width: 22px; height: 22px; border-radius: 50%;
    background: var(--do); color: #fff; font-size: 12px; font-weight: 700;
}

/* Event chip */
.cal-cell__lichs { display: flex; flex-direction: column; gap: 2px; }
.cal-event {
    display: flex; flex-wrap: wrap; align-items: baseline; gap: 2px;
    width: 100%; padding: 3px 6px; border-radius: 4px;
    font-size: 11px; line-height: 1.35; text-align: left;
    border: none; cursor: pointer; transition: filter .15s;
}
.cal-event:hover { filter: brightness(.93); }
.cal-event--xanh { background: #d4edda; color: #1a5c2e; }
.cal-event--cam  { background: #fff0d4; color: #7a4c00; }
.cal-event--do   { background: #fde8e8; color: #7f0e12; }
.cal-event--tim  { background: #ede8f8; color: #4a2d8c; }
.cal-event__gio  { font-weight: 700; flex-shrink: 0; }
.cal-event__ten  { flex: 1; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.cal-event__cho  { width: 100%; opacity: .8; font-size: 10.5px; }
.cal-event__cho-doi,
.cal-event__moved-to { width: 100%; font-size: 9.5px; font-weight: 600; line-height: 1.2; }
.cal-event__cho-doi { opacity: .85; }
.cal-event__moved-to { color: #4a2d8c; }

/* Chú thích */
.cal-legend { display: flex; gap: 18px; padding: 10px 2px; font-size: 12.5px; color: var(--chu-phu); }
.cal-legend__item { display: flex; align-items: center; gap: 5px; }
.cal-dot { display: inline-block; width: 10px; height: 10px; border-radius: 2px; }
.cal-dot--xanh { background: #2f7a45; }
.cal-dot--cam  { background: #d4a017; }
.cal-dot--do   { background: var(--do); }
.cal-dot--tim  { background: #6c40c4; }

/* Popup */
.cal-popup-overlay { display: none; position: fixed; inset: 0; background: rgba(43,26,24,.35); backdrop-filter: blur(2px); z-index: 900; }
.cal-popup-overlay.hien { display: block; }
.cal-popup {
    display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%,-50%);
    width: min(440px, calc(100vw - 32px)); background: #fff; border-radius: 14px;
    box-shadow: 0 16px 48px rgba(43,26,24,.2); z-index: 901; padding: 22px 24px 20px;
}
.cal-popup.hien { display: block; animation: popup-vao .2s ease; }
@keyframes popup-vao {
    from { opacity:0; transform: translate(-50%,-48%) scale(.97); }
    to   { opacity:1; transform: translate(-50%,-50%) scale(1); }
}
.cal-popup__dong {
    position: absolute; top: 12px; right: 14px;
    background: none; border: none; font-size: 20px; cursor: pointer;
    color: var(--chu-phu); width: 28px; height: 28px; border-radius: 50%;
    display: grid; place-items: center; transition: background .15s;
}
.cal-popup__dong:hover { background: var(--do-nhat); color: var(--do); }
.cal-popup__header { display: flex; align-items: center; gap: 10px; margin-bottom: 14px; padding-bottom: 12px; border-bottom: 1px solid var(--vien); }
.cal-popup__header strong { font-size: 15px; color: var(--chu); }
.cal-popup__info { display: grid; grid-template-columns: 1fr 1fr; gap: 10px 16px; margin: 0 0 16px; }
.cal-popup__info dt { font-size: 11.5px; color: var(--chu-phu); margin-bottom: 2px; }
.cal-popup__info dd { font-size: 13.5px; font-weight: 600; color: var(--chu); margin: 0; }
.cal-popup__actions { display: flex; gap: 8px; flex-wrap: nowrap; padding-top: 14px; border-top: 1px solid var(--vien); }
.cal-popup__actions .btn { flex: 0 0 auto; }
.cal-delete-warning {
    margin: 12px 0 0; padding: 10px 12px;
    border: 1px solid var(--do); border-radius: 8px;
    background: var(--do-nhat); color: var(--do-dam);
    font-size: 13px; font-weight: 600;
}
@media (max-width: 420px) {
    .cal-popup { padding-right: 16px; padding-left: 16px; }
    .cal-popup__actions { gap: 4px; }
    .cal-popup__actions .btn { gap: 5px; padding-right: 7px; padding-left: 7px; font-size: 12px; }
    .cal-popup__actions .btn svg { width: 15px; height: 15px; }
}
@media (max-width: 380px) {
    .cal-popup__actions { gap: 3px; }
    .cal-popup__actions .btn { gap: 4px; padding-right: 4px; padding-left: 4px; font-size: 11px; }
    .cal-popup__actions .btn svg { width: 14px; height: 14px; }
}
</style>
@endpush

@push('scripts')
<script>
(function () {
    var LICHS = window.CAL_LICHS || {};
    var overlay = document.getElementById('cal-popup-overlay');
    var popup   = document.getElementById('cal-popup');
    var lichDangMo = null;

    // Dropdown lọc → reload với thang/nam giữ nguyên
    document.querySelectorAll('.cus-select').forEach(function (wrap) {
        var btn   = wrap.querySelector('.cus-select__btn');
        var list  = wrap.querySelector('.cus-select__list');
        var label = wrap.querySelector('.cus-select__label');
        var input = wrap.querySelector('input[type="hidden"]');
        var name  = wrap.dataset.name;

        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            var isOpen = wrap.hasAttribute('data-open');
            dongTatCaDropdown();
            if (!isOpen) { wrap.setAttribute('data-open',''); btn.setAttribute('aria-expanded','true'); }
        });
        list.querySelectorAll('.cus-select__item').forEach(function (item) {
            item.addEventListener('click', function () {
                list.querySelectorAll('.cus-select__item').forEach(function(el){el.classList.remove('is-selected');});
                item.classList.add('is-selected');
                label.textContent = item.textContent.trim();
                input.value = item.dataset.value;
                dongTatCaDropdown();
                // Reload giữ nguyên thang/nam
                var url = new URL(window.location.href);
                url.searchParams.set(name, item.dataset.value);
                window.location.href = url.toString();
            });
        });
    });
    function dongTatCaDropdown() {
        document.querySelectorAll('.cus-select[data-open]').forEach(function(el){
            el.removeAttribute('data-open');
            el.querySelector('.cus-select__btn').setAttribute('aria-expanded','false');
        });
    }
    document.addEventListener('click', dongTatCaDropdown);

    // Popup
    window.moPopup = function (id) {
        var l = LICHS[id]; if (!l) return;
        lichDangMo = l;
        var canhBaoXoa = document.getElementById('pp-xoa-canh-bao');
        canhBaoXoa.hidden = true;
        canhBaoXoa.textContent = '';
        document.getElementById('pp-ten').textContent  = l.ten;
        document.getElementById('pp-ngay').textContent = l.ngay;
        document.getElementById('pp-gio').textContent  = l.gio;
        document.getElementById('pp-hdv').textContent  = l.hdv;
        document.getElementById('pp-cho').textContent  = l.da_dat + ' / ' + l.toi_da + ' chỗ';
        var lichDoiRow = document.getElementById('pp-lich-doi-row');
        var choDoiRow = document.getElementById('pp-cho-doi-row');
        lichDoiRow.hidden = !l.ngay_doi_den;
        choDoiRow.hidden = !l.cho_dang_doi;
        document.getElementById('pp-lich-doi').textContent = l.ngay_doi_den
            ? l.ngay_doi_den + (l.gio_doi_den ? ' lúc ' + l.gio_doi_den : '')
            : '';
        document.getElementById('pp-cho-doi').textContent = l.cho_dang_doi
            ? l.cho_dang_doi + ' chỗ'
            : '';
        var pill = document.getElementById('pp-trang-thai');
        pill.textContent = l.trang_thai;
        pill.className = 'pill ' + ({'Còn chỗ':'xanh','Hết chỗ':'vang','Đã dời':'xam','Đã hủy':'do'}[l.trang_thai]||'xam');
        document.getElementById('pp-btn-chi-tiet').href = l.url_chi_tiet;
        document.getElementById('pp-btn-sua').href = l.url_sua;
        document.getElementById('pp-btn-doi').href = l.url_doi;
        document.getElementById('pp-form-xoa').action = l.url_xoa;
        var huyBool = l.trang_thai==='Đã hủy'||l.trang_thai==='Đã dời';
        var daQua   = l.da_qua===true;
        var suaBtn  = document.getElementById('pp-btn-sua');
        var doiBtn  = document.getElementById('pp-btn-doi');
        var xoaBtn  = document.querySelector('#pp-form-xoa button');
        suaBtn.style.display = (daQua||huyBool) ? 'none' : '';
        doiBtn.style.display = (daQua||huyBool) ? 'none' : '';
        xoaBtn.style.display = daQua ? 'none' : '';
        var badge = document.getElementById('pp-badge-da-qua');
        if (!badge) {
            badge = document.createElement('span');
            badge.id = 'pp-badge-da-qua';
            badge.style.cssText = 'font-size:12px;color:var(--chu-phu);font-style:italic;width:100%;';
            document.querySelector('.cal-popup__actions').before(badge);
        }
        badge.textContent = daQua ? 'Lịch này đã diễn ra, không thể chỉnh sửa.' : '';
        overlay.classList.add('hien'); popup.classList.add('hien');
    };
    window.dongPopup   = function () { overlay.classList.remove('hien'); popup.classList.remove('hien'); };
    window.xacNhanXoa = function () {
        if (lichDangMo && lichDangMo.co_don) {
            var canhBao = document.getElementById('pp-xoa-canh-bao');
            canhBao.textContent = 'Không thể xóa lịch này vì đã có khách đặt lịch.';
            canhBao.hidden = false;
            return;
        }

        document.getElementById('pp-form-xoa').requestSubmit();
    };
    document.addEventListener('keydown', function(e){ if(e.key==='Escape') dongPopup(); });
})();
</script>
@endpush
