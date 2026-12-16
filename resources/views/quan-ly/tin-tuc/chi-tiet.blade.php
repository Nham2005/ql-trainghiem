@extends('giao-dien.quan-ly')

@section('title', $tinTuc->TenTT)

@section('content')
    <div class="page-head">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('manager.dashboard') }}">Quản lý</a><span>›</span>
                <a href="{{ route('quanly.danh-muc-tin-tuc.index') }}">Tin tức</a><span>›</span>
                <a href="{{ route('quanly.tin-tuc.index') }}">Bài viết</a><span>›</span>
                <span class="hien-tai">{{ \Illuminate\Support\Str::limit($tinTuc->TenTT, 50) }}</span>
            </div>
            <h1>Xem bài viết</h1>
        </div>
        <div class="thao-tac">
            <a class="btn btn-light" href="{{ route('quanly.tin-tuc.index') }}">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'quay-lai']) Danh sách
            </a>
            <form method="POST" action="{{ route('quanly.tin-tuc.destroy', $tinTuc) }}"
                  data-tieu-de="Xóa bài viết" data-nut="Xóa bài"
                  data-xac-nhan="Xóa bài “{{ $tinTuc->TenTT }}”? Bài sẽ không còn hiển thị cho khách và không thể khôi phục.">
                @csrf
                @method('DELETE')
                <button class="btn btn-light" type="submit" style="color: #c62828;">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'xoa']) Xóa</button>
            </form>
            <a class="btn btn-primary" href="{{ route('quanly.tin-tuc.edit', $tinTuc) }}">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'sua']) Sửa bài
            </a>
        </div>
    </div>

    <div class="chia-cot">
        <section class="card">
            <article class="card-body xem-truoc-bai">
                <a class="tag-so" style="text-decoration: none;" href="{{ route('quanly.tin-tuc.index', ['MaDM' => $tinTuc->MaDM]) }}">{{ $tinTuc->danhMuc?->TenDM }}</a>
                <h2>{{ $tinTuc->TenTT }}</h2>
                <p class="nho">{{ $tinTuc->NgayTao?->format('d/m/Y H:i') }} · {{ $tinTuc->nhanVien?->HoTen ?? 'Không rõ người đăng' }}</p>
                @if ($tinTuc->HinhAnh)
                    <img src="{{ asset('storage/' . $tinTuc->HinhAnh) }}" alt="{{ $tinTuc->TenTT }}">
                @endif
                <div class="noi-dung-bai">
                    @foreach (preg_split('/\R+/', trim($tinTuc->NoiDung)) as $doan)
                        <p>{{ $doan }}</p>
                    @endforeach
                </div>
            </article>
        </section>

        <div style="display: grid; gap: 20px;">
            <section class="card">
                <div class="card-body">
                    <h2 class="card-title">Thông tin bài</h2>
                    <dl class="o-thong-tin" style="grid-template-columns: 1fr; margin: 0;">
                        <div><dt>Mã bài</dt><dd>TT{{ str_pad($tinTuc->MaTT, 3, '0', STR_PAD_LEFT) }}</dd></div>
                        <div><dt>Danh mục</dt><dd>{{ $tinTuc->danhMuc?->TenDM }}</dd></div>
                        <div><dt>Người đăng</dt><dd>{{ $tinTuc->nhanVien?->HoTen ?? '—' }}</dd></div>
                        <div><dt>Ngày đăng</dt><dd>{{ $tinTuc->NgayTao?->format('d/m/Y H:i') }}</dd></div>
                        <div><dt>Độ dài</dt><dd>{{ number_format(mb_strlen($tinTuc->NoiDung), 0, ',', '.') }} ký tự</dd></div>
                    </dl>
                </div>
            </section>

            <section class="card">
                <div class="card-body">
                    <h2 class="card-title">Cùng danh mục</h2>
                    @forelse ($cungDanhMuc as $bai)
                        <a class="nguoi bai-viet-dong" href="{{ route('quanly.tin-tuc.show', $bai) }}" style="margin-bottom: 12px;">
                            @if ($bai->HinhAnh)
                                <img class="anh-bia-nho" src="{{ asset('storage/' . $bai->HinhAnh) }}" alt="">
                            @else
                                <span class="anh-bia-nho trong">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'anh'])</span>
                            @endif
                            <span><strong>{{ $bai->TenTT }}</strong><span class="nho">{{ $bai->NgayTao?->format('d/m/Y') }}</span></span>
                        </a>
                    @empty
                        <p class="nho" style="margin: 0;">Chưa có bài nào khác trong danh mục này.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
@endsection
