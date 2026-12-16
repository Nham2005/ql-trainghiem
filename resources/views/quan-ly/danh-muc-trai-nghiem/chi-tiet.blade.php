@extends('giao-dien.quan-ly')

@section('title', $danhMuc->TenDM . ' – Danh mục trải nghiệm')

@section('content')
    <div class="page-head">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('manager.dashboard') }}">Quản lý</a><span>›</span>
                <a href="{{ route('quanly.danh-muc-trai-nghiem.index') }}">Danh mục trải nghiệm</a><span>›</span>
                <span class="hien-tai">{{ $danhMuc->TenDM }}</span>
            </div>
            <h1>{{ $danhMuc->TenDM }}</h1>
            <p>{{ $danhMuc->MoTa ?: 'Chưa có mô tả.' }}</p>
        </div>
        <div class="thao-tac">
            <a class="btn btn-light" href="{{ route('quanly.danh-muc-trai-nghiem.index') }}">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'quay-lai']) Danh mục trải nghiệm
            </a>
            <a class="btn btn-outline" href="{{ route('quanly.danh-muc-trai-nghiem.edit', $danhMuc) }}">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'sua']) Sửa
            </a>
            <form method="POST" action="{{ route('quanly.danh-muc-trai-nghiem.destroy', $danhMuc) }}"
                  data-tieu-de="Xóa danh mục trải nghiệm" data-nut="Xóa"
                  data-xac-nhan="Xóa danh mục “{{ $danhMuc->TenDM }}”? Thao tác này không thể hoàn tác.">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger" type="submit" @disabled($danhMuc->hoat_dongs_count > 0)
                        title="{{ $danhMuc->hoat_dongs_count > 0 ? 'Chuyển hết hoạt động sang danh mục khác trước khi xóa' : 'Xóa danh mục' }}">
                    @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'xoa']) Xóa danh mục
                </button>
            </form>
        </div>
    </div>

    <section class="card">
        <form method="GET" action="{{ route('quanly.danh-muc-trai-nghiem.show', $danhMuc) }}" class="toolbar">
            <div class="search">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'tim'])
                <input class="input" type="search" name="tu_khoa" value="{{ request('tu_khoa') }}" placeholder="Tìm theo tên hoạt động...">
            </div>
            <button class="btn btn-light" type="submit">Tìm</button>
            @if (request('tu_khoa'))
                <a class="btn btn-light" href="{{ route('quanly.danh-muc-trai-nghiem.show', $danhMuc) }}">Bỏ lọc</a>
            @endif
            <span class="dem">{{ $danhMuc->hoat_dongs_count }} hoạt động</span>
        </form>

        {{-- Form chuyển hoạt động: tích chọn từng hoạt động hoặc chuyển tất cả --}}
        <form method="POST" action="{{ route('quanly.danh-muc-trai-nghiem.chuyen', $danhMuc) }}"
              data-tieu-de="Chuyển hoạt động" data-kieu="xanh" data-nut="Chuyển"
              data-xac-nhan="Chuyển các hoạt động đã chọn sang danh mục mới?">
            @csrf
            @method('PATCH')

            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 1%;"><input class="o-chon" type="checkbox" id="chon-het" aria-label="Chọn tất cả hoạt động trên trang"></th>
                            <th>Hoạt động</th>
                            <th>Địa điểm</th>
                            <th>Giá người lớn / trẻ em</th>
                            <th>Ca sắp tới</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($hoatDongs as $hd)
                            <tr>
                                <td><input class="o-chon" type="checkbox" name="MaTN[]" value="{{ $hd->MaTN }}" @checked(in_array($hd->MaTN, old('MaTN', [])))></td>
                                <td>
                                    <div class="nguoi">
                                        @if ($hd->HinhAnh)
                                            <img class="anh-nho" src="{{ asset('storage/' . $hd->HinhAnh) }}" alt="">
                                        @endif
                                        <div>
                                            <a href="{{ route('quanly.hoat-dong.show', $hd) }}"><strong>{{ $hd->TenTN }}</strong></a>
                                            <span class="nho">{{ intdiv($hd->ThoiLuong, 60) }} giờ{{ $hd->ThoiLuong % 60 ? ' ' . ($hd->ThoiLuong % 60) . ' phút' : '' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $hd->diaDiem?->TenDD ?? '—' }}<span class="nho">{{ $hd->diaDiem?->TenTinh }}</span></td>
                                <td class="so">{{ number_format($hd->GiaNguoiLon, 0, ',', '.') }}đ<span class="nho">{{ number_format($hd->GiaTreEm, 0, ',', '.') }}đ</span></td>
                                <td class="so">{{ $hd->ca_sap_toi }} ca</td>
                                <td><span @class(['pill', 'xanh' => $hd->TrangThai === 'Đang mở', 'xam' => $hd->TrangThai !== 'Đang mở'])>{{ $hd->TrangThai }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty">
                                    @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'trong'])
                                    {{ request('tu_khoa') ? 'Không có hoạt động nào khớp từ khóa.' : 'Danh mục chưa có hoạt động nào, có thể xóa danh mục này.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($danhMuc->hoat_dongs_count > 0)
                <div class="thanh-chuyen">
                    @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'chuyen'])
                    <strong>Chuyển sang danh mục</strong>
                    <select name="MaDMMoi" required aria-label="Danh mục muốn chuyển tới">
                        <option value="">Chọn danh mục...</option>
                        @foreach ($danhMucKhac as $khac)
                            <option value="{{ $khac->MaDM }}" @selected(old('MaDMMoi') == $khac->MaDM)>{{ $khac->TenDM }}</option>
                        @endforeach
                    </select>
                    <label style="display: flex; align-items: center; gap: 7px;">
                        <input class="o-chon" type="checkbox" name="tat_ca" value="1"> Chuyển tất cả {{ $danhMuc->hoat_dongs_count }} hoạt động
                    </label>
                    <button class="btn btn-primary btn-sm" type="submit" style="margin-left: auto;">Chuyển hoạt động</button>
                    @error('MaDMMoi') <span class="error" style="flex-basis: 100%;">{{ $message }}</span> @enderror
                    @error('MaTN') <span class="error" style="flex-basis: 100%;">{{ $message }}</span> @enderror
                </div>
            @endif
        </form>

        @include('quan-ly.thanh-phan.phan-trang', ['dsTrang' => $hoatDongs, 'donVi' => 'hoạt động'])
    </section>
@endsection

@push('scripts')
    <script>
        document.getElementById('chon-het')?.addEventListener('change', (e) => {
            document.querySelectorAll('input[name="MaTN[]"]').forEach((o) => o.checked = e.target.checked);
        });
    </script>
@endpush
