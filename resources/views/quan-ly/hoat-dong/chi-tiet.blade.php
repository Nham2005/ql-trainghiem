@extends('giao-dien.quan-ly')

@section('title', $hoatDong->TenTN)

@section('content')
    @php
        $dangMo = $hoatDong->TrangThai === 'Đang mở';
        $coAnh = $hoatDong->HinhAnh && Storage::disk('public')->exists($hoatDong->HinhAnh);
        $gio = intdiv($hoatDong->ThoiLuong, 60);
        $phut = $hoatDong->ThoiLuong % 60;
        $coTheXoa = $hoatDong->lichs_count === 0 && $hoatDong->danh_gias_count === 0;
    @endphp

    <div class="page-head">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('manager.dashboard') }}">Quản lý</a><span>›</span>
                <a href="{{ route('quanly.hoat-dong.index') }}">Hoạt động trải nghiệm</a><span>›</span>
                <span class="hien-tai">{{ $hoatDong->TenTN }}</span>
            </div>
            <h1>{{ $hoatDong->TenTN }}</h1>
        </div>
        <div class="thao-tac">
            <a class="btn btn-light" href="{{ route('quanly.hoat-dong.index') }}">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'quay-lai']) Danh sách
            </a>
            <a class="btn btn-outline" href="{{ route('quanly.hoat-dong.edit', $hoatDong) }}">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'sua']) Sửa
            </a>
            <form method="POST" action="{{ route('quanly.hoat-dong.destroy', $hoatDong) }}"
                  data-tieu-de="Xóa hoạt động" data-nut="Xóa"
                  data-xac-nhan="Xóa “{{ $hoatDong->TenTN }}”? Thao tác này không thể hoàn tác.">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger" type="submit" @disabled(! $coTheXoa)
                        title="{{ $coTheXoa ? 'Xóa hoạt động' : 'Đã có lịch tổ chức hoặc đánh giá, chỉ có thể Tạm ngưng' }}">
                    @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'xoa']) Xóa
                </button>
            </form>
        </div>
    </div>

    <div class="chia-cot">
        <section class="card">
            @if ($coAnh)
                <img src="{{ asset('storage/' . $hoatDong->HinhAnh) }}" alt="{{ $hoatDong->TenTN }}"
                     style="width: 100%; max-height: 300px; object-fit: cover; border-radius: 12px 12px 0 0; display: block;">
            @endif
            <div class="card-body">
                <dl class="thong-tin">
                    <div><dt>Danh mục</dt><dd>
                        @if ($hoatDong->danhMuc)
                            <a href="{{ route('quanly.danh-muc-trai-nghiem.show', $hoatDong->danhMuc) }}">{{ $hoatDong->danhMuc->TenDM }}</a>
                        @else — @endif
                    </dd></div>
                    <div><dt>Địa điểm</dt><dd>{{ $hoatDong->diaDiem?->TenDD ?? '—' }}{{ $hoatDong->diaDiem ? ', ' . $hoatDong->diaDiem->TenTinh : '' }}</dd></div>
                    <div><dt>Giá người lớn</dt><dd>{{ number_format($hoatDong->GiaNguoiLon, 0, ',', '.') }}đ</dd></div>
                    <div><dt>Giá trẻ em</dt><dd>{{ number_format($hoatDong->GiaTreEm, 0, ',', '.') }}đ</dd></div>
                    <div><dt>Thời lượng</dt><dd>{{ $gio ? $gio . ' giờ' : '' }}{{ $phut ? ' ' . $phut . ' phút' : '' }}</dd></div>
                    <div><dt>Thời gian mở bán</dt><dd>
                        @if ($hoatDong->NgayBD || $hoatDong->NgayKT)
                            {{ $hoatDong->NgayBD?->format('d/m/Y') ?? '…' }} – {{ $hoatDong->NgayKT?->format('d/m/Y') ?? '…' }}
                        @else
                            Không giới hạn
                        @endif
                    </dd></div>
                    <div><dt>Đánh giá</dt><dd>{{ $hoatDong->sao_tb ? number_format($hoatDong->sao_tb, 1) . ' ★' : 'Chưa có' }} ({{ $hoatDong->danh_gias_count }} lượt)</dd></div>
                    <div><dt>Tổng số ca đã tạo</dt><dd>{{ $hoatDong->lichs_count }} ca</dd></div>
                </dl>

                <div class="gioi-thieu" style="white-space: pre-line;">{{ $hoatDong->MoTa }}</div>
            </div>

            <div class="toolbar" style="border-top: 1px solid var(--vien);">
                <strong>Các ca sắp tới</strong>
                <span class="dem">{{ $caSapToi->count() }} ca</span>
                @if (Route::has('quanly.lich-to-chuc.create'))
                    <a class="btn btn-light btn-sm" style="margin-left: auto;" href="{{ route('quanly.lich-to-chuc.index', ['MaTN' => $hoatDong->MaTN]) }}">
                        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'lich']) Mở Lịch tổ chức
                    </a>
                @endif
            </div>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr><th>Ngày</th><th>Giờ</th><th>Hướng dẫn viên</th><th>Đã đặt</th><th>Trạng thái</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($caSapToi as $ca)
                            <tr>
                                <td class="so">{{ $ca->NgayDienRa->format('d/m/Y') }}</td>
                                <td class="so">{{ substr((string) $ca->GioBD, 0, 5) }}</td>
                                <td>{{ $ca->huongDanVien?->TenHDV ?? '—' }}</td>
                                <td class="so">{{ (int) $ca->so_nguoi_lon + (int) $ca->so_tre_em }}/{{ $ca->SoChoToiDa }}</td>
                                <td><span @class(['pill', 'xanh' => $ca->TrangThai === 'Còn chỗ', 'vang' => $ca->TrangThai !== 'Còn chỗ'])>{{ $ca->TrangThai }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="empty">Chưa có ca nào sắp diễn ra. Tạo ca trong mục Lịch tổ chức để khách đặt được.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="toolbar" style="border-top: 1px solid var(--vien);">
                <strong>Đánh giá gần đây</strong>
                <span class="dem">{{ $hoatDong->danh_gias_count }} đánh giá</span>
            </div>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr><th>Khách hàng</th><th>Số sao</th><th>Nội dung</th><th>Thời gian</th><th>Trạng thái</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($danhGias as $dg)
                            <tr>
                                <td>{{ $dg->khachHang?->HoTen ?? '—' }}</td>
                                <td class="so">{{ str_repeat('★', $dg->SoSao) }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($dg->NoiDung, 90) ?: '—' }}</td>
                                <td class="so">{{ $dg->TGDanhGia?->format('d/m/Y') }}</td>
                                <td><span @class(['pill', 'xanh' => $dg->TrangThai === 'Hiển thị', 'xam' => $dg->TrangThai !== 'Hiển thị'])>{{ $dg->TrangThai }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="empty">Chưa có đánh giá nào.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Cột phải: trạng thái mở bán --}}
        <section class="card">
            <div class="card-body">
                <h2 class="card-title">Trạng thái mở bán</h2>
                <p class="card-sub">
                    Hiện tại: <span @class(['pill', 'xanh' => $dangMo, 'xam' => ! $dangMo])>{{ $hoatDong->TrangThai }}</span>
                </p>

                @if ($dangMo)
                    <p class="card-sub">Tạm ngưng thì hoạt động không hiện cho khách và không nhận đơn mới. Các đơn đã đặt vẫn giữ nguyên.</p>
                    @if ($caSapToi->isNotEmpty())
                        <div class="alert warn" style="margin-bottom: 16px;">
                            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'canh-bao'])
                            <p>Còn <strong style="display: inline;">{{ $caSapToi->count() }} ca sắp diễn ra</strong>. Nếu không tổ chức nữa, hãy hủy các ca này trong Lịch tổ chức.</p>
                        </div>
                    @endif
                    <form method="POST" action="{{ route('quanly.hoat-dong.trang-thai', $hoatDong) }}"
                          data-tieu-de="Tạm ngưng hoạt động" data-nut="Tạm ngưng"
                          data-xac-nhan="Tạm ngưng “{{ $hoatDong->TenTN }}”? Khách sẽ không thấy và không đặt mới được.">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-danger btn-block" type="submit">
                            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'ngung']) Tạm ngưng
                        </button>
                    </form>
                @else
                    <p class="card-sub">Mở bán lại để khách thấy và đặt được hoạt động này.</p>
                    <form method="POST" action="{{ route('quanly.hoat-dong.trang-thai', $hoatDong) }}"
                          data-tieu-de="Mở bán lại" data-kieu="xanh" data-nut="Mở bán lại"
                          data-xac-nhan="Mở bán lại “{{ $hoatDong->TenTN }}” cho khách?">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-primary btn-block" type="submit">
                            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'khoi-phuc']) Mở bán lại
                        </button>
                    </form>
                @endif

                <a class="btn btn-light btn-block" style="margin-top: 10px;" href="{{ route('trainghiem.chitiet', $hoatDong->MaTN) }}" target="_blank" rel="noopener">
                    @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'xem']) Xem trang khách hàng
                </a>
            </div>
        </section>
    </div>
@endsection
