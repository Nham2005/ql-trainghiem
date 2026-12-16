@extends('giao-dien.nhan-vien')

@section('title', 'Xử lý hoàn tiền')

@push('styles')
<style>
    .ht-search-card { padding: 18px 20px; margin-bottom: 20px; }
    .ht-search-form { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; }
    .ht-search-input { flex: 1; min-width: 260px; height: 42px; padding: 0 14px; border: 1.5px solid #d8c8bc; border-radius: 10px; font-size: 14.5px; font-family: inherit; background: #fff; }
    .ht-search-input:focus { outline: none; border-color: #7f0e12; box-shadow: 0 0 0 3px rgba(127, 14, 18, .08); }
    .ht-search-btn { height: 42px; padding: 0 18px; border-radius: 10px; font-size: 14px; font-weight: 600; display: inline-flex; align-items: center; gap: 7px; cursor: pointer; }

    .ht-bo-loc { display: flex; flex-wrap: wrap; gap: 12px; justify-content: space-between; align-items: center; padding: 18px 20px 14px; border-bottom: 1px solid #f0e6de; }
    .ht-tabs { display: flex; flex-wrap: wrap; gap: 8px; }
    .ht-tab { padding: 7px 14px; border-radius: 999px; font-size: 13px; font-weight: 600; text-decoration: none; color: #5c4b45; background: #f6efe9; border: 1px solid #eadcd1; transition: .15s; }
    .ht-tab:hover { border-color: #b3141b; color: #b3141b; }
    .ht-tab.is-active { background: #7f0e12; color: #fff; border-color: #7f0e12; }

    .ht-loc-ngay { display: flex; align-items: center; gap: 8px; font-size: 13px; color: #6e5d56; }
    .ht-loc-ngay input[type="date"] { padding: 6px 11px; border: 1px solid #dfd2c7; border-radius: 10px; font-size: 13.5px; font-family: inherit; color: #2d221e; background: #fff; }

    .ht-card-body { padding: 0 0 18px; }
    .ht-card-body .table-wrap { width: 100%; overflow-x: auto; }
    .ht-card-body .table { width: 100%; border-collapse: collapse; }
    .ht-card-body .table th:first-child,
    .ht-card-body .table td:first-child { padding-left: 20px; }
    .ht-card-body .table th:last-child,
    .ht-card-body .table td:last-child { padding-right: 20px; }

    .ht-ma-ve { display: inline-block; white-space: nowrap; font-family: monospace; font-weight: 700; font-size: 13px; padding: 3px 8px; border-radius: 6px; background: #f6efe9; color: #7f0e12; border: 1px solid #e5d8ce; }
    .ht-tien { font-weight: 700; color: #7f0e12; white-space: nowrap; }
    .ht-btn-action { width: 152px; height: 33px; padding: 0 10px; font-size: 12.5px; font-weight: 600; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; white-space: nowrap; box-sizing: border-box; text-decoration: none; }

    .ht-phan-trang { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; padding: 16px 20px 0; border-top: 1px solid #f0e6de; margin-top: 4px; font-size: 13px; color: #7a6a64; }
    .ht-trang-list { display: flex; align-items: center; gap: 6px; }
    .ht-trang-btn { display: inline-flex; align-items: center; justify-content: center; min-width: 34px; height: 34px; padding: 0 10px; border-radius: 8px; border: 1px solid #e5d8ce; background: #fff; color: #4a3b35; font-weight: 600; text-decoration: none; transition: .15s; }
    .ht-trang-btn:hover { border-color: #7f0e12; color: #7f0e12; }
    .ht-trang-btn.is-active { background: #7f0e12; border-color: #7f0e12; color: #fff; }
    .ht-trang-btn.is-disabled { opacity: .45; pointer-events: none; background: #f8f3ef; }
</style>
@endpush

@section('content')
    <div class="page-head">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('employee.dashboard') }}">Nhân viên</a><span>›</span><span class="hien-tai">Xử lý hoàn tiền</span>
            </div>
            <h1>Xử lý hoàn tiền</h1>
        </div>
    </div>

    {{-- 4 thẻ thống kê nhanh --}}
    <div class="stats bon">
        <div class="stat">
            <div>
                <div class="stat-label">Đơn chờ hoàn tiền</div>
                <div class="stat-value">{{ $dem['cho_hoan'] }}</div>
                <div class="xu-huong">Cần đối soát chuyển khoản</div>
            </div>
            <span class="stat-icon vang">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'canh-bao'])</span>
        </div>
        <div class="stat">
            <div>
                <div class="stat-label">Tổng tiền chờ hoàn</div>
                <div class="stat-value" style="font-size: 21px;">{{ number_format($dem['tong_tien_cho'], 0, ',', '.') }} đ</div>
                <div class="xu-huong">Hoàn 100% giá trị đơn</div>
            </div>
            <span class="stat-icon do">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'don'])</span>
        </div>
        <div class="stat">
            <div>
                <div class="stat-label">Đã hoàn hôm nay</div>
                <div class="stat-value">{{ $dem['hoan_hom_nay'] }}</div>
                <div class="xu-huong">Ngày {{ today()->format('d/m/Y') }}</div>
            </div>
            <span class="stat-icon xanh">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'ok'])</span>
        </div>
        <div class="stat">
            <div>
                <div class="stat-label">Tổng đơn đã hoàn</div>
                <div class="stat-value">{{ $dem['da_hoan'] }}</div>
                <div class="xu-huong">Toàn bộ lịch sử hoàn tiền</div>
            </div>
            <span class="stat-icon xanh">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'khach'])</span>
        </div>
    </div>

    {{-- Thanh tìm kiếm nhanh --}}
    <section class="card ht-search-card">
        <form class="ht-search-form" method="GET" action="{{ route('nhanvien.hoan-tien.index') }}">
            @if ($trangThai !== 'cho-hoan')
                <input type="hidden" name="trang_thai" value="{{ $trangThai }}">
            @endif
            @if ($ngay !== '')
                <input type="hidden" name="ngay" value="{{ $ngay }}">
            @endif

            <input type="text"
                   name="tu_khoa"
                   value="{{ $tuKhoa }}"
                   class="ht-search-input"
                   placeholder="Tìm theo mã vé, mã đơn, tên khách hàng, SĐT hoặc mã giao dịch hoàn...">

            <button type="submit" class="btn btn-primary ht-search-btn">Tìm kiếm</button>

            @if ($tuKhoa !== '' || $ngay !== '')
                <a href="{{ route('nhanvien.hoan-tien.index', ['trang_thai' => $trangThai]) }}" class="btn btn-light ht-search-btn">Đặt lại</a>
            @endif
        </form>
    </section>

    {{-- Bảng danh sách đơn hoàn tiền --}}
    <section class="card" style="padding: 0;">
        <div class="ht-bo-loc">
            <div class="ht-tabs">
                <a href="{{ route('nhanvien.hoan-tien.index', ['trang_thai' => 'cho-hoan', 'ngay' => $ngay, 'tu_khoa' => $tuKhoa]) }}"
                   @class(['ht-tab', 'is-active' => $trangThai === 'cho-hoan'])>
                    Chờ hoàn tiền ({{ $dem['cho_hoan'] }})
                </a>
                <a href="{{ route('nhanvien.hoan-tien.index', ['trang_thai' => 'da-hoan', 'ngay' => $ngay, 'tu_khoa' => $tuKhoa]) }}"
                   @class(['ht-tab', 'is-active' => $trangThai === 'da-hoan'])>
                    Đã hoàn tiền ({{ $dem['da_hoan'] }})
                </a>
            </div>

            <form class="ht-loc-ngay" method="GET" action="{{ route('nhanvien.hoan-tien.index') }}">
                <input type="hidden" name="trang_thai" value="{{ $trangThai }}">
                @if ($tuKhoa !== '')
                    <input type="hidden" name="tu_khoa" value="{{ $tuKhoa }}">
                @endif
                <label for="loc-ngay">Ngày diễn ra:</label>
                <input type="date" id="loc-ngay" name="ngay" value="{{ $ngay }}" onchange="this.form.submit()">
            </form>
        </div>

        <div class="ht-card-body">
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 54px;">STT</th>
                            <th>Mã vé / Đơn</th>
                            <th>Khách hàng</th>
                            <th>Trải nghiệm &amp; Lịch</th>
                            <th>Số tiền hoàn</th>
                            <th>{{ $trangThai === 'da-hoan' ? 'Thông tin giao dịch' : 'Trạng thái & Lý do hủy' }}</th>
                            <th style="width: 172px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($donDatLichs as $don)
                            @php $gd = $don->hoanTien; @endphp
                            <tr>
                                <td class="so">{{ $donDatLichs->firstItem() + $loop->index }}</td>
                                <td>
                                    <span class="ht-ma-ve">{{ $don->MaVe }}</span>
                                    <span class="nho" style="margin-top: 3px;">Đơn #{{ $don->MaDon }}</span>
                                </td>
                                <td>
                                    <strong>{{ $don->khachHang?->HoTen ?? 'Khách hàng' }}</strong>
                                    @if ($don->khachHang?->SDT)
                                        <span class="nho">{{ $don->khachHang->SDT }}</span>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $don->lich?->hoatDong?->TenTN ?? '—' }}</strong>
                                    <span class="nho">
                                        {{ $don->lich?->NgayDienRa?->format('d/m/Y') }}
                                        @if ($don->lich?->GioBD)
                                            · Lúc {{ substr((string) $don->lich->GioBD, 0, 5) }}
                                        @endif
                                    </span>
                                </td>
                                <td class="so">
                                    <span class="ht-tien">
                                        {{ number_format((float) ($gd ? $gd->SoTienHoan : $don->TongTien), 0, ',', '.') }} đ
                                    </span>
                                    <span class="nho">100% giá trị đơn</span>
                                </td>
                                <td>
                                    @if ($trangThai === 'da-hoan' && $gd)
                                        <span class="pill xanh">Đã hoàn tiền</span>
                                        <span class="nho" style="margin-top: 3px;">
                                            Mã GD: <strong>{{ $gd->MaGDHoan }}</strong>
                                            @if ($gd->TGHoanTien)
                                                · {{ $gd->TGHoanTien->format('H:i d/m/Y') }}
                                            @endif
                                        </span>
                                    @else
                                        <span class="pill vang">Chờ hoàn tiền</span>
                                        <span class="nho" style="margin-top: 3px;">{{ $don->LyDoHuy ?: 'Khách hủy đơn / Thay đổi lịch' }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($trangThai === 'cho-hoan')
                                        <a href="{{ route('nhanvien.hoan-tien.show', $don->MaDon) }}"
                                           class="btn btn-primary ht-btn-action">
                                            Chi tiết &amp; Hoàn tiền
                                        </a>
                                    @else
                                        <a href="{{ route('nhanvien.hoan-tien.show', $don->MaDon) }}"
                                           class="btn btn-light ht-btn-action">
                                            Xem chi tiết
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="empty">
                                    {{ $trangThai === 'da-hoan' ? 'Chưa có giao dịch hoàn tiền nào được ghi nhận.' : 'Hiện không có đơn đặt lịch nào đang chờ hoàn tiền.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Phân trang --}}
            @if ($donDatLichs->hasPages())
                <div class="ht-phan-trang">
                    <div>
                        Hiển thị <strong>{{ $donDatLichs->firstItem() }}–{{ $donDatLichs->lastItem() }}</strong>
                        trên tổng <strong>{{ $donDatLichs->total() }}</strong> đơn
                    </div>
                    <nav class="ht-trang-list" aria-label="Phân trang hoàn tiền">
                        @if ($donDatLichs->onFirstPage())
                            <span class="ht-trang-btn is-disabled">‹ Trước</span>
                        @else
                            <a class="ht-trang-btn" href="{{ $donDatLichs->previousPageUrl() }}">‹ Trước</a>
                        @endif

                        @foreach ($donDatLichs->getUrlRange(1, $donDatLichs->lastPage()) as $trang => $url)
                            @if ($trang == $donDatLichs->currentPage())
                                <span class="ht-trang-btn is-active">{{ $trang }}</span>
                            @else
                                <a class="ht-trang-btn" href="{{ $url }}">{{ $trang }}</a>
                            @endif
                        @endforeach

                        @if ($donDatLichs->hasMorePages())
                            <a class="ht-trang-btn" href="{{ $donDatLichs->nextPageUrl() }}">Sau ›</a>
                        @else
                            <span class="ht-trang-btn is-disabled">Sau ›</span>
                        @endif
                    </nav>
                </div>
            @endif
        </div>
    </section>
@endsection