@extends('giao-dien.nhan-vien')

@section('title', 'Check-in khách hàng')

@push('styles')
<style>
    /* Thanh tra cứu / quét mã vé nhanh */
    .ci-scan-card { padding: 18px 20px; margin-bottom: 20px; }
    .ci-scan-form { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; }
    .ci-scan-input { flex: 1; min-width: 260px; height: 42px; padding: 0 14px; border: 1.5px solid #d8c8bc; border-radius: 10px; font-size: 14.5px; font-family: inherit; background: #fff; }
    .ci-scan-input:focus { outline: none; border-color: #7f0e12; box-shadow: 0 0 0 3px rgba(127, 14, 18, .08); }
    .ci-scan-btn { height: 42px; padding: 0 18px; border-radius: 10px; font-size: 14px; font-weight: 600; display: inline-flex; align-items: center; gap: 7px; cursor: pointer; }

    /* Khung thông tin vé đơn giản theo từng dòng */
    .ci-ve-box { margin-top: 16px; padding: 16px 20px; border-radius: 10px; background: #fdfaf7; border: 1px solid #e5d8ce; }
    .ci-ve-list { display: grid; gap: 8px; font-size: 14px; color: #2d221e; }
    .ci-ve-row { display: flex; flex-wrap: wrap; gap: 6px; line-height: 1.5; }
    .ci-ve-label { min-width: 155px; color: #6e5d56; font-weight: 600; }
    .ci-ve-val { color: #2d221e; }
    .ci-ve-footer { margin-top: 14px; padding-top: 12px; border-top: 1px solid #ede2d9; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; }
    .ci-ve-note { font-size: 13.5px; font-weight: 500; }
    .ci-ve-note.loi { color: #b3141b; }

    /* Bộ lọc & Bảng danh sách */
    .ci-bo-loc { display: flex; flex-wrap: wrap; gap: 12px; justify-content: space-between; align-items: center; padding: 18px 20px 14px; border-bottom: 1px solid #f0e6de; }
    .ci-tabs { display: flex; flex-wrap: wrap; gap: 8px; }
    .ci-tab { padding: 7px 14px; border-radius: 999px; font-size: 13px; font-weight: 600; text-decoration: none; color: #5c4b45; background: #f6efe9; border: 1px solid #eadcd1; transition: .15s; }
    .ci-tab:hover { border-color: #b3141b; color: #b3141b; }
    .ci-tab.is-active { background: #7f0e12; color: #fff; border-color: #7f0e12; }

    .ci-loc-ngay { display: flex; align-items: center; gap: 8px; font-size: 13px; color: #6e5d56; }
    .ci-loc-ngay input[type="date"] { padding: 6px 11px; border: 1px solid #dfd2c7; border-radius: 10px; font-size: 13.5px; font-family: inherit; color: #2d221e; background: #fff; }

    .ci-card-body { padding: 0 0 18px; }
    .ci-card-body .table-wrap { width: 100%; overflow-x: auto; }
    .ci-card-body .table { width: 100%; border-collapse: collapse; }
    .ci-card-body .table th:first-child,
    .ci-card-body .table td:first-child { padding-left: 20px; }
    .ci-card-body .table th:last-child,
    .ci-card-body .table td:last-child { padding-right: 20px; }

    .ci-ma-ve { display: inline-block; white-space: nowrap; font-family: monospace; font-weight: 700; font-size: 13px; padding: 3px 8px; border-radius: 6px; background: #f6efe9; color: #7f0e12; border: 1px solid #e5d8ce; }
    .ci-btn-action { width: 136px; height: 32px; padding: 0 10px; font-size: 12.5px; font-weight: 600; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; white-space: nowrap; box-sizing: border-box; cursor: pointer; }
    .ci-btn-action:disabled,
    .ci-btn-action[disabled] {
        background: #efe9e4 !important;
        color: #9e8f89 !important;
        border: 1px solid #e0d5cd !important;
        cursor: not-allowed !important;
        opacity: 0.78;
        box-shadow: none !important;
        transform: none !important;
    }
    .ci-done-text { display: inline-flex; align-items: center; justify-content: center; width: 136px; height: 32px; font-size: 12.5px; font-weight: 600; color: #8c7a72; background: #f7f2ee; border-radius: 8px; border: 1px solid #ebe1d9; }

    /* Phân trang */
    .ci-phan-trang { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; padding: 16px 20px 0; border-top: 1px solid #f0e6de; margin-top: 4px; font-size: 13px; color: #7a6a64; }
    .ci-trang-list { display: flex; align-items: center; gap: 6px; }
    .ci-trang-btn { display: inline-flex; align-items: center; justify-content: center; min-width: 34px; height: 34px; padding: 0 10px; border-radius: 8px; border: 1px solid #e5d8ce; background: #fff; color: #4a3b35; font-weight: 600; text-decoration: none; transition: .15s; }
    .ci-trang-btn:hover { border-color: #7f0e12; color: #7f0e12; }
    .ci-trang-btn.is-active { background: #7f0e12; border-color: #7f0e12; color: #fff; }
    .ci-trang-btn.is-disabled { opacity: .45; pointer-events: none; background: #f8f3ef; }

    /* Khung camera trong popup QR */
    .qr-khung-cam { position: relative; margin: 14px 0; border-radius: 12px; overflow: hidden; background: #1c1715; border: 1.5px solid #d8c8bc; min-height: 240px; display: flex; align-items: center; justify-content: center; }
    #qr-reader { position: relative; width: 100%; }
    #qr-video { width: 100%; height: auto; max-height: 320px; display: block; object-fit: contain; border-radius: 10px; }
    .qr-khung-nham { position: absolute; inset: 0; pointer-events: none; display: flex; align-items: center; justify-content: center; }
    .qr-khung-nham-o { width: 210px; height: 210px; border: 2px dashed rgba(244, 197, 66, 0.72); border-radius: 14px; box-shadow: 0 0 0 9999px rgba(0, 0, 0, 0.18); }
    .qr-trang-thai { font-size: 12.5px; color: #6e5d56; margin: -4px 0 10px; min-height: 18px; }
    .qr-nut-phu { display: inline-flex; align-items: center; gap: 6px; cursor: pointer; }
</style>
@endpush

@section('content')
    <div class="page-head">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('employee.dashboard') }}">Nhân viên</a><span>›</span><span class="hien-tai">Check-in khách hàng</span>
            </div>
            <h1>Check-in khách hàng</h1>
        </div>
    </div>

    {{-- 4 thẻ thống kê nhanh --}}
    <div class="stats bon">
        <div class="stat">
            <div>
                <div class="stat-label">Khách chờ check-in</div>
                <div class="stat-value">{{ $dem['cho_checkin'] }}</div>
                <div class="xu-huong">Đã thanh toán, chưa điểm danh</div>
            </div>
            <span class="stat-icon vang">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'canh-bao'])</span>
        </div>
        <div class="stat">
            <div>
                <div class="stat-label">Đơn ca hôm nay</div>
                <div class="stat-value">{{ $dem['hom_nay'] }}</div>
                <div class="xu-huong">Ngày {{ today()->format('d/m/Y') }}</div>
            </div>
            <span class="stat-icon xanh">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'don'])</span>
        </div>
        <div class="stat">
            <div>
                <div class="stat-label">Check-in hôm nay</div>
                <div class="stat-value">{{ $dem['checkin_hom_nay'] }}</div>
                <div class="xu-huong">Đã điểm danh trong ngày</div>
            </div>
            <span class="stat-icon xanh">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'ok'])</span>
        </div>
        <div class="stat">
            <div>
                <div class="stat-label">Tổng đã check-in</div>
                <div class="stat-value">{{ $dem['da_checkin'] }}</div>
                <div class="xu-huong">Toàn bộ lịch sử</div>
            </div>
            <span class="stat-icon do">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'khach'])</span>
        </div>
    </div>

    {{-- Khung tra cứu / quét mã vé nhanh --}}
    <section class="card ci-scan-card">
        <form class="ci-scan-form" id="form-tra-cuu-ve" method="GET" action="{{ route('nhanvien.checkin.index') }}">
            @if ($trangThai !== 'cho-checkin')
                <input type="hidden" name="trang_thai" value="{{ $trangThai }}">
            @endif
            @if ($ngay !== '')
                <input type="hidden" name="ngay" value="{{ $ngay }}">
            @endif

            <input type="text"
                   id="input-ma-ve"
                   name="tu_khoa"
                   value="{{ $tuKhoa }}"
                   class="ci-scan-input"
                   placeholder="Nhập hoặc quét mã vé (VD: NV2026...) hoặc tên khách hàng..."
                   autofocus>

            <button type="submit" class="btn btn-primary ci-scan-btn">Tra cứu vé</button>

            <button type="button" id="btn-mo-qr" class="btn btn-light ci-scan-btn">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7V5a2 2 0 0 1 2-2h2m10 0h2a2 2 0 0 1 2 2v2m0 10v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/><rect x="7" y="7" width="4" height="4"/><rect x="13" y="7" width="4" height="4"/><rect x="7" y="13" width="4" height="4"/><path d="M13 13h4v4h-4z"/></svg>
                Quét mã QR
            </button>

            @if ($tuKhoa !== '' || $ngay !== '')
                <a href="{{ route('nhanvien.checkin.index', ['trang_thai' => $trangThai]) }}" class="btn btn-light ci-scan-btn">Đặt lại</a>
            @endif
        </form>

        {{-- Kết quả tra cứu / quét mã vé đơn giản theo từng dòng --}}
        @if ($veTimThay && $kiemTraVe)
            <div class="ci-ve-box">
                <div class="ci-ve-list">
                    <div class="ci-ve-row">
                        <span class="ci-ve-label">Mã vé:</span>
                        <span class="ci-ve-val"><strong>{{ $veTimThay->MaVe }}</strong></span>
                    </div>
                    <div class="ci-ve-row">
                        <span class="ci-ve-label">Họ tên khách hàng:</span>
                        <span class="ci-ve-val">{{ $veTimThay->khachHang?->HoTen ?? '—' }}</span>
                    </div>
                    <div class="ci-ve-row">
                        <span class="ci-ve-label">Trải nghiệm:</span>
                        <span class="ci-ve-val">{{ $veTimThay->lich?->hoatDong?->TenTN ?? '—' }}</span>
                    </div>
                    <div class="ci-ve-row">
                        <span class="ci-ve-label">Lịch trải nghiệm:</span>
                        <span class="ci-ve-val">{{ $veTimThay->lich?->NgayDienRa?->format('d/m/Y') ?? '—' }}</span>
                    </div>
                    <div class="ci-ve-row">
                        <span class="ci-ve-label">Giờ bắt đầu:</span>
                        <span class="ci-ve-val">{{ $kiemTraVe['gio_bd'] ?? '—' }}</span>
                    </div>
                    <div class="ci-ve-row">
                        <span class="ci-ve-label">Giờ kết thúc:</span>
                        <span class="ci-ve-val">{{ $kiemTraVe['gio_kt'] ?? '—' }}</span>
                    </div>
                    <div class="ci-ve-row">
                        <span class="ci-ve-label">Số khách hàng:</span>
                        <span class="ci-ve-val">
                            {{ (int) $veTimThay->SLNguoiLon }} người lớn{{ (int) $veTimThay->SLTreEm > 0 ? ', ' . $veTimThay->SLTreEm . ' trẻ em' : '' }}
                        </span>
                    </div>
                    <div class="ci-ve-row">
                        <span class="ci-ve-label">Trạng thái:</span>
                        <span class="ci-ve-val">
                            @if ($veTimThay->TGCheckin)
                                <strong>Đã check-in</strong> ({{ $veTimThay->TGCheckin->format('H:i d/m/Y') }})
                            @elseif ($veTimThay->TrangThai === 'Đã thanh toán')
                                <strong>Chờ check-in</strong> (Đã thanh toán)
                            @else
                                <strong>{{ $veTimThay->TrangThai }}</strong>
                            @endif
                        </span>
                    </div>
                </div>

                <div class="ci-ve-footer">
                    @if ($kiemTraVe['trang_thai'] === 'hop_le')
                        <span class="ci-ve-note" style="color: #2f7a45;">{{ $kiemTraVe['thong_bao'] }}</span>
                        <form method="POST" action="{{ route('nhanvien.checkin.xac-nhan', $veTimThay->MaDon) }}">
                            @csrf
                            <button type="submit" class="btn btn-primary ci-scan-btn">Xác nhận check-in</button>
                        </form>
                    @else
                        <span class="ci-ve-note loi">{{ $kiemTraVe['thong_bao'] }}</span>
                        <button type="button" class="btn btn-light ci-scan-btn" disabled style="opacity: .6; cursor: not-allowed;">Xác nhận check-in</button>
                    @endif
                </div>
            </div>
        @elseif ($tuKhoa !== '' && $donDatLichs->isEmpty())
            <div class="ci-ve-box">
                <span class="ci-ve-note loi">Không tìm thấy vé nào khớp với "{{ $tuKhoa }}".</span>
            </div>
        @endif
    </section>

    {{-- Bảng danh sách đơn đặt lịch --}}
    <section class="card" style="padding: 0;">
        <div class="ci-bo-loc">
            <div class="ci-tabs">
                <a href="{{ route('nhanvien.checkin.index', ['trang_thai' => 'cho-checkin', 'ngay' => $ngay, 'tu_khoa' => $tuKhoa]) }}"
                   @class(['ci-tab', 'is-active' => $trangThai === 'cho-checkin'])>
                    Chờ check-in ({{ $dem['cho_checkin'] }})
                </a>
                <a href="{{ route('nhanvien.checkin.index', ['trang_thai' => 'hom-nay', 'ngay' => $ngay, 'tu_khoa' => $tuKhoa]) }}"
                   @class(['ci-tab', 'is-active' => $trangThai === 'hom-nay'])>
                    Ca hôm nay ({{ $dem['hom_nay'] }})
                </a>
                <a href="{{ route('nhanvien.checkin.index', ['trang_thai' => 'da-checkin', 'ngay' => $ngay, 'tu_khoa' => $tuKhoa]) }}"
                   @class(['ci-tab', 'is-active' => $trangThai === 'da-checkin'])>
                    Đã check-in ({{ $dem['da_checkin'] }})
                </a>
            </div>

            <form class="ci-loc-ngay" method="GET" action="{{ route('nhanvien.checkin.index') }}">
                <input type="hidden" name="trang_thai" value="{{ $trangThai }}">
                @if ($tuKhoa !== '')
                    <input type="hidden" name="tu_khoa" value="{{ $tuKhoa }}">
                @endif
                <label for="loc-ngay">Ngày diễn ra:</label>
                <input type="date" id="loc-ngay" name="ngay" value="{{ $ngay }}" onchange="this.form.submit()">
            </form>
        </div>

        <div class="ci-card-body">
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 56px;">STT</th>
                            <th>Mã vé</th>
                            <th>Khách hàng</th>
                            <th>Trải nghiệm</th>
                            <th>Ngày &amp; Giờ ca</th>
                            <th>Số khách</th>
                            <th>Trạng thái</th>
                            <th style="width: 156px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($donDatLichs as $don)
                            @php $kt = $don->kiem_tra; @endphp
                            <tr>
                                <td class="so">{{ $donDatLichs->firstItem() + $loop->index }}</td>
                                <td><span class="ci-ma-ve">{{ $don->MaVe }}</span></td>
                                <td>
                                    <strong>{{ $don->khachHang?->HoTen ?? 'Khách hàng' }}</strong>
                                    @if ($don->GhiChu)
                                        <span class="nho">{{ $don->GhiChu }}</span>
                                    @endif
                                </td>
                                <td>{{ $don->lich?->hoatDong?->TenTN ?? '—' }}</td>
                                <td class="so" style="white-space: nowrap;">
                                    <strong>{{ $don->lich?->NgayDienRa?->format('d/m/Y') }}</strong>
                                    <span class="nho">Lúc {{ substr((string) $don->lich?->GioBD, 0, 5) }}</span>
                                </td>
                                <td style="white-space: nowrap;">
                                    {{ (int) $don->SLNguoiLon }} người lớn
                                    @if ((int) $don->SLTreEm > 0)
                                        <span class="nho">{{ (int) $don->SLTreEm }} trẻ em</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($don->TGCheckin)
                                        <span class="pill xanh">Đã check-in</span>
                                        <span class="nho" style="margin-top: 3px;">{{ $don->TGCheckin->format('H:i d/m/Y') }}</span>
                                    @else
                                        <span class="pill vang">Chờ check-in</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($don->TGCheckin !== null)
                                        <span class="ci-done-text">Đã hoàn tất</span>
                                    @elseif ($kt['trang_thai'] === 'hop_le')
                                        <form method="POST"
                                              action="{{ route('nhanvien.checkin.xac-nhan', $don->MaDon) }}"
                                              data-xac-nhan="Xác nhận điểm danh check-in cho khách {{ $don->khachHang?->HoTen ?? '' }} (Mã vé: {{ $don->MaVe }})?"
                                              data-tieu-de="Xác nhận Check-in"
                                              data-nut="Xác nhận"
                                              data-kieu="xanh">
                                            @csrf
                                            <button type="submit" class="btn btn-primary ci-btn-action">Xác nhận check-in</button>
                                        </form>
                                    @else
                                        <button type="button"
                                                class="btn btn-light ci-btn-action"
                                                disabled
                                                title="{{ $kt['thong_bao'] }}">
                                            Xác nhận check-in
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="empty">Không có đơn đặt lịch nào phù hợp điều kiện lọc.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Phân trang --}}
            @if ($donDatLichs->hasPages())
                <div class="ci-phan-trang">
                    <div>
                        Hiển thị <strong>{{ $donDatLichs->firstItem() }}–{{ $donDatLichs->lastItem() }}</strong>
                        trên tổng <strong>{{ $donDatLichs->total() }}</strong> vé
                    </div>
                    <nav class="ci-trang-list" aria-label="Phân trang check-in">
                        @if ($donDatLichs->onFirstPage())
                            <span class="ci-trang-btn is-disabled">‹ Trước</span>
                        @else
                            <a class="ci-trang-btn" href="{{ $donDatLichs->previousPageUrl() }}">‹ Trước</a>
                        @endif

                        @foreach ($donDatLichs->getUrlRange(1, $donDatLichs->lastPage()) as $trang => $url)
                            @if ($trang == $donDatLichs->currentPage())
                                <span class="ci-trang-btn is-active">{{ $trang }}</span>
                            @else
                                <a class="ci-trang-btn" href="{{ $url }}">{{ $trang }}</a>
                            @endif
                        @endforeach

                        @if ($donDatLichs->hasMorePages())
                            <a class="ci-trang-btn" href="{{ $donDatLichs->nextPageUrl() }}">Sau ›</a>
                        @else
                            <span class="ci-trang-btn is-disabled">Sau ›</span>
                        @endif
                    </nav>
                </div>
            @endif
        </div>
    </section>

    {{-- Popup Quét mã QR --}}
    <dialog class="hop-thoai" id="hop-quet-qr" style="max-width: 440px; width: 92%;">
        <form method="dialog">
            <div class="hop-thoai-dau">
                <span class="hop-thoai-icon">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'ok'])</span>
                <h2>Quét mã QR trên vé</h2>
            </div>
            <p>Đưa mã QR vé của khách hàng vào khung camera bên dưới.</p>
            <div class="qr-khung-cam">
                <div id="qr-reader">
                    <video id="qr-video" autoplay playsinline muted></video>
                    <div class="qr-khung-nham" aria-hidden="true">
                        <div class="qr-khung-nham-o"></div>
                    </div>
                </div>
            </div>
            <div id="qr-file-tmp" style="display: none;"></div>
            <div id="qr-trang-thai" class="qr-trang-thai"></div>
            <div id="qr-loi" style="color: #b3141b; font-size: 13px; margin-bottom: 10px; display: none;"></div>
            <div class="hop-thoai-nut" style="justify-content: space-between; flex-wrap: wrap; gap: 8px;">
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <label class="btn btn-light qr-trang-thai-anh qr-nut-phu" title="Quét mã QR từ file ảnh">
                        Chọn ảnh QR
                        <input type="file" id="qr-file-input" accept="image/*" hidden>
                    </label>
                    <button type="button" class="btn btn-light" id="btn-doi-camera" style="display: none;">Đổi camera</button>
                </div>
                <button type="button" class="btn btn-light" id="btn-dong-qr">Đóng</button>
            </div>
        </form>
    </dialog>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.min.js"></script>
<script>
    (() => {
        const dialogQr = document.getElementById('hop-quet-qr');
        const btnMoQr = document.getElementById('btn-mo-qr');
        const btnDongQr = document.getElementById('btn-dong-qr');
        const btnDoiCamera = document.getElementById('btn-doi-camera');
        const qrFileInput = document.getElementById('qr-file-input');
        const qrReader = document.getElementById('qr-reader');
        const qrTrangThai = document.getElementById('qr-trang-thai');
        const qrLoi = document.getElementById('qr-loi');

        const canvasQuet = document.createElement('canvas');
        const ctxQuet = canvasQuet.getContext('2d', { willReadFrequently: true });

        let luongCamera = null;
        let rafQuet = null;
        let dangChayCamera = false;
        let dangQuetKhungHinh = false;
        let html5Qr = null;
        let danhSachCam = [];
        let chiSoCam = 0;
        let daQuetXong = false;
        let boBarcodeNative = undefined; // undefined = chưa kiểm tra, null = không hỗ trợ

        function datTrangThai(text) {
            if (qrTrangThai) qrTrangThai.textContent = text || '';
        }

        function hienLoi(text) {
            if (!qrLoi) return;
            qrLoi.textContent = text;
            qrLoi.style.display = 'block';
        }

        function taiScript(src) {
            return new Promise((resolve, reject) => {
                const s = document.createElement('script');
                s.src = src;
                s.async = true;
                s.onload = resolve;
                s.onerror = reject;
                document.head.appendChild(s);
            });
        }

        async function damBaoThuVienJsQr() {
            if (typeof jsQR === 'function') return true;
            try {
                await taiScript('https://unpkg.com/jsqr@1.4.0/dist/jsQR.js');
                return typeof jsQR === 'function';
            } catch (e) {
                return false;
            }
        }

        async function layBoBarcodeNative() {
            if (boBarcodeNative !== undefined) return boBarcodeNative;
            if (!('BarcodeDetector' in window)) {
                boBarcodeNative = null;
                return null;
            }
            try {
                if (typeof BarcodeDetector.getSupportedFormats === 'function') {
                    const formats = await BarcodeDetector.getSupportedFormats();
                    if (!formats.includes('qr_code')) {
                        boBarcodeNative = null;
                        return null;
                    }
                }
                boBarcodeNative = new BarcodeDetector({ formats: ['qr_code'] });
            } catch (e) {
                boBarcodeNative = null;
            }
            return boBarcodeNative;
        }

        function khoiPhucVideoElement() {
            let video = document.getElementById('qr-video');
            if (!video && qrReader) {
                qrReader.innerHTML = '<video id="qr-video" autoplay playsinline muted></video>'
                    + '<div class="qr-khung-nham" aria-hidden="true"><div class="qr-khung-nham-o"></div></div>';
                video = document.getElementById('qr-video');
            }
            return video;
        }

        function kichHoatLayNetLienTuc(stream) {
            const track = stream?.getVideoTracks?.()[0];
            if (!track || typeof track.getCapabilities !== 'function') return;
            try {
                const caps = track.getCapabilities();
                if (caps.focusMode && caps.focusMode.includes('continuous')) {
                    track.applyConstraints({ advanced: [{ focusMode: 'continuous' }] }).catch(() => {});
                }
            } catch (e) {}
        }

        async function dungCamera() {
            dangChayCamera = false;
            dangQuetKhungHinh = false;
            if (rafQuet !== null) {
                cancelAnimationFrame(rafQuet);
                rafQuet = null;
            }
            if (luongCamera) {
                luongCamera.getTracks().forEach(t => t.stop());
                luongCamera = null;
            }
            const videoEl = document.getElementById('qr-video');
            if (videoEl) {
                if (videoEl.srcObject) {
                    videoEl.srcObject.getTracks().forEach(t => t.stop());
                    videoEl.srcObject = null;
                }
            }
            if (html5Qr) {
                if (html5Qr.isScanning) {
                    try { await html5Qr.stop(); } catch (e) {}
                }
                try { html5Qr.clear(); } catch (e) {}
                html5Qr = null;
            }
            if (btnDoiCamera) btnDoiCamera.style.display = 'none';
            datTrangThai('');
        }

        async function xuLyMaQuetDuoc(rawText) {
            if (daQuetXong) return;
            const maVe = String(rawText || '').trim();
            if (!maVe) return;

            daQuetXong = true;
            await dungCamera();
            dialogQr.close();
            document.getElementById('input-ma-ve').value = maVe;
            document.getElementById('form-tra-cuu-ve').submit();
        }

        function giaiMaTrenCanvas(nguon, sx, sy, sw, sh, dichW, dichH, padPx = 0) {
            if (!ctxQuet || typeof jsQR !== 'function') return null;
            const totalW = dichW + padPx * 2;
            const totalH = dichH + padPx * 2;
            if (canvasQuet.width !== totalW || canvasQuet.height !== totalH) {
                canvasQuet.width = totalW;
                canvasQuet.height = totalH;
            }
            if (padPx > 0) {
                ctxQuet.fillStyle = '#ffffff';
                ctxQuet.fillRect(0, 0, totalW, totalH);
            }
            ctxQuet.drawImage(nguon, sx, sy, sw, sh, padPx, padPx, dichW, dichH);
            const imageData = ctxQuet.getImageData(0, 0, totalW, totalH);
            const code = jsQR(imageData.data, totalW, totalH, { inversionAttempts: 'attemptBoth' });
            return code?.data || null;
        }

        async function moCameraJsQr(deviceId = null) {
            if (!navigator.mediaDevices || typeof navigator.mediaDevices.getUserMedia !== 'function') {
                throw new Error('NO_CAMERA_API');
            }

            const videoEl = khoiPhucVideoElement();
            const constraints = deviceId
                ? { video: { deviceId: { exact: deviceId }, width: { ideal: 1280 }, height: { ideal: 720 } }, audio: false }
                : { video: { facingMode: { ideal: 'environment' }, width: { ideal: 1280 }, height: { ideal: 720 } }, audio: false };

            try {
                luongCamera = await navigator.mediaDevices.getUserMedia(constraints);
            } catch (e) {
                luongCamera = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
            }

            videoEl.srcObject = luongCamera;
            await videoEl.play();
            kichHoatLayNetLienTuc(luongCamera);

            try {
                const devs = await navigator.mediaDevices.enumerateDevices();
                danhSachCam = devs.filter(d => d.kind === 'videoinput');
                if (danhSachCam.length > 1 && btnDoiCamera) {
                    const activeId = luongCamera.getVideoTracks()[0]?.getSettings?.()?.deviceId;
                    const idx = danhSachCam.findIndex(c => c.deviceId === activeId);
                    chiSoCam = idx >= 0 ? idx : 0;
                    btnDoiCamera.style.display = 'inline-flex';
                }
            } catch (e) {}

            const detector = await layBoBarcodeNative();
            dangChayCamera = true;
            datTrangThai('Đang quét tự động...');

            let mocThoiGianTruoc = 0;
            let luot = 0;

            const vongQuet = async (now) => {
                if (!dangChayCamera || daQuetXong) return;

                if (!dangQuetKhungHinh && now - mocThoiGianTruoc >= 45 && videoEl.readyState >= 2 && videoEl.videoWidth > 0) {
                    dangQuetKhungHinh = true;
                    mocThoiGianTruoc = now;
                    try {
                        if (detector) {
                            const codes = await detector.detect(videoEl);
                            if (codes && codes.length > 0 && codes[0].rawValue) {
                                await xuLyMaQuetDuoc(codes[0].rawValue);
                                return;
                            }
                        }

                        const vw = videoEl.videoWidth;
                        const vh = videoEl.videoHeight;
                        let ketQua = null;

                        if (luot % 2 === 0) {
                            // Lượt chẵn: quét toàn khung hình (bắt tốt mã QR ở gần hoặc lệch tâm)
                            const scale = Math.min(1, 640 / Math.max(vw, vh));
                            ketQua = giaiMaTrenCanvas(
                                videoEl,
                                0, 0, vw, vh,
                                Math.max(240, Math.round(vw * scale)),
                                Math.max(180, Math.round(vh * scale))
                            );
                        } else {
                            // Lượt lẻ: quét vùng giữa giữ nguyên độ nét 1:1 (bắt tốt mã QR để xa webcam)
                            const cw = Math.round(vw * 0.62);
                            const ch = Math.round(vh * 0.68);
                            const cx = Math.round((vw - cw) / 2);
                            const cy = Math.round((vh - ch) / 2);
                            const scale = Math.min(1, 640 / Math.max(cw, ch));
                            ketQua = giaiMaTrenCanvas(
                                videoEl,
                                cx, cy, cw, ch,
                                Math.max(220, Math.round(cw * scale)),
                                Math.max(220, Math.round(ch * scale))
                            );
                        }
                        luot++;

                        if (ketQua) {
                            await xuLyMaQuetDuoc(ketQua);
                            return;
                        }
                    } catch (e) {
                    } finally {
                        dangQuetKhungHinh = false;
                    }
                }

                if (dangChayCamera && !daQuetXong) {
                    rafQuet = requestAnimationFrame(vongQuet);
                }
            };

            rafQuet = requestAnimationFrame(vongQuet);
        }

        async function moBangHtml5Fallback() {
            if (typeof Html5Qrcode === 'undefined') {
                await taiScript('https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js');
            }
            if (typeof Html5Qrcode === 'undefined') {
                throw new Error('NO_SCANNER');
            }

            qrReader.innerHTML = '';
            const cauHinhQr = {
                experimentalFeatures: { useBarCodeDetectorIfSupported: true },
            };
            if (typeof Html5QrcodeSupportedFormats !== 'undefined') {
                cauHinhQr.formatsToSupport = [Html5QrcodeSupportedFormats.QR_CODE];
            }

            html5Qr = new Html5Qrcode('qr-reader', cauHinhQr);
            await html5Qr.start(
                { facingMode: 'environment' },
                { fps: 15 },
                (decodedText) => xuLyMaQuetDuoc(decodedText)
            );
            datTrangThai('Đang quét tự động...');
        }

        function taiAnhTuFile(file) {
            return new Promise((resolve, reject) => {
                const url = URL.createObjectURL(file);
                const img = new Image();
                img.onload = () => {
                    URL.revokeObjectURL(url);
                    resolve(img);
                };
                img.onerror = () => {
                    URL.revokeObjectURL(url);
                    reject(new Error('IMAGE_LOAD_ERROR'));
                };
                img.src = url;
            });
        }

        async function quetQrTuAnh(file) {
            const img = await taiAnhTuFile(file);
            const w = img.naturalWidth || img.width;
            const h = img.naturalHeight || img.height;

            const detector = await layBoBarcodeNative();
            if (detector) {
                try {
                    const codes = await detector.detect(img);
                    if (codes && codes.length > 0 && codes[0].rawValue) {
                        return codes[0].rawValue;
                    }
                } catch (e) {}
            }

            const coJsQr = await damBaoThuVienJsQr();
            if (coJsQr && w > 0 && h > 0) {
                // 1. Quét toàn ảnh ở độ phân giải gốc (ảnh nhỏ < 180px phóng 2x sắc nét, ảnh lớn tối đa 1400px) + thêm viền trắng quiet-zone
                const scale1 = Math.max(w, h) < 180 ? 2 : Math.min(1, 1400 / Math.max(w, h));
                if (scale1 > 1 && ctxQuet) ctxQuet.imageSmoothingEnabled = false;
                let kq = giaiMaTrenCanvas(img, 0, 0, w, h, Math.round(w * scale1), Math.round(h * scale1), 32);
                if (ctxQuet) ctxQuet.imageSmoothingEnabled = true;
                if (kq) return kq;

                // 2. Thử thu vừa 800px (giúp ảnh HiDPI / Retina sắc cạnh hơn)
                if (Math.max(w, h) > 850) {
                    const scale2 = 800 / Math.max(w, h);
                    kq = giaiMaTrenCanvas(img, 0, 0, w, h, Math.round(w * scale2), Math.round(h * scale2), 24);
                    if (kq) return kq;
                }

                // 3. Nếu là ảnh chụp màn hình lớn -> cắt quét từng vùng chồng lấn ở độ nét 1:1
                if (w > 420 || h > 420) {
                    const vungs = [
                        [0.35, 0, 0.65, 1],
                        [0.2, 0.15, 0.6, 0.7],
                        [0, 0, 0.65, 1],
                        [0.4, 0, 0.6, 0.6],
                        [0.4, 0.4, 0.6, 0.6],
                        [0, 0, 0.6, 0.6],
                        [0, 0.4, 0.6, 0.6],
                    ];
                    for (const [rx, ry, rw, rh] of vungs) {
                        const sx = Math.round(w * rx);
                        const sy = Math.round(h * ry);
                        const sw = Math.max(100, Math.round(w * rw));
                        const sh = Math.max(100, Math.round(h * rh));
                        const sc = Math.min(1, 1000 / Math.max(sw, sh));
                        kq = giaiMaTrenCanvas(img, sx, sy, sw, sh, Math.round(sw * sc), Math.round(sh * sc), 24);
                        if (kq) return kq;
                    }
                }
            }

            // 4. Fallback cuối bằng Html5Qrcode.scanFile trên khung ẩn để không ngắt camera đang mở
            try {
                if (typeof Html5Qrcode === 'undefined') {
                    await taiScript('https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js');
                }
                if (typeof Html5Qrcode !== 'undefined') {
                    const tmpScanner = new Html5Qrcode('qr-file-tmp');
                    const text = await tmpScanner.scanFile(file, false);
                    try { tmpScanner.clear(); } catch (e) {}
                    if (text) return text;
                }
            } catch (e) {}

            throw new Error('NOT_FOUND');
        }

        btnMoQr?.addEventListener('click', async () => {
            daQuetXong = false;
            qrLoi.style.display = 'none';
            datTrangThai('Đang bật camera...');
            dialogQr.showModal();

            try {
                const sanSangJsQr = await damBaoThuVienJsQr();
                if (sanSangJsQr) {
                    await moCameraJsQr();
                } else {
                    await moBangHtml5Fallback();
                }
            } catch (err) {
                datTrangThai('');
                hienLoi('Không thể truy cập camera thiết bị. Cậu hãy chọn ảnh QR hoặc nhập mã vé vào ô tìm kiếm nhé.');
            }
        });

        btnDoiCamera?.addEventListener('click', async () => {
            if (danhSachCam.length < 2) return;
            const nextIdx = (chiSoCam + 1) % danhSachCam.length;
            const nextCam = danhSachCam[nextIdx];
            if (!nextCam?.deviceId) return;

            await dungCamera();
            chiSoCam = nextIdx;
            datTrangThai('Đang đổi camera...');
            try {
                await moCameraJsQr(nextCam.deviceId);
            } catch (e) {
                hienLoi('Không thể chuyển sang camera này.');
            }
        });

        qrFileInput?.addEventListener('change', async (e) => {
            const file = e.target.files?.[0];
            e.target.value = '';
            if (!file) return;

            qrLoi.style.display = 'none';
            datTrangThai('Đang đọc mã QR từ ảnh...');
            try {
                const ma = await quetQrTuAnh(file);
                await xuLyMaQuetDuoc(ma);
            } catch (err) {
                datTrangThai('');
                hienLoi('Không đọc được mã QR từ ảnh này. Vui lòng chọn ảnh có chứa mã QR rõ ràng hơn.');
            }
        });

        btnDongQr?.addEventListener('click', async () => {
            await dungCamera();
            dialogQr.close();
        });

        dialogQr?.addEventListener('close', dungCamera);
    })();
</script>
@endpush