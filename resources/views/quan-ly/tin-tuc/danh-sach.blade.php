@extends('giao-dien.quan-ly')

@section('title', 'Bài viết tin tức')

@php
    $dangLoc = request()->hasAny(['tu_khoa', 'MaDM', 'MaNV']) && (request('tu_khoa') || request('MaDM') || request('MaNV'));
@endphp

@section('content')
    <div class="page-head">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('manager.dashboard') }}">Quản lý</a><span>›</span>
                <a href="{{ route('quanly.danh-muc-tin-tuc.index') }}">Tin tức</a><span>›</span>
                <span class="hien-tai">Bài viết</span>
            </div>
            <h1>Bài viết tin tức</h1>
            <p>Các bài hiển thị ở mục Tin tức trên trang khách hàng, mới nhất ở trên.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('quanly.tin-tuc.create', request('MaDM') ? ['MaDM' => request('MaDM')] : []) }}">
            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'them']) Viết bài mới
        </a>
    </div>

    <div class="chia-cot hep">
        {{-- Cột trái: danh sách bài viết --}}
        <section class="card">
            <form method="GET" action="{{ route('quanly.tin-tuc.index') }}" class="toolbar">
                <div class="search">
                    @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'tim'])
                    <input class="input" type="search" name="tu_khoa" value="{{ request('tu_khoa') }}" placeholder="Tìm theo tiêu đề...">
                </div>
                <select class="input chon-loc" name="MaDM" onchange="this.form.submit()" aria-label="Lọc theo danh mục">
                    <option value="">Danh mục: Tất cả</option>
                    @foreach ($danhMucs as $dm)
                        <option value="{{ $dm->MaDM }}" @selected(request('MaDM') == $dm->MaDM)>{{ $dm->TenDM }}</option>
                    @endforeach
                </select>
                <select class="input chon-loc" name="MaNV" onchange="this.form.submit()" aria-label="Lọc theo người đăng">
                    <option value="">Người đăng: Tất cả</option>
                    @foreach ($nguoiDangs as $nv)
                        <option value="{{ $nv->MaNV }}" @selected(request('MaNV') == $nv->MaNV)>{{ $nv->HoTen }}</option>
                    @endforeach
                </select>
                @if ($dangLoc)
                    <a class="btn btn-light" href="{{ route('quanly.tin-tuc.index') }}">Bỏ lọc</a>
                @endif
            </form>

            <div class="table-wrap">
                <table class="table bang-bai">
                    <thead>
                        <tr>
                            <th>Bài viết</th>
                            <th>Danh mục</th>
                            <th>Người đăng</th>
                            <th>Ngày tạo</th>
                            <th class="cot-thao-tac">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($baiViets as $bai)
                            <tr>
                                <td>
                                    <a class="nguoi bai-viet-dong" href="{{ route('quanly.tin-tuc.show', $bai) }}">
                                        @if ($bai->HinhAnh)
                                            <img class="anh-bia-nho" src="{{ asset('storage/' . $bai->HinhAnh) }}" alt="">
                                        @else
                                            <span class="anh-bia-nho trong">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'anh'])</span>
                                        @endif
                                        <strong>{{ $bai->TenTT }}</strong>
                                    </a>
                                </td>
                                <td>
                                    <a class="tag-so" style="text-decoration: none;" href="{{ route('quanly.tin-tuc.index', ['MaDM' => $bai->MaDM]) }}"
                                       title="Lọc bài cùng danh mục">{{ $bai->danhMuc?->TenDM }}</a>
                                </td>
                                <td>
                                    <div class="nguoi">
                                        <span class="avatar be" style="background: {{ $bai->MaNV % 2 ? '#b8860b' : '#2f5c96' }};">
                                            {{ collect(explode(' ', $bai->nhanVien?->HoTen ?? '?'))->map(fn ($c) => mb_substr($c, 0, 1))->slice(-2)->implode('') }}
                                        </span>
                                        <span>{{ $bai->nhanVien?->HoTen ?? '—' }}</span>
                                    </div>
                                </td>
                                <td class="so">{{ $bai->NgayTao?->format('d/m/Y') }}<span class="nho">{{ $bai->NgayTao?->format('H:i') }}</span>
                                    @if ($bai->NgayTao?->isFuture())
                                        <span class="pill vang" title="Khách chỉ thấy bài từ ngày đăng">Hẹn đăng</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="thao-tac">
                                        <a class="icon-btn" href="{{ route('quanly.tin-tuc.show', $bai) }}" title="Xem bài">
                                            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'xem'])
                                        </a>
                                        <a class="icon-btn" href="{{ route('quanly.tin-tuc.edit', $bai) }}" title="Sửa">
                                            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'sua'])
                                        </a>
                                        <form method="POST" action="{{ route('quanly.tin-tuc.destroy', $bai) }}"
                                              data-tieu-de="Xóa bài viết" data-nut="Xóa bài"
                                              data-xac-nhan="Xóa bài “{{ $bai->TenTT }}”? Bài sẽ không còn hiển thị cho khách và không thể khôi phục.">
                                            @csrf
                                            @method('DELETE')
                                            <button class="icon-btn do" type="submit" title="Xóa">
                                                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'xoa'])
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty">
                                    @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'trong'])
                                    {{ $dangLoc ? 'Không có bài viết nào khớp bộ lọc.' : 'Chưa có bài viết nào. Bấm "Viết bài mới" để bắt đầu.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @include('quan-ly.thanh-phan.phan-trang', ['dsTrang' => $baiViets, 'donVi' => 'bài viết'])
        </section>

        {{-- Cột phải: danh mục tin tức (bấm để lọc), thêm nhanh danh mục --}}
        <section class="card">
            <div class="the-dau" style="padding-bottom: 12px;">
                <div><h2>Danh mục tin tức</h2></div>
                <a class="icon-btn" href="{{ route('quanly.danh-muc-tin-tuc.index') }}" title="Quản lý danh mục">
                    @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'danh-muc'])
                </a>
            </div>
            <div class="ds-danh-muc">
                <a href="{{ route('quanly.tin-tuc.index', request()->except(['MaDM', 'page'])) }}" @class(['is-active' => ! request('MaDM')])>
                    <span>Tất cả bài viết</span><small>{{ $danhMucs->sum('tin_tucs_count') }} bài</small>
                </a>
                @foreach ($danhMucs as $dm)
                    <div @class(['dong', 'is-active' => request('MaDM') == $dm->MaDM])>
                        <a href="{{ route('quanly.tin-tuc.index', ['MaDM' => $dm->MaDM] + request()->except(['MaDM', 'page'])) }}">
                            <span>{{ $dm->TenDM }}</span><small>{{ $dm->tin_tucs_count }} bài</small>
                        </a>
                        <a class="icon-btn" href="{{ route('quanly.danh-muc-tin-tuc.show', $dm) }}" title="Mở danh mục (đổi tên, chuyển bài, xóa)">
                            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'sua'])
                        </a>
                    </div>
                @endforeach
            </div>

            <form method="POST" action="{{ route('quanly.danh-muc-tin-tuc.store') }}" class="card-body" style="border-top: 1px solid var(--vien);">
                @csrf
                <div class="field">
                    <label for="TenDM">Thêm danh mục</label>
                    <input id="TenDM" name="TenDM" type="text" maxlength="100" required
                           @class(['input', 'is-invalid' => $errors->has('TenDM')])
                           value="{{ old('TenDM') }}" placeholder="VD: Nghệ nhân">
                    @error('TenDM') <span class="error">{{ $message }}</span> @enderror
                </div>
                <button class="btn btn-outline btn-block" type="submit" style="margin-top: 12px;">Lưu danh mục</button>
            </form>
        </section>
    </div>
@endsection
