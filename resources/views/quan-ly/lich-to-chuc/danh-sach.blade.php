@extends('giao-dien.quan-ly')
@section('title', 'Lịch tổ chức')

@section('content')

    {{-- Tiêu đề + nút thêm --}}
    <div class="page-head">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('manager.dashboard') }}">Quản lý</a>
                <span>›</span>
                <span class="hien-tai">Lịch tổ chức</span>
            </div>
            <h1>Lịch tổ chức</h1>
        </div>
        <div style="display:flex;gap:10px;">
            <a class="btn btn-light" href="{{ route('quanly.lich-to-chuc.index') }}">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'lich']) Dạng lịch
            </a>
            <a href="{{ route('quanly.lich-to-chuc.create') }}" class="btn btn-primary">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'them'])
                Thêm lịch
            </a>
        </div>
    </div>

    {{-- Thông báo --}}
    @if (session('status') || session('loi'))
        <div id="toast-thongbao" class="toast-thongbao {{ session('loi') ? 'toast-loi' : 'toast-ok' }}">
            @if (session('loi'))
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'canh-bao'])
                <span>{{ session('loi') }}</span>
            @else
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'ok'])
                <span>{{ session('status') }}</span>
            @endif
            <button type="button" class="toast-dong" onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    {{-- Bảng: toolbar + danh sách --}}
    <section class="card">

        {{-- Thanh lọc --}}
        <form id="form-loc" method="GET" action="{{ route('quanly.lich-to-chuc.index') }}" class="toolbar">

            {{-- Ô tìm kiếm (Enter để tìm) --}}
            <div class="search">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'tim'])
                <input class="input" type="search" name="tu_khoa"
                       value="{{ request('tu_khoa') }}"
                       placeholder="Tìm theo tên trải nghiệm...">
            </div>

            {{-- Dropdown lọc trải nghiệm --}}
            <div class="cus-select" data-name="MaTN">
                <button type="button" class="cus-select__btn" aria-haspopup="listbox" aria-expanded="false">
                    <span class="cus-select__label">
                        {{ request('MaTN') ? ($hoatDongs->firstWhere('MaTN', request('MaTN'))?->TenTN ?? 'Trải nghiệm: Tất cả') : 'Trải nghiệm: Tất cả' }}
                    </span>
                    @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'mui-ten'])
                </button>
                <ul class="cus-select__list" role="listbox">
                    @foreach ($hoatDongs as $hd)
                        <li class="cus-select__item @if(request('MaTN') == $hd->MaTN) is-selected @endif"
                            data-value="{{ $hd->MaTN }}" role="option">{{ $hd->TenTN }}</li>
                    @endforeach
                </ul>
                <input type="hidden" name="MaTN" value="{{ request('MaTN') }}">
            </div>

            {{-- Dropdown lọc trạng thái --}}
            <div class="cus-select" data-name="trang_thai">
                <button type="button" class="cus-select__btn" aria-haspopup="listbox" aria-expanded="false">
                    <span class="cus-select__label">
                        {{ request('trang_thai') ? 'Trạng thái: ' . request('trang_thai') : 'Trạng thái: Tất cả' }}
                    </span>
                    @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'mui-ten'])
                </button>
                <ul class="cus-select__list" role="listbox">
                    @foreach (['Còn chỗ','Hết chỗ','Đã hủy'] as $tt)
                        <li class="cus-select__item @if(request('trang_thai') === $tt) is-selected @endif"
                            data-value="{{ $tt }}" role="option">{{ $tt }}</li>
                    @endforeach
                </ul>
                <input type="hidden" name="trang_thai" value="{{ request('trang_thai') }}">
            </div>

            {{-- Lọc khoảng ngày --}}
            <div class="khoang-ngay">
                <div class="ngay-picker" data-name="tu_ngay">
                    <button type="button" class="ngay-picker__btn" aria-haspopup="true" aria-expanded="false">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4m8-4v4"/></svg>
                        <span class="ngay-picker__label">{{ request('tu_ngay') ? \Carbon\Carbon::parse(request('tu_ngay'))->format('d/m/Y') : 'Từ ngày' }}</span>
                        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'mui-ten'])
                    </button>
                    <input type="hidden" name="tu_ngay" value="{{ request('tu_ngay') }}">
                    <div class="ngay-picker__popup" role="dialog" aria-hidden="true"></div>
                </div>

                <span class="khoang-ngay__sep">—</span>

                <div class="ngay-picker" data-name="den_ngay">
                    <button type="button" class="ngay-picker__btn" aria-haspopup="true" aria-expanded="false">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4m8-4v4"/></svg>
                        <span class="ngay-picker__label">{{ request('den_ngay') ? \Carbon\Carbon::parse(request('den_ngay'))->format('d/m/Y') : 'Đến ngày' }}</span>
                        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'mui-ten'])
                    </button>
                    <input type="hidden" name="den_ngay" value="{{ request('den_ngay') }}">
                    <div class="ngay-picker__popup" role="dialog" aria-hidden="true"></div>
                </div>
            </div>

            @if (request()->anyFilled(['tu_khoa','MaTN','trang_thai','tu_ngay','den_ngay']))
                <a class="btn btn-light" href="{{ route('quanly.lich-to-chuc.index') }}">Bỏ lọc</a>
            @endif
            {{-- Submit ẩn để Enter trên ô tìm kiếm hoạt động --}}
            <button type="submit" style="display:none"></button>

        </form>

        {{-- Lỗi khoảng ngày --}}
        <div id="ngay-loi" class="ngay-loi" style="display:none;padding:6px 18px 0;">
            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'canh-bao'])
            <span>Ngày bắt đầu phải trước ngày kết thúc.</span>
        </div>

        {{-- Bảng danh sách --}}
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Mã</th>
                        <th>Hoạt động trải nghiệm</th>
                        <th>Ngày diễn ra</th>
                        <th>Giờ bắt đầu</th>
                        <th>Hướng dẫn viên</th>
                        <th>Chỗ đã đặt / Tối đa</th>
                        <th>Trạng thái</th>
                        <th class="cot-thao-tac">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($lichs as $lich)
                        @php
                            $daDat  = (int) ($lich->da_dat_nl ?? 0) + (int) ($lich->da_dat_te ?? 0);
                            $conLai = $lich->SoChoToiDa - $daDat;
                            $pill   = match ($lich->TrangThai) {
                                'Còn chỗ' => 'xanh',
                                'Hết chỗ' => 'vang',
                                default   => 'xam',
                            };
                        @endphp
                        <tr>
                            <td class="ma"><strong>#{{ $lich->MaLich }}</strong></td>
                            <td>{{ $lich->hoatDong?->TenTN ?? '—' }}</td>
                            <td>{{ $lich->NgayDienRa?->format('d/m/Y') }}</td>
                            <td>{{ substr((string) $lich->GioBD, 0, 5) }}</td>
                            <td>{{ $lich->huongDanVien?->TenHDV ?? '—' }}</td>
                            <td style="text-align:center;">
                                {{ $daDat }} / {{ $lich->SoChoToiDa }}
                            </td>
                            <td><span class="pill {{ $pill }}">{{ $lich->TrangThai }}</span></td>
                            <td>
                                <div class="thao-tac">
                                    <a class="icon-btn"
                                       href="{{ route('quanly.lich-to-chuc.show', $lich) }}"
                                       title="Xem chi tiết">
                                        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'xem'])
                                    </a>
                                    @if (!($lich->NgayDienRa->isPast() && !$lich->NgayDienRa->isToday()))
                                        <a class="icon-btn"
                                           href="{{ route('quanly.lich-to-chuc.edit', $lich) }}"
                                           title="Sửa">
                                            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'sua'])
                                        </a>
                                        <form method="POST"
                                              action="{{ route('quanly.lich-to-chuc.destroy', $lich) }}"
                                              class="form-xoa-lich"
                                              data-ma="{{ $lich->MaLich }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="icon-btn do" type="button"
                                                    onclick="moModalXoa(this)" title="Xóa">
                                                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'xoa'])
                                            </button>
                                        </form>
                                    @else
                                        <span class="da-qua-label">Đã qua</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty">
                                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'trong'])
                                Chưa có lịch tổ chức nào{{ request()->anyFilled(['tu_khoa','MaTN','trang_thai','thang']) ? ' khớp với bộ lọc' : '' }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('quan-ly.thanh-phan.phan-trang', ['dsTrang' => $lichs, 'donVi' => 'ca tổ chức'])
    </section>

    {{-- Modal xác nhận xóa --}}
    <div id="modal-xoa" class="modal-xoa-overlay" aria-hidden="true" onclick="dongModalXoa(event)">
        <div class="modal-xoa-box" role="dialog" aria-modal="true">
            <button class="modal-xoa-dong" type="button" onclick="dongModalXoa()"
                    aria-label="Đóng">×</button>
            <div class="modal-xoa-header">
                <span class="modal-xoa-icon-wrap">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         aria-hidden="true"><path d="M12 3 2 20h20L12 3Z"/><path d="M12 10v4m0 3h.01"/></svg>
                </span>
                <h2>Xóa lịch tổ chức</h2>
            </div>
            <div class="modal-xoa-body">
                <p>Bạn có chắc chắn muốn xóa lịch <strong id="modal-xoa-ma"></strong>?</p>
                <p class="modal-xoa-canh-bao">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                         aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 11v5m0-8h.01"/></svg>
                    Thao tác này không thể hoàn tác.
                </p>
            </div>
            <div class="modal-xoa-footer">
                <button class="btn btn-light" type="button" onclick="dongModalXoa()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
                    Hủy bỏ
                </button>
                <button class="btn btn-danger" type="button" id="modal-xoa-btn-xac-nhan">
                    @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'xoa'])
                    Xóa
                </button>
            </div>
        </div>
    </div>

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lich-to-chuc.css') }}">
@endpush

@push('scripts')

<script src="{{ asset('js/lich-to-chuc.js') }}" defer></script>
@endpush
