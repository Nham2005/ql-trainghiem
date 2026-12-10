@extends('layouts.quanly')

@section('title', $huongDanVien->TenHDV)

@section('content')
    @php($dangHD = $huongDanVien->TrangThai === 'Đang hoạt động')

    <div class="page-head">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('manager.dashboard') }}">Quản lý</a><span>›</span>
                <a href="{{ route('quanly.huong-dan-vien.index') }}">Hướng dẫn viên</a><span>›</span>
                <span class="hien-tai">HDV{{ str_pad($huongDanVien->MaHDV, 2, '0', STR_PAD_LEFT) }}</span>
            </div>
            <h1>Thông tin hướng dẫn viên</h1>
        </div>
        <div class="thao-tac">
            <a class="btn btn-light" href="{{ route('quanly.huong-dan-vien.index') }}">
                @include('quanly.partials.icon', ['ten' => 'quay-lai']) Danh sách
            </a>
            <a class="btn btn-outline" href="{{ route('quanly.huong-dan-vien.edit', $huongDanVien) }}">
                @include('quanly.partials.icon', ['ten' => 'sua']) Sửa thông tin
            </a>
        </div>
    </div>

    <div class="chia-cot">
        <section class="card">
            <div class="card-body">
                <div class="ho-so">
                    @include('quanly.huong-dan-vien._avatar', ['hdv' => $huongDanVien, 'lon' => true])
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
                        <tr><th>Ngày</th><th>Giờ</th><th>Hoạt động</th><th>Đã đặt</th><th>Trạng thái</th></tr>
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

        {{-- Cột phải: đổi trạng thái --}}
        <section class="card" id="ngung-hoat-dong">
            <div class="card-body">
                @if ($dangHD)
                    <h2 class="card-title">Ngừng hoạt động</h2>
                    <p class="card-sub">HDV ngừng hoạt động sẽ không được phân công vào các ca mới.</p>

                    @if ($caSapToi->isNotEmpty())
                        <div class="alert warn" style="margin-bottom: 16px;">
                            @include('quanly.partials.icon', ['ten' => 'canh-bao'])
                            <p>
                                <strong>HDV đang được phân công {{ $caSapToi->count() }} ca sắp tới</strong>
                                Cần đổi HDV cho các ca này trong mục Lịch tổ chức trước hoặc sau khi ngừng hoạt động.
                            </p>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('quanly.huong-dan-vien.trang-thai', $huongDanVien) }}"
                          data-hoi="Xác nhận ngừng hoạt động hướng dẫn viên {{ $huongDanVien->TenHDV }}?"
                          onsubmit="return confirm(this.dataset.hoi)">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-danger btn-block" type="submit">
                            @include('quanly.partials.icon', ['ten' => 'ngung']) Xác nhận ngừng hoạt động
                        </button>
                    </form>
                @else
                    <h2 class="card-title">Hoạt động lại</h2>
                    <p class="card-sub">HDV đang ngừng hoạt động. Cho hoạt động lại để có thể phân công vào các ca.</p>

                    <form method="POST" action="{{ route('quanly.huong-dan-vien.trang-thai', $huongDanVien) }}"
                          data-hoi="Cho hướng dẫn viên {{ $huongDanVien->TenHDV }} hoạt động lại?"
                          onsubmit="return confirm(this.dataset.hoi)">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-primary btn-block" type="submit">
                            @include('quanly.partials.icon', ['ten' => 'khoi-phuc']) Cho hoạt động lại
                        </button>
                    </form>
                @endif
            </div>
        </section>
    </div>
@endsection
