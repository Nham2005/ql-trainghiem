@extends('giao-dien.nhan-vien')

@section('title', 'Hỗ trợ khách hàng')

@push('styles')
<style>
    .htr-search-card { padding: 18px 20px; margin-bottom: 20px; }
    .htr-search-form { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; }
    .htr-search-input { flex: 1; min-width: 260px; height: 42px; padding: 0 14px; border: 1.5px solid #d8c8bc; border-radius: 10px; font-size: 14.5px; font-family: inherit; background: #fff; }
    .htr-search-input:focus { outline: none; border-color: #7f0e12; box-shadow: 0 0 0 3px rgba(127, 14, 18, .08); }
    .htr-search-btn { height: 42px; padding: 0 18px; border-radius: 10px; font-size: 14px; font-weight: 600; display: inline-flex; align-items: center; gap: 7px; cursor: pointer; text-decoration: none; }

    .htr-bo-loc { display: flex; flex-wrap: wrap; gap: 12px; justify-content: space-between; align-items: center; padding: 18px 20px 14px; border-bottom: 1px solid #f0e6de; }
    .htr-tabs { display: flex; flex-wrap: wrap; gap: 8px; }
    .htr-tab { padding: 7px 14px; border-radius: 999px; font-size: 13px; font-weight: 600; text-decoration: none; color: #5c4b45; background: #f6efe9; border: 1px solid #eadcd1; transition: .15s; }
    .htr-tab:hover { border-color: #b3141b; color: #b3141b; }
    .htr-tab.is-active { background: #7f0e12; color: #fff; border-color: #7f0e12; }

    .htr-card-body { padding: 0 0 18px; }
    .htr-card-body .table-wrap { width: 100%; overflow-x: auto; }
    .htr-card-body .table { width: 100%; border-collapse: collapse; }
    .htr-card-body .table th:first-child,
    .htr-card-body .table td:first-child { padding-left: 20px; }
    .htr-card-body .table th:last-child,
    .htr-card-body .table td:last-child { padding-right: 20px; }

    .htr-user-cell { display: flex; align-items: center; gap: 11px; }
    .htr-avatar { width: 38px; height: 38px; border-radius: 50%; background: #7f0e12; color: #fff; font-weight: 700; font-size: 14px; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .htr-msg-preview { max-width: 340px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: #2d221e; }
    .htr-btn-action { width: 152px; height: 33px; padding: 0 10px; font-size: 12.5px; font-weight: 600; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; white-space: nowrap; box-sizing: border-box; text-decoration: none; }

    .htr-phan-trang { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; padding: 16px 20px 0; border-top: 1px solid #f0e6de; margin-top: 4px; font-size: 13px; color: #7a6a64; }
    .htr-trang-list { display: flex; align-items: center; gap: 6px; }
    .htr-trang-btn { display: inline-flex; align-items: center; justify-content: center; min-width: 34px; height: 34px; padding: 0 10px; border-radius: 8px; border: 1px solid #e5d8ce; background: #fff; color: #4a3b35; font-weight: 600; text-decoration: none; transition: .15s; }
    .htr-trang-btn:hover { border-color: #7f0e12; color: #7f0e12; }
    .htr-trang-btn.is-active { background: #7f0e12; border-color: #7f0e12; color: #fff; }
    .htr-trang-btn.is-disabled { opacity: .45; pointer-events: none; background: #f8f3ef; }
</style>
@endpush

@section('content')
    <div class="page-head">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('employee.dashboard') }}">Nhân viên</a><span>›</span><span class="hien-tai">Hỗ trợ khách hàng</span>
            </div>
            <h1>Hỗ trợ khách hàng</h1>
        </div>
    </div>

    {{-- 4 thẻ thống kê nhanh --}}
    <div class="stats bon">
        <div class="stat">
            <div>
                <div class="stat-label">Chờ phản hồi</div>
                <div class="stat-value">{{ $dem['cho_phan_hoi'] }}</div>
                <div class="xu-huong">Khách nhắn tin chưa trả lời</div>
            </div>
            <span class="stat-icon vang">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'canh-bao'])</span>
        </div>
        <div class="stat">
            <div>
                <div class="stat-label">Tổng hội thoại</div>
                <div class="stat-value">{{ $dem['tong_hoi_thoai'] }}</div>
                <div class="xu-huong">Khách hàng đã liên hệ</div>
            </div>
            <span class="stat-icon xanh">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'khach'])</span>
        </div>
        <div class="stat">
            <div>
                <div class="stat-label">Tin nhắn hôm nay</div>
                <div class="stat-value">{{ $dem['tin_hom_nay'] }}</div>
                <div class="xu-huong">Ngày {{ today()->format('d/m/Y') }}</div>
            </div>
            <span class="stat-icon xanh">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'don'])</span>
        </div>
        <div class="stat">
            <div>
                <div class="stat-label">Đã phản hồi</div>
                <div class="stat-value">{{ $dem['da_phan_hoi'] }}</div>
                <div class="xu-huong">Hội thoại đã tư vấn</div>
            </div>
            <span class="stat-icon do">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'ok'])</span>
        </div>
    </div>

    {{-- Thanh tìm kiếm nhanh --}}
    <section class="card htr-search-card">
        <form class="htr-search-form" method="GET" action="{{ route('nhanvien.ho-tro.index') }}">
            @if ($loc !== 'tat-ca')
                <input type="hidden" name="loc" value="{{ $loc }}">
            @endif

            <input type="text"
                   name="tu_khoa"
                   value="{{ $tuKhoa }}"
                   class="htr-search-input"
                   placeholder="Tìm theo tên khách hàng, số điện thoại, email hoặc nội dung tin nhắn...">

            <button type="submit" class="btn btn-primary htr-search-btn">Tìm kiếm</button>

            @if ($tuKhoa !== '')
                <a href="{{ route('nhanvien.ho-tro.index', ['loc' => $loc]) }}" class="btn btn-light htr-search-btn">Đặt lại</a>
            @endif
        </form>
    </section>

    {{-- Bảng danh sách hội thoại --}}
    <section class="card" style="padding: 0;">
        <div class="htr-bo-loc">
            <div class="htr-tabs">
                <a href="{{ route('nhanvien.ho-tro.index', ['loc' => 'tat-ca', 'tu_khoa' => $tuKhoa]) }}"
                   @class(['htr-tab', 'is-active' => $loc === 'tat-ca'])>
                    Tất cả hội thoại ({{ $dem['tong_hoi_thoai'] }})
                </a>
                <a href="{{ route('nhanvien.ho-tro.index', ['loc' => 'cho-phan-hoi', 'tu_khoa' => $tuKhoa]) }}"
                   @class(['htr-tab', 'is-active' => $loc === 'cho-phan-hoi'])>
                    Chờ phản hồi ({{ $dem['cho_phan_hoi'] }})
                </a>
            </div>
        </div>

        <div class="htr-card-body">
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 54px;">STT</th>
                            <th>Khách hàng</th>
                            <th>Đơn đặt lịch</th>
                            <th>Tin nhắn gần nhất</th>
                            <th>Thời gian</th>
                            <th>Trạng thái</th>
                            <th style="width: 172px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($hoiThoais as $ht)
                            @php
                                $kh = $ht['khach_hang'];
                                $tc = $ht['tin_cuoi'];
                                $chuCaiDau = mb_strtoupper(mb_substr(trim((string) ($kh->HoTen ?? 'K')), 0, 1));
                            @endphp
                            <tr>
                                <td class="so">{{ $hoiThoais->firstItem() + $loop->index }}</td>
                                <td>
                                    <div class="htr-user-cell">
                                        <span class="htr-avatar">{{ $chuCaiDau }}</span>
                                        <div>
                                            <strong>{{ $kh->HoTen ?? 'Khách hàng #' . $kh->MaKH }}</strong>
                                            <span class="nho">{{ $kh->SDT ?? $kh->Email ?? '—' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td style="white-space: nowrap;">
                                    <strong>{{ $ht['tong_don'] }} đơn</strong>
                                    <span class="nho">{{ $ht['tong_tin'] }} tin nhắn</span>
                                </td>
                                <td>
                                    @if ($tc)
                                        <div class="htr-msg-preview" title="{{ $tc->NoiDung }}">
                                            @if (! $ht['cho_phan_hoi'])
                                                <span style="color: #7f0e12; font-weight: 600;">NV:</span>
                                            @endif
                                            {{ $tc->NoiDung }}
                                        </div>
                                    @else
                                        <span class="nho">—</span>
                                    @endif
                                </td>
                                <td class="so" style="white-space: nowrap;">
                                    {{ $tc && $tc->ThoiGian ? $tc->ThoiGian->format('H:i d/m/Y') : '—' }}
                                </td>
                                <td>
                                    @if ($ht['cho_phan_hoi'])
                                        <span class="pill vang">Chờ phản hồi</span>
                                    @else
                                        <span class="pill xanh">Đã phản hồi</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($ht['cho_phan_hoi'])
                                        <a href="{{ route('nhanvien.ho-tro.show', $kh->MaKH) }}"
                                           class="btn btn-primary htr-btn-action">
                                            Trả lời ngay
                                        </a>
                                    @else
                                        <a href="{{ route('nhanvien.ho-tro.show', $kh->MaKH) }}"
                                           class="btn btn-light htr-btn-action">
                                            Xem &amp; Nhắn tin
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="empty">Không có cuộc trò chuyện nào phù hợp điều kiện lọc.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Phân trang --}}
            @if ($hoiThoais->hasPages())
                <div class="htr-phan-trang">
                    <div>
                        Hiển thị <strong>{{ $hoiThoais->firstItem() }}–{{ $hoiThoais->lastItem() }}</strong>
                        trên tổng <strong>{{ $hoiThoais->total() }}</strong> hội thoại
                    </div>
                    <nav class="htr-trang-list" aria-label="Phân trang hỗ trợ">
                        @if ($hoiThoais->onFirstPage())
                            <span class="htr-trang-btn is-disabled">‹ Trước</span>
                        @else
                            <a class="htr-trang-btn" href="{{ $hoiThoais->previousPageUrl() }}">‹ Trước</a>
                        @endif

                        @foreach ($hoiThoais->getUrlRange(1, $hoiThoais->lastPage()) as $trang => $url)
                            @if ($trang == $hoiThoais->currentPage())
                                <span class="htr-trang-btn is-active">{{ $trang }}</span>
                            @else
                                <a class="htr-trang-btn" href="{{ $url }}">{{ $trang }}</a>
                            @endif
                        @endforeach

                        @if ($hoiThoais->hasMorePages())
                            <a class="htr-trang-btn" href="{{ $hoiThoais->nextPageUrl() }}">Sau ›</a>
                        @else
                            <span class="htr-trang-btn is-disabled">Sau ›</span>
                        @endif
                    </nav>
                </div>
            @endif
        </div>
    </section>
@endsection