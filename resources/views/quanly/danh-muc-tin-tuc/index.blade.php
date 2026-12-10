@extends('layouts.quanly')

@section('title', 'Danh mục tin tức')

@section('content')
    <div class="page-head">
        <div>
            <div class="breadcrumb"><a href="{{ route('manager.dashboard') }}">Quản lý</a><span>›</span><span class="hien-tai">Danh mục tin tức</span></div>
            <h1>Danh mục tin tức</h1>
            <p>Phân loại các bài viết tin tức hiển thị trên trang khách hàng.</p>
        </div>
    </div>

    <div class="chia-cot">
        {{-- Cột trái: danh sách --}}
        <section class="card">
            <form method="GET" action="{{ route('quanly.danh-muc-tin-tuc.index') }}" class="toolbar">
                <div class="search">
                    @include('quanly.partials.icon', ['ten' => 'tim'])
                    <input class="input" type="search" name="tu_khoa" value="{{ request('tu_khoa') }}" placeholder="Tìm danh mục...">
                </div>
                <button class="btn btn-light" type="submit">Tìm</button>
                @if (request('tu_khoa'))
                    <a class="btn btn-light" href="{{ route('quanly.danh-muc-tin-tuc.index') }}">Bỏ lọc</a>
                @endif
            </form>

            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Mã</th>
                            <th>Tên danh mục</th>
                            <th>Số bài viết</th>
                            <th class="cot-thao-tac">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($danhMucs as $dm)
                            <tr>
                                <td class="ma">DM{{ str_pad($dm->MaDM, 2, '0', STR_PAD_LEFT) }}</td>
                                <td><strong>{{ $dm->TenDM }}</strong></td>
                                <td><span class="tag-so">{{ $dm->tin_tucs_count }} bài viết</span></td>
                                <td>
                                    <div class="thao-tac">
                                        <a class="icon-btn" href="{{ route('quanly.danh-muc-tin-tuc.edit', $dm) }}" title="Sửa">
                                            @include('quanly.partials.icon', ['ten' => 'sua'])
                                        </a>
                                        <form method="POST" action="{{ route('quanly.danh-muc-tin-tuc.destroy', $dm) }}"
                                              data-hoi="Xóa danh mục “{{ $dm->TenDM }}”? Thao tác này không thể hoàn tác."
                                              onsubmit="return confirm(this.dataset.hoi)">
                                            @csrf
                                            @method('DELETE')
                                            <button class="icon-btn do" type="submit"
                                                    title="{{ $dm->tin_tucs_count > 0 ? 'Đang có bài viết, không thể xóa' : 'Xóa' }}"
                                                    @disabled($dm->tin_tucs_count > 0)>
                                                @include('quanly.partials.icon', ['ten' => 'xoa'])
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty">
                                    @include('quanly.partials.icon', ['ten' => 'trong'])
                                    Chưa có danh mục nào{{ request('tu_khoa') ? ' khớp với từ khóa tìm kiếm' : '' }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @include('quanly.partials.phan-trang', ['dsTrang' => $danhMucs, 'donVi' => 'danh mục'])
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
                        <input id="TenDM" name="TenDM" type="text" maxlength="100" required autofocus
                               @class(['input', 'is-invalid' => $errors->has('TenDM')])
                               value="{{ old('TenDM', $danhMuc?->TenDM) }}" placeholder="VD: Sự kiện làng nghề">
                        @error('TenDM')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div style="display: grid; gap: 10px; margin-top: 20px;">
                        <button class="btn btn-primary btn-block" type="submit">
                            @include('quanly.partials.icon', ['ten' => $danhMuc ? 'luu' : 'them'])
                            {{ $danhMuc ? 'Lưu thay đổi' : 'Thêm danh mục' }}
                        </button>
                        @if ($danhMuc)
                            <a class="btn btn-light btn-block" href="{{ route('quanly.danh-muc-tin-tuc.index') }}">Hủy sửa</a>
                        @endif
                    </div>
                </form>

                <div class="alert warn" style="margin-top: 20px;">
                    @include('quanly.partials.icon', ['ten' => 'canh-bao'])
                    <p>Không thể xóa danh mục đang có bài viết. Hãy chuyển các bài viết sang danh mục khác trước.</p>
                </div>
            </div>
        </section>
    </div>
@endsection
