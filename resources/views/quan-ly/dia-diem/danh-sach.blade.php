@extends('giao-dien.quan-ly')
@section('title', 'Địa điểm')

@section('content')

<div class="page-head">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('manager.dashboard') }}">Quản lý</a>
            <span>›</span>
            <span class="hien-tai">Địa điểm</span>
        </div>
        <h1>Địa điểm</h1>
    </div>
    <a class="btn btn-primary" href="{{ route('quanly.dia-diem.create') }}">
        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'them'])
        Thêm địa điểm
    </a>
</div>

{{-- Thông báo --}}
@if (session('status'))
    <div class="alert success flash">
        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'ok'])
        <p>{{ session('status') }}</p>
    </div>
@endif
@if (session('loi'))
    <div class="alert error flash">
        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'canh-bao'])
        <p>{{ session('loi') }}</p>
    </div>
@endif

{{-- Thẻ thống kê --}}
<div class="stats">
    <div class="stat">
        <div>
            <div class="stat-label">Tổng địa điểm</div>
            <div class="stat-value">{{ $tongSo }}</div>
        </div>
        <span class="stat-icon do">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'dia-diem'])</span>
    </div>
    <div class="stat">
        <div>
            <div class="stat-label">Tỉnh / Thành phố</div>
            <div class="stat-value">{{ $dsTinh->count() }}</div>
        </div>
        <span class="stat-icon xanh">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'danh-muc'])</span>
    </div>
</div>

{{-- Thanh lọc --}}
<section class="card">
    <form method="GET" action="{{ route('quanly.dia-diem.index') }}" class="toolbar">
        <div class="search">
            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'tim'])
            <input class="input" type="search" name="tu_khoa"
                   value="{{ request('tu_khoa') }}"
                   placeholder="Tìm theo tên địa điểm, tỉnh thành...">
        </div>

        {{-- Dropdown tỉnh thành custom --}}
        <div class="cus-select" data-name="tinh">
            <button type="button" class="cus-select__btn" aria-haspopup="listbox" aria-expanded="false">
                <span class="cus-select__label">
                    {{ request('tinh') ? request('tinh') : 'Tỉnh thành: Tất cả' }}
                </span>
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'mui-ten'])
            </button>
            <ul class="cus-select__list" role="listbox">
                @foreach ($dsTinh as $tinh)
                    <li class="cus-select__item @if(request('tinh') === $tinh) is-selected @endif"
                        data-value="{{ $tinh }}" role="option">{{ $tinh }}</li>
                @endforeach
            </ul>
            <input type="hidden" name="tinh" value="{{ request('tinh') }}">
        </div>

        <button class="btn btn-light" type="submit">Tìm</button>
        @if (request('tu_khoa') || request('tinh'))
            <a class="btn btn-light" href="{{ route('quanly.dia-diem.index') }}">Bỏ lọc</a>
        @endif
    </form>

    {{-- Lưới card --}}
    <div class="dd-grid">
        @forelse ($diaDiems as $dd)
            <div class="dd-card">

                {{-- Ảnh bìa --}}
                <a href="{{ route('quanly.dia-diem.show', $dd) }}" class="dd-card__img-wrap">
                    @if ($dd->HinhAnh && Storage::disk('public')->exists($dd->HinhAnh))
                        <img src="{{ asset('storage/' . $dd->HinhAnh) }}"
                             alt="{{ $dd->TenDD }}"
                             class="dd-card__img">
                    @else
                        <div class="dd-card__no-img">
                            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'dia-diem'])
                        </div>
                    @endif
                    {{-- Badge tỉnh thành --}}
                    <span class="dd-card__badge">
                        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'dia-diem'])
                        {{ $dd->TenTinh }}
                    </span>
                </a>

                {{-- Nội dung --}}
                <div class="dd-card__body">
                    <a href="{{ route('quanly.dia-diem.show', $dd) }}" class="dd-card__ten">
                        {{ $dd->TenDD }}
                    </a>
                    <p class="dd-card__mo-ta">
                        {{ $dd->MoTa ? Str::limit($dd->MoTa, 70) : 'Chưa có mô tả.' }}
                    </p>
                    <div class="dd-card__footer">
                        <span class="dd-card__so-hd">
                            {{ $dd->hoat_dongs_count }} hoạt động
                        </span>
                        <div class="dd-card__actions">
                            <a class="icon-btn"
                               href="{{ route('quanly.dia-diem.edit', $dd) }}"
                               title="Sửa">
                                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'sua'])
                            </a>
                            <form method="POST"
                                  action="{{ route('quanly.dia-diem.destroy', $dd) }}"
                                  data-tieu-de="Xóa địa điểm"
                                  data-xac-nhan="Xóa địa điểm &quot;{{ $dd->TenDD }}&quot;? Không thể hoàn tác."
                                  data-nut="Xóa">
                                @csrf
                                @method('DELETE')
                                <button class="icon-btn do" type="submit" title="Xóa">
                                    @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'xoa'])
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        @empty
            <div class="dd-empty">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'trong'])
                <p>Chưa có địa điểm nào{{ request('tu_khoa') || request('tinh') ? ' khớp với bộ lọc' : '' }}.</p>
            </div>
        @endforelse
    </div>

    @include('quan-ly.thanh-phan.phan-trang', ['dsTrang' => $diaDiems, 'donVi' => 'địa điểm'])
</section>

@endsection

@push('scripts')
<script>
(function () {
    var form = document.querySelector('form[action*="dia-diem"]');

    document.querySelectorAll('.cus-select').forEach(function (wrap) {
        var btn   = wrap.querySelector('.cus-select__btn');
        var list  = wrap.querySelector('.cus-select__list');
        var label = wrap.querySelector('.cus-select__label');
        var input = wrap.querySelector('input[type="hidden"]');

        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            var isOpen = wrap.hasAttribute('data-open');
            dongTatCa();
            if (!isOpen) { wrap.setAttribute('data-open',''); btn.setAttribute('aria-expanded','true'); }
        });

        list.querySelectorAll('.cus-select__item').forEach(function (item) {
            item.addEventListener('click', function () {
                list.querySelectorAll('.cus-select__item').forEach(function (el) { el.classList.remove('is-selected'); });
                item.classList.add('is-selected');
                label.textContent = item.textContent.trim();
                input.value = item.dataset.value;
                dongTatCa();
                if (form) form.submit();
            });
        });
    });

    function dongTatCa() {
        document.querySelectorAll('.cus-select[data-open]').forEach(function (el) {
            el.removeAttribute('data-open');
            el.querySelector('.cus-select__btn').setAttribute('aria-expanded','false');
        });
    }
    document.addEventListener('click', dongTatCa);
})();
</script>
@endpush

@push('styles')
<style>
    /* ── Custom dropdown ── */
    .cus-select { position: relative; flex: 0 0 auto; }
    .cus-select__btn {
        display: inline-flex; align-items: center; gap: 6px;
        height: 42px; padding: 0 12px;
        background: #fff; border: 1.5px solid var(--vien);
        border-radius: 8px; font-size: 13.5px; color: var(--chu);
        cursor: pointer; white-space: nowrap;
        transition: border-color .15s; min-width: 160px;
    }
    .cus-select__btn svg { width: 15px; height: 15px; color: var(--chu-phu); flex-shrink: 0; transition: transform .2s; }
    .cus-select__btn:hover,
    .cus-select[data-open] .cus-select__btn { border-color: var(--do); }
    .cus-select[data-open] .cus-select__btn svg { transform: rotate(180deg); }
    .cus-select__label { flex: 1; overflow: hidden; text-overflow: ellipsis; }
    .cus-select__list {
        display: none; position: absolute; top: calc(100% + 5px); left: 0;
        min-width: 100%; max-height: 260px; overflow-y: auto;
        background: var(--kem); border: 1.5px solid var(--vien);
        border-radius: 10px; box-shadow: 0 8px 24px rgba(43,26,24,.13);
        z-index: 300; padding: 5px; list-style: none; margin: 0;
    }
    .cus-select[data-open] .cus-select__list { display: block; }
    .cus-select__item {
        padding: 9px 13px; font-size: 13.5px; color: var(--chu);
        border-radius: 7px; cursor: pointer;
        transition: background .12s, color .12s; white-space: nowrap;
    }
    .cus-select__item:hover { background: var(--do-nhat); color: var(--do); }
    .cus-select__item.is-selected { background: var(--do); color: #fff; font-weight: 600; }
    .cus-select__item.is-selected:hover { background: var(--do-dam); }
    /* Lưới card địa điểm */
    .dd-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 18px;
        padding: 20px;
    }

    /* Card */
    .dd-card {
        border: 1.5px solid var(--vien);
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
        transition: box-shadow .2s, transform .2s;
    }
    .dd-card:hover {
        box-shadow: 0 6px 20px rgba(43,26,24,.12);
        transform: translateY(-2px);
    }

    /* Ảnh */
    .dd-card__img-wrap {
        position: relative;
        display: block;
        height: 148px;
        overflow: hidden;
        background: linear-gradient(135deg, #7f0e12 0%, #b3141b 50%, #d4a017 100%);
        text-decoration: none;
    }
    .dd-card__img {
        width: 100%; height: 100%;
        object-fit: cover;
        transition: transform .3s;
    }
    .dd-card:hover .dd-card__img { transform: scale(1.04); }

    /* Placeholder khi không có ảnh */
    .dd-card__no-img {
        width: 100%; height: 100%;
        display: grid; place-items: center;
        opacity: .25;
    }
    .dd-card__no-img svg { width: 48px; height: 48px; color: #fff; }

    /* Badge tỉnh */
    .dd-card__badge {
        position: absolute; top: 10px; left: 10px;
        display: inline-flex; align-items: center; gap: 5px;
        background: rgba(43,26,24,.65);
        backdrop-filter: blur(4px);
        color: #fff;
        font-size: 12px; font-weight: 600;
        padding: 4px 10px;
        border-radius: 20px;
    }
    .dd-card__badge svg { width: 11px; height: 11px; color: #fff; }

    /* Body */
    .dd-card__body { padding: 14px; }
    .dd-card__ten {
        display: block;
        font-size: 14.5px; font-weight: 700;
        color: var(--chu);
        text-decoration: none;
        margin-bottom: 6px;
        line-height: 1.4;
    }
    .dd-card__ten:hover { color: var(--do); }
    .dd-card__mo-ta {
        font-size: 12.5px; color: var(--chu-phu);
        line-height: 1.55; margin: 0 0 12px;
        min-height: 38px;
    }

    /* Footer card */
    .dd-card__footer {
        display: flex; align-items: center;
        justify-content: space-between;
        padding-top: 10px;
        border-top: 1px solid var(--vien);
    }
    .dd-card__so-hd {
        font-size: 12.5px; color: var(--chu-phu); font-weight: 500;
    }
    .dd-card__actions { display: flex; gap: 4px; }

    /* Empty state */
    .dd-empty {
        grid-column: 1/-1;
        display: flex; flex-direction: column; align-items: center;
        gap: 10px; padding: 48px 24px;
        color: var(--chu-phu); font-size: 14px;
    }
    .dd-empty svg { width: 36px; height: 36px; opacity: .4; }
</style>
@endpush
