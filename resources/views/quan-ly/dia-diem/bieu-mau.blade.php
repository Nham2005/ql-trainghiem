@extends('giao-dien.quan-ly')
@section('title', $diaDiem ? 'Sửa địa điểm' : 'Thêm địa điểm')

@section('content')

<div class="page-head">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('manager.dashboard') }}">Quản lý</a><span>›</span>
            <a href="{{ route('quanly.dia-diem.index') }}">Địa điểm</a><span>›</span>
            <span class="hien-tai">{{ $diaDiem ? 'Sửa' : 'Thêm mới' }}</span>
        </div>
        <h1>{{ $diaDiem ? 'Sửa địa điểm' : 'Thêm địa điểm' }}</h1>
    </div>
</div>

<section class="card" style="max-width:760px;">
    <div class="card-body">

        @if ($errors->any())
            <div class="alert error" style="margin-bottom:20px;">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'canh-bao'])
                <p>Vui lòng kiểm tra lại các thông tin được đánh dấu bên dưới.</p>
            </div>
        @endif

        <form method="POST" enctype="multipart/form-data"
              action="{{ $diaDiem
                  ? route('quanly.dia-diem.update', $diaDiem)
                  : route('quanly.dia-diem.store') }}">
            @csrf
            @if ($diaDiem) @method('PUT') @endif

            <div class="form-grid">

                {{-- Hình ảnh --}}
                <div class="field full">
                    <span class="label">Hình ảnh địa điểm</span>
                    <div class="anh-dai-dien">
                        <span class="avatar lon" id="khung-anh"
                              style="background:#eee2d8;border-radius:10px;overflow:hidden;">
                            @if ($diaDiem?->HinhAnh && Storage::disk('public')->exists($diaDiem->HinhAnh))
                                <img src="{{ asset('storage/' . $diaDiem->HinhAnh) }}"
                                     alt="{{ $diaDiem->TenDD }}"
                                     style="width:100%;height:100%;object-fit:cover;">
                            @else
                                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'dia-diem'])
                            @endif
                        </span>
                        <div>
                            <div class="nut-anh">
                                <label class="btn btn-outline btn-sm" for="HinhAnh">
                                    @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'tai-len'])
                                    {{ $diaDiem?->HinhAnh ? 'Tải ảnh mới' : 'Chọn ảnh' }}
                                </label>
                                @if ($diaDiem?->HinhAnh)
                                    <label class="btn btn-light btn-sm" style="font-weight:500;">
                                        <input type="checkbox" name="XoaAnh" value="1"
                                               style="accent-color:#b3141b;">
                                        Xóa ảnh hiện tại
                                    </label>
                                @endif
                            </div>
                            <input id="HinhAnh" name="HinhAnh" type="file"
                                   accept=".jpg,.jpeg,.png,.webp">
                            <p class="hint" style="margin:8px 0 0;">
                                JPG, PNG, WEBP · tối đa 2MB · nên dùng ảnh phong cảnh ngang
                            </p>
                            @error('HinhAnh')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Tên tỉnh --}}
                <div class="field">
                    <label for="TenTinh">Tỉnh / Thành phố <span class="bat-buoc">*</span></label>
                    <input id="TenTinh" name="TenTinh" type="text" maxlength="50" required
                           @class(['input', 'is-invalid' => $errors->has('TenTinh')])
                           value="{{ old('TenTinh', $diaDiem?->TenTinh) }}"
                           placeholder="VD: Hà Nội">
                    @error('TenTinh')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Tên địa điểm --}}
                <div class="field">
                    <label for="TenDD">Tên địa điểm <span class="bat-buoc">*</span></label>
                    <input id="TenDD" name="TenDD" type="text" maxlength="150" required
                           @class(['input', 'is-invalid' => $errors->has('TenDD')])
                           value="{{ old('TenDD', $diaDiem?->TenDD) }}"
                           placeholder="VD: Làng gốm Bát Tràng">
                    @error('TenDD')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Mô tả --}}
                <div class="field full">
                    <label for="MoTa">Mô tả</label>
                    <textarea id="MoTa" name="MoTa" maxlength="1000" rows="4"
                              data-dem="dem-mo-ta"
                              @class(['is-invalid' => $errors->has('MoTa')])
                              placeholder="Giới thiệu về địa điểm này...">{{ old('MoTa', $diaDiem?->MoTa) }}</textarea>
                    <span class="dem-ky-tu"><span id="dem-mo-ta">0</span>/1000</span>
                    @error('MoTa')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="form-actions">
                <a class="btn btn-light"
                   href="{{ $diaDiem
                       ? route('quanly.dia-diem.show', $diaDiem)
                       : route('quanly.dia-diem.index') }}">
                    Hủy
                </a>
                <button class="btn btn-primary" type="submit">
                    @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'luu'])
                    {{ $diaDiem ? 'Lưu thay đổi' : 'Thêm địa điểm' }}
                </button>
            </div>
        </form>
    </div>
</section>

@endsection

@push('scripts')
<script>
    // Xem trước ảnh
    document.getElementById('HinhAnh').addEventListener('change', function (e) {
        const tep = e.target.files[0];
        if (!tep) return;
        const khung = document.getElementById('khung-anh');
        khung.innerHTML = '';
        const anh = document.createElement('img');
        anh.src = URL.createObjectURL(tep);
        anh.style.cssText = 'width:100%;height:100%;object-fit:cover;';
        khung.appendChild(anh);
    });
    // Đếm ký tự mô tả
    document.querySelectorAll('[data-dem]').forEach(function (el) {
        const dem = document.getElementById(el.dataset.dem);
        const capNhat = () => dem.textContent = el.value.length;
        el.addEventListener('input', capNhat);
        capNhat();
    });
</script>
@endpush
