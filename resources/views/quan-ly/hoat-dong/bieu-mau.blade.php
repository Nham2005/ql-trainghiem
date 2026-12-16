{{-- Form dùng chung cho thêm và sửa hoạt động trải nghiệm --}}
@extends('giao-dien.quan-ly')

@section('title', $hoatDong ? 'Sửa hoạt động' : 'Thêm hoạt động')

@section('content')
    @php
        $coAnh = $hoatDong?->HinhAnh && Storage::disk('public')->exists($hoatDong->HinhAnh);
        // Giá DECIMAL(12,2) -> hiện số nguyên cho gọn (450000 thay vì 450000.00)
        $soTien = fn ($v) => $v === null ? null : (int) $v;
    @endphp

    <div class="page-head">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('manager.dashboard') }}">Quản lý</a><span>›</span>
                <a href="{{ route('quanly.hoat-dong.index') }}">Hoạt động trải nghiệm</a><span>›</span>
                <span class="hien-tai">{{ $hoatDong ? 'Sửa' : 'Thêm mới' }}</span>
            </div>
            <h1>{{ $hoatDong ? 'Sửa hoạt động trải nghiệm' : 'Thêm hoạt động trải nghiệm' }}</h1>
        </div>
    </div>

    <section class="card" style="max-width: 960px;">
        <div class="card-body">
            @if ($errors->any())
                <div class="alert error" style="margin-bottom: 20px;">
                    @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'canh-bao'])
                    <p>Vui lòng kiểm tra lại các thông tin được đánh dấu bên dưới.</p>
                </div>
            @endif

            <form method="POST" enctype="multipart/form-data"
                  action="{{ $hoatDong ? route('quanly.hoat-dong.update', $hoatDong) : route('quanly.hoat-dong.store') }}">
                @csrf
                @if ($hoatDong)
                    @method('PUT')
                @endif

                <div class="form-grid">
                    <div class="field full">
                        <label for="TenTN">Tên hoạt động <span class="bat-buoc">*</span></label>
                        <input id="TenTN" name="TenTN" type="text" maxlength="200" required
                               @class(['input', 'is-invalid' => $errors->has('TenTN')])
                               value="{{ old('TenTN', $hoatDong?->TenTN) }}" placeholder="VD: Làm gốm Bát Tràng">
                        @error('TenTN') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="MaDM">Danh mục <span class="bat-buoc">*</span></label>
                        <select id="MaDM" name="MaDM" required @class(['is-invalid' => $errors->has('MaDM')])>
                            <option value="">Chọn danh mục...</option>
                            @foreach ($danhMucs as $dm)
                                <option value="{{ $dm->MaDM }}" @selected(old('MaDM', $hoatDong?->MaDM ?? $maDMChon) == $dm->MaDM)>{{ $dm->TenDM }}</option>
                            @endforeach
                        </select>
                        @error('MaDM') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="MaDD">Địa điểm <span class="bat-buoc">*</span></label>
                        <select id="MaDD" name="MaDD" required @class(['is-invalid' => $errors->has('MaDD')])>
                            <option value="">Chọn địa điểm...</option>
                            @foreach ($diaDiems as $dd)
                                <option value="{{ $dd->MaDD }}" @selected(old('MaDD', $hoatDong?->MaDD) == $dd->MaDD)>{{ $dd->TenDD }} ({{ $dd->TenTinh }})</option>
                            @endforeach
                        </select>
                        @error('MaDD') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="GiaNguoiLon">Giá vé người lớn <span class="bat-buoc">*</span></label>
                        <div class="input-addon">
                            <input id="GiaNguoiLon" name="GiaNguoiLon" type="number" min="1000" step="1000" required
                                   @class(['input', 'is-invalid' => $errors->has('GiaNguoiLon')])
                                   value="{{ old('GiaNguoiLon', $soTien($hoatDong?->GiaNguoiLon)) }}" placeholder="450000">
                            <span class="addon">đ</span>
                        </div>
                        @error('GiaNguoiLon') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="GiaTreEm">Giá vé trẻ em <span class="bat-buoc">*</span></label>
                        <div class="input-addon">
                            <input id="GiaTreEm" name="GiaTreEm" type="number" min="0" step="1000" required
                                   @class(['input', 'is-invalid' => $errors->has('GiaTreEm')])
                                   value="{{ old('GiaTreEm', $soTien($hoatDong?->GiaTreEm)) }}" placeholder="300000">
                            <span class="addon">đ</span>
                        </div>
                        <span class="hint">Nhập 0 nếu trẻ em được miễn phí.</span>
                        @error('GiaTreEm') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="ThoiLuong">Thời lượng <span class="bat-buoc">*</span></label>
                        <div class="input-addon">
                            <input id="ThoiLuong" name="ThoiLuong" type="number" min="15" max="1440" step="5" required
                                   @class(['input', 'is-invalid' => $errors->has('ThoiLuong')])
                                   value="{{ old('ThoiLuong', $hoatDong?->ThoiLuong) }}" placeholder="180">
                            <span class="addon">phút</span>
                        </div>
                        @error('ThoiLuong') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <span class="label">Thời gian mở bán (không bắt buộc)</span>
                        <div style="display: flex; gap: 8px;">
                            <input id="NgayBD" name="NgayBD" type="date" aria-label="Từ ngày"
                                   @class(['input', 'is-invalid' => $errors->has('NgayBD')])
                                   value="{{ old('NgayBD', $hoatDong?->NgayBD?->format('Y-m-d')) }}">
                            <input id="NgayKT" name="NgayKT" type="date" aria-label="Đến ngày"
                                   @class(['input', 'is-invalid' => $errors->has('NgayKT')])
                                   value="{{ old('NgayKT', $hoatDong?->NgayKT?->format('Y-m-d')) }}">
                        </div>
                        @error('NgayBD') <span class="error">{{ $message }}</span> @enderror
                        @error('NgayKT') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field full">
                        <label for="MoTa">Mô tả <span class="bat-buoc">*</span></label>
                        <textarea id="MoTa" name="MoTa" rows="7" required
                                  @class(['is-invalid' => $errors->has('MoTa')])
                                  placeholder="Giới thiệu hoạt động, lịch trình, khách sẽ được làm gì, mang về gì...">{{ old('MoTa', $hoatDong?->MoTa) }}</textarea>
                        @error('MoTa') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field full">
                        <span class="label">Ảnh đại diện</span>
                        <label class="vung-tha-anh" id="vung-tha-anh" for="HinhAnh">
                            <img id="anh-xem" @if ($coAnh) src="{{ asset('storage/' . $hoatDong->HinhAnh) }}" @else hidden @endif alt="Ảnh hoạt động">
                            <span class="goi-y" @if ($coAnh) hidden @endif>
                                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'anh'])
                                <span><b>Chọn ảnh</b> hoặc kéo thả vào đây</span>
                                <small>JPG, PNG, WEBP · tối đa 2MB</small>
                            </span>
                        </label>
                        <input id="HinhAnh" name="HinhAnh" type="file" accept=".jpg,.jpeg,.png,.webp" hidden>
                        @if ($coAnh)
                            <label style="display: flex; align-items: center; gap: 8px; margin-top: 10px; font-size: 13px;">
                                <input type="checkbox" name="XoaAnh" value="1" style="accent-color: #b3141b;"> Xóa ảnh hiện tại
                            </label>
                        @endif
                        @error('HinhAnh') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="full">
                        <div class="alert info">
                            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'thong-tin'])
                            <p>
                                @if ($hoatDong)
                                    Trạng thái hiện tại: <strong style="display: inline;">{{ $hoatDong->TrangThai }}</strong>. Đổi bằng nút Tạm ngưng / Mở bán lại.
                                    Giá mới chỉ áp dụng cho đơn đặt sau khi lưu, đơn cũ giữ nguyên giá lúc đặt.
                                @else
                                    Hoạt động mới sẽ ở trạng thái <strong style="display: inline;">Đang mở</strong>. Sau khi thêm, tạo các ca trong mục Lịch tổ chức để khách đặt được.
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <a class="btn btn-light" href="{{ $hoatDong ? route('quanly.hoat-dong.show', $hoatDong) : route('quanly.hoat-dong.index') }}">Hủy</a>
                    <button class="btn btn-primary" type="submit">
                        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'luu'])
                        {{ $hoatDong ? 'Lưu thay đổi' : 'Thêm hoạt động' }}
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (() => {
            const oAnh = document.getElementById('HinhAnh');
            const vung = document.getElementById('vung-tha-anh');
            const anh = document.getElementById('anh-xem');

            const hienAnh = (tep) => {
                if (!tep) return;
                anh.src = URL.createObjectURL(tep);
                anh.hidden = false;
                vung.querySelector('.goi-y').hidden = true;
            };
            oAnh.addEventListener('change', () => hienAnh(oAnh.files[0]));

            ['dragenter', 'dragover'].forEach((ev) => vung.addEventListener(ev, (e) => { e.preventDefault(); vung.classList.add('dang-keo'); }));
            ['dragleave', 'drop'].forEach((ev) => vung.addEventListener(ev, (e) => { e.preventDefault(); vung.classList.remove('dang-keo'); }));
            vung.addEventListener('drop', (e) => {
                if (!e.dataTransfer.files.length) return;
                oAnh.files = e.dataTransfer.files;
                hienAnh(oAnh.files[0]);
            });
        })();
    </script>
@endpush
