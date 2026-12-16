@extends('giao-dien.quan-ly')

@section('title', 'Hoạt động trải nghiệm')

@section('content')
    <div class="page-head">
        <div>
            <div class="breadcrumb"><a href="{{ route('manager.dashboard') }}">Quản lý</a><span>›</span><span class="hien-tai">Hoạt động trải nghiệm</span></div>
            <h1>Hoạt động trải nghiệm</h1>
            <p>Các chương trình trải nghiệm khách có thể đặt. Hoạt động "Tạm ngưng" không hiện cho khách và không đặt mới được.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('quanly.hoat-dong.create', request()->only('MaDM')) }}">
            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'them']) Thêm hoạt động
        </a>
    </div>

    <div class="stats">
        <div class="stat">
            <div><div class="stat-label">Tổng hoạt động</div><div class="stat-value">{{ $tongSo }}</div></div>
            <span class="stat-icon do">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'hoat-dong'])</span>
        </div>
        <div class="stat">
            <div><div class="stat-label">Đang mở bán</div><div class="stat-value">{{ $soDangMo }}</div></div>
            <span class="stat-icon xanh">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'ok'])</span>
        </div>
        <div class="stat">
            <div><div class="stat-label">Tạm ngưng</div><div class="stat-value">{{ $soTamNgung }}</div></div>
            <span class="stat-icon xam">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'tam-dung'])</span>
        </div>
    </div>

    <section class="card">
        <form method="GET" action="{{ route('quanly.hoat-dong.index') }}" class="toolbar">
            <div class="search">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'tim'])
                <input class="input" type="search" name="tu_khoa" value="{{ request('tu_khoa') }}" placeholder="Tìm theo tên hoạt động...">
            </div>
            <div class="field">
                <select name="MaDM" onchange="this.form.submit()" aria-label="Lọc theo danh mục">
                    <option value="">Danh mục: Tất cả</option>
                    @foreach ($danhMucs as $dm)
                        <option value="{{ $dm->MaDM }}" @selected(request('MaDM') == $dm->MaDM)>{{ $dm->TenDM }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <select name="MaDD" onchange="this.form.submit()" aria-label="Lọc theo địa điểm">
                    <option value="">Địa điểm: Tất cả</option>
                    @foreach ($diaDiems as $dd)
                        <option value="{{ $dd->MaDD }}" @selected(request('MaDD') == $dd->MaDD)>{{ $dd->TenDD }} ({{ $dd->TenTinh }})</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <select name="trang_thai" onchange="this.form.submit()" aria-label="Lọc theo trạng thái">
                    <option value="">Trạng thái: Tất cả</option>
                    <option value="Đang mở" @selected(request('trang_thai') === 'Đang mở')>Đang mở</option>
                    <option value="Tạm ngưng" @selected(request('trang_thai') === 'Tạm ngưng')>Tạm ngưng</option>
                </select>
            </div>
            <button class="btn btn-light" type="submit">Tìm</button>
            @if (request()->hasAny(['tu_khoa', 'MaDM', 'MaDD', 'trang_thai']))
                <a class="btn btn-light" href="{{ route('quanly.hoat-dong.index') }}">Bỏ lọc</a>
            @endif
        </form>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Hoạt động</th>
                        <th>Danh mục</th>
                        <th>Địa điểm</th>
                        <th>Giá người lớn / trẻ em</th>
                        <th>Ca sắp tới</th>
                        <th>Đánh giá</th>
                        <th>Trạng thái</th>
                        <th class="cot-thao-tac">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($hoatDongs as $hd)
                        @php($dangMo = $hd->TrangThai === 'Đang mở')
                        <tr>
                            <td>
                                <div class="nguoi">
                                    @if ($hd->HinhAnh)
                                        <img class="anh-nho" src="{{ asset('storage/' . $hd->HinhAnh) }}" alt="">
                                    @endif
                                    <div>
                                        <a href="{{ route('quanly.hoat-dong.show', $hd) }}"><strong>{{ $hd->TenTN }}</strong></a>
                                        <span class="nho">{{ intdiv($hd->ThoiLuong, 60) ? intdiv($hd->ThoiLuong, 60) . ' giờ' : '' }}{{ $hd->ThoiLuong % 60 ? ' ' . ($hd->ThoiLuong % 60) . ' phút' : '' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $hd->danhMuc?->TenDM ?? '—' }}</td>
                            <td>{{ $hd->diaDiem?->TenDD ?? '—' }}<span class="nho">{{ $hd->diaDiem?->TenTinh }}</span></td>
                            <td class="so">{{ number_format($hd->GiaNguoiLon, 0, ',', '.') }}đ<span class="nho">{{ number_format($hd->GiaTreEm, 0, ',', '.') }}đ</span></td>
                            <td class="so">{{ $hd->ca_sap_toi }} ca</td>
                            <td class="so">{{ $hd->sao_tb ? number_format($hd->sao_tb, 1) . ' ★' : '—' }}</td>
                            <td><span @class(['pill', 'xanh' => $dangMo, 'xam' => ! $dangMo])>{{ $hd->TrangThai }}</span></td>
                            <td>
                                <div class="thao-tac">
                                    <a class="icon-btn" href="{{ route('quanly.hoat-dong.show', $hd) }}" title="Xem chi tiết">
                                        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'xem'])
                                    </a>
                                    <a class="icon-btn" href="{{ route('quanly.hoat-dong.edit', $hd) }}" title="Sửa">
                                        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'sua'])
                                    </a>
                                    <form method="POST" action="{{ route('quanly.hoat-dong.trang-thai', $hd) }}"
                                          data-tieu-de="{{ $dangMo ? 'Tạm ngưng hoạt động' : 'Mở bán lại' }}"
                                          data-xac-nhan="{{ $dangMo ? 'Tạm ngưng “' . $hd->TenTN . '”? Khách sẽ không thấy và không đặt mới được, các đơn đã đặt vẫn giữ nguyên.' : 'Mở bán lại “' . $hd->TenTN . '” cho khách?' }}"
                                          data-nut="{{ $dangMo ? 'Tạm ngưng' : 'Mở bán lại' }}" data-kieu="{{ $dangMo ? 'do' : 'xanh' }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" @class(['icon-btn', 'do' => $dangMo, 'xanh' => ! $dangMo])
                                                title="{{ $dangMo ? 'Tạm ngưng' : 'Mở bán lại' }}">
                                            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => $dangMo ? 'ngung' : 'khoi-phuc'])
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty">
                                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'trong'])
                                Không tìm thấy hoạt động nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('quan-ly.thanh-phan.phan-trang', ['dsTrang' => $hoatDongs, 'donVi' => 'hoạt động'])
    </section>
@endsection
