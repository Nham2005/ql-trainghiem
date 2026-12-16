@extends('giao-dien.quan-ly')

@section('title', 'Hướng dẫn viên')

@section('content')
    <div class="page-head">
        <div>
            <div class="breadcrumb"><a href="{{ route('manager.dashboard') }}">Quản lý</a><span>›</span><span class="hien-tai">Hướng dẫn viên</span></div>
            <h1>Quản lý hướng dẫn viên</h1>
        </div>
        <a class="btn btn-primary" href="{{ route('quanly.huong-dan-vien.create') }}">
            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'them']) Thêm hướng dẫn viên
        </a>
    </div>

    <div class="stats">
        <div class="stat">
            <div><div class="stat-label">Tổng hướng dẫn viên</div><div class="stat-value">{{ $tongSo }}</div></div>
            <span class="stat-icon do">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'hdv'])</span>
        </div>
        <div class="stat">
            <div><div class="stat-label">Đang hoạt động</div><div class="stat-value">{{ $soDangHD }}</div></div>
            <span class="stat-icon xanh">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'ok'])</span>
        </div>
        <div class="stat">
            <div><div class="stat-label">Ngừng hoạt động</div><div class="stat-value">{{ $soNgungHD }}</div></div>
            <span class="stat-icon xam">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'tam-dung'])</span>
        </div>
    </div>

    <section class="card">
        <form method="GET" action="{{ route('quanly.huong-dan-vien.index') }}" class="toolbar">
            <div class="search">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'tim'])
                <input class="input" type="search" name="tu_khoa" value="{{ request('tu_khoa') }}" placeholder="Tìm theo tên, SĐT, email...">
            </div>
            <div class="field">
                <select name="trang_thai" onchange="this.form.submit()" aria-label="Lọc theo trạng thái">
                    <option value="">Trạng thái: Tất cả</option>
                    <option value="Đang hoạt động" @selected(request('trang_thai') === 'Đang hoạt động')>Đang hoạt động</option>
                    <option value="Ngừng hoạt động" @selected(request('trang_thai') === 'Ngừng hoạt động')>Ngừng hoạt động</option>
                </select>
            </div>
            <button class="btn btn-light" type="submit">Tìm</button>
            @if (request('tu_khoa') || request('trang_thai'))
                <a class="btn btn-light" href="{{ route('quanly.huong-dan-vien.index') }}">Bỏ lọc</a>
            @endif
        </form>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Mã HDV</th>
                        <th>Hướng dẫn viên</th>
                        <th>Số điện thoại</th>
                        <th>Email</th>
                        <th>Ca sắp tới</th>
                        <th>Trạng thái</th>
                        <th class="cot-thao-tac">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($huongDanViens as $hdv)
                        @php($dangHD = $hdv->TrangThai === 'Đang hoạt động')
                        <tr>
                            <td class="ma">HDV{{ str_pad($hdv->MaHDV, 2, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div class="nguoi">
                                    @include('quan-ly.huong-dan-vien.anh-dai-dien', ['hdv' => $hdv])
                                    <div>
                                        <strong>{{ $hdv->TenHDV }}</strong>
                                        <span class="nho">{{ \Illuminate\Support\Str::limit($hdv->GioiThieu, 60) ?: 'Chưa có giới thiệu' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="so">{{ $hdv->SDT }}</td>
                            <td>{{ $hdv->Email }}</td>
                            <td class="so">{{ $hdv->ca_sap_toi_count }} ca</td>
                            <td><span @class(['pill', 'xanh' => $dangHD, 'xam' => ! $dangHD])>{{ $hdv->TrangThai }}</span></td>
                            <td>
                                <div class="thao-tac">
                                    <a class="icon-btn" href="{{ route('quanly.huong-dan-vien.show', $hdv) }}" title="Xem chi tiết">
                                        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'xem'])
                                    </a>
                                    <a class="icon-btn" href="{{ route('quanly.huong-dan-vien.edit', $hdv) }}" title="Sửa">
                                        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'sua'])
                                    </a>

                                    @if ($dangHD && $hdv->ca_sap_toi_count > 0)
                                        {{-- Còn ca sắp tới: chưa được ngừng, mở trang chi tiết để phân công HDV khác cho các ca --}}
                                        <a class="icon-btn do" href="{{ route('quanly.huong-dan-vien.show', $hdv) }}#ngung-hoat-dong" title="Còn {{ $hdv->ca_sap_toi_count }} ca sắp tới – cần phân công HDV khác trước khi ngừng">
                                            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'ngung'])
                                        </a>
                                    @else
                                        <form method="POST" action="{{ route('quanly.huong-dan-vien.trang-thai', $hdv) }}"
                                              data-tieu-de="{{ $dangHD ? 'Ngừng hoạt động hướng dẫn viên' : 'Cho hoạt động lại' }}"
                                              data-xac-nhan="{{ $dangHD ? 'Hướng dẫn viên ' . $hdv->TenHDV . ' sẽ không được phân công vào các ca mới. Bạn có chắc muốn ngừng hoạt động?' : 'Cho hướng dẫn viên ' . $hdv->TenHDV . ' hoạt động trở lại?' }}"
                                              data-nut="{{ $dangHD ? 'Ngừng hoạt động' : 'Hoạt động lại' }}" data-kieu="{{ $dangHD ? 'do' : 'xanh' }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" @class(['icon-btn', 'do' => $dangHD, 'xanh' => ! $dangHD])
                                                    title="{{ $dangHD ? 'Ngừng hoạt động' : 'Hoạt động lại' }}">
                                                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => $dangHD ? 'ngung' : 'khoi-phuc'])
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'trong'])
                                Không tìm thấy hướng dẫn viên nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('quan-ly.thanh-phan.phan-trang', ['dsTrang' => $huongDanViens, 'donVi' => 'hướng dẫn viên'])
    </section>
@endsection
