@extends('layouts.quanly')
@section('title', 'Chi tiết lịch #' . $lich->MaLich)

@section('content')

    @php
        $conCho  = $lich->SoChoToiDa - $daDat;
        $pill = match ($lich->TrangThai) {
            'Còn chỗ' => 'xanh',
            'Hết chỗ' => 'vang',
            default   => 'xam',
        };
    @endphp

    <div class="page-head">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('manager.dashboard') }}">Quản lý</a><span>›</span>
                <a href="{{ route('quanly.lich-to-chuc.index') }}">Lịch tổ chức</a><span>›</span>
                <span class="hien-tai">Lịch #{{ $lich->MaLich }}</span>
            </div>
            <h1>Chi tiết lịch tổ chức</h1>
        </div>
        <div class="thao-tac">
            <a class="btn btn-light" href="{{ route('quanly.lich-to-chuc.index') }}">
                @include('quanly.partials.icon', ['ten' => 'quay-lai']) Danh sách
            </a>
            <a class="btn btn-outline" href="{{ route('quanly.lich-to-chuc.edit', $lich) }}">
                @include('quanly.partials.icon', ['ten' => 'sua']) Sửa lịch
            </a>
        </div>
    </div>

    <div class="chia-cot">

        {{-- Cột trái: thông tin ca --}}
        <section class="card">
            <div class="card-body">

                <dl class="thong-tin">
                    <div>
                        <dt>Mã lịch</dt>
                        <dd><strong>#{{ $lich->MaLich }}</strong></dd>
                    </div>
                    <div>
                        <dt>Hoạt động trải nghiệm</dt>
                        <dd>{{ $lich->hoatDong?->TenTN ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt>Địa điểm</dt>
                        <dd>{{ $lich->hoatDong?->diaDiem?->TenDD ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt>Ngày diễn ra</dt>
                        <dd>{{ $lich->NgayDienRa?->format('d/m/Y') }}</dd>
                    </div>
                    <div>
                        <dt>Giờ bắt đầu</dt>
                        <dd>{{ substr((string) $lich->GioBD, 0, 5) }}</dd>
                    </div>
                    <div>
                        <dt>Hướng dẫn viên</dt>
                        <dd>{{ $lich->huongDanVien?->TenHDV ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt>Nhân viên phụ trách</dt>
                        <dd>{{ $lich->nhanVien?->HoTen ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt>Số chỗ tối đa</dt>
                        <dd>{{ $lich->SoChoToiDa }} chỗ</dd>
                    </div>
                    <div>
                        <dt>Đã đặt / Còn lại</dt>
                        <dd>{{ $daDat }} đặt · {{ $conCho > 0 ? $conCho . ' còn' : 'Hết chỗ' }}</dd>
                    </div>
                    <div>
                        <dt>Trạng thái</dt>
                        <dd><span class="pill {{ $pill }}">{{ $lich->TrangThai }}</span></dd>
                    </div>
                </dl>

            </div>
        </section>

        {{-- Cột phải: danh sách đơn đặt --}}
        <section class="card">
            <div class="toolbar" style="padding: 16px 20px; border-bottom: 1px solid var(--vien);">
                <strong>Đơn đặt chỗ trong ca này</strong>
                <span class="dem">{{ $lich->donDatLichs->count() }} đơn</span>
            </div>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Mã vé</th>
                            <th>Khách hàng</th>
                            <th>Người lớn</th>
                            <th>Trẻ em</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($lich->donDatLichs as $don)
                            @php
                                $donPill = match ($don->TrangThai) {
                                    'Đã thanh toán'   => 'xanh',
                                    'Chờ thanh toán'  => 'vang',
                                    default           => 'xam',
                                };
                            @endphp
                            <tr>
                                <td><strong>{{ $don->MaVe }}</strong></td>
                                <td>{{ $don->khachHang?->HoTen ?? '—' }}</td>
                                <td class="so">{{ $don->SLNguoiLon }}</td>
                                <td class="so">{{ $don->SLTreEm }}</td>
                                <td class="so">{{ number_format((float) $don->TongTien, 0, ',', '.') }} đ</td>
                                <td><span class="pill {{ $donPill }}">{{ $don->TrangThai }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty">Ca này chưa có đơn đặt chỗ nào.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

    </div>

@endsection
