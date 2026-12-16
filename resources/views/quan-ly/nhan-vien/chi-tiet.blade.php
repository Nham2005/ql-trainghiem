@extends('giao-dien.quan-ly')

@section('title', $nhanVien->HoTen)

@section('content')
    @php
        $hoatDong = $nhanVien->TrangThai === 'Hoạt động';
        $laNhanVienVT = $nhanVien->vaiTro?->TenVT === 'Nhân viên';
    @endphp

    <div class="page-head">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('manager.dashboard') }}">Quản lý</a><span>›</span>
                <a href="{{ route('quanly.nhan-vien.index') }}">Nhân viên</a><span>›</span>
                <span class="hien-tai">{{ $nhanVien->HoTen }}</span>
            </div>
            <h1>Thông tin nhân viên</h1>
        </div>
        <div class="thao-tac">
            <a class="btn btn-light" href="{{ route('quanly.nhan-vien.index') }}">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'quay-lai']) Danh sách
            </a>
        </div>
    </div>

    <div class="chia-cot">
        <section class="card">
            <div class="card-body">
                <div class="ho-so">
                    @include('quan-ly.nhan-vien.anh-dai-dien', ['nv' => $nhanVien, 'lon' => true])
                    <div>
                        <h2>{{ $nhanVien->HoTen }}</h2>
                        <span @class(['pill', 'xanh-duong' => $laNhanVienVT, 'vang' => ! $laNhanVienVT])>{{ $nhanVien->vaiTro?->TenVT }}</span>
                        <span @class(['pill', 'xanh' => $hoatDong, 'xam' => ! $hoatDong])>{{ $nhanVien->TrangThai }}</span>
                    </div>
                </div>

                <dl class="thong-tin">
                    <div><dt>Mã nhân viên</dt><dd>NV{{ str_pad($nhanVien->MaNV, 3, '0', STR_PAD_LEFT) }}</dd></div>
                    <div><dt>Số điện thoại</dt><dd>{{ $nhanVien->SDT }}</dd></div>
                    <div><dt>Email đăng nhập</dt><dd>{{ $nhanVien->Email }}</dd></div>
                    <div><dt>Ca phụ trách tháng này</dt><dd>{{ $caThangNay }} ca</dd></div>
                    @unless ($laNhanVienVT)
                        <div><dt>Tin tức đã đăng</dt><dd>{{ $soTinTuc }} bài</dd></div>
                        <div><dt>Khuyến mãi đã tạo</dt><dd>{{ $soKhuyenMai }} mã</dd></div>
                    @endunless
                </dl>
            </div>

            @if ($laNhanVienVT)
                <div class="toolbar" style="border-top: 1px solid var(--vien);">
                    <strong>Các ca sắp tới phụ trách (check-in khách)</strong>
                    <span class="dem">{{ $caSapToi->count() }} ca</span>
                </div>
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr><th>Ngày</th><th>Giờ</th><th>Hoạt động</th><th>Hướng dẫn viên</th><th>Trạng thái</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($caSapToi as $ca)
                                <tr>
                                    <td class="so">{{ $ca->NgayDienRa->format('d/m/Y') }}</td>
                                    <td class="so">{{ substr((string) $ca->GioBD, 0, 5) }}</td>
                                    <td>{{ $ca->hoatDong?->TenTN ?? '—' }}</td>
                                    <td>{{ $ca->huongDanVien?->TenHDV ?? '—' }}</td>
                                    <td><span @class(['pill', 'xanh' => $ca->TrangThai === 'Còn chỗ', 'vang' => $ca->TrangThai !== 'Còn chỗ'])>{{ $ca->TrangThai }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="empty">Không có ca nào sắp tới.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{-- Cột phải: tóm tắt + ghi chú quyền hạn (Quản lý chỉ xem) --}}
        <div style="display: grid; gap: 20px; align-content: start;">
            <section class="card">
                <div class="card-body">
                    <h2 class="card-title">Tình trạng tài khoản</h2>
                    <p class="card-sub" style="margin-bottom: 14px;">
                        @if ($hoatDong)
                            Tài khoản đang <b>hoạt động</b>, nhân viên đăng nhập được bình thường.
                        @else
                            Tài khoản đang <b>bị khóa</b>, nhân viên không đăng nhập được.
                        @endif
                    </p>
                    <div class="alert info">
                        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'thong-tin'])
                        <p>
                            @if ($laToi)
                                Đây là tài khoản của bạn. Sửa thông tin, đổi mật khẩu ở mục <b>Thông tin cá nhân</b>.
                            @else
                                Quản lý chỉ xem thông tin nhân viên. Cần thêm, sửa, khóa tài khoản hoặc cấp lại mật khẩu, hãy liên hệ Quản trị viên (Admin).
                            @endif
                        </p>
                    </div>
                </div>
            </section>
            @if ($laNhanVienVT && $caSapToi->isNotEmpty() && $linkLich)
                <section class="card">
                    <div class="card-body">
                        <h2 class="card-title">Phân công ca</h2>
                        <p class="card-sub" style="margin-bottom: 14px;">Đổi nhân viên phụ trách check-in cho từng ca trong mục Lịch tổ chức.</p>
                        <a class="btn btn-outline btn-block" href="{{ $linkLich }}">
                            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'lich']) Mở Lịch tổ chức
                        </a>
                    </div>
                </section>
            @endif
        </div>
    </div>
@endsection
