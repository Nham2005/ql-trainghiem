@extends('giao-dien.quan-ly')

@section('title', 'Danh mục tin tức')

@section('content')
    <div class="page-head">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('manager.dashboard') }}">Quản lý</a><span>›</span>
                <a href="{{ route('quanly.danh-muc-tin-tuc.index') }}" @class(['hien-tai' => ! $danhMuc])>Danh mục tin tức</a>
                @if ($danhMuc)
                    <span>›</span><span class="hien-tai">Sửa “{{ $danhMuc->TenDM }}”</span>
                @endif
            </div>
            <h1>Danh mục tin tức</h1>
            <p>Phân loại các bài viết hiển thị ở trang Tin tức của khách hàng. Bấm vào tên danh mục để xem các bài viết bên trong.</p>
        </div>
    </div>

    <div class="chia-cot">
        {{-- Cột trái: danh sách --}}
        <section class="card">
            <form method="GET" action="{{ route('quanly.danh-muc-tin-tuc.index') }}" class="toolbar">
                <div class="search">
                    @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'tim'])
                    <input class="input" type="search" name="tu_khoa" value="{{ request('tu_khoa') }}" placeholder="Tìm danh mục...">
                </div>
                <button class="btn btn-light" type="submit">Tìm</button>
                @if (request('tu_khoa'))
                    <a class="btn btn-light" href="{{ route('quanly.danh-muc-tin-tuc.index') }}">Bỏ lọc</a>
                @endif
                <span class="dem">{{ $danhMucs->total() }} danh mục</span>
            </form>

            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Mã</th>
                            <th>Tên danh mục</th>
                            <th>Số bài viết</th>
                            <th>Bài mới nhất</th>
                            <th class="cot-thao-tac">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($danhMucs as $dm)
                            <tr>
                                <td class="ma">DM{{ str_pad($dm->MaDM, 2, '0', STR_PAD_LEFT) }}</td>
                                <td><a href="{{ route('quanly.danh-muc-tin-tuc.show', $dm) }}" style="text-decoration: none;"><strong>{{ $dm->TenDM }}</strong></a></td>
                                <td><span class="tag-so">{{ $dm->tin_tucs_count }} bài viết</span></td>
                                <td class="so">{{ $dm->bai_moi_nhat ? \Carbon\Carbon::parse($dm->bai_moi_nhat)->format('d/m/Y') : '—' }}</td>
                                <td>
                                    <div class="thao-tac">
                                        <a class="icon-btn" href="{{ route('quanly.danh-muc-tin-tuc.show', $dm) }}" title="Xem bài viết trong danh mục">
                                            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'xem'])
                                        </a>
                                        <a class="icon-btn" href="{{ route('quanly.danh-muc-tin-tuc.edit', $dm) }}" title="Sửa">
                                            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'sua'])
                                        </a>
                                        <form method="POST" action="{{ route('quanly.danh-muc-tin-tuc.destroy', $dm) }}"
                                              data-tieu-de="Xóa danh mục tin tức" data-nut="Xóa"
                                              data-xac-nhan="Xóa danh mục “{{ $dm->TenDM }}”? Thao tác này không thể hoàn tác.">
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
                                    Chưa có danh mục nào{{ request('tu_khoa') ? ' khớp với từ khóa tìm kiếm' : '' }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @include('quan-ly.thanh-phan.phan-trang', ['dsTrang' => $danhMucs, 'donVi' => 'danh mục'])
        </section>

        {{-- Cột phải: form thêm / sửa dùng chung (giống form.blade.php của LAB 05) --}}
        <section class="card">
            <div class="card-body">
                <h2 class="card-title">{{ $danhMuc ? 'Sửa danh mục' : 'Thêm danh mục mới' }}</h2>

                <form method="POST"
                      action="{{ $danhMuc ? route('quanly.danh-muc-tin-tuc.update', $danhMuc) : route('quanly.danh-muc-tin-tuc.store') }}">
                    @csrf
                    @if ($danhMuc)
                        @method('PUT')
                    @endif

                    <div class="field">
                        <label for="TenDM">Tên danh mục <span class="bat-buoc">*</span></label>
                        <input id="TenDM" name="TenDM" type="text" maxlength="100" required @if ($danhMuc) autofocus @endif
                               @class(['input', 'is-invalid' => $errors->has('TenDM')])
                               value="{{ old('TenDM', $danhMuc?->TenDM) }}" placeholder="VD: Nghệ nhân">
                        @error('TenDM')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div style="display: grid; gap: 10px; margin-top: 20px;">
                        <button class="btn btn-primary btn-block" type="submit">
                            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => $danhMuc ? 'luu' : 'them'])
                            {{ $danhMuc ? 'Lưu thay đổi' : 'Thêm danh mục' }}
                        </button>
                        @if ($danhMuc)
                            <a class="btn btn-light btn-block" href="{{ route('quanly.danh-muc-tin-tuc.index') }}">Hủy</a>
                        @endif
                    </div>
                </form>

                <div class="alert info" style="margin-top: 20px;">
                    @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'thong-tin'])
                    <p>Danh mục đang có bài viết thì chưa xóa được. Mở danh mục, chuyển các bài viết sang danh mục khác rồi xóa lại.</p>
                </div>
            </div>
        </section>
    </div>
@endsection
