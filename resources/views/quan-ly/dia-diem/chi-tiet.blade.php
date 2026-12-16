@extends('giao-dien.quan-ly')
@section('title', $diaDiem->TenDD)

@section('content')

<div class="page-head">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('manager.dashboard') }}">Quản lý</a><span>›</span>
            <a href="{{ route('quanly.dia-diem.index') }}">Địa điểm</a><span>›</span>
            <span class="hien-tai">{{ $diaDiem->TenDD }}</span>
        </div>
        <h1>{{ $diaDiem->TenDD }}</h1>
    </div>
    <div class="thao-tac">
        <a class="btn btn-light" href="{{ route('quanly.dia-diem.index') }}">
            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'quay-lai']) Danh sách
        </a>
        <a class="btn btn-outline" href="{{ route('quanly.dia-diem.edit', $diaDiem) }}">
            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'sua']) Sửa
        </a>
    </div>
</div>

@if (session('status'))
    <div class="alert success flash">
        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'ok'])
        <p>{{ session('status') }}</p>
    </div>
@endif

<div class="chia-cot">

    {{-- Cột trái: thông tin địa điểm --}}
    <section class="card">
        {{-- Ảnh bìa --}}
        @if ($diaDiem->HinhAnh && Storage::disk('public')->exists($diaDiem->HinhAnh))
            <img src="{{ asset('storage/' . $diaDiem->HinhAnh) }}"
                 alt="{{ $diaDiem->TenDD }}"
                 style="width:100%;height:200px;object-fit:cover;border-radius:10px 10px 0 0;">
        @endif

        <div class="card-body">
            <dl class="thong-tin">
                <div>
                    <dt>Mã địa điểm</dt>
                    <dd>DD{{ str_pad($diaDiem->MaDD, 2, '0', STR_PAD_LEFT) }}</dd>
                </div>
                <div>
                    <dt>Tên địa điểm</dt>
                    <dd>{{ $diaDiem->TenDD }}</dd>
                </div>
                <div>
                    <dt>Tỉnh / Thành phố</dt>
                    <dd>{{ $diaDiem->TenTinh }}</dd>
                </div>
                <div>
                    <dt>Tổng hoạt động</dt>
                    <dd>{{ $diaDiem->hoat_dongs_count }} hoạt động</dd>
                </div>
            </dl>

            @if ($diaDiem->MoTa)
                <div style="margin-top:16px;padding-top:16px;border-top:1px solid var(--vien);
                            font-size:14px;line-height:1.7;color:var(--chu);">
                    {{ $diaDiem->MoTa }}
                </div>
            @endif
        </div>
    </section>

    {{-- Cột phải: danh sách hoạt động --}}
    <section class="card">
        <div class="toolbar" style="padding:16px 20px;border-bottom:1px solid var(--vien);">
            <strong>Hoạt động trải nghiệm tại đây</strong>
            <span class="dem">{{ $diaDiem->hoat_dongs_count }} hoạt động</span>
        </div>

        {{-- Tìm kiếm trong danh sách hoạt động --}}
        <form method="GET" action="{{ route('quanly.dia-diem.show', $diaDiem) }}"
              class="toolbar" style="border-bottom:1px solid var(--vien);">
            <div class="search">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'tim'])
                <input class="input" type="search" name="tu_khoa"
                       value="{{ request('tu_khoa') }}"
                       placeholder="Tìm theo tên hoạt động...">
            </div>
            <button class="btn btn-light" type="submit">Tìm</button>
            @if (request('tu_khoa'))
                <a class="btn btn-light"
                   href="{{ route('quanly.dia-diem.show', $diaDiem) }}">Bỏ lọc</a>
            @endif
        </form>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tên hoạt động</th>
                        <th>Danh mục</th>
                        <th>Giá NL</th>
                        <th>Lịch sắp tới</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($hoatDongs as $hd)
                        <tr>
                            <td><strong>{{ $hd->TenTN }}</strong></td>
                            <td>{{ $hd->danhMuc?->TenDM ?? '—' }}</td>
                            <td class="so">
                                {{ number_format((float)$hd->GiaNguoiLon, 0, ',', '.') }}đ
                            </td>
                            <td class="so">{{ $hd->so_lich_sap_toi }} ca</td>
                            <td>
                                @php
                                    $pill = match ($hd->TrangThai) {
                                        'Đang mở'    => 'xanh',
                                        'Tạm ngưng'  => 'vang',
                                        default      => 'xam',
                                    };
                                @endphp
                                <span class="pill {{ $pill }}">{{ $hd->TrangThai }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">
                                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'trong'])
                                {{ request('tu_khoa') ? 'Không tìm thấy hoạt động nào.' : 'Địa điểm này chưa có hoạt động nào.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('quan-ly.thanh-phan.phan-trang', ['dsTrang' => $hoatDongs, 'donVi' => 'hoạt động'])
    </section>

</div>

@endsection
