@extends('giao-dien.quan-ly')

@section('title', 'Tổng quan')

@php
    $tien = fn ($so) => number_format((float) $so, 0, ',', '.') . 'đ';
    // Rút gọn tiền cho thẻ thống kê: 842.600.000 -> 842,6tr
    $tienGon = function ($so) {
        $so = (float) $so;
        if ($so >= 1e9) return number_format($so / 1e9, 1, ',', '.') . ' tỷ';
        if ($so >= 1e6) return number_format($so / 1e6, 1, ',', '.') . 'tr';
        return number_format($so, 0, ',', '.') . 'đ';
    };
    $the = [
        ['khoa' => 'doanh_thu', 'nhan' => 'Doanh thu',        'gia_tri' => $tienGon($chiSo['doanh_thu']),            'icon' => 'tien',  'mau' => 'do',   'tot_khi_tang' => true],
        ['khoa' => 'so_don',    'nhan' => 'Số đơn đặt lịch',  'gia_tri' => number_format($chiSo['so_don'], 0, ',', '.'),  'icon' => 'don',   'mau' => 'vang', 'tot_khi_tang' => true],
        ['khoa' => 'so_khach',  'nhan' => 'Khách tham gia',   'gia_tri' => number_format($chiSo['so_khach'], 0, ',', '.'), 'icon' => 'khach', 'mau' => 'xanh', 'tot_khi_tang' => true],
        ['khoa' => 'ty_le_huy', 'nhan' => 'Tỷ lệ hủy',        'gia_tri' => number_format($chiSo['ty_le_huy'], 1, ',', '.') . '%', 'icon' => 'huy', 'mau' => 'xam', 'tot_khi_tang' => false],
    ];
    $mauTrangThai = [
        'Đã thanh toán' => '#2f7a45', 'Chờ thanh toán' => '#d4a017', 'Chờ hoàn tiền' => '#e0782b',
        'Đã hoàn tiền' => '#2f5c96', 'Đã hủy không hoàn tiền' => '#b3141b',
    ];
    $linkLich = Route::has('quanly.lich-to-chuc.index') ? route('quanly.lich-to-chuc.index') : null;
    $linkBaoCao = Route::has('quanly.bao-cao.index') ? route('quanly.bao-cao.index') : null;
@endphp

@section('content')
    <div class="page-head">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('manager.dashboard') }}">Quản lý</a><span>›</span><span class="hien-tai">Tổng quan</span>
            </div>
            <h1>Tổng quan &amp; Báo cáo</h1>
            <p>Số liệu từ {{ $tu->format('d/m/Y') }} đến {{ $den->format('d/m/Y') }}, so sánh với kỳ liền trước có cùng số ngày.</p>
        </div>
        <div class="thao-tac">
            <nav class="chon-ky" aria-label="Chọn khoảng thời gian">
                @foreach ($dsKy as $khoa => $nhan)
                    <a href="{{ route('manager.dashboard', ['ky' => $khoa]) }}" @class(['is-active' => $ky === $khoa])>{{ $nhan }}</a>
                @endforeach
            </nav>
            @if ($linkBaoCao)
                <a class="btn btn-primary" href="{{ $linkBaoCao }}">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'bao-cao']) Báo cáo chi tiết</a>
            @endif
        </div>
    </div>

    {{-- 4 thẻ chỉ số --}}
    <div class="stats bon">
        @foreach ($the as $t)
            @php
                $pt = $thayDoi[$t['khoa']];
                $tot = $pt === null ? null : (($pt >= 0) === $t['tot_khi_tang']);
            @endphp
            <div class="stat">
                <div>
                    <div class="stat-label">{{ $t['nhan'] }}</div>
                    <div class="stat-value">{{ $t['gia_tri'] }}</div>
                    <div class="xu-huong">
                        @if ($pt === null)
                            Chưa có dữ liệu kỳ trước
                        @else
                            <b @class(['giam' => ! $tot])>{{ $pt >= 0 ? '▲' : '▼' }} {{ number_format(abs($pt), 1, ',', '.') }}%</b> so với kỳ trước
                        @endif
                    </div>
                </div>
                <span class="stat-icon {{ $t['mau'] }}">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => $t['icon']])</span>
            </div>
        @endforeach
    </div>

    {{-- Biểu đồ --}}
    <div class="luoi-2">
        <section class="card">
            <div class="the-dau">
                <div><h2>Doanh thu theo ngày</h2><p>Đơn đã thanh toán · đơn vị: đồng</p></div>
                <nav class="chon-ky nho" aria-label="Chọn số liệu">
                    <a href="#" class="is-active" data-bieu-do="tien">Doanh thu</a>
                    <a href="#" data-bieu-do="so">Số đơn</a>
                </nav>
            </div>
            <div class="khung-bieu-do"><canvas id="bd-doanh-thu"></canvas></div>
        </section>

        <section class="card">
            <div class="the-dau"><div><h2>Số đơn theo danh mục</h2><p>Tất cả trạng thái đơn</p></div></div>
            <div class="khung-bieu-do">
                @if ($donTheoDanhMuc->isEmpty())
                    <p class="empty">Chưa có đơn trong kỳ này.</p>
                @else
                    <canvas id="bd-danh-muc"></canvas>
                @endif
            </div>
        </section>
    </div>

    <div class="luoi-2" style="grid-template-columns: minmax(0, 1fr) minmax(0, 1.6fr);">
        <div style="display: grid; gap: 20px;">
            <section class="card">
                <div class="the-dau"><div><h2>Trạng thái đơn đặt lịch</h2><p>{{ number_format($trangThaiDon->sum(), 0, ',', '.') }} đơn trong kỳ</p></div></div>
                <div class="khung-bieu-do" style="height: 230px;">
                    @if ($trangThaiDon->isEmpty())
                        <p class="empty">Chưa có đơn trong kỳ này.</p>
                    @else
                        <canvas id="bd-trang-thai"></canvas>
                    @endif
                </div>
            </section>

            <section class="card">
                <div class="the-dau"><div><h2>Cần xử lý</h2><p>Các việc nên kiểm tra hôm nay</p></div></div>
                <div class="viec-can-lam">
                    @foreach ($canXuLy as $viec)
                        @php $link = $viec['route'] && Route::has($viec['route']) ? route($viec['route']) : null; @endphp
                        @if ($link)
                            <a class="{{ $viec['so'] ? $viec['mau'] : 'xanh' }}" href="{{ $link }}">
                        @else
                            <div class="{{ $viec['so'] ? $viec['mau'] : 'xanh' }}">
                        @endif
                            <span class="so-luong">{{ $viec['so'] }}</span>
                            <span><strong>{{ $viec['tieu_de'] }}</strong><small>{{ $viec['so'] ? $viec['mo_ta'] : 'Không có gì cần xử lý' }}</small></span>
                            @if ($link)<span class="mui">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'mui-ten'])</span>@endif
                        @if ($link)
                            </a>
                        @else
                            </div>
                        @endif
                    @endforeach
                </div>
            </section>
        </div>

        <section class="card">
            <div class="the-dau" style="padding-bottom: 14px;">
                <div><h2>Top 5 hoạt động bán chạy</h2><p>Theo số đơn đã thanh toán trong kỳ</p></div>
                @if ($linkBaoCao)<a href="{{ $linkBaoCao }}">Xem báo cáo chi tiết</a>@endif
            </div>
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>#</th><th>Hoạt động</th><th>Số đơn</th><th>Số khách</th><th>Doanh thu</th><th>Đánh giá</th></tr></thead>
                    <tbody>
                        @forelse ($topHoatDong as $i => $hd)
                            <tr>
                                <td><span @class(['hang', 'top' => $i < 3])>{{ $i + 1 }}</span></td>
                                <td>
                                    <div class="nguoi">
                                        @if ($hd->HinhAnh)<img class="anh-nho" src="{{ asset('storage/' . $hd->HinhAnh) }}" alt="">@endif
                                        <div><strong>{{ $hd->TenTN }}</strong><span class="nho">{{ $hd->TenTinh }}</span></div>
                                    </div>
                                </td>
                                <td class="so">{{ $hd->so_don }}</td>
                                <td class="so">{{ $hd->so_khach }}</td>
                                <td class="so"><strong>{{ $tien($hd->doanh_thu) }}</strong></td>
                                <td class="so">{{ $hd->sao ? '★ ' . number_format($hd->sao, 1, ',', '.') : '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="empty">Chưa có đơn đã thanh toán trong kỳ này.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    {{-- Ca sắp diễn ra --}}
    <section class="card">
        <div class="the-dau" style="padding-bottom: 14px;">
            <div><h2>Ca sắp diễn ra trong 7 ngày</h2><p>Từ {{ today()->format('d/m') }} đến {{ today()->addDays(6)->format('d/m/Y') }}</p></div>
            @if ($linkLich)<a href="{{ $linkLich }}">Mở Lịch tổ chức</a>@endif
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Ngày</th><th>Giờ</th><th>Hoạt động</th><th>Hướng dẫn viên</th><th>Tỷ lệ lấp chỗ</th><th>Trạng thái</th></tr></thead>
                <tbody>
                    @forelse ($caSapToi as $ca)
                        @php
                            $daDat = (int) $ca->da_dat_nl + (int) $ca->da_dat_te;
                            $tyLe = $ca->SoChoToiDa ? min(100, round($daDat * 100 / $ca->SoChoToiDa)) : 0;
                            $hdvNgung = $ca->huongDanVien?->TrangThai === 'Ngừng hoạt động';
                        @endphp
                        <tr>
                            <td class="so"><strong>{{ $ca->NgayDienRa->format('d/m/Y') }}</strong></td>
                            <td class="so">{{ substr((string) $ca->GioBD, 0, 5) }}</td>
                            <td>{{ $ca->hoatDong?->TenTN }}</td>
                            <td>
                                {{ $ca->huongDanVien?->TenHDV ?? 'Chưa phân công' }}
                                @if ($hdvNgung)<span class="pill do" style="margin-left: 6px;">Đã ngừng HĐ</span>@endif
                            </td>
                            <td>
                                <div class="lap-cho">
                                    <span class="thanh"><i @class(['day' => $tyLe >= 100]) style="width: {{ $tyLe }}%"></i></span>
                                    <span>{{ $daDat }}/{{ $ca->SoChoToiDa }}</span>
                                </div>
                            </td>
                            <td><span @class(['pill', 'xanh' => $ca->TrangThai === 'Còn chỗ', 'xam' => $ca->TrangThai !== 'Còn chỗ'])>{{ $ca->TrangThai }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty">Không có ca nào trong 7 ngày tới.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

@push('scripts')
    {{-- Thư viện vẽ biểu đồ Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script>
        const doanhThu = @json($doanhThuNgay);
        const danhMuc = @json($donTheoDanhMuc);
        const trangThai = @json($trangThaiDon);
        const mauTrangThai = @json($mauTrangThai);

        Chart.defaults.font.family = "'Be Vietnam Pro', sans-serif";
        Chart.defaults.color = '#7a6a64';
        const tien = (so) => Number(so).toLocaleString('vi-VN') + 'đ';
        const tienGon = (so) => so >= 1e6 ? (so / 1e6).toLocaleString('vi-VN', { maximumFractionDigits: 1 }) + 'tr' : so.toLocaleString('vi-VN');

        // 1. Doanh thu / số đơn theo ngày (đường)
        const vungDo = (ctx) => {
            const g = ctx.chart.ctx.createLinearGradient(0, 0, 0, ctx.chart.height);
            g.addColorStop(0, '#b3141b33'); g.addColorStop(1, '#b3141b00');
            return g;
        };
        let dangXemSo = false; // false: doanh thu, true: số đơn
        const bdDoanhThu = new Chart(document.getElementById('bd-doanh-thu'), {
            type: 'line',
            data: { labels: doanhThu.nhan, datasets: [{ data: doanhThu.tien, borderColor: '#b3141b', backgroundColor: vungDo, fill: true, tension: .35, pointRadius: 2, pointHoverRadius: 5 }] },
            options: {
                maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { callbacks: { label: (c) => dangXemSo ? c.parsed.y + ' đơn' : tien(c.parsed.y) } } },
                scales: { y: { beginAtZero: true, ticks: { callback: (v) => dangXemSo ? v : tienGon(v) }, grid: { color: '#f3ebe4' } }, x: { grid: { display: false }, ticks: { maxTicksLimit: 10 } } },
            },
        });
        document.querySelectorAll('[data-bieu-do]').forEach((nut) => nut.addEventListener('click', (e) => {
            e.preventDefault();
            document.querySelectorAll('[data-bieu-do]').forEach((n) => n.classList.toggle('is-active', n === nut));
            dangXemSo = nut.dataset.bieuDo === 'so';
            bdDoanhThu.data.datasets[0].data = dangXemSo ? doanhThu.so : doanhThu.tien;
            bdDoanhThu.update();
        }));

        // 2. Số đơn theo danh mục (cột)
        if (document.getElementById('bd-danh-muc')) {
            new Chart(document.getElementById('bd-danh-muc'), {
                type: 'bar',
                data: {
                    labels: danhMuc.map((d) => d.TenDM),
                    datasets: [{ data: danhMuc.map((d) => d.so), backgroundColor: danhMuc.map((d, i) => i === 0 ? '#b3141b' : '#d4a017'), borderRadius: 6, maxBarThickness: 42 }],
                },
                options: {
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false }, tooltip: { callbacks: { label: (c) => c.parsed.y + ' đơn' } } },
                    scales: { y: { beginAtZero: true, grid: { color: '#f3ebe4' } }, x: { grid: { display: false } } },
                },
            });
        }

        // 3. Trạng thái đơn (bánh vòng)
        if (document.getElementById('bd-trang-thai')) {
            const nhan = Object.keys(trangThai);
            new Chart(document.getElementById('bd-trang-thai'), {
                type: 'doughnut',
                data: { labels: nhan, datasets: [{ data: Object.values(trangThai), backgroundColor: nhan.map((n) => mauTrangThai[n] || '#9a8f8a'), borderWidth: 2 }] },
                options: {
                    maintainAspectRatio: false, cutout: '62%',
                    plugins: { legend: { position: 'right', labels: { boxWidth: 10, boxHeight: 10, usePointStyle: true } } },
                },
            });
        }
    </script>
@endpush
