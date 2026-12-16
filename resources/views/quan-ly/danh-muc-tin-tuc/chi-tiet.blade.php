@extends('giao-dien.quan-ly')

@section('title', $danhMuc->TenDM . ' – Danh mục tin tức')

@section('content')
    <div class="page-head">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('manager.dashboard') }}">Quản lý</a><span>›</span>
                <a href="{{ route('quanly.danh-muc-tin-tuc.index') }}">Danh mục tin tức</a><span>›</span>
                <span class="hien-tai">{{ $danhMuc->TenDM }}</span>
            </div>
            <h1>{{ $danhMuc->TenDM }}</h1>
            <p>{{ $danhMuc->tin_tucs_count }} bài viết thuộc danh mục này.</p>
        </div>
        <div class="thao-tac">
            <a class="btn btn-light" href="{{ route('quanly.danh-muc-tin-tuc.index') }}">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'quay-lai']) Danh mục tin tức
            </a>
            <a class="btn btn-outline" href="{{ route('quanly.danh-muc-tin-tuc.edit', $danhMuc) }}">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'sua']) Đổi tên
            </a>
            <form method="POST" action="{{ route('quanly.danh-muc-tin-tuc.destroy', $danhMuc) }}"
                  data-tieu-de="Xóa danh mục tin tức" data-nut="Xóa"
                  data-xac-nhan="Xóa danh mục “{{ $danhMuc->TenDM }}”? Thao tác này không thể hoàn tác.">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger" type="submit" @disabled($danhMuc->tin_tucs_count > 0)
                        title="{{ $danhMuc->tin_tucs_count > 0 ? 'Chuyển hết bài viết sang danh mục khác trước khi xóa' : 'Xóa danh mục' }}">
                    @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'xoa']) Xóa danh mục
                </button>
            </form>
        </div>
    </div>

    <section class="card">
        <form method="GET" action="{{ route('quanly.danh-muc-tin-tuc.show', $danhMuc) }}" class="toolbar">
            <div class="search">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'tim'])
                <input class="input" type="search" name="tu_khoa" value="{{ request('tu_khoa') }}" placeholder="Tìm theo tiêu đề bài viết...">
            </div>
            <button class="btn btn-light" type="submit">Tìm</button>
            @if (request('tu_khoa'))
                <a class="btn btn-light" href="{{ route('quanly.danh-muc-tin-tuc.show', $danhMuc) }}">Bỏ lọc</a>
            @endif
        </form>

        {{-- Form chuyển bài viết: tích chọn từng bài hoặc chuyển tất cả --}}
        <form method="POST" action="{{ route('quanly.danh-muc-tin-tuc.chuyen', $danhMuc) }}" id="form-chuyen"
              data-tieu-de="Chuyển bài viết" data-kieu="xanh" data-nut="Chuyển"
              data-xac-nhan="Chuyển các bài viết đã chọn sang danh mục mới?">
            @csrf
            @method('PATCH')

            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 1%;"><input class="o-chon" type="checkbox" id="chon-het" aria-label="Chọn tất cả bài trên trang"></th>
                            <th>Bài viết</th>
                            <th>Người đăng</th>
                            <th>Ngày tạo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($baiViets as $bai)
                            <tr>
                                <td><input class="o-chon" type="checkbox" name="MaTT[]" value="{{ $bai->MaTT }}" @checked(in_array($bai->MaTT, old('MaTT', [])))></td>
                                <td>
                                    <div class="nguoi">
                                        @if ($bai->HinhAnh)
                                            <img class="anh-nho" src="{{ asset('storage/' . $bai->HinhAnh) }}" alt="">
                                        @endif
                                        <div>
                                            <a href="{{ route('quanly.tin-tuc.show', $bai) }}" style="text-decoration: none; color: inherit;">
                                                <strong>{{ $bai->TenTT }}</strong>
                                            </a>
                                            <span class="nho">{{ \Illuminate\Support\Str::limit(strip_tags($bai->NoiDung), 90) }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $bai->nhanVien?->HoTen ?? '—' }}</td>
                                <td class="so">{{ $bai->NgayTao?->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty">
                                    @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'trong'])
                                    {{ request('tu_khoa') ? 'Không có bài viết nào khớp từ khóa.' : 'Danh mục chưa có bài viết nào, có thể xóa danh mục này.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($danhMuc->tin_tucs_count > 0)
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
                        <input class="o-chon" type="checkbox" name="tat_ca" value="1"> Chuyển tất cả {{ $danhMuc->tin_tucs_count }} bài
                    </label>
                    <button class="btn btn-primary btn-sm" type="submit" style="margin-left: auto;">Chuyển bài viết</button>
                    @error('MaDMMoi') <span class="error" style="flex-basis: 100%;">{{ $message }}</span> @enderror
                    @error('MaTT') <span class="error" style="flex-basis: 100%;">{{ $message }}</span> @enderror
                </div>
            @endif
        </form>

        @include('quan-ly.thanh-phan.phan-trang', ['dsTrang' => $baiViets, 'donVi' => 'bài viết'])
    </section>
@endsection

@push('scripts')
    <script>
        // Ô "chọn tất cả" trên đầu bảng
        document.getElementById('chon-het')?.addEventListener('change', (e) => {
            document.querySelectorAll('input[name="MaTT[]"]').forEach((o) => o.checked = e.target.checked);
        });
    </script>
@endpush
