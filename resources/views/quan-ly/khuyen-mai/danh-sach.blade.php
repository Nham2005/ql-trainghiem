@extends('giao-dien.quan-ly')

@section('title', 'Khuyến mãi')

@section('content')
    <div class="page-head">
        <div>
            <div class="breadcrumb"><a href="{{ route('manager.dashboard') }}">Quản lý</a><span>›</span><span class="hien-tai">Khuyến mãi</span></div>
            <h1>Chương trình khuyến mãi</h1>
        </div>
        <a class="btn btn-primary" href="{{ route('quanly.khuyen-mai.create') }}">
            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'them']) Tạo khuyến mãi
        </a>
    </div>

    <div class="stats bon">
        <div class="stat">
            <div><div class="stat-label">Đang áp dụng</div><div class="stat-value">{{ $soDangApDung }}</div></div>
            <span class="stat-icon xanh">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'ok'])</span>
        </div>
        <div class="stat">
            <div><div class="stat-label">Sắp diễn ra</div><div class="stat-value">{{ $soSapDienRa }}</div></div>
            <span class="stat-icon vang">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'dong-ho'])</span>
        </div>
        <div class="stat">
            <div><div class="stat-label">Hết hạn</div><div class="stat-value">{{ $soHetHan }}</div></div>
            <span class="stat-icon xam">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'tam-dung'])</span>
        </div>
        <div class="stat">
            <div><div class="stat-label">Lượt sử dụng</div><div class="stat-value">{{ $tongLuotDung }}</div></div>
            <span class="stat-icon do">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'khuyen-mai'])</span>
        </div>
    </div>

    <section class="card">
        <form method="GET" action="{{ route('quanly.khuyen-mai.index') }}" class="toolbar">
            <div class="search">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'tim'])
                <input class="input" type="search" name="tu_khoa" value="{{ request('tu_khoa') }}" placeholder="Tìm theo mã, tên chương trình...">
            </div>
            <div class="field">
                <select name="loai" onchange="this.form.submit()" aria-label="Lọc theo loại">
                    <option value="">Loại: Tất cả</option>
                    <option value="Phần trăm" @selected(request('loai') === 'Phần trăm')>Phần trăm</option>
                    <option value="Số tiền cố định" @selected(request('loai') === 'Số tiền cố định')>Số tiền cố định</option>
                </select>
            </div>
            <div class="field">
                <select name="tinh_trang" onchange="this.form.submit()" aria-label="Lọc theo tình trạng">
                    <option value="">Tình trạng: Tất cả</option>
                    <option value="dang" @selected(request('tinh_trang') === 'dang')>Đang áp dụng</option>
                    <option value="sap" @selected(request('tinh_trang') === 'sap')>Sắp diễn ra</option>
                    <option value="het" @selected(request('tinh_trang') === 'het')>Hết hạn</option>
                </select>
            </div>
            <button class="btn btn-light" type="submit">Tìm</button>
            @if (request('tu_khoa') || request('loai') || request('tinh_trang'))
                <a class="btn btn-light" href="{{ route('quanly.khuyen-mai.index') }}">Bỏ lọc</a>
            @endif
        </form>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Mã code</th>
                        <th>Chương trình</th>
                        <th>Mức giảm</th>
                        <th>Đơn tối thiểu</th>
                        <th>Thời gian</th>
                        <th>Đã dùng</th>
                        <th>Tình trạng</th>
                        <th class="cot-thao-tac">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($khuyenMais as $km)
                        @php
                            $hetHan = $km->TrangThai === 'Hết hạn';
                            $sapDienRa = ! $hetHan && $km->NgayBD->isFuture();
                            $tinhTrang = $hetHan ? 'Hết hạn' : ($sapDienRa ? 'Sắp diễn ra' : 'Đang áp dụng');
                        @endphp
                        <tr>
                            <td><a href="{{ route('quanly.khuyen-mai.show', $km) }}" style="text-decoration: none;"><span class="code-tag">{{ $km->MaCode }}</span></a></td>
                            <td>
                                <strong>{{ $km->TenKM }}</strong>
                                <span class="nho">{{ $km->LoaiKM }}</span>
                            </td>
                            <td>
                                @if ($km->LoaiKM === 'Phần trăm')
                                    <span class="gia-tri-giam">{{ $km->PhanTramGiam }}%</span>
                                    @if ($km->GiamToiDa)
                                        <span class="nho">tối đa {{ number_format($km->GiamToiDa, 0, ',', '.') }}đ</span>
                                    @endif
                                @else
                                    <span class="gia-tri-giam">{{ number_format($km->SoTienGiam, 0, ',', '.') }}đ</span>
                                @endif
                            </td>
                            <td class="so">{{ $km->DonToiThieu > 0 ? number_format($km->DonToiThieu, 0, ',', '.') . 'đ' : 'Không yêu cầu' }}</td>
                            <td class="so">
                                {{ $km->NgayBD->format('d/m/Y') }}
                                <span class="nho">đến {{ $km->NgayKT->format('d/m/Y') }}</span>
                            </td>
                            <td class="so">{{ $km->don_dat_lichs_count }} đơn</td>
                            <td><span @class(['pill', 'xanh' => $tinhTrang === 'Đang áp dụng', 'xanh-duong' => $sapDienRa, 'xam' => $hetHan])>{{ $tinhTrang }}</span></td>
                            <td>
                                <div class="thao-tac">
                                    <a class="icon-btn" href="{{ route('quanly.khuyen-mai.show', $km) }}" title="Xem chi tiết và lượt sử dụng">
                                        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'xem'])
                                    </a>
                                    <a class="icon-btn" href="{{ route('quanly.khuyen-mai.edit', $km) }}" title="Sửa">
                                        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'sua'])
                                    </a>

                                    @if (! $hetHan)
                                        <form method="POST" action="{{ route('quanly.khuyen-mai.ket-thuc', $km) }}"
                                              data-tieu-de="Kết thúc khuyến mãi" data-nut="Kết thúc"
                                              data-xac-nhan="Kết thúc mã {{ $km->MaCode }} ngay bây giờ? Khách sẽ không dùng được mã này nữa.">
                                            @csrf
                                            @method('PATCH')
                                            <button class="icon-btn" type="submit" title="Kết thúc ngay">
                                                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'ket-thuc'])
                                            </button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('quanly.khuyen-mai.destroy', $km) }}"
                                          data-tieu-de="Xóa khuyến mãi" data-nut="Xóa"
                                          data-xac-nhan="Xóa mã {{ $km->MaCode }}? Thao tác này không thể hoàn tác.">
                                        @csrf
                                        @method('DELETE')
                                        <button class="icon-btn do" type="submit" title="Xóa">
                                            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'xoa'])
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty">
                                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'trong'])
                                Không có chương trình khuyến mãi nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('quan-ly.thanh-phan.phan-trang', ['dsTrang' => $khuyenMais, 'donVi' => 'chương trình'])
    </section>
@endsection
