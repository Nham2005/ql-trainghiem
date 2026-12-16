@extends('giao-dien.quan-ly')

@section('title', 'Danh mục trải nghiệm')

@section('content')
    <div class="page-head">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('manager.dashboard') }}">Quản lý</a><span>›</span>
                <a href="{{ route('quanly.danh-muc-trai-nghiem.index') }}" @class(['hien-tai' => ! $danhMuc])>Danh mục trải nghiệm</a>
                @if ($danhMuc)
                    <span>›</span><span class="hien-tai">Sửa “{{ $danhMuc->TenDM }}”</span>
                @endif
            </div>
            <h1>Danh mục trải nghiệm</h1>
            <p>Nhóm các hoạt động trải nghiệm theo loại hình làng nghề. Bấm vào tên danh mục để xem các hoạt động bên trong.</p>
        </div>
    </div>

    <div class="chia-cot">
        {{-- Cột trái: danh sách --}}
        <section class="card">
            <form method="GET" action="{{ route('quanly.danh-muc-trai-nghiem.index') }}" class="toolbar">
                <div class="search">
                    @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'tim'])
                    <input class="input" type="search" name="tu_khoa" value="{{ request('tu_khoa') }}" placeholder="Tìm theo tên hoặc mô tả...">
                </div>
                <button class="btn btn-light" type="submit">Tìm</button>
                @if (request('tu_khoa'))
                    <a class="btn btn-light" href="{{ route('quanly.danh-muc-trai-nghiem.index') }}">Bỏ lọc</a>
                @endif
            </form>

            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Mã</th>
                            <th>Tên danh mục</th>
                            <th>Mô tả</th>
                            <th>Số hoạt động</th>
                            <th class="cot-thao-tac">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($danhMucs as $dm)
                            <tr>
                                <td class="ma">DM{{ str_pad($dm->MaDM, 2, '0', STR_PAD_LEFT) }}</td>
                                <td><a href="{{ route('quanly.danh-muc-trai-nghiem.show', $dm) }}" style="text-decoration: none;"><strong>{{ $dm->TenDM }}</strong></a></td>
                                <td class="rong-ngan"><span class="nho" style="margin: 0;">{{ $dm->MoTa ?: '—' }}</span></td>
                                <td><span class="tag-so">{{ $dm->hoat_dongs_count }} hoạt động</span></td>
                                <td>
                                    <div class="thao-tac">
                                        <a class="icon-btn" href="{{ route('quanly.danh-muc-trai-nghiem.show', $dm) }}" title="Xem hoạt động trong danh mục">
                                            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'xem'])
                                        </a>
                                        <a class="icon-btn" href="{{ route('quanly.danh-muc-trai-nghiem.edit', $dm) }}" title="Sửa">
                                            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'sua'])
                                        </a>
                                        <form method="POST" action="{{ route('quanly.danh-muc-trai-nghiem.destroy', $dm) }}"
                                              data-tieu-de="Xóa danh mục trải nghiệm" data-nut="Xóa"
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

        {{-- Cột phải: form thêm / sửa dùng chung --}}
        <section class="card">
            <div class="card-body">
                <h2 class="card-title">{{ $danhMuc ? 'Sửa danh mục' : 'Thêm danh mục mới' }}</h2>

                <form method="POST"
                      action="{{ $danhMuc ? route('quanly.danh-muc-trai-nghiem.update', $danhMuc) : route('quanly.danh-muc-trai-nghiem.store') }}">
                    @csrf
                    @if ($danhMuc)
                        @method('PUT')
                    @endif

                    <div style="display: grid; gap: 18px;">
                        <div class="field">
                            <label for="TenDM">Tên danh mục <span class="bat-buoc">*</span></label>
                            <input id="TenDM" name="TenDM" type="text" maxlength="100" required @if ($danhMuc) autofocus @endif
                                   @class(['input', 'is-invalid' => $errors->has('TenDM')])
                                   value="{{ old('TenDM', $danhMuc?->TenDM) }}" placeholder="VD: Điêu khắc – Chạm gỗ">
                            @error('TenDM')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="MoTa">Mô tả</label>
                            <textarea id="MoTa" name="MoTa" maxlength="500" data-dem="dem-mo-ta"
                                      @class(['is-invalid' => $errors->has('MoTa')])
                                      placeholder="Giới thiệu ngắn về nhóm trải nghiệm này">{{ old('MoTa', $danhMuc?->MoTa) }}</textarea>
                            <span class="dem-ky-tu"><span id="dem-mo-ta">0</span>/500</span>
                            @error('MoTa')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div style="display: grid; gap: 10px; margin-top: 20px;">
                        <button class="btn btn-primary btn-block" type="submit">
                            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => $danhMuc ? 'luu' : 'them'])
                            {{ $danhMuc ? 'Lưu thay đổi' : 'Thêm danh mục' }}
                        </button>
                        @if ($danhMuc)
                            <a class="btn btn-light btn-block" href="{{ route('quanly.danh-muc-trai-nghiem.index') }}">Hủy</a>
                        @endif
                    </div>
                </form>

                <div class="alert info" style="margin-top: 20px;">
                    @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'thong-tin'])
                    <p>Danh mục đang có hoạt động thì chưa xóa được. Mở danh mục, chuyển các hoạt động sang danh mục khác rồi xóa lại.</p>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        // Đếm số ký tự mô tả
        document.querySelectorAll('[data-dem]').forEach((o) => {
            const dem = document.getElementById(o.dataset.dem);
            const capNhat = () => dem.textContent = o.value.length;
            o.addEventListener('input', capNhat);
            capNhat();
        });
    </script>
@endpush
