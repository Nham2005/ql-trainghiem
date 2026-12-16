{{-- Form dùng chung cho thêm và sửa HDV (giống form.blade.php của LAB 05) --}}
@extends('giao-dien.quan-ly')

@section('title', $huongDanVien ? 'Sửa hướng dẫn viên' : 'Thêm hướng dẫn viên')

@section('content')
    <div class="page-head">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('manager.dashboard') }}">Quản lý</a><span>›</span>
                <a href="{{ route('quanly.huong-dan-vien.index') }}">Hướng dẫn viên</a><span>›</span>
                <span class="hien-tai">{{ $huongDanVien ? 'Sửa thông tin' : 'Thêm mới' }}</span>
            </div>
            <h1>{{ $huongDanVien ? 'Sửa thông tin hướng dẫn viên' : 'Thêm hướng dẫn viên' }}</h1>
        </div>
    </div>

    <section class="card" style="max-width: 860px;">
        <div class="card-body">
            @if ($errors->any())
                <div class="alert error" style="margin-bottom: 20px;">
                    @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'canh-bao'])
                    <p>Vui lòng kiểm tra lại các thông tin được đánh dấu bên dưới.</p>
                </div>
            @endif

            <form method="POST" enctype="multipart/form-data"
                  action="{{ $huongDanVien ? route('quanly.huong-dan-vien.update', $huongDanVien) : route('quanly.huong-dan-vien.store') }}">
                @csrf
                @if ($huongDanVien)
                    @method('PUT')
                @endif

                <div class="form-grid">
                    {{-- Ảnh đại diện --}}
                    <div class="field full">
                        <span class="label">Ảnh đại diện</span>
                        <div class="anh-dai-dien">
                            <span class="avatar lon" id="khung-anh" style="background: #b3141b;">
                                @if ($huongDanVien?->HinhAnh && Storage::disk('public')->exists($huongDanVien->HinhAnh))
                                    <img src="{{ asset('storage/' . $huongDanVien->HinhAnh) }}" alt="Ảnh hiện tại">
                                @else
                                    <span id="chu-anh">{{ $huongDanVien ? mb_strtoupper(mb_substr($huongDanVien->TenHDV, 0, 1)) : '+' }}</span>
                                @endif
                            </span>
                            <div>
                                <div class="nut-anh">
                                    <label class="btn btn-outline btn-sm" for="HinhAnh">
                                        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'tai-len']) {{ $huongDanVien?->HinhAnh ? 'Tải ảnh mới' : 'Chọn ảnh' }}
                                    </label>
                                    @if ($huongDanVien?->HinhAnh)
                                        <label class="btn btn-light btn-sm" style="font-weight: 500;">
                                            <input type="checkbox" name="XoaAnh" value="1" style="accent-color: #b3141b;"> Xóa ảnh hiện tại
                                        </label>
                                    @endif
                                </div>
                                <input id="HinhAnh" name="HinhAnh" type="file" accept=".jpg,.jpeg,.png,.webp">
                                <p class="hint" style="margin: 8px 0 0;">JPG, PNG, WEBP · tối đa 2MB · nên dùng ảnh chân dung</p>
                                @error('HinhAnh')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="field full">
                        <label for="TenHDV">Tên hướng dẫn viên <span class="bat-buoc">*</span></label>
                        <input id="TenHDV" name="TenHDV" type="text" maxlength="50" required
                               @class(['input', 'is-invalid' => $errors->has('TenHDV')])
                               value="{{ old('TenHDV', $huongDanVien?->TenHDV) }}" placeholder="VD: Lê Văn Hòa">
                        @error('TenHDV')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="SDT">Số điện thoại <span class="bat-buoc">*</span></label>
                        <input id="SDT" name="SDT" type="tel" maxlength="10" inputmode="numeric" required
                               @class(['input', 'is-invalid' => $errors->has('SDT')])
                               value="{{ old('SDT', $huongDanVien?->SDT) }}" placeholder="0912345678">
                        @error('SDT')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="Email">Email <span class="bat-buoc">*</span></label>
                        <input id="Email" name="Email" type="email" maxlength="100" required
                               @class(['input', 'is-invalid' => $errors->has('Email')])
                               value="{{ old('Email', $huongDanVien?->Email) }}" placeholder="ten@email.com">
                        @error('Email')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field full">
                        <label for="GioiThieu">Giới thiệu (tiểu sử, kinh nghiệm, chuyên môn)</label>
                        <textarea id="GioiThieu" name="GioiThieu" maxlength="1000" data-dem="dem-gioi-thieu"
                                  @class(['is-invalid' => $errors->has('GioiThieu')])
                                  placeholder="VD: Nghệ nhân gốm men lam với 25 năm kinh nghiệm tại làng gốm Bát Tràng...">{{ old('GioiThieu', $huongDanVien?->GioiThieu) }}</textarea>
                        <span class="dem-ky-tu"><span id="dem-gioi-thieu">0</span>/1000</span>
                        @error('GioiThieu')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="full">
                        <div class="alert info">
                            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'thong-tin'])
                            <p>
                                @if ($huongDanVien)
                                    Trạng thái hiện tại: <strong style="display: inline;">{{ $huongDanVien->TrangThai }}</strong>. Đổi trạng thái bằng nút Ngừng hoạt động / Hoạt động lại ở danh sách.
                                @else
                                    Hướng dẫn viên mới sẽ ở trạng thái <strong style="display: inline;">Đang hoạt động</strong>.
                                @endif
                                Việc phân công HDV cho từng ca được thực hiện trong mục Lịch tổ chức.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <a class="btn btn-light" href="{{ $huongDanVien ? route('quanly.huong-dan-vien.show', $huongDanVien) : route('quanly.huong-dan-vien.index') }}">Hủy</a>
                    <button class="btn btn-primary" type="submit">
                        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'luu'])
                        {{ $huongDanVien ? 'Lưu thay đổi' : 'Thêm hướng dẫn viên' }}
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        // Xem trước ảnh vừa chọn
        document.getElementById('HinhAnh').addEventListener('change', (e) => {
            const tep = e.target.files[0];
            if (!tep) return;
            const khung = document.getElementById('khung-anh');
            khung.innerHTML = '';
            const anh = document.createElement('img');
            anh.src = URL.createObjectURL(tep);
            khung.appendChild(anh);
        });

        // Đếm số ký tự giới thiệu
        document.querySelectorAll('[data-dem]').forEach((o) => {
            const dem = document.getElementById(o.dataset.dem);
            const capNhat = () => dem.textContent = o.value.length;
            o.addEventListener('input', capNhat);
            capNhat();
        });
    </script>
@endpush
