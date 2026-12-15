@extends('layouts.nhanvien')

@section('title', 'Chi tiết đối soát hoàn tiền - Đơn #' . $don->MaDon)

@push('styles')
<style>
    .ht-detail-grid { display: grid; grid-template-columns: 1.25fr 1fr; gap: 20px; align-items: start; }
    @media (max-width: 960px) {
        .ht-detail-grid { grid-template-columns: 1fr; }
    }

    .ht-box { padding: 22px 24px; }
    .ht-box-title { font-size: 16.5px; font-weight: 700; color: #2d221e; margin: 0 0 16px; padding-bottom: 12px; border-bottom: 1px solid #f0e6de; display: flex; align-items: center; justify-content: space-between; gap: 10px; }

    .ht-section-sub { font-size: 12.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: #7f0e12; margin: 18px 0 10px; }
    .ht-section-sub:first-of-type { margin-top: 0; }

    .ht-info-list { display: grid; gap: 9px; font-size: 14px; }
    .ht-info-row { display: flex; justify-content: space-between; gap: 16px; padding: 6px 0; border-bottom: 1px dashed #efe5dd; }
    .ht-info-row:last-child { border-bottom: none; }
    .ht-info-label { color: #6e5d56; font-weight: 500; min-width: 155px; }
    .ht-info-val { color: #2d221e; font-weight: 600; text-align: right; }

    .ht-ma-ve { font-family: monospace; font-weight: 700; font-size: 13.5px; padding: 3px 9px; border-radius: 6px; background: #f6efe9; color: #7f0e12; border: 1px solid #e5d8ce; }

    .ht-highlight-money { margin-top: 16px; padding: 14px 16px; border-radius: 10px; background: #fdf6f0; border: 1px solid #e7d3c2; display: flex; justify-content: space-between; align-items: center; gap: 12px; }
    .ht-highlight-money span { font-size: 13.5px; color: #5c4b45; font-weight: 600; }
    .ht-highlight-money strong { font-size: 19px; color: #7f0e12; }

    /* Biểu mẫu xác nhận hoàn tiền */
    .ht-field { margin-bottom: 15px; }
    .ht-field label { display: block; font-size: 13.5px; font-weight: 600; color: #2d221e; margin-bottom: 6px; }
    .ht-field label .sao { color: #b3141b; }
    .ht-input { width: 100%; height: 42px; padding: 0 13px; border: 1.5px solid #d8c8bc; border-radius: 9px; font-size: 14px; font-family: inherit; box-sizing: border-box; background: #fff; }
    .ht-input:focus { outline: none; border-color: #7f0e12; box-shadow: 0 0 0 3px rgba(127, 14, 18, .08); }
    .ht-input-file { width: 100%; padding: 10px 12px; border: 1.5px dashed #d0bfb2; border-radius: 9px; font-size: 13.5px; background: #fdfaf7; box-sizing: border-box; cursor: pointer; }
    .ht-hint { font-size: 12.5px; color: #7a6a64; margin-top: 5px; }
    .ht-err { color: #b3141b; font-size: 12.5px; margin-top: 5px; font-weight: 500; }

    .ht-preview-wrap { margin-top: 12px; display: none; text-align: center; padding: 12px; border-radius: 10px; background: #f8f3ef; border: 1px solid #e5d8ce; }
    .ht-preview-wrap img { max-width: 100%; max-height: 260px; border-radius: 8px; object-fit: contain; }

    .ht-form-actions { margin-top: 20px; padding-top: 16px; border-top: 1px solid #f0e6de; display: flex; justify-content: flex-end; gap: 10px; }
    .ht-form-actions .btn { height: 40px; padding: 0 20px; border-radius: 9px; font-size: 14px; font-weight: 600; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; cursor: pointer; }
</style>
@endpush

@section('content')
    @php
        $gd = $don->hoanTien;
        $choHoan = ($don->TrangThai === 'Chờ hoàn tiền' && $gd === null);
        $soTienMacDinh = (int) round((float) $don->TongTien);
    @endphp

    <div class="page-head">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('employee.dashboard') }}">Nhân viên</a><span>›</span>
                <a href="{{ route('nhanvien.hoan-tien.index') }}">Đối soát hoàn tiền</a><span>›</span>
                <span class="hien-tai">Đơn #{{ $don->MaDon }}</span>
            </div>
            <h1>Chi tiết đơn đối soát hoàn tiền</h1>
        </div>
        <div>
            <a href="{{ route('nhanvien.hoan-tien.index') }}" class="btn btn-light" style="height: 38px; padding: 0 16px; border-radius: 9px; display: inline-flex; align-items: center; text-decoration: none;">
                ‹ Quay lại danh sách
            </a>
        </div>
    </div>

    @if (session('error') || $errors->any())
        <div style="margin-bottom: 16px; padding: 13px 16px; border-radius: 10px; background: #fdecec; border: 1px solid #f5c2c4; color: #9f1218; font-size: 14px;">
            <strong>Không thể xác nhận hoàn tiền:</strong>
            @if (session('error'))
                <div style="margin-top: 4px;">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <ul style="margin: 6px 0 0 18px; padding: 0;">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endif

    <div class="ht-detail-grid">
        {{-- CỘT TRÁI: Chi tiết đơn đặt lịch --}}
        <section class="card ht-box">
            <div class="ht-box-title">
                <span>Thông tin đơn đặt lịch #{{ $don->MaDon }}</span>
                @if ($choHoan)
                    <span class="pill vang">Chờ hoàn tiền</span>
                @elseif ($don->TrangThai === 'Đã hoàn tiền' || $gd)
                    <span class="pill xanh">Đã hoàn tiền</span>
                @else
                    <span class="pill do">{{ $don->TrangThai }}</span>
                @endif
            </div>

            <div class="ht-section-sub">Thông tin vé &amp; thanh toán</div>
            <div class="ht-info-list">
                <div class="ht-info-row">
                    <span class="ht-info-label">Mã vé:</span>
                    <span class="ht-info-val"><span class="ht-ma-ve">{{ $don->MaVe }}</span></span>
                </div>
                <div class="ht-info-row">
                    <span class="ht-info-label">Thời gian đặt đơn:</span>
                    <span class="ht-info-val">{{ $don->ThoiGianDat ? $don->ThoiGianDat->format('H:i d/m/Y') : '—' }}</span>
                </div>
                <div class="ht-info-row">
                    <span class="ht-info-label">Thời gian thanh toán:</span>
                    <span class="ht-info-val">{{ $don->ThoiGianTT ? $don->ThoiGianTT->format('H:i d/m/Y') : '—' }}</span>
                </div>
                <div class="ht-info-row">
                    <span class="ht-info-label">Lý do hủy / hoàn:</span>
                    <span class="ht-info-val" style="color: #b3141b;">{{ $don->LyDoHuy ?: 'Khách hủy đơn trước hạn / Thay đổi lịch' }}</span>
                </div>
            </div>

            <div class="ht-section-sub">Thông tin khách hàng</div>
            <div class="ht-info-list">
                <div class="ht-info-row">
                    <span class="ht-info-label">Họ tên khách hàng:</span>
                    <span class="ht-info-val">{{ $don->khachHang?->HoTen ?? '—' }}</span>
                </div>
                <div class="ht-info-row">
                    <span class="ht-info-label">Số điện thoại:</span>
                    <span class="ht-info-val">{{ $don->khachHang?->SDT ?? '—' }}</span>
                </div>
                <div class="ht-info-row">
                    <span class="ht-info-label">Email:</span>
                    <span class="ht-info-val">{{ $don->khachHang?->Email ?? '—' }}</span>
                </div>
            </div>

            <div class="ht-section-sub">Thông tin trải nghiệm</div>
            <div class="ht-info-list">
                <div class="ht-info-row">
                    <span class="ht-info-label">Hoạt động trải nghiệm:</span>
                    <span class="ht-info-val">{{ $don->lich?->hoatDong?->TenTN ?? '—' }}</span>
                </div>
                <div class="ht-info-row">
                    <span class="ht-info-label">Ngày diễn ra:</span>
                    <span class="ht-info-val">{{ $don->lich?->NgayDienRa?->format('d/m/Y') ?? '—' }}</span>
                </div>
                <div class="ht-info-row">
                    <span class="ht-info-label">Giờ bắt đầu:</span>
                    <span class="ht-info-val">{{ $don->lich?->GioBD ? substr((string) $don->lich->GioBD, 0, 5) : '—' }}</span>
                </div>
                <div class="ht-info-row">
                    <span class="ht-info-label">Số lượng vé:</span>
                    <span class="ht-info-val">
                        {{ (int) $don->SLNguoiLon }} người lớn{{ (int) $don->SLTreEm > 0 ? ', ' . (int) $don->SLTreEm . ' trẻ em' : '' }}
                    </span>
                </div>
            </div>

            <div class="ht-highlight-money">
                <span>Số tiền hoàn trả (100% giá trị đơn):</span>
                <strong>{{ number_format((float) $don->TongTien, 0, ',', '.') }} đ</strong>
            </div>
        </section>

        {{-- CỘT PHẢI: Biểu mẫu xác nhận hoàn tiền HOẶC Chứng từ đã hoàn --}}
        @if ($choHoan)
            <section class="card ht-box">
                <div class="ht-box-title">
                    <span>Biểu mẫu đối soát xác nhận hoàn tiền</span>
                </div>

                <form method="POST"
                      action="{{ route('nhanvien.hoan-tien.xac-nhan', $don->MaDon) }}"
                      enctype="multipart/form-data">
                    @csrf

                    <div class="ht-field">
                        <label for="input-so-tien-hoan">Số tiền hoàn 100% (VNĐ)</label>
                        <input type="text"
                               id="input-so-tien-hoan"
                               class="ht-input"
                               value="{{ number_format((float) $don->TongTien, 0, ',', '.') }} đ"
                               readonly
                               tabindex="-1"
                               style="background: #f6efe9; color: #7f0e12; font-weight: 700; cursor: not-allowed;">
                    </div>

                    <div class="ht-field">
                        <label for="input-ma-gd-hoan">Mã giao dịch hoàn tiền <span class="sao">*</span></label>
                        <input type="text"
                               id="input-ma-gd-hoan"
                               name="MaGDHoan"
                               class="ht-input"
                               placeholder="Nhập mã giao dịch ngân hàng / ví (VD: FT26349812345)"
                               value="{{ old('MaGDHoan') }}"
                               required>
                        @error('MaGDHoan')
                            <div class="ht-err">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="ht-field">
                        <label for="input-anh-gd-hoan">Ảnh biên lai chuyển khoản <span class="sao">*</span></label>
                        <input type="file"
                               id="input-anh-gd-hoan"
                               name="AnhGDHoan"
                               class="ht-input-file"
                               accept="image/jpeg,image/png,image/webp"
                               required>
                        <div class="ht-hint">Hỗ trợ JPG, JPEG, PNG, WEBP (tối đa 2MB).</div>
                        @error('AnhGDHoan')
                            <div class="ht-err">{{ $message }}</div>
                        @enderror

                        <div class="ht-preview-wrap" id="ht-preview-box">
                            <img id="ht-preview-img" src="" alt="Xem trước ảnh biên lai">
                        </div>
                    </div>

                    <div class="ht-form-actions">
                        <a href="{{ route('nhanvien.hoan-tien.index') }}" class="btn btn-light">Hủy</a>
                        <button type="submit" class="btn btn-primary">Xác nhận hoàn tiền</button>
                    </div>
                </form>
            </section>
        @else
            <section class="card ht-box">
                <div class="ht-box-title">
                    <span>Chứng từ giao dịch hoàn tiền</span>
                    <span class="pill xanh">Đã đối soát</span>
                </div>

                @if ($gd)
                    <div class="ht-info-list">
                        <div class="ht-info-row">
                            <span class="ht-info-label">Mã giao dịch hoàn:</span>
                            <span class="ht-info-val"><span class="ht-ma-ve">{{ $gd->MaGDHoan }}</span></span>
                        </div>
                        <div class="ht-info-row">
                            <span class="ht-info-label">Số tiền đã hoàn:</span>
                            <span class="ht-info-val" style="color: #7f0e12;">{{ number_format((float) $gd->SoTienHoan, 0, ',', '.') }} đ</span>
                        </div>
                        <div class="ht-info-row">
                            <span class="ht-info-label">Thời gian hoàn tiền:</span>
                            <span class="ht-info-val">{{ $gd->TGHoanTien ? $gd->TGHoanTien->format('H:i d/m/Y') : '—' }}</span>
                        </div>
                        <div class="ht-info-row">
                            <span class="ht-info-label">Nhân viên thực hiện:</span>
                            <span class="ht-info-val">{{ $gd->nhanVien?->HoTen ?? 'Nhân viên #' . $gd->MaNV }}</span>
                        </div>
                    </div>

                    @if ($gd->AnhGDHoan)
                        <div style="margin-top: 16px;">
                            <div style="font-size: 13.5px; font-weight: 600; color: #2d221e; margin-bottom: 8px;">Ảnh biên lai chuyển khoản:</div>
                            <a href="{{ asset('storage/' . $gd->AnhGDHoan) }}" target="_blank" title="Bấm để xem ảnh kích thước đầy đủ">
                                <img src="{{ asset('storage/' . $gd->AnhGDHoan) }}"
                                     alt="Ảnh biên lai hoàn tiền"
                                     style="width: 100%; max-height: 360px; object-fit: contain; border-radius: 10px; border: 1px solid #e5d8ce; background: #fdfaf7;">
                            </a>
                        </div>
                    @endif
                @else
                    <p style="color: #7a6a64; font-size: 14px;">Đơn đặt lịch này hiện không ở trạng thái chờ hoàn tiền.</p>
                @endif
            </section>
        @endif
    </div>
@endsection

@push('scripts')
<script>
    (() => {
        const inputAnh = document.getElementById('input-anh-gd-hoan');
        const previewBox = document.getElementById('ht-preview-box');
        const previewImg = document.getElementById('ht-preview-img');

        inputAnh?.addEventListener('change', () => {
            const file = inputAnh.files && inputAnh.files[0];
            if (!file) {
                previewBox.style.display = 'none';
                return;
            }
            const reader = new FileReader();
            reader.onload = (e) => {
                previewImg.src = e.target.result;
                previewBox.style.display = 'block';
            };
            reader.readAsDataURL(file);
        });
    })();
</script>
@endpush