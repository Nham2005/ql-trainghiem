@extends('giao-dien.quan-ly')
@section('title', 'Báo cáo thống kê')

@section('content')

{{-- Tiêu đề + bộ lọc ngày --}}
<div class="page-head bc-page-head">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('manager.dashboard') }}">Quản lý</a>
            <span>›</span>
            <span class="hien-tai">Báo cáo thống kê</span>
        </div>
        <h1>Báo cáo thống kê</h1>
        <p style="margin:0;font-size:13px;color:var(--chu-phu)">Theo dõi số liệu và thống kê hoạt động của hệ thống</p>
    </div>
    <div class="bc-head-actions">
        {{-- Bộ lọc ngày --}}
        <form id="form-bao-cao" method="GET" action="{{ route('manager.dashboard') }}"
              class="bc-filter-form">
            <div class="bc-ngay-picker" data-name="tu_ngay">
                <button type="button" class="bc-date-btn" aria-expanded="false">
                    @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'lich'])
                    <span class="bc-date-label-val">{{ $tu->format('d/m/Y') }}</span>
                </button>
                <input type="hidden" name="tu_ngay" value="{{ $tu->format('Y-m-d') }}">
                <div class="bc-date-popup" aria-hidden="true"></div>
            </div>
            <span class="bc-filter-sep">—</span>
            <div class="bc-ngay-picker" data-name="den_ngay">
                <button type="button" class="bc-date-btn" aria-expanded="false">
                    @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'lich'])
                    <span class="bc-date-label-val">{{ $den->format('d/m/Y') }}</span>
                </button>
                <input type="hidden" name="den_ngay" value="{{ $den->format('Y-m-d') }}">
                <div class="bc-date-popup bc-date-popup--right" aria-hidden="true"></div>
            </div>
            {{-- Giữ filter đơn khi đổi ngày --}}
            @if(request('MaTN'))<input type="hidden" name="MaTN" value="{{ request('MaTN') }}">@endif
            @if(request('trang_thai'))<input type="hidden" name="trang_thai" value="{{ request('trang_thai') }}">@endif
            <button class="btn btn-light bc-btn-action" type="submit">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'khoi-phuc'])
                Làm mới
            </button>
        </form>
        <a class="btn btn-primary bc-btn-action"
           href="{{ route('quanly.bao-cao.xuat-csv', array_filter(request()->only(['tu_ngay','den_ngay','MaTN','trang_thai']))) }}">
            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'tai-len'])
            Xuất CSV
        </a>
    </div>
</div>

{{-- 4 thẻ thống kê: 1 hàng 4 cột --}}
<div class="stats stats--four-col">
    <div class="stat">
        <div>
            <div class="stat-label">Tổng số khách hàng</div>
            <div class="stat-value">{{ number_format($tongKH) }}</div>
            @if($pctKH !== null)
                <div class="bc-pct {{ $pctKH >= 0 ? 'bc-pct--up' : 'bc-pct--down' }}">
                    {{ $pctKH >= 0 ? '↑' : '↓' }} {{ abs($pctKH) }}% so với kỳ trước
                </div>
            @endif
        </div>
        <span class="stat-icon do">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'khach'])</span>
    </div>
    <div class="stat">
        <div>
            <div class="stat-label">Tổng lịch tổ chức</div>
            <div class="stat-value">{{ number_format($tongLich) }}</div>
            @if($pctLich !== null)
                <div class="bc-pct {{ $pctLich >= 0 ? 'bc-pct--up' : 'bc-pct--down' }}">
                    {{ $pctLich >= 0 ? '↑' : '↓' }} {{ abs($pctLich) }}% so với kỳ trước
                </div>
            @endif
        </div>
        <span class="stat-icon xanh">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'lich'])</span>
    </div>
    <div class="stat">
        <div>
            <div class="stat-label">Tổng số đơn đặt</div>
            <div class="stat-value">{{ number_format($tongDon) }}</div>
            @if($pctDon !== null)
                <div class="bc-pct {{ $pctDon >= 0 ? 'bc-pct--up' : 'bc-pct--down' }}">
                    {{ $pctDon >= 0 ? '↑' : '↓' }} {{ abs($pctDon) }}% so với kỳ trước
                </div>
            @endif
        </div>
        <span class="stat-icon vang">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'don'])</span>
    </div>
    <div class="stat">
        <div>
            <div class="stat-label">Đánh giá trung bình</div>
            <div class="stat-value">{{ $avgSao > 0 ? $avgSao . '/5' : '—' }}</div>
            @if($pctSao !== null)
                <div class="bc-pct {{ $pctSao >= 0 ? 'bc-pct--up' : 'bc-pct--down' }}">
                    {{ $pctSao >= 0 ? '↑' : '↓' }} {{ abs($pctSao) }}% so với kỳ trước
                </div>
            @endif
        </div>
        <span class="stat-icon vang">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'ok'])</span>
    </div>
</div>

{{-- Hàng biểu đồ --}}
<div class="bc-chart-row">

    {{-- Biểu đồ đường: theo thời gian --}}
    <section class="card bc-chart-card">
        <div class="bc-chart-header">
            <span>@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'bao-cao']) Thống kê theo thời gian</span>
        </div>
        <div style="padding:16px 20px 20px;">
            <canvas id="chart-thoi-gian" height="120"></canvas>
        </div>
    </section>

    {{-- Biểu đồ donut: theo danh mục --}}
    <section class="card bc-chart-card">
        <div class="bc-chart-header">
            <span>@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'danh-muc']) Thống kê theo danh mục</span>
        </div>
        <div style="padding:16px 20px 20px;display:flex;align-items:center;gap:20px;">
            <div style="width:180px;flex-shrink:0;">
                <canvas id="chart-danh-muc"></canvas>
            </div>
            <ul class="bc-legend" id="legend-danh-muc"></ul>
        </div>
    </section>

</div>

{{-- Hàng bảng top + biểu đồ địa điểm --}}
<div class="bc-chart-row">

    {{-- Top 5 hoạt động --}}
    <section class="card">
        <div class="bc-chart-header">
            <span>@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'hoat-dong']) Top 5 trải nghiệm được quan tâm nhất</span>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>#</th><th>Tên trải nghiệm</th><th>Số đơn</th><th>Tỷ lệ</th><th>Đánh giá</th></tr>
                </thead>
                <tbody>
                    @forelse ($topHoatDong as $i => $hd)
                        <tr>
                            <td><span class="bc-rank bc-rank--{{ $i < 3 ? $i+1 : 'other' }}">{{ $i+1 }}</span></td>
                            <td>{{ $hd->TenTN }}</td>
                            <td class="so">{{ $hd->so_don }}</td>
                            <td class="so">{{ $tongDon > 0 ? round($hd->so_don * 100 / $tongDon, 1) : 0 }}%</td>
                            <td class="so">
                                @if($hd->sao)
                                    <span style="color:#d4a017;">★</span> {{ $hd->sao }}
                                @else —
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty">Chưa có dữ liệu.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Biểu đồ cột: theo địa điểm --}}
    <section class="card bc-chart-card">
        <div class="bc-chart-header">
            <span>@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'dia-diem']) Thống kê theo địa điểm</span>
        </div>
        <div style="padding:16px 20px 20px;">
            <canvas id="chart-dia-diem" height="140"></canvas>
        </div>
    </section>

</div>

{{-- Bảng đơn chi tiết --}}
<section class="card">
    <form method="GET" action="{{ route('manager.dashboard') }}" id="form-loc-don">
        {{-- Giữ nguyên bộ lọc ngày --}}
        <input type="hidden" name="tu_ngay" value="{{ $tu->format('Y-m-d') }}">
        <input type="hidden" name="den_ngay" value="{{ $den->format('Y-m-d') }}">

        <div class="toolbar" style="padding:16px 20px;border-bottom:1px solid var(--vien);flex-wrap:wrap;gap:10px;">
            <strong>Danh sách đơn đặt lịch</strong>
            <div style="margin-left:auto;display:flex;gap:10px;align-items:center;">

                {{-- Lọc hoạt động --}}
                <select class="input chon-loc" name="MaTN" onchange="this.form.submit()"
                        aria-label="Lọc theo hoạt động" style="min-width:200px;">
                    <option value="">Hoạt động: Tất cả</option>
                    @foreach ($hoatDongs as $hd)
                        <option value="{{ $hd->MaTN }}" @selected(request('MaTN') == $hd->MaTN)>
                            {{ $hd->TenTN }}
                        </option>
                    @endforeach
                </select>

                {{-- Lọc trạng thái --}}
                <select class="input chon-loc" name="trang_thai" onchange="this.form.submit()"
                        aria-label="Lọc theo trạng thái">
                    <option value="">Trạng thái: Tất cả</option>
                    @foreach ($dsTrangThai as $tt)
                        <option value="{{ $tt }}" @selected(request('trang_thai') === $tt)>{{ $tt }}</option>
                    @endforeach
                </select>

                @if(request()->anyFilled(['MaTN','trang_thai']))
                    <a class="btn btn-light"
                       href="{{ route('manager.dashboard', request()->only(['tu_ngay','den_ngay'])) }}">
                       Bỏ lọc
                    </a>
                @endif
                <span class="dem">{{ $donList->total() }} đơn</span>
            </div>
        </div>
    </form>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Mã vé</th><th>Khách hàng</th><th>Hoạt động</th>
                    <th>Ngày đặt</th><th>NL</th><th>TE</th>
                    <th>Khuyến mãi</th><th>Tổng tiền</th><th>Trạng thái</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($donList as $don)
                    @php
                        $mauDon = match ($don->TrangThai) {
                            'Đã thanh toán'           => 'xanh',
                            'Chờ thanh toán'          => 'vang',
                            'Chờ hoàn tiền'           => 'vang',
                            'Đã hoàn tiền'            => 'xam',
                            default                   => 'do',
                        };
                    @endphp
                    <tr>
                        <td><strong>{{ $don->MaVe }}</strong></td>
                        <td>{{ $don->khachHang?->HoTen ?? '—' }}</td>
                        <td>{{ $don->lich?->hoatDong?->TenTN ?? '—' }}</td>
                        <td class="so">{{ $don->ThoiGianDat?->format('d/m/Y') }}</td>
                        <td class="so">{{ $don->SLNguoiLon }}</td>
                        <td class="so">{{ $don->SLTreEm }}</td>
                        <td>{{ $don->khuyenMai?->MaCode ?? '—' }}</td>
                        <td class="so"><strong>{{ number_format((float)$don->TongTien,0,',','.') }}đ</strong></td>
                        <td><span class="pill {{ $mauDon }}">{{ $don->TrangThai }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="empty">Không có đơn nào trong khoảng thời gian này.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @include('quan-ly.thanh-phan.phan-trang', ['dsTrang' => $donList, 'donVi' => 'đơn'])
</section>

{{-- Data cho Chart.js --}}
<script>
    window.BC_DATA = {
        thoiGian: @json($doanhThuNgay),
        danhMuc:  @json($donTheoDanhMuc),
        diaDiem:  @json($donTheoDD),
    };
</script>

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/bao-cao.css') }}">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="{{ asset('js/bao-cao.js') }}" defer></script>
@endpush
