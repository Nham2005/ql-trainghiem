{{-- Form dùng chung cho Viết bài mới và Sửa bài (giống form.blade.php của LAB 05), theo mockup B16 --}}
@extends('giao-dien.quan-ly')

@section('title', $tinTuc ? 'Sửa bài viết' : 'Viết bài mới')

@php
    $nguoiDang = $tinTuc?->nhanVien ?? Auth::guard('staff')->user();
    $coAnh = $tinTuc?->HinhAnh && Storage::disk('public')->exists($tinTuc->HinhAnh);
@endphp

@section('content')
    <form method="POST" enctype="multipart/form-data" id="form-bai-viet"
          action="{{ $tinTuc ? route('quanly.tin-tuc.update', $tinTuc) : route('quanly.tin-tuc.store') }}">
        @csrf
        @if ($tinTuc)
            @method('PUT')
        @endif

        <div class="page-head">
            <div>
                <div class="breadcrumb">
                    <a href="{{ route('manager.dashboard') }}">Quản lý</a><span>›</span>
                    <a href="{{ route('quanly.danh-muc-tin-tuc.index') }}">Tin tức</a><span>›</span>
                    <a href="{{ route('quanly.tin-tuc.index') }}">Bài viết</a><span>›</span>
                    @if ($tinTuc)
                        <a href="{{ route('quanly.tin-tuc.show', $tinTuc) }}">{{ \Illuminate\Support\Str::limit($tinTuc->TenTT, 40) }}</a><span>›</span>
                        <span class="hien-tai">Sửa</span>
                    @else
                        <span class="hien-tai">Viết bài mới</span>
                    @endif
                </div>
                <h1>{{ $tinTuc ? 'Sửa bài viết' : 'Viết bài mới' }}</h1>
            </div>
            <div class="thao-tac">
                <a class="btn btn-light" href="{{ $tinTuc ? route('quanly.tin-tuc.show', $tinTuc) : route('quanly.tin-tuc.index') }}">Hủy</a>
                <button class="btn btn-light" type="button" id="nut-xem-truoc">
                    @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'xem']) <span>Xem trước</span>
                </button>
                <button class="btn btn-primary" type="submit">
                    @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => $tinTuc ? 'luu' : 'gui']) {{ $tinTuc ? 'Lưu thay đổi' : 'Đăng bài' }}
                </button>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert error" style="margin-bottom: 20px;">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'canh-bao'])
                <p>Vui lòng kiểm tra lại các thông tin được đánh dấu bên dưới.</p>
            </div>
        @endif

        <div class="chia-cot">
            {{-- Cột trái: tiêu đề + nội dung (hoặc khung xem trước) --}}
            <section class="card">
                <div class="card-body" id="khung-soan">
                    <div class="field">
                        <label for="TenTT">Tiêu đề bài viết <span class="bat-buoc">*</span></label>
                        <input id="TenTT" name="TenTT" type="text" maxlength="200" required
                               @class(['input', 'is-invalid' => $errors->has('TenTT')])
                               value="{{ old('TenTT', $tinTuc?->TenTT) }}" placeholder="VD: Lễ hội làng nghề Bát Tràng 2026 sắp diễn ra">
                        @error('TenTT') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field" style="margin-top: 18px;">
                        <label for="NoiDung">Nội dung <span class="bat-buoc">*</span></label>
                        <textarea id="NoiDung" name="NoiDung" rows="18" required data-dem="dem-noi-dung"
                                  @class(['is-invalid' => $errors->has('NoiDung')])
                                  placeholder="Viết nội dung bài. Mỗi đoạn cách nhau một dòng trống.">{{ old('NoiDung', $tinTuc?->NoiDung) }}</textarea>
                        <p class="hint" style="margin: 0;">
                            Mỗi lần xuống dòng là một đoạn mới. Đã viết <b id="dem-noi-dung">0</b> ký tự.
                        </p>
                        @error('NoiDung') <span class="error">{{ $message }}</span> @enderror
                    </div>
                </div>

                {{-- Xem trước: hiển thị bài gần giống trang tin tức của khách --}}
                <article class="card-body xem-truoc-bai" id="khung-xem-truoc" hidden>
                    <span class="tag-so" id="xt-danh-muc"></span>
                    <h2 id="xt-tieu-de"></h2>
                    <p class="nho" id="xt-ngay"></p>
                    <img id="xt-anh" alt="" hidden>
                    <div class="noi-dung-bai" id="xt-noi-dung"></div>
                </article>
            </section>

            {{-- Cột phải: thiết lập + ảnh bìa --}}
            <div style="display: grid; gap: 20px; position: sticky; top: 88px;">
                <section class="card">
                    <div class="card-body">
                        <h2 class="card-title">Thiết lập</h2>

                        <div class="field">
                            <label for="MaDM">Danh mục tin <span class="bat-buoc">*</span></label>
                            <select id="MaDM" name="MaDM" required @class(['is-invalid' => $errors->has('MaDM')])>
                                <option value="">Chọn danh mục...</option>
                                @foreach ($danhMucs as $dm)
                                    <option value="{{ $dm->MaDM }}" @selected(old('MaDM', $tinTuc?->MaDM ?? $maDMChon) == $dm->MaDM)>{{ $dm->TenDM }}</option>
                                @endforeach
                            </select>
                            @error('MaDM') <span class="error">{{ $message }}</span> @enderror
                        </div>

                        <div class="field" style="margin-top: 16px;">
                            <label for="NgayTao">Ngày đăng <span class="bat-buoc">*</span></label>
                            <input id="NgayTao" name="NgayTao" type="datetime-local" required
                                   @class(['input', 'is-invalid' => $errors->has('NgayTao')])
                                   value="{{ old('NgayTao', ($tinTuc?->NgayTao ?? now())->format('Y-m-d\TH:i')) }}">
                            @error('NgayTao') <span class="error">{{ $message }}</span> @enderror
                        </div>

                        <div class="nguoi-dang">
                            <span class="nho">Người đăng</span>
                            <span class="nguoi">
                                <span class="avatar be" style="background: #b8860b;">{{ mb_strtoupper(mb_substr($nguoiDang?->HoTen ?? '?', 0, 1)) }}</span>
                                <strong>{{ $nguoiDang?->HoTen }}</strong>
                            </span>
                        </div>
                    </div>
                </section>

                <section class="card">
                    <div class="card-body">
                        <span class="label" style="display: block; margin-bottom: 10px; font-size: 13.5px; font-weight: 600;">Ảnh bìa</span>
                        <label class="vung-tha-anh" id="vung-tha-anh" for="HinhAnh">
                            <img id="anh-bia" @if ($coAnh) src="{{ asset('storage/' . $tinTuc->HinhAnh) }}" @else hidden @endif alt="Ảnh bìa">
                            <span class="goi-y" @if ($coAnh) hidden @endif>
                                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'anh'])
                                <span><b>Chọn ảnh</b> hoặc kéo thả vào đây</span>
                                <small>JPG, PNG, WEBP · tối đa 2MB</small>
                            </span>
                        </label>
                        <input id="HinhAnh" name="HinhAnh" type="file" accept=".jpg,.jpeg,.png,.webp" hidden>
                        @if ($coAnh)
                            <label style="display: flex; align-items: center; gap: 8px; margin-top: 10px; font-size: 13px;">
                                <input type="checkbox" name="XoaAnh" value="1" style="accent-color: #b3141b;"> Xóa ảnh bìa hiện tại
                            </label>
                        @endif
                        @error('HinhAnh') <span class="error">{{ $message }}</span> @enderror
                    </div>
                </section>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        (() => {
            const $ = (id) => document.getElementById(id);
            const oAnh = $('HinhAnh');
            const vung = $('vung-tha-anh');

            // Hiện ảnh bìa vừa chọn
            const hienAnh = (tep) => {
                if (!tep) return;
                $('anh-bia').src = URL.createObjectURL(tep);
                $('anh-bia').hidden = false;
                vung.querySelector('.goi-y').hidden = true;
            };
            oAnh.addEventListener('change', () => hienAnh(oAnh.files[0]));

            // Kéo thả ảnh vào khung
            ['dragenter', 'dragover'].forEach((ev) => vung.addEventListener(ev, (e) => { e.preventDefault(); vung.classList.add('dang-keo'); }));
            ['dragleave', 'drop'].forEach((ev) => vung.addEventListener(ev, (e) => { e.preventDefault(); vung.classList.remove('dang-keo'); }));
            vung.addEventListener('drop', (e) => {
                if (!e.dataTransfer.files.length) return;
                oAnh.files = e.dataTransfer.files;
                hienAnh(oAnh.files[0]);
            });

            // Đếm ký tự nội dung
            const noiDung = $('NoiDung');
            const dem = () => $('dem-noi-dung').textContent = noiDung.value.length.toLocaleString('vi-VN');
            noiDung.addEventListener('input', dem);
            dem();

            // Xem trước / quay lại soạn
            let dangXem = false;
            $('nut-xem-truoc').addEventListener('click', () => {
                dangXem = !dangXem;
                if (dangXem) {
                    const chon = $('MaDM').selectedOptions[0];
                    $('xt-danh-muc').textContent = chon && chon.value ? chon.text : 'Chưa chọn danh mục';
                    $('xt-tieu-de').textContent = $('TenTT').value || '(Chưa có tiêu đề)';
                    // "2026-12-10T16:32" -> "10/12/2026 16:32"
                    const [ngay, gio] = $('NgayTao').value.split('T');
                    $('xt-ngay').textContent = ngay ? ngay.split('-').reverse().join('/') + ' ' + gio : '';
                    $('xt-anh').hidden = $('anh-bia').hidden;
                    $('xt-anh').src = $('anh-bia').src;
                    const khung = $('xt-noi-dung');
                    khung.innerHTML = '';
                    noiDung.value.split(/\n+/).filter((d) => d.trim()).forEach((doan) => {
                        const p = document.createElement('p');
                        p.textContent = doan;
                        khung.appendChild(p);
                    });
                }
                $('khung-soan').hidden = dangXem;
                $('khung-xem-truoc').hidden = !dangXem;
                $('nut-xem-truoc').querySelector('span').textContent = dangXem ? 'Quay lại soạn' : 'Xem trước';
            });
        })();
    </script>
@endpush
