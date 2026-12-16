@extends('giao-dien.khach-hang')

@section('title', $tinTuc->TenTT . ' - Nét Việt')

@section('content')
<link rel="stylesheet" href="{{ asset('css/chi-tiet-tin-tuc.css') }}">

@php
    $fileAnhChinh = preg_replace('#^storage/#', '', ltrim($tinTuc->HinhAnh ?? '', '/'));
    $srcAnhChinh  = $fileAnhChinh !== ''
        ? (preg_match('#^https?://#i', $fileAnhChinh) ? $fileAnhChinh : asset('storage/' . $fileAnhChinh))
        : null;
    $tenTacGia    = $tinTuc->nhanVien->HoTen ?? $tinTuc->nhanVien->TenNV ?? 'Ban biên tập';
@endphp

<div class="nv-news-page">
    <div class="nv-news-container" style="padding-top:20px;">
        <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;margin-bottom:18px;">
            <a href="{{ route('tintuc.index') }}"
               style="display:inline-flex;align-items:center;gap:6px;background:#FFFFFF;color:#9E1B1B;border:1px solid rgba(158,27,27,0.25);padding:6px 12px;border-radius:8px;font-size:12px;font-weight:600;">
                <span>←</span>
                <span>Quay lại</span>
            </a>

            <nav class="nv-news-breadcrumb" style="color:#78716C;margin-bottom:0;">
                <a href="{{ url('/') }}">Trang chủ</a>
                <span>›</span>
                <a href="{{ route('tintuc.index') }}">Tin tức</a>
                @if($tinTuc->danhMuc)
                    <span>›</span>
                    <a href="{{ route('tintuc.index', ['danh_muc' => $tinTuc->MaDM]) }}" style="color:#292524;font-weight:600;">
                        {{ $tinTuc->danhMuc->TenDM }}
                    </a>
                @endif
            </nav>
        </div>

        <div class="nv-detail-layout">
            <article class="nv-detail-main nv-detail-article">
                @if($tinTuc->danhMuc)
                    <div style="margin-bottom:10px;">
                        <a href="{{ route('tintuc.index', ['danh_muc' => $tinTuc->MaDM]) }}" class="nv-badge-cat">
                            {{ $tinTuc->danhMuc->TenDM }}
                        </a>
                    </div>
                @endif

                <h1 class="nv-detail-title font-serif">{{ $tinTuc->TenTT }}</h1>

                <div class="nv-detail-meta">
                    <span>{{ !empty($tinTuc->NgayTao) ? \Carbon\Carbon::parse($tinTuc->NgayTao)->format('d/m/Y') : 'Chưa cập nhật dữ liệu' }}</span>
                    <span>{{ $tenTacGia }}</span>
                </div>

                @if($srcAnhChinh)
                    <div class="nv-detail-cover">
                        <img src="{{ $srcAnhChinh }}" alt="{{ $tinTuc->TenTT }}" onerror="this.parentElement.style.display='none'">
                    </div>
                @endif

                <div class="nv-detail-content">
                    @if(!empty($tinTuc->NoiDung))
                        @foreach(preg_split("/\r\n|\n|\r/", trim($tinTuc->NoiDung)) as $doanVan)
                            @if(trim($doanVan) !== '')
                                <p>{{ trim($doanVan) }}</p>
                            @endif
                        @endforeach
                    @else
                        <p style="color:#A8A29E;font-style:italic;">Chưa cập nhật dữ liệu</p>
                    @endif
                </div>

                <div class="nv-detail-share">
                    <span>Chia sẻ:</span>
                    <button type="button"
                            data-nv-copy-link
                            title="Sao chép liên kết"
                            class="nv-share-icon-btn">
                        <i class="fa-solid fa-link" style="font-size:11px;"></i>
                    </button>
                </div>
            </article>

            <aside class="nv-detail-sidebar">
                @if($tinLienQuan->isNotEmpty())
                    <div class="nv-sidebar-box">
                        <h2 class="nv-sidebar-title font-serif">Bài viết liên quan</h2>
                        <div>
                            @foreach($tinLienQuan as $lq)
                                @php
                                    $fileAnhLQ = preg_replace('#^storage/#', '', ltrim($lq->HinhAnh ?? '', '/'));
                                    $srcAnhLQ  = $fileAnhLQ !== ''
                                        ? (preg_match('#^https?://#i', $fileAnhLQ) ? $fileAnhLQ : asset('storage/' . $fileAnhLQ))
                                        : null;
                                @endphp
                                <a href="{{ route('tintuc.chitiet', $lq->MaTT) }}" class="nv-related-item">
                                    <div class="nv-related-thumb">
                                        @if($srcAnhLQ)
                                            <img src="{{ $srcAnhLQ }}" alt="{{ $lq->TenTT }}" onerror="this.style.display='none'">
                                        @endif
                                    </div>
                                    <div style="min-width:0;flex:1;">
                                        <h3 class="nv-related-title font-serif">{{ $lq->TenTT }}</h3>
                                        <div style="display:flex;align-items:center;gap:8px;margin-top:4px;">
                                            @if($lq->danhMuc)
                                                <span style="font-size:10px;font-weight:600;color:#92400E;">
                                                    {{ $lq->danhMuc->TenDM }}
                                                </span>
                                            @endif
                                            @if(!empty($lq->NgayTao))
                                                <span style="font-size:10px;color:#A8A29E;">
                                                    {{ \Carbon\Carbon::parse($lq->NgayTao)->format('d/m/Y') }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </aside>
        </div>
    </div>
</div>

<script src="{{ asset('js/chi-tiet-tin-tuc.js') }}"></script>
@endsection