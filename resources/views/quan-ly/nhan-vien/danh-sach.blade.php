@extends('giao-dien.quan-ly')

@section('title', 'Nhân viên')

@section('content')
    <div class="page-head">
        <div>
            <div class="breadcrumb"><a href="{{ route('manager.dashboard') }}">Quản lý</a><span>›</span><span class="hien-tai">Nhân viên</span></div>
            <h1>Nhân viên</h1>
            <p>Xem thông tin tài khoản nhân viên vận hành và số ca trong tháng. Thêm, sửa, khóa tài khoản do Quản trị viên (Admin) thực hiện.</p>
        </div>
    </div>

    <div class="stats">
        <div class="stat">
            <div><div class="stat-label">Tổng tài khoản</div><div class="stat-value">{{ $tongSo }}</div></div>
            <span class="stat-icon do">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'nhan-vien'])</span>
        </div>
        <div class="stat">
            <div><div class="stat-label">Đang hoạt động</div><div class="stat-value">{{ $soHoatDong }}</div></div>
            <span class="stat-icon xanh">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'ok'])</span>
        </div>
        <div class="stat">
            <div><div class="stat-label">Bị khóa</div><div class="stat-value">{{ $soBiKhoa }}</div></div>
            <span class="stat-icon xam">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'tam-dung'])</span>
        </div>
    </div>

    <section class="card">
        <form method="GET" action="{{ route('quanly.nhan-vien.index') }}" class="toolbar">
            <div class="search">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'tim'])
                <input class="input" type="search" name="tu_khoa" value="{{ request('tu_khoa') }}" placeholder="Tìm theo tên, email, SĐT...">
            </div>
            <select class="input chon-loc" name="MaVT" onchange="this.form.submit()" aria-label="Lọc theo vai trò">
                <option value="">Vai trò: Tất cả</option>
                @foreach ($vaiTros as $vt)
                    <option value="{{ $vt->MaVT }}" @selected(request('MaVT') == $vt->MaVT)>{{ $vt->TenVT }}</option>
                @endforeach
            </select>
            <select class="input chon-loc" name="trang_thai" onchange="this.form.submit()" aria-label="Lọc theo trạng thái">
                <option value="">Trạng thái: Tất cả</option>
                <option value="Hoạt động" @selected(request('trang_thai') === 'Hoạt động')>Hoạt động</option>
                <option value="Bị khóa" @selected(request('trang_thai') === 'Bị khóa')>Bị khóa</option>
            </select>
            @if (request('tu_khoa') || request('MaVT') || request('trang_thai'))
                <a class="btn btn-light" href="{{ route('quanly.nhan-vien.index') }}">Bỏ lọc</a>
            @endif
        </form>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Mã NV</th>
                        <th>Nhân viên</th>
                        <th>Số điện thoại</th>
                        <th>Vai trò</th>
                        <th>Ca trong tháng</th>
                        <th>Trạng thái</th>
                        <th class="cot-thao-tac">Xem</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($nhanViens as $nv)
                        @php
                            $hoatDong = $nv->TrangThai === 'Hoạt động';
                            $laNhanVien = $nv->vaiTro?->TenVT === 'Nhân viên';
                        @endphp
                        <tr>
                            <td class="ma">NV{{ str_pad($nv->MaNV, 3, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <a class="nguoi bai-viet-dong" href="{{ route('quanly.nhan-vien.show', $nv) }}">
                                    @include('quan-ly.nhan-vien.anh-dai-dien', ['nv' => $nv])
                                    <div>
                                        <strong>{{ $nv->HoTen }}@if ($nv->MaNV === $toiId) <small class="tag-so" style="padding: 1px 7px; font-size: 11px;">Bạn</small>@endif</strong>
                                        <span class="nho">{{ $nv->Email }}</span>
                                    </div>
                                </a>
                            </td>
                            <td class="so">{{ $nv->SDT }}</td>
                            <td><span @class(['pill', 'xanh-duong' => $laNhanVien, 'vang' => ! $laNhanVien])>{{ $nv->vaiTro?->TenVT }}</span></td>
                            <td class="so">
                                {{ $nv->ca_thang_nay }} ca
                                @if ($laNhanVien)
                                    <span class="nho">{{ $nv->ca_sap_toi }} ca sắp tới</span>
                                @endif
                            </td>
                            <td><span @class(['pill', 'xanh' => $hoatDong, 'xam' => ! $hoatDong])>{{ $nv->TrangThai }}</span></td>
                            <td>
                                <div class="thao-tac">
                                    <a class="icon-btn" href="{{ route('quanly.nhan-vien.show', $nv) }}" title="Xem chi tiết">
                                        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'xem'])
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'trong'])
                                Không tìm thấy nhân viên nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('quan-ly.thanh-phan.phan-trang', ['dsTrang' => $nhanViens, 'donVi' => 'nhân viên'])
    </section>
@endsection
