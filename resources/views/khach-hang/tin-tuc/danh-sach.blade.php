@extends('giao-dien.khach-hang')

@section('title', 'Tin tức - Sự kiện - Nét Việt')

@section('content')
<link rel="stylesheet" href="{{ asset('css/chi-tiet-tin-tuc.css') }}?v={{ filemtime(public_path('css/chi-tiet-tin-tuc.css')) }}">

<div class="nv-news-page">
    <section class="nv-news-hero">
        <div class="nv-news-hero-inner">
            <nav class="nv-news-breadcrumb">
                <a href="{{ url('/') }}">Trang chủ</a>
                <span>›</span>
                <span>Tin tức</span>
            </nav>
            <h1 class="nv-news-hero-title font-serif">Tin tức – Sự kiện</h1>
            <p class="nv-news-hero-sub">
                Câu chuyện làng nghề, cẩm nang du lịch văn hóa và các sự kiện sắp diễn ra
            </p>
        </div>
    </section>

    <div class="nv-news-container">
        <div class="nv-news-toolbar">
            <div class="nv-news-cats">
                <a href="{{ route('tintuc.index', array_filter(['tu_khoa' => $tuKhoa])) }}"
                   class="nv-news-cat-pill {{ empty($maDM) ? 'is-active' : '' }}">
                    Tất cả
                </a>

                @foreach($danhSachDanhMuc as $dm)
                    <a href="{{ route('tintuc.index', array_filter(['danh_muc' => $dm->MaDM, 'tu_khoa' => $tuKhoa])) }}"
                       class="nv-news-cat-pill {{ (string) $maDM === (string) $dm->MaDM ? 'is-active' : '' }}">
                        {{ $dm->TenDM }}
                    </a>
                @endforeach
            </div>

            <form action="{{ route('tintuc.index') }}" method="GET" class="nv-news-search-form">
                @if(!empty($maDM))
                    <input type="hidden" name="danh_muc" value="{{ $maDM }}">
                @endif
                <input type="text"
                       name="tu_khoa"
                       value="{{ $tuKhoa }}"
                       placeholder="Tìm bài viết..."
                       class="nv-news-search-input">
                @if($tuKhoa !== '')
                    <a href="{{ route('tintuc.index', array_filter(['danh_muc' => $maDM])) }}"
                       class="nv-news-search-clear">✕</a>
                @endif
            </form>
        </div>

        @if($baiNoiBat)
            @php
                $fileAnhNB = preg_replace('#^storage/#', '', ltrim($baiNoiBat->HinhAnh ?? '', '/'));
                $srcAnhNB  = $fileAnhNB !== ''
                    ? (preg_match('#^https?://#i', $fileAnhNB) ? $fileAnhNB : asset('storage/' . $fileAnhNB))
                    : null;
                $tomTatNB  = \Illuminate\Support\Str::limit(strip_tags($baiNoiBat->NoiDung ?? ''), 150);
            @endphp
            <article class="nv-news-featured">
                <a href="{{ route('tintuc.chitiet', $baiNoiBat->MaTT) }}" class="nv-news-featured-media">
                    @if($srcAnhNB)
                        <img src="{{ $srcAnhNB }}" alt="{{ $baiNoiBat->TenTT }}" onerror="this.style.display='none'">
                    @endif
                </a>
                <div class="nv-news-featured-body">
                    <div class="nv-news-badges">
                        @if($baiNoiBat->danhMuc)
                            <span class="nv-badge-cat">{{ $baiNoiBat->danhMuc->TenDM }}</span>
                        @endif
                        <span class="nv-badge-hot">Nổi bật</span>
                    </div>

                    <a href="{{ route('tintuc.chitiet', $baiNoiBat->MaTT) }}">
                        <h2 class="nv-news-featured-title font-serif">{{ $baiNoiBat->TenTT }}</h2>
                    </a>

                    <p class="nv-news-card-excerpt">
                        {{ $tomTatNB !== '' ? $tomTatNB : 'Chưa cập nhật dữ liệu' }}
                    </p>

                    <div class="nv-news-meta-row">
                        <span>{{ !empty($baiNoiBat->NgayTao) ? \Carbon\Carbon::parse($baiNoiBat->NgayTao)->format('d/m/Y') : 'Chưa cập nhật dữ liệu' }}</span>
                        <span>{{ $baiNoiBat->nhanVien->HoTen ?? $baiNoiBat->nhanVien->TenNV ?? 'Ban biên tập' }}</span>
                    </div>

                    <div>
                        <a href="{{ route('tintuc.chitiet', $baiNoiBat->MaTT) }}" class="nv-btn-primary-red">
                            Đọc bài viết
                        </a>
                    </div>
                </div>
            </article>
        @endif

        @if($danhSachTin->isNotEmpty())
            <div class="nv-news-grid">
                @foreach($danhSachTin as $tin)
                    @php
                        $fileAnh = preg_replace('#^storage/#', '', ltrim($tin->HinhAnh ?? '', '/'));
                        $srcAnh  = $fileAnh !== ''
                            ? (preg_match('#^https?://#i', $fileAnh) ? $fileAnh : asset('storage/' . $fileAnh))
                            : null;
                        $tomTat  = \Illuminate\Support\Str::limit(strip_tags($tin->NoiDung ?? ''), 105);
                    @endphp
                    <article class="nv-news-card">
                        <div>
                            <a href="{{ route('tintuc.chitiet', $tin->MaTT) }}" class="nv-news-card-thumb">
                                @if($srcAnh)
                                    <img src="{{ $srcAnh }}" alt="{{ $tin->TenTT }}" onerror="this.style.display='none'">
                                @endif
                            </a>
                            <div class="nv-news-card-body">
                                <div class="nv-news-badges">
                                    @if($tin->danhMuc)
                                        <span class="nv-badge-cat">{{ $tin->danhMuc->TenDM }}</span>
                                    @endif
                                    <span style="font-size:11px;color:#A8A29E;">
                                        {{ !empty($tin->NgayTao) ? \Carbon\Carbon::parse($tin->NgayTao)->format('d/m/Y') : 'Chưa cập nhật dữ liệu' }}
                                    </span>
                                </div>

                                <a href="{{ route('tintuc.chitiet', $tin->MaTT) }}">
                                    <h3 class="nv-news-card-title font-serif">{{ $tin->TenTT }}</h3>
                                </a>

                                <p class="nv-news-card-excerpt">
                                    {{ $tomTat !== '' ? $tomTat : 'Chưa cập nhật dữ liệu' }}
                                </p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if($danhSachTin->hasPages())
                <div class="nv-news-pagination">
                    @if($danhSachTin->onFirstPage())
                        <span class="nv-page-btn is-disabled">‹</span>
                    @else
                        <a href="{{ $danhSachTin->previousPageUrl() }}" class="nv-page-btn">‹</a>
                    @endif

                    @foreach($danhSachTin->getUrlRange(1, $danhSachTin->lastPage()) as $page => $url)
                        @if($page == $danhSachTin->currentPage())
                            <span class="nv-page-btn is-current">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="nv-page-btn">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if($danhSachTin->hasMorePages())
                        <a href="{{ $danhSachTin->nextPageUrl() }}" class="nv-page-btn">›</a>
                    @else
                        <span class="nv-page-btn is-disabled">›</span>
                    @endif
                </div>
            @endif
        @elseif(!$baiNoiBat)
            <div class="nv-sidebar-box" style="text-align:center;padding:40px 20px;">
                <p style="font-size:13px;color:#78716C;margin-bottom:12px;">Không tìm thấy bài viết nào phù hợp.</p>
                <a href="{{ route('tintuc.index') }}" class="nv-btn-primary-red">Xem tất cả bài viết</a>
            </div>
        @endif
    </div>
</div>

<script src="{{ asset('js/chi-tiet-tin-tuc.js') }}"></script>
@endsection