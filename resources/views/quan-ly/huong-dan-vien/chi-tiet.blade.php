@extends('giao-dien.quan-ly')

@section('title', $huongDanVien->TenHDV)

@section('content')
    @php
        $dangHD = $huongDanVien->TrangThai === 'Đang hoạt động';
        // Đổi HDV cho từng ca làm ở mục Lịch tổ chức (phần của bạn khác), có route thì hiện nút mở
        $linkLich = Route::has('quanly.lich-to-chuc.index') ? route('quanly.lich-to-chuc.index') : null;
    @endphp

    <div class="page-head">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('manager.dashboard') }}">Quản lý</a><span>›</span>
                <a href="{{ route('quanly.huong-dan-vien.index') }}">Hướng dẫn viên</a><span>›</span>
                <span class="hien-tai">{{ $huongDanVien->TenHDV }}</span>
            </div>
            <h1>Thông tin hướng dẫn viên</h1>
        </div>
        <div class="thao-tac">
            <a class="btn btn-light" href="{{ route('quanly.huong-dan-vien.index') }}">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'quay-lai']) Danh sách
            </a>
            <a class="btn btn-outline" href="{{ route('quanly.huong-dan-vien.edit', $huongDanVien) }}">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'sua']) Sửa thông tin
            </a>
        </div>
    </div>

    <div class="chia-cot">
        <section class="card">
            <div class="card-body">
                <div class="ho-so">
                    @include('quan-ly.huong-dan-vien.anh-dai-dien', ['hdv' => $huongDanVien, 'lon' => true])
                    <div>
                        <h2>{{ $huongDanVien->TenHDV }}</h2>
                        <span @class(['pill', 'xanh' => $dangHD, 'xam' => ! $dangHD])>{{ $huongDanVien->TrangThai }}</span>
                    </div>
                </div>

                <dl class="thong-tin">
                    <div><dt>Mã hướng dẫn viên</dt><dd>HDV{{ str_pad($huongDanVien->MaHDV, 2, '0', STR_PAD_LEFT) }}</dd></div>
                    <div><dt>Số điện thoại</dt><dd>{{ $huongDanVien->SDT }}</dd></div>
                    <div><dt>Email</dt><dd>{{ $huongDanVien->Email }}</dd></div>
                    <div><dt>Ca sắp tới</dt><dd>{{ $caSapToi->count() }} ca</dd></div>
                </dl>

                <div class="gioi-thieu">{{ $huongDanVien->GioiThieu ?: 'Chưa có phần giới thiệu.' }}</div>
            </div>

            <div class="toolbar" style="border-top: 1px solid var(--vien);">
                <strong>Các ca sắp tới được phân công</strong>
                <span class="dem">{{ $caSapToi->count() }} ca</span>
            </div>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Ngày</th><th>Giờ</th><th>Hoạt động</th><th>Đã đặt</th><th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($caSapToi as $ca)
                            <tr>
                                <td class="so">{{ $ca->NgayDienRa->format('d/m/Y') }}</td>
                                <td class="so">{{ substr((string) $ca->GioBD, 0, 5) }}</td>
                                <td>{{ $ca->hoatDong?->TenTN ?? '—' }}</td>
                                <td class="so">{{ (int) $ca->so_nguoi_lon + (int) $ca->so_tre_em }}/{{ $ca->SoChoToiDa }}</td>
                                <td><span @class(['pill', 'xanh' => $ca->TrangThai === 'Còn chỗ', 'vang' => $ca->TrangThai !== 'Còn chỗ'])>{{ $ca->TrangThai }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="empty">Hướng dẫn viên chưa được phân công ca nào sắp tới.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Cột phải: đổi trạng thái theo biểu đồ "Ngừng hoạt động hướng dẫn viên" --}}
        <section class="card" id="ngung-hoat-dong">
            <div class="card-body">
                @if ($dangHD)
                    <h2 class="card-title">Ngừng hoạt động</h2>
                    <p class="card-sub">HDV ngừng hoạt động sẽ không được phân công vào các ca mới.</p>

                    @if ($caSapToi->isNotEmpty())
                        {{-- Còn lịch sắp diễn ra: thông báo cần phân công HDV khác, chưa cho ngừng --}}
                        <div class="alert warn" style="margin-bottom: 16px;">
                            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'canh-bao'])
                            <p>
                                <strong>Còn {{ $caSapToi->count() }} ca sắp diễn ra</strong>
                                Cần đổi hướng dẫn viên khác cho các ca này trong mục <b>Lịch tổ chức</b> trước, sau đó mới ngừng hoạt động được.
                            </p>
                        </div>
                        @if ($linkLich)
                            <a class="btn btn-outline btn-block" href="{{ $linkLich }}">
                                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'lich']) Mở Lịch tổ chức
                            </a>
                        @endif
                        <button class="btn btn-light btn-block" type="button" disabled style="margin-top: 10px; opacity: .6; cursor: not-allowed;">
                            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'ngung']) Ngừng hoạt động
                        </button>
                    @else
                        <form method="POST" action="{{ route('quanly.huong-dan-vien.trang-thai', $huongDanVien) }}"
                              data-tieu-de="Ngừng hoạt động hướng dẫn viên"
                              data-xac-nhan="Hướng dẫn viên {{ $huongDanVien->TenHDV }} sẽ không được phân công vào các ca mới. Bạn có chắc muốn ngừng hoạt động?"
                              data-nut="Ngừng hoạt động">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-danger btn-block" type="submit">
                                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'ngung']) Ngừng hoạt động
                            </button>
                        </form>
                    @endif
                @else
                    <h2 class="card-title">Hoạt động lại</h2>
                    <p class="card-sub">HDV đang ngừng hoạt động. Cho hoạt động lại để có thể phân công vào các ca.</p>

                    <form method="POST" action="{{ route('quanly.huong-dan-vien.trang-thai', $huongDanVien) }}"
                          data-tieu-de="Cho hoạt động lại" data-kieu="xanh" data-nut="Hoạt động lại"
                          data-xac-nhan="Cho hướng dẫn viên {{ $huongDanVien->TenHDV }} hoạt động trở lại?">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-primary btn-block" type="submit">
                            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'khoi-phuc']) Cho hoạt động lại
                        </button>
                    </form>
                @endif
            </div>
        </section>
    </div>
@endsection
