@extends('giao-dien.quan-ly')

@section('title', 'Khuyến mãi ' . $khuyenMai->MaCode)

@php
    $hetHan = $khuyenMai->TrangThai === 'Hết hạn';
    $sapDienRa = ! $hetHan && $khuyenMai->NgayBD->isFuture();
    $tinhTrang = $hetHan ? 'Hết hạn' : ($sapDienRa ? 'Sắp diễn ra' : 'Đang áp dụng');
    $tien = fn ($so) => number_format((float) $so, 0, ',', '.') . 'đ';
    $mauDon = [
        'Đã thanh toán' => 'xanh', 'Chờ thanh toán' => 'vang', 'Chờ hoàn tiền' => 'vang',
        'Đã hoàn tiền' => 'xanh-duong', 'Đã hủy không hoàn tiền' => 'xam',
    ];
@endphp

@section('content')
    <div class="page-head">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('manager.dashboard') }}">Quản lý</a><span>›</span>
                <a href="{{ route('quanly.khuyen-mai.index') }}">Khuyến mãi</a><span>›</span>
                <span class="hien-tai">{{ $khuyenMai->MaCode }}</span>
            </div>
            <h1>{{ $khuyenMai->TenKM }}</h1>
            <p>
                <span class="code-tag">{{ $khuyenMai->MaCode }}</span>
                <span @class(['pill', 'xanh' => $tinhTrang === 'Đang áp dụng', 'xanh-duong' => $sapDienRa, 'xam' => $hetHan]) style="margin-left: 8px;">{{ $tinhTrang }}</span>
            </p>
        </div>
        <div class="thao-tac">
            <a class="btn btn-light" href="{{ route('quanly.khuyen-mai.index') }}">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'quay-lai']) Danh sách
            </a>
            @unless ($hetHan)
                <form method="POST" action="{{ route('quanly.khuyen-mai.ket-thuc', $khuyenMai) }}"
                      data-tieu-de="Kết thúc khuyến mãi" data-nut="Kết thúc"
                      data-xac-nhan="Kết thúc mã {{ $khuyenMai->MaCode }} ngay bây giờ? Khách sẽ không dùng được mã này nữa.">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-light" type="submit">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'ket-thuc']) Kết thúc ngay</button>
                </form>
            @endunless
            <a class="btn btn-primary" href="{{ route('quanly.khuyen-mai.edit', $khuyenMai) }}">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'sua']) Sửa khuyến mãi
            </a>
        </div>
    </div>

    <div class="stats bon">
        <div class="stat">
            <div><div class="stat-label">Lượt sử dụng</div><div class="stat-value">{{ (int) $thongKe->so_don }}</div></div>
            <span class="stat-icon do">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'khuyen-mai'])</span>
        </div>
        <div class="stat">
            <div><div class="stat-label">Đơn đã thanh toán</div><div class="stat-value">{{ (int) $thongKe->so_don_tt }}</div></div>
            <span class="stat-icon xanh">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'ok'])</span>
        </div>
        <div class="stat">
            <div><div class="stat-label">Tổng tiền đã giảm cho khách</div><div class="stat-value" style="font-size: 24px;">{{ $tien($thongKe->tong_giam) }}</div></div>
            <span class="stat-icon vang">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'tien'])</span>
        </div>
        <div class="stat">
            <div><div class="stat-label">Doanh thu từ đơn dùng mã</div><div class="stat-value" style="font-size: 24px;">{{ $tien($thongKe->doanh_thu) }}</div></div>
            <span class="stat-icon xam">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'bao-cao'])</span>
        </div>
    </div>

    <section class="card" style="margin-bottom: 20px;">
        <div class="card-body">
            <dl class="o-thong-tin" style="margin: 0;">
                <div>
                    <dt>Mức giảm</dt>
                    <dd class="gia-tri-giam">
                        @if ($khuyenMai->LoaiKM === 'Phần trăm')
                            {{ $khuyenMai->PhanTramGiam }}%{{ $khuyenMai->GiamToiDa ? ' (tối đa ' . $tien($khuyenMai->GiamToiDa) . ')' : '' }}
                        @else
                            {{ $tien($khuyenMai->SoTienGiam) }}
                        @endif
                    </dd>
                </div>
                <div><dt>Đơn tối thiểu</dt><dd>{{ $khuyenMai->DonToiThieu > 0 ? $tien($khuyenMai->DonToiThieu) : 'Không yêu cầu' }}</dd></div>
                <div><dt>Thời gian áp dụng</dt><dd>{{ $khuyenMai->NgayBD->format('d/m/Y H:i') }} – {{ $khuyenMai->NgayKT->format('d/m/Y H:i') }}</dd></div>
                <div><dt>Người tạo</dt><dd>{{ $khuyenMai->nhanVien?->HoTen ?? '—' }}</dd></div>
            </dl>
        </div>
    </section>

    <section class="card">
        <div class="the-dau" style="padding-bottom: 14px;">
            <div><h2>Đơn đặt lịch đã dùng mã</h2><p>Sắp xếp theo thời gian đặt mới nhất</p></div>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Mã vé</th>
                        <th>Khách hàng</th>
                        <th>Hoạt động</th>
                        <th>Thời gian đặt</th>
                        <th>Tiền giảm</th>
                        <th>Thực trả</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($donHangs as $don)
                        <tr>
                            <td class="ma">{{ $don->MaVe }}</td>
                            <td>{{ $don->khachHang?->HoTen ?? '—' }}<span class="nho">{{ $don->khachHang?->SDT }}</span></td>
                            <td>{{ $don->lich?->hoatDong?->TenTN ?? '—' }}<span class="nho">Ca {{ $don->lich?->NgayDienRa?->format('d/m/Y') }}</span></td>
                            <td class="so">{{ $don->ThoiGianDat?->format('d/m/Y H:i') }}</td>
                            <td class="so gia-tri-giam">−{{ $tien($don->tien_giam) }}</td>
                            <td class="so"><strong>{{ $tien($don->TongTien) }}</strong></td>
                            <td><span class="pill {{ $mauDon[$don->TrangThai] ?? 'xam' }}">{{ $don->TrangThai }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'trong'])
                                Chưa có đơn nào dùng mã này.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('quan-ly.thanh-phan.phan-trang', ['dsTrang' => $donHangs, 'donVi' => 'đơn'])
    </section>
@endsection
