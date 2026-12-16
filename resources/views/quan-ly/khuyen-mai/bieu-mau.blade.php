{{-- Form dùng chung cho tạo và sửa khuyến mãi (giống form.blade.php của LAB 05) --}}
@extends('giao-dien.quan-ly')

@section('title', $khuyenMai ? 'Sửa khuyến mãi' : 'Tạo khuyến mãi')

@php
    $loai = old('LoaiKM', $khuyenMai?->LoaiKM ?? 'Phần trăm');
    $soTien = fn ($giaTri) => $giaTri === null || $giaTri === '' ? '' : (int) $giaTri;
@endphp

@section('content')
    <div class="page-head">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('manager.dashboard') }}">Quản lý</a><span>›</span>
                <a href="{{ route('quanly.khuyen-mai.index') }}">Khuyến mãi</a><span>›</span>
                <span class="hien-tai">{{ $khuyenMai ? $khuyenMai->MaCode : 'Tạo mới' }}</span>
            </div>
            <h1>{{ $khuyenMai ? 'Sửa chương trình khuyến mãi' : 'Tạo chương trình khuyến mãi' }}</h1>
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

            @if ($khuyenMai && $khuyenMai->don_dat_lichs_count > 0)
                <div class="alert info" style="margin-bottom: 20px;">
                    @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'thong-tin'])
                    <p>Mã này đã được dùng cho {{ $khuyenMai->don_dat_lichs_count }} đơn. Thay đổi chỉ áp dụng cho các đơn đặt sau này, không làm đổi số tiền của đơn cũ.</p>
                </div>
            @endif

            <form method="POST" id="form-km"
                  action="{{ $khuyenMai ? route('quanly.khuyen-mai.update', $khuyenMai) : route('quanly.khuyen-mai.store') }}">
                @csrf
                @if ($khuyenMai)
                    @method('PUT')
                @endif

                <div class="form-grid">
                    <div class="field">
                        <label for="MaCode">Mã code <span class="bat-buoc">*</span></label>
                        <div class="input-addon">
                            <input id="MaCode" name="MaCode" type="text" maxlength="20" required
                                   @class(['input', 'co-nut', 'is-invalid' => $errors->has('MaCode')])
                                   value="{{ old('MaCode', $khuyenMai?->MaCode) }}" placeholder="VD: GIANGSINH"
                                   style="text-transform: uppercase; font-weight: 700; letter-spacing: 1px;">
                            <button class="addon-btn" type="button" id="nut-tao-ma">Tạo ngẫu nhiên</button>
                        </div>
                        <span class="hint">Chữ in hoa không dấu và số, khách nhập mã này khi đặt lịch.</span>
                        @error('MaCode')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="TenKM">Tên chương trình <span class="bat-buoc">*</span></label>
                        <input id="TenKM" name="TenKM" type="text" maxlength="150" required
                               @class(['input', 'is-invalid' => $errors->has('TenKM')])
                               value="{{ old('TenKM', $khuyenMai?->TenKM) }}" placeholder="VD: Giáng sinh an lành">
                        @error('TenKM')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field full">
                        <span class="label">Loại giảm giá <span class="bat-buoc">*</span></span>
                        <div class="lua-chon">
                            <label><input type="radio" name="LoaiKM" value="Phần trăm" @checked($loai === 'Phần trăm')> Phần trăm (%)</label>
                            <label><input type="radio" name="LoaiKM" value="Số tiền cố định" @checked($loai === 'Số tiền cố định')> Số tiền cố định</label>
                        </div>
                        @error('LoaiKM')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Chỉ hiện khi chọn "Phần trăm" --}}
                    <div class="field" data-loai="Phần trăm">
                        <label for="PhanTramGiam">Phần trăm giảm <span class="bat-buoc">*</span></label>
                        <div class="input-addon">
                            <input id="PhanTramGiam" name="PhanTramGiam" type="number" min="1" max="100" step="1"
                                   @class(['input', 'is-invalid' => $errors->has('PhanTramGiam')])
                                   value="{{ old('PhanTramGiam', $khuyenMai?->PhanTramGiam) }}" placeholder="10">
                            <span class="addon">%</span>
                        </div>
                        @error('PhanTramGiam')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field" data-loai="Phần trăm">
                        <label for="GiamToiDa">Giảm tối đa</label>
                        <div class="input-addon">
                            <input id="GiamToiDa" name="GiamToiDa" type="number" min="0" step="1000"
                                   @class(['input', 'is-invalid' => $errors->has('GiamToiDa')])
                                   value="{{ old('GiamToiDa', $soTien($khuyenMai?->GiamToiDa)) }}" placeholder="Để trống nếu không giới hạn">
                            <span class="addon">đ</span>
                        </div>
                        @error('GiamToiDa')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Chỉ hiện khi chọn "Số tiền cố định" --}}
                    <div class="field" data-loai="Số tiền cố định">
                        <label for="SoTienGiam">Số tiền giảm <span class="bat-buoc">*</span></label>
                        <div class="input-addon">
                            <input id="SoTienGiam" name="SoTienGiam" type="number" min="1000" step="1000"
                                   @class(['input', 'is-invalid' => $errors->has('SoTienGiam')])
                                   value="{{ old('SoTienGiam', $soTien($khuyenMai?->SoTienGiam)) }}" placeholder="50000">
                            <span class="addon">đ</span>
                        </div>
                        @error('SoTienGiam')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="DonToiThieu">Giá trị đơn tối thiểu <span class="bat-buoc">*</span></label>
                        <div class="input-addon">
                            <input id="DonToiThieu" name="DonToiThieu" type="number" min="0" step="1000" required
                                   @class(['input', 'is-invalid' => $errors->has('DonToiThieu')])
                                   value="{{ old('DonToiThieu', $soTien($khuyenMai?->DonToiThieu) === '' ? 0 : $soTien($khuyenMai?->DonToiThieu)) }}">
                            <span class="addon">đ</span>
                        </div>
                        <span class="hint">Nhập 0 nếu áp dụng cho mọi đơn.</span>
                        @error('DonToiThieu')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="NgayBD">Bắt đầu <span class="bat-buoc">*</span></label>
                        <input id="NgayBD" name="NgayBD" type="datetime-local" required
                               @class(['input', 'is-invalid' => $errors->has('NgayBD')])
                               value="{{ old('NgayBD', $khuyenMai?->NgayBD?->format('Y-m-d\TH:i')) }}">
                        @error('NgayBD')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="NgayKT">Kết thúc <span class="bat-buoc">*</span></label>
                        <input id="NgayKT" name="NgayKT" type="datetime-local" required
                               @class(['input', 'is-invalid' => $errors->has('NgayKT')])
                               value="{{ old('NgayKT', $khuyenMai?->NgayKT?->format('Y-m-d\TH:i')) }}">
                        @error('NgayKT')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="full xem-truoc">
                        <strong>@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'xem']) Xem trước</strong>
                        <span id="xem-truoc">Điền thông tin để xem mô tả khuyến mãi.</span>
                    </div>
                </div>

                <div class="form-actions">
                    <a class="btn btn-light" href="{{ route('quanly.khuyen-mai.index') }}">Hủy</a>
                    <button class="btn btn-primary" type="submit">
                        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'luu'])
                        {{ $khuyenMai ? 'Lưu thay đổi' : 'Lưu khuyến mãi' }}
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        const form = document.getElementById('form-km');
        const giaTri = (ten) => form.elements[ten]?.value ?? '';
        const tien = (so) => Number(so || 0).toLocaleString('vi-VN') + 'đ';
        const ngay = (s) => s ? new Date(s).toLocaleDateString('vi-VN') : '...';

        // Ẩn / hiện ô nhập theo loại khuyến mãi đang chọn
        function capNhatLoai() {
            const loai = giaTri('LoaiKM');
            document.querySelectorAll('[data-loai]').forEach((o) => {
                const hien = o.dataset.loai === loai;
                o.style.display = hien ? '' : 'none';
                o.querySelectorAll('input').forEach((i) => i.disabled = !hien);
            });
        }

        // Câu mô tả xem trước, giống câu khách hàng sẽ thấy
        function capNhatXemTruoc() {
            const ma = giaTri('MaCode').toUpperCase() || '...';
            let giam;
            if (giaTri('LoaiKM') === 'Phần trăm') {
                giam = `giảm ${giaTri('PhanTramGiam') || '...'}%`;
                if (giaTri('GiamToiDa')) giam += ` (tối đa ${tien(giaTri('GiamToiDa'))})`;
            } else {
                giam = `giảm ${giaTri('SoTienGiam') ? tien(giaTri('SoTienGiam')) : '...'}`;
            }
            const don = Number(giaTri('DonToiThieu')) > 0 ? ` cho đơn từ ${tien(giaTri('DonToiThieu'))}` : ' cho mọi đơn';
            document.getElementById('xem-truoc').innerHTML =
                `Nhập <b>${ma.replace(/[<>&"]/g, '')}</b> – ${giam}${don} · ${ngay(giaTri('NgayBD'))} – ${ngay(giaTri('NgayKT'))}`;
        }

        // Tạo mã ngẫu nhiên 8 ký tự
        document.getElementById('nut-tao-ma').addEventListener('click', () => {
            const kyTu = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
            let ma = 'NV';
            for (let i = 0; i < 6; i++) ma += kyTu[Math.floor(Math.random() * kyTu.length)];
            form.elements.MaCode.value = ma;
            capNhatXemTruoc();
        });

        form.addEventListener('input', capNhatXemTruoc);
        form.addEventListener('change', () => { capNhatLoai(); capNhatXemTruoc(); });
        capNhatLoai();
        capNhatXemTruoc();
    </script>
@endpush
