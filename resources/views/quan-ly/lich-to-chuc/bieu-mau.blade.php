{{-- Form dùng chung cho thêm và sửa lịch tổ chức --}}
@extends('giao-dien.quan-ly')
@section('title', $lich ? 'Sửa lịch tổ chức' : 'Thêm lịch tổ chức')

@section('content')

    <div class="page-head">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('manager.dashboard') }}">Quản lý</a><span>›</span>
                <a href="{{ route('quanly.lich-to-chuc.index') }}">Lịch tổ chức</a><span>›</span>
                <span class="hien-tai">{{ $lich ? 'Sửa lịch #' . $lich->MaLich : 'Thêm mới' }}</span>
            </div>
            <h1>{{ $lich ? 'Sửa lịch tổ chức' : 'Thêm lịch tổ chức' }}</h1>
        </div>
    </div>

    <section class="card" style="max-width: 860px;">
        <div class="card-body">

            @if ($errors->any())
                <div class="alert error" style="margin-bottom:20px;">
                    @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'canh-bao'])
                    <p>Vui lòng kiểm tra lại các thông tin được đánh dấu bên dưới.</p>
                </div>
            @endif

            @error('gmail')
                <div class="alert error" style="margin-bottom:20px;">{{ $message }}</div>
            @enderror

            <form id="form-them-lich" method="POST"
                  action="{{ $lich ? route('quanly.lich-to-chuc.update', $lich) : route('quanly.lich-to-chuc.store') }}">
                @csrf
                @if ($lich) @method('PUT') @endif

                <div class="form-grid">

                    {{-- Hoạt động trải nghiệm --}}
                    @if ($lich)
                    <div class="field full">
                        <label>Hoạt động trải nghiệm</label>
                        <div class="input">{{ $lich->hoatDong?->TenTN }}{{ $lich->hoatDong?->diaDiem ? ' · ' . $lich->hoatDong->diaDiem->TenDD : '' }}</div>
                    </div>
                    @else
                    <div class="field full">
                        <label>Hoạt động trải nghiệm <span class="bat-buoc">*</span></label>
                        @php $selMaTN = old('MaTN', $lich?->MaTN) @endphp
                        <div class="frm-select @error('MaTN') is-invalid @enderror" data-required="true" data-placeholder="— Chọn hoạt động —">
                            <button type="button" class="frm-select__btn" aria-haspopup="listbox" aria-expanded="false">
                                <span class="frm-select__label">
                                    @if($selMaTN && ($hdSel = $hoatDongs->firstWhere('MaTN', $selMaTN)))
                                        {{ $hdSel->TenTN }}{{ $hdSel->diaDiem ? ' · ' . $hdSel->diaDiem->TenDD : '' }}
                                    @else
                                        — Chọn hoạt động —
                                    @endif
                                </span>
                                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'mui-ten'])
                            </button>
                            <ul class="frm-select__list" role="listbox">
                                @foreach ($hoatDongs as $hd)
                                    <li class="frm-select__item {{ $selMaTN == $hd->MaTN ? 'is-selected' : '' }}"
                                        data-value="{{ $hd->MaTN }}" 
                                        data-ngay-bd="{{ $hd->NgayBD?->format('Y-m-d') }}"
                                        data-ngay-kt="{{ $hd->NgayKT?->format('Y-m-d') }}"
                                        role="option">
                                        {{ $hd->TenTN }}{{ $hd->diaDiem ? ' · ' . $hd->diaDiem->TenDD : '' }}
                                    </li>
                                @endforeach
                            </ul>
                            <input type="hidden" name="MaTN" value="{{ $selMaTN }}">
                        </div>
                        @error('MaTN') <span class="error">{{ $message }}</span> @enderror
                        
                        {{-- Thông báo thời gian hoạt động --}}
                        <div id="hoat-dong-info" style="display:none;margin-top:8px;padding:10px 12px;background:#e8f5e9;border:1px solid #81c784;border-radius:6px;font-size:12.5px;color:#2e7d32;">
                            <strong>⏰ Thời gian hoạt động:</strong> <span id="hoat-dong-time"></span>
                        </div>
                    </div>
                    @endif

                    {{-- Ngày diễn ra --}}
                    @if ($lich)
                    <div class="field">
                        <label>Ngày diễn ra</label>
                        <div class="input">{{ $lich->NgayDienRa?->format('d/m/Y') }}</div>
                    </div>
                    @else
                    <div class="field">
                        <label>Ngày diễn ra <span class="bat-buoc">*</span></label>
                        @php $selNgay = old('NgayDienRa', $lich?->NgayDienRa?->format('Y-m-d')) @endphp
                        <div class="frm-date @error('NgayDienRa') is-invalid @enderror">
                            <button type="button" class="frm-date__btn" aria-haspopup="true" aria-expanded="false">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4m8-4v4"/></svg>
                                <span class="frm-date__label">
                                    {{ $selNgay ? \Carbon\Carbon::parse($selNgay)->format('d/m/Y') : 'Chọn ngày' }}
                                </span>
                                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'mui-ten'])
                            </button>
                            <input type="hidden" name="NgayDienRa" value="{{ $selNgay }}"
                                   data-min="{{ today()->format('Y-m-d') }}">
                            <div class="frm-date__popup" role="dialog" aria-hidden="true"></div>
                        </div>
                        @error('NgayDienRa') <span class="error">{{ $message }}</span> @enderror
                    </div>
                    @endif

                    {{-- Giờ bắt đầu --}}
                    @if ($lich)
                    <div class="field">
                        <label>Giờ bắt đầu</label>
                        <div class="input">{{ substr((string) $lich->GioBD, 0, 5) }}</div>
                    </div>
                    @else
                    <div class="field">
                        <label>Giờ bắt đầu <span class="bat-buoc">*</span></label>
                        @php $selGio = old('GioBD', $lich ? substr((string)$lich->GioBD, 0, 5) : '') @endphp
                        <div class="frm-time @error('GioBD') is-invalid @enderror">
                            <button type="button" class="frm-time__btn" aria-haspopup="true" aria-expanded="false">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                                <span class="frm-time__label">{{ $selGio ?: 'Chọn giờ' }}</span>
                                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'mui-ten'])
                            </button>
                            <input type="hidden" name="GioBD" value="{{ $selGio }}">
                            <div class="frm-time__popup" role="dialog" aria-hidden="true">
                                <div class="tp-header">
                                    <span>Giờ</span>
                                    <span class="tp-sep">:</span>
                                    <span>Phút</span>
                                </div>
                                <div class="tp-body">
                                    <ul class="tp-col" id="tp-gio">
                                        @for ($h = 0; $h <= 23; $h++)
                                            <li class="tp-item" data-val="{{ str_pad($h,2,'0',STR_PAD_LEFT) }}">{{ str_pad($h,2,'0',STR_PAD_LEFT) }}</li>
                                        @endfor
                                    </ul>
                                    <div class="tp-divider">:</div>
                                    <ul class="tp-col" id="tp-phut">
                                        @foreach (['00','05','10','15','20','25','30','35','40','45','50','55'] as $m)
                                            <li class="tp-item" data-val="{{ $m }}">{{ $m }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                                <div class="tp-footer">
                                    <button type="button" class="tp-xoa">Xóa</button>
                                    <button type="button" class="tp-ok btn btn-primary btn-sm">Chọn</button>
                                </div>
                            </div>
                        </div>
                        @error('GioBD') <span class="error">{{ $message }}</span> @enderror
                    </div>
                    @endif

                    {{-- Hướng dẫn viên --}}
                    <div class="field">
                        <label>Hướng dẫn viên <span class="bat-buoc">*</span></label>
                        @php $selHDV = old('MaHDV', $lich?->MaHDV) @endphp
                        <div class="frm-select @error('MaHDV') is-invalid @enderror" data-required="true" data-placeholder="— Chọn hướng dẫn viên —">
                            <button type="button" class="frm-select__btn" aria-haspopup="listbox" aria-expanded="false">
                                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'hdv'])
                                <span class="frm-select__label">
                                    {{ $selHDV ? ($huongDanViens->firstWhere('MaHDV',$selHDV)?->TenHDV ?? '— Chọn hướng dẫn viên —') : '— Chọn hướng dẫn viên —' }}
                                </span>
                                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'mui-ten'])
                            </button>
                            <ul class="frm-select__list" role="listbox">
                                @foreach ($huongDanViens as $hdv)
                                    <li class="frm-select__item {{ $selHDV == $hdv->MaHDV ? 'is-selected' : '' }}"
                                        data-value="{{ $hdv->MaHDV }}" role="option">
                                        {{ $hdv->TenHDV }} · {{ $hdv->SDT }}
                                    </li>
                                @endforeach
                            </ul>
                            <input type="hidden" name="MaHDV" value="{{ $selHDV }}">
                        </div>
                        @error('MaHDV') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    {{-- Nhân viên phụ trách --}}
                    <div class="field">
                        <label>Nhân viên phụ trách <span class="bat-buoc">*</span></label>
                        @php $selNV = old('MaNV', $lich?->MaNV) @endphp
                        <div class="frm-select @error('MaNV') is-invalid @enderror" data-required="true" data-placeholder="— Chọn nhân viên —">
                            <button type="button" class="frm-select__btn" aria-haspopup="listbox" aria-expanded="false">
                                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'nhan-vien'])
                                <span class="frm-select__label">
                                    {{ $selNV ? ($nhanViens->firstWhere('MaNV',$selNV)?->HoTen ?? '— Chọn nhân viên —') : '— Chọn nhân viên —' }}
                                </span>
                                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'mui-ten'])
                            </button>
                            <ul class="frm-select__list" role="listbox">
                                @foreach ($nhanViens as $nv)
                                    <li class="frm-select__item {{ $selNV == $nv->MaNV ? 'is-selected' : '' }}"
                                        data-value="{{ $nv->MaNV }}" role="option">
                                        {{ $nv->HoTen }}{{ $nv->vaiTro ? ' · ' . $nv->vaiTro->TenVT : '' }}
                                    </li>
                                @endforeach
                            </ul>
                            <input type="hidden" name="MaNV" value="{{ $selNV }}">
                        </div>
                        @error('MaNV') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    {{-- Số chỗ tối đa --}}
                    <div class="field">
                        <label for="SoChoToiDa">Số chỗ tối đa <span class="bat-buoc">*</span></label>
                        <input id="SoChoToiDa" name="SoChoToiDa" type="number"
                               min="1" max="500" required
                               @class(['input', 'is-invalid' => $errors->has('SoChoToiDa')])
                               value="{{ old('SoChoToiDa', $lich?->SoChoToiDa) }}"
                               placeholder="VD: 20">
                        @error('SoChoToiDa') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    {{-- Trạng thái: chỉ hiện khi sửa, thêm mới tự gán "Còn chỗ" --}}
                    @if ($lich)
                    <div class="field">
                        <label>Trạng thái <span class="bat-buoc">*</span></label>
                        @if ($coDonHieuLuc || $lich->TrangThai === 'Đã dời')
                            <div class="input">{{ $lich->TrangThai }}</div>
                            <input type="hidden" name="TrangThai" value="{{ $lich->TrangThai }}">
                            <small>
                                @if ($coDonHieuLuc)
                                    Đã có khách đặt; không thể hủy.
                                @else
                                    Lịch đã dời; trạng thái được giữ nguyên.
                                @endif
                                Trạng thái đầy chỗ được tự cập nhật theo số khách.
                            </small>
                        @else
                            @php $selTT = old('TrangThai', $lich->TrangThai === 'Hết chỗ' ? 'Còn chỗ' : $lich->TrangThai) @endphp
                            <div class="frm-select @error('TrangThai') is-invalid @enderror" data-required="true">
                                <button type="button" class="frm-select__btn" aria-haspopup="listbox" aria-expanded="false">
                                    <span class="frm-select__label">{{ $selTT }}</span>
                                    @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'mui-ten'])
                                </button>
                                <ul class="frm-select__list" role="listbox">
                                    @foreach (['Còn chỗ', 'Đã hủy'] as $tt)
                                        <li class="frm-select__item {{ $selTT === $tt ? 'is-selected' : '' }}"
                                            data-value="{{ $tt }}" role="option">{{ $tt }}</li>
                                    @endforeach
                                </ul>
                                <input type="hidden" name="TrangThai" value="{{ $selTT }}">
                            </div>
                        @endif
                        @error('TrangThai') <span class="error">{{ $message }}</span> @enderror
                    </div>
                    @else
                    {{-- Thêm mới: tự gán "Còn chỗ", không hiện ô chọn --}}
                    <input type="hidden" name="TrangThai" value="Còn chỗ">
                    @endif

                    {{-- Ghi chú nghiệp vụ khi sửa --}}
                    @if ($lich)
                        <div class="full">
                            <div class="alert info">
                                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'thong-tin'])
                                <p>Chỉ có thể đổi nhân viên, hướng dẫn viên và số chỗ. Không thể sửa hoạt động, ngày hoặc giờ.</p>
                                <p>Không thể giảm số chỗ xuống dưới số khách đã đặt. Lịch tự chuyển sang <strong style="display:inline">Hết chỗ</strong> khi đủ sức chứa.</p>
                                @if (!$coDonHieuLuc)
                                    <p>Lịch chỉ được hủy khi chưa có đơn đặt chỗ còn hiệu lực.</p>
                                @endif
                            </div>
                        </div>
                    @endif

                </div>

                <div class="form-actions">
                    <a class="btn btn-light"
                       href="{{ $lich ? route('quanly.lich-to-chuc.show', $lich) : route('quanly.lich-to-chuc.index') }}">
                        Hủy
                    </a>
                    <button class="btn btn-primary" type="submit">
                        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'luu'])
                        {{ $lich ? 'Lưu thay đổi' : 'Thêm lịch' }}
                    </button>
                </div>

            </form>
        </div>
    </section>

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lich-to-chuc.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/lich-to-chuc-form.js') }}" defer></script>
@endpush
