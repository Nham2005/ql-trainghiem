@extends('layouts.client')

@section('title', $traiNghiem->TenTN . ' - Nét Việt')

@section('content')
<link rel="stylesheet" href="{{ asset('css/chi-tiet-trai-nghiem.css') }}">

@php
    $phut = (int) ($traiNghiem->ThoiLuong ?? 0);
    $gio  = intdiv($phut, 60);
    $le   = $phut % 60;
    $chuoiThoiLuong = $phut > 0
        ? ($gio > 0 ? ($gio . ' giờ' . ($le > 0 ? ' ' . $le . ' phút' : '')) : ($le . ' phút'))
        : 'Chưa cập nhật dữ liệu';

    $moTaGoc   = $traiNghiem->MoTa ?? '';
    $gioiThieu = trim(explode("\n", $moTaGoc)[0] ?? '');
    $lichTrinh = '';

    foreach (explode("\n", $moTaGoc) as $dong) {
        $d = trim($dong);
        if (str_starts_with($d, 'Lịch trình:')) {
            $lichTrinh = trim(str_replace('Lịch trình:', '', $d));
        }
    }

    $fileAnhChinh = ltrim($traiNghiem->HinhAnh ?? '', '/');
    $fileAnhChinh = preg_replace('#^storage/#', '', $fileAnhChinh);
    $srcAnhChinh  = $fileAnhChinh !== '' ? \Illuminate\Support\Facades\Storage::url($fileAnhChinh) : null;
@endphp

<div class="trang-chitiet-netviet bg-[#FAF7F0] min-h-screen pb-16">
    <div class="max-w-[1160px] mx-auto px-4 sm:px-6 pt-5">

        {{-- 1. NÚT QUAY VỀ TRANG CHỦ & BREADCRUMB --}}
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4 pb-3 border-b border-stone-200/70">
            <a href="{{ url('/') }}"
               class="inline-flex items-center gap-2 bg-white hover:bg-[#9E1B1B] text-[#9E1B1B] hover:text-white border border-[#9E1B1B]/30 px-3.5 py-1.5 rounded-lg text-xs font-semibold shadow-2xs transition shrink-0">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M19 12H5M12 19l-7-7 7-7"/>
                </svg>
                <span>Quay về trang chủ</span>
            </a>

            <nav class="flex flex-wrap items-center gap-1.5 text-xs text-stone-500">
                <a href="{{ url('/') }}" class="hover:text-[#9E1B1B]">Trang chủ</a>
                <span>›</span>
                <a href="{{ url('/trai-nghiem') }}" class="hover:text-[#9E1B1B]">Trải nghiệm</a>
                @if($traiNghiem->danhMuc)
                    <span>›</span>
                    <span>{{ $traiNghiem->danhMuc->TenDM }}</span>
                @endif
                <span>›</span>
                <span class="text-stone-800 font-semibold">{{ $traiNghiem->TenTN }}</span>
            </nav>
        </div>

        {{-- 2. NHÃN TAG + TIÊU ĐỀ + THÔNG SỐ + NÚT CHIA SẺ / YÊU THÍCH --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-3 mb-5">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    @if($traiNghiem->danhMuc)
                        <span class="bg-[#FEF3C7] text-[#92400E] text-[11px] font-semibold px-2.5 py-0.5 rounded-full">
                            {{ $traiNghiem->danhMuc->TenDM }}
                        </span>
                    @endif
                    <span class="bg-[#FEE2E2] text-[#9E1B1B] text-[11px] font-semibold px-2.5 py-0.5 rounded-full">
                        ★ Nổi bật
                    </span>
                    <span class="bg-[#DCFCE7] text-[#166534] text-[11px] font-semibold px-2.5 py-0.5 rounded-full">
                        {{ $traiNghiem->TrangThai ?? 'Chưa cập nhật dữ liệu' }}
                    </span>
                </div>

                <h1 class="text-2xl sm:text-[32px] font-bold text-stone-900 leading-tight mb-2.5 font-playfair-nv">
                    {{ $traiNghiem->TenTN }}
                </h1>

                <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-stone-600">
                    <span class="inline-flex items-center gap-1">
                        <span class="text-amber-500 tracking-tighter">★★★★★</span>
                        <strong class="text-stone-900">{{ number_format($diemTrungBinh, 1) }}</strong>
                        <span class="text-stone-400">({{ $tongDanhGia }} đánh giá)</span>
                    </span>
                    <span class="text-stone-300">|</span>
                    <span class="inline-flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-[#9E1B1B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 21s-6-5.33-6-10a6 6 0 1 1 12 0c0 4.67-6 10-6 10z"/><circle cx="12" cy="11" r="2.2"/>
                        </svg>
                        <span>
                            {{ $traiNghiem->diaDiem->TenDD ?? 'Chưa cập nhật dữ liệu' }}{{ !empty($traiNghiem->diaDiem->TenTinh) ? ', ' . $traiNghiem->diaDiem->TenTinh : '' }}
                        </span>
                    </span>
                    <span class="text-stone-300">|</span>
                    <span class="inline-flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-stone-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
                        </svg>
                        <span>{{ $chuoiThoiLuong }}</span>
                    </span>
                    <span class="text-stone-300">|</span>
                    <span class="inline-flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-stone-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                        <span>
                            @if($tatCaLich->first()?->SoChoToiDa)
                                Tối đa {{ $tatCaLich->first()->SoChoToiDa }} khách/ca
                            @else
                                Chưa cập nhật dữ liệu
                            @endif
                        </span>
                    </span>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <button type="button" id="btn-chia-se"
                        class="bg-white hover:bg-stone-50 text-stone-700 border border-stone-200 px-3 py-1.5 rounded-lg text-xs font-medium inline-flex items-center gap-1.5 transition">
                    <svg class="w-3.5 h-3.5 text-stone-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/>
                        <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/>
                    </svg>
                    <span class="nhan-chia-se">Chia sẻ</span>
                </button>
                <button type="button" id="btn-yeu-thich"
                        class="bg-white hover:bg-stone-50 text-stone-700 border border-stone-200 px-3 py-1.5 rounded-lg text-xs font-medium inline-flex items-center gap-1.5 transition">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                    </svg>
                    <span>Yêu thích</span>
                </button>
            </div>
        </div>

        {{-- 3. THANH 4 TAB CỐ ĐỊNH TRÊN ĐẦU KHI CUỘN --}}
        <div class="sticky top-0 z-30 bg-[#FAF7F0] pt-2 border-b border-stone-200 mb-6 flex items-center gap-6 overflow-x-auto" id="thanh-tab-chitiet">
            <a href="#gioi-thieu" data-target="gioi-thieu" class="tab-nv active whitespace-nowrap">Giới thiệu &amp; lịch trình</a>
            <a href="#dia-diem" data-target="dia-diem" class="tab-nv whitespace-nowrap">Địa điểm</a>
            <a href="#huong-dan-vien" data-target="huong-dan-vien" class="tab-nv whitespace-nowrap">Hướng dẫn viên</a>
            <a href="#danh-gia" data-target="danh-gia" class="tab-nv whitespace-nowrap">Đánh giá ({{ $tongDanhGia }})</a>
        </div>

        {{-- 4. BỐ CỤC CHÍNH 2 CỘT: CỘT TRÁI (ẢNH GỌN + NỘI DUNG) + CỘT PHẢI ĐẶT VÉ --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-7 items-start">

            {{-- CỘT TRÁI (2/3) --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- 1 ẢNH DUY NHẤT GỌN ĐẸP TỈ LỆ 16:9 VỪA KHUNG CỘT NỘI DUNG (KHÔNG BỊ KÉO GIÃN VỠ NÉT) --}}
                <div class="khung-anh-trong rounded-2xl w-full aspect-[16/9] max-h-[400px] shadow-2xs">
                    @if($srcAnhChinh)
                        <img src="{{ $srcAnhChinh }}"
                             alt="{{ $traiNghiem->TenTN }}"
                             class="w-full h-full object-cover object-center"
                             onerror="this.style.display='none'">
                    @endif
                </div>

                {{-- CARD TRẮNG NỘI DUNG CHI TIẾT --}}
                <div class="bg-white rounded-2xl p-6 sm:p-7 border border-stone-200/70 space-y-6">

                    {{-- A. GIỚI THIỆU & LỊCH TRÌNH --}}
                    <section id="gioi-thieu" class="khu-vuc-tab">
                        <h2 class="text-lg font-bold text-stone-900 mb-2 font-playfair-nv">Giới thiệu</h2>
                        @if($gioiThieu !== '')
                            <p class="text-stone-600 text-[13px] leading-relaxed">{{ $gioiThieu }}</p>
                        @else
                            <p class="text-stone-400 text-[13px] italic">Chưa cập nhật dữ liệu</p>
                        @endif

                        <div class="pt-5 mt-5 border-t border-stone-100">
                            <h2 class="text-lg font-bold text-stone-900 mb-3.5 font-playfair-nv">Lịch trình</h2>
                            @if(!empty($lichTrinh))
                                <div class="space-y-3 text-[13px]">
                                    @foreach(explode(';', $lichTrinh) as $idxMoc => $moc)
                                        @php
                                            $m = trim($moc);
                                            $gioMoc = substr($m, 0, 5);
                                            $ndMoc  = trim(substr($m, 5));
                                        @endphp
                                        @if($m !== '')
                                            <div class="flex items-start gap-3">
                                                <span class="w-2.5 h-2.5 rounded-full mt-1.5 shrink-0 {{ $idxMoc === 0 ? 'bg-[#9E1B1B]' : 'border-2 border-[#9E1B1B] bg-white' }}"></span>
                                                <div>
                                                    <span class="font-bold text-[#9E1B1B] mr-2.5">{{ $gioMoc }}</span>
                                                    <span class="text-stone-700">{{ ucfirst($ndMoc) }}</span>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @else
                                <p class="text-stone-400 text-[13px] italic">Chưa cập nhật dữ liệu</p>
                            @endif
                        </div>
                    </section>

                    {{-- B. ĐỊA ĐIỂM --}}
                    <section id="dia-diem" class="khu-vuc-tab pt-5 border-t border-stone-100">
                        <h2 class="text-lg font-bold text-stone-900 mb-3.5 font-playfair-nv">Địa điểm</h2>
                        @if($traiNghiem->diaDiem)
                            <div class="p-4 rounded-xl bg-[#FAF7F0] border border-stone-200/70 space-y-1.5">
                                <div class="flex items-start gap-2.5">
                                    <svg class="w-4 h-4 text-[#9E1B1B] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M12 21s-6-5.33-6-10a6 6 0 1 1 12 0c0 4.67-6 10-6 10z"/><circle cx="12" cy="11" r="2.2"/>
                                    </svg>
                                    <div class="space-y-1">
                                        <h3 class="font-bold text-stone-900 text-[13px]">
                                            {{ $traiNghiem->diaDiem->TenDD ?? 'Chưa cập nhật dữ liệu' }}
                                        </h3>
                                        <p class="text-xs text-stone-600">
                                            <span class="font-semibold text-stone-700">Địa chỉ:</span>
                                            {{ !empty($traiNghiem->diaDiem->DiaChi) ? $traiNghiem->diaDiem->DiaChi : 'Chưa cập nhật dữ liệu' }}
                                        </p>
                                        @if(!empty($traiNghiem->diaDiem->TenTinh))
                                            <p class="text-xs text-stone-600">
                                                <span class="font-semibold text-stone-700">Tỉnh / Thành phố:</span>
                                                {{ $traiNghiem->diaDiem->TenTinh }}
                                            </p>
                                        @endif
                                        <p class="text-xs text-stone-600 leading-relaxed">
                                            <span class="font-semibold text-stone-700">Mô tả:</span>
                                            {{ !empty($traiNghiem->diaDiem->MoTa) ? $traiNghiem->diaDiem->MoTa : 'Chưa cập nhật dữ liệu' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @else
                            <p class="text-stone-400 text-[13px] italic">Chưa cập nhật dữ liệu</p>
                        @endif
                    </section>

                    {{-- C. HƯỚNG DẪN VIÊN --}}
                    <section id="huong-dan-vien" class="khu-vuc-tab pt-5 border-t border-stone-100">
                        <h2 class="text-lg font-bold text-stone-900 mb-3.5 font-playfair-nv">Hướng dẫn viên</h2>
                        <div class="space-y-3">
                            @forelse($danhSachHDV as $hdv)
                                @php
                                    $tenHDV = $hdv->TenHDV ?? 'Chưa cập nhật dữ liệu';
                                    $parts = explode(' ', trim($tenHDV));
                                    $initials = count($parts) >= 2
                                        ? mb_strtoupper(mb_substr($parts[count($parts)-2], 0, 1) . mb_substr($parts[count($parts)-1], 0, 1))
                                        : mb_strtoupper(mb_substr($tenHDV, 0, 2));

                                    $fileAnh = ltrim($hdv->HinhAnh ?? '', '/');
                                    $fileAnh = preg_replace('#^storage/#', '', $fileAnh);
                                    $srcAnhHDV = $fileAnh !== '' ? \Illuminate\Support\Facades\Storage::url($fileAnh) : null;
                                @endphp
                                <div class="flex items-center gap-3.5 p-3.5 rounded-xl bg-[#FAF7F0] border border-stone-200/60">
                                    <div class="w-12 h-12 rounded-full overflow-hidden bg-[#B45309] text-white font-bold text-xs flex items-center justify-center shrink-0 border border-stone-200">
                                        @if($srcAnhHDV)
                                            <img src="{{ $srcAnhHDV }}"
                                                 alt="{{ $tenHDV }}"
                                                 class="w-full h-full object-cover"
                                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                            <span class="w-full h-full items-center justify-center hidden">{{ $initials }}</span>
                                        @else
                                            <span>{{ $initials }}</span>
                                        @endif
                                    </div>

                                    <div class="flex-1 min-w-0">
                                        <h3 class="font-bold text-stone-900 text-[13px]">{{ $tenHDV }}</h3>
                                        <p class="text-xs text-stone-600 mt-0.5 leading-relaxed">
                                            {{ !empty($hdv->GioiThieu) ? $hdv->GioiThieu : 'Chưa cập nhật dữ liệu' }}
                                        </p>
                                    </div>
                                </div>
                            @empty
                                <p class="text-stone-400 text-[13px] italic">Chưa cập nhật dữ liệu</p>
                            @endforelse
                        </div>
                    </section>

                    {{-- D. ĐÁNH GIÁ CỦA KHÁCH HÀNG & PHẢN HỒI NHÂN VIÊN --}}
                    <section id="danh-gia" class="khu-vuc-tab pt-5 border-t border-stone-100">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-lg font-bold text-stone-900 font-playfair-nv">Đánh giá từ khách hàng</h2>
                            @if($tongDanhGia > 0)
                                <span class="text-xs text-stone-500">Tổng cộng {{ $tongDanhGia }} đánh giá</span>
                            @endif
                        </div>

                        @if($tongDanhGia > 0)
                            <div class="flex flex-col sm:flex-row items-center gap-5 p-4 rounded-xl bg-[#FAF7F0] border border-stone-200/60 mb-5">
                                <div class="text-center sm:w-32 shrink-0">
                                    <p class="text-3xl font-bold text-stone-900">{{ number_format($diemTrungBinh, 1) }}</p>
                                    <p class="text-amber-500 text-xs my-1">★★★★★</p>
                                    <p class="text-[11px] text-stone-500">{{ $tongDanhGia }} đánh giá</p>
                                </div>
                                <div class="flex-1 w-full space-y-1.5">
                                    @foreach($thongKeSao as $sao => $info)
                                        <div class="flex items-center gap-2.5 text-[11px]">
                                            <span class="w-9 text-stone-600">{{ $sao }} sao</span>
                                            <div class="flex-1 h-1.5 bg-stone-200 rounded-full overflow-hidden">
                                                <div class="h-full bg-amber-400 rounded-full" style="width: {{ $info['phan_tram'] }}%"></div>
                                            </div>
                                            <span class="w-8 text-right text-stone-500">{{ $info['phan_tram'] }}%</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="space-y-3.5" id="danh-sach-danh-gia-box">
                                @foreach($danhSachDanhGia as $idxDG => $dg)
                                    @php
                                        $tenKhach = $dg->khachHang->HoTen ?? 'Chưa cập nhật dữ liệu';
                                        $parts = explode(' ', trim($tenKhach));
                                        $avatarChu = count($parts) >= 2
                                            ? mb_strtoupper(mb_substr($parts[count($parts)-2], 0, 1) . mb_substr($parts[count($parts)-1], 0, 1))
                                            : mb_strtoupper(mb_substr($tenKhach, 0, 2));
                                        $tenNhanVienPH = $dg->nhanVien->HoTen ?? $dg->nhanVien->TenNV ?? null;
                                    @endphp
                                    <div class="p-4 rounded-xl border border-stone-200/70 {{ $idxDG >= 2 ? 'item-danh-gia-an hidden' : '' }}">
                                        <div class="flex items-center gap-2.5 mb-2">
                                            <div class="w-8 h-8 rounded-full bg-[#1E3A8A] text-white font-bold text-[11px] flex items-center justify-center shrink-0">
                                                {{ $avatarChu }}
                                            </div>
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <p class="font-bold text-stone-900 text-xs">{{ $tenKhach }}</p>
                                                    <span class="text-[10px] bg-stone-100 text-stone-500 px-2 py-0.5 rounded-full">Khách hàng</span>
                                                </div>
                                                <div class="flex items-center gap-2 text-[11px] text-stone-400">
                                                    <span class="text-amber-500">
                                                        @for($s = 1; $s <= 5; $s++) {{ $s <= $dg->SoSao ? '★' : '☆' }} @endfor
                                                    </span>
                                                    <span>
                                                        {{ !empty($dg->TGDanhGia) ? \Carbon\Carbon::parse($dg->TGDanhGia)->format('d/m/Y') : 'Chưa cập nhật dữ liệu' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <p class="text-stone-700 text-xs leading-relaxed">
                                            {{ !empty($dg->NoiDung) ? $dg->NoiDung : 'Chưa cập nhật dữ liệu' }}
                                        </p>

                                        @if(!empty($dg->NoiDungPH))
                                            <div class="mt-3 ml-3 p-3 rounded-lg bg-[#FAF7F0] border-l-2 border-[#9E1B1B] text-[11px]">
                                                <div class="flex flex-wrap items-center justify-between gap-1 mb-1">
                                                    <p class="font-bold text-[#9E1B1B]">
                                                        ↳ Phản hồi từ {{ $tenNhanVienPH ? 'Nhân viên ' . $tenNhanVienPH : 'Nhân viên Nét Việt' }}
                                                    </p>
                                                    @if(!empty($dg->TGPhanHoi))
                                                        <span class="text-[10px] text-stone-400">
                                                            {{ \Carbon\Carbon::parse($dg->TGPhanHoi)->format('d/m/Y') }}
                                                        </span>
                                                    @endif
                                                </div>
                                                <p class="text-stone-600 leading-relaxed">{{ $dg->NoiDungPH }}</p>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>

                            @if($danhSachDanhGia->count() > 2)
                                <div class="mt-4">
                                    <button type="button"
                                            id="btn-xem-them-danh-gia"
                                            data-tong="{{ $danhSachDanhGia->count() }}"
                                            data-mo-rong="0"
                                            class="w-full sm:w-auto border border-stone-300 hover:border-[#9E1B1B] bg-white hover:bg-[#FFF8F8] text-[#9E1B1B] text-xs font-semibold px-4 py-2 rounded-lg transition cursor-pointer">
                                        Xem tất cả đánh giá ({{ $danhSachDanhGia->count() }})
                                    </button>
                                </div>
                            @endif
                        @else
                            <p class="text-stone-400 text-[13px] italic">Chưa cập nhật dữ liệu</p>
                        @endif
                    </section>
                </div>
            </div>

            {{-- CỘT PHẢI (1/3): KHUNG ĐẶT VÉ TƯƠNG TÁC --}}
            <div class="lg:col-span-1 lg:sticky lg:top-16"
                 id="khung-dat-ve-chitiet"
                 data-lich='@json($duLieuLichJson)'
                 data-ngay-mac-dinh="{{ $ngayMacDinh }}"
                 data-gia-nguoi-lon="{{ (int) $traiNghiem->GiaNguoiLon }}"
                 data-gia-tre-em="{{ (int) ($traiNghiem->GiaTreEm ?? 0) }}">

                <div class="bg-white rounded-2xl p-5 border border-stone-200/80 border-t-4 border-t-[#9E1B1B] shadow-2xs">
                    <div class="flex items-center justify-between pb-3.5 border-b border-stone-100">
                        <div>
                            <p class="text-[11px] text-stone-400">Giá người lớn</p>
                            <p class="text-2xl font-bold text-[#9E1B1B]">
                                {{ number_format($traiNghiem->GiaNguoiLon, 0, ',', '.') }}đ
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-[11px] text-stone-400">Trẻ em (5 - 12 tuổi)</p>
                            <p class="text-base font-bold text-stone-800">
                                {{ number_format($traiNghiem->GiaTreEm ?? 0, 0, ',', '.') }}đ
                            </p>
                        </div>
                    </div>

                    {{-- 1. Chọn ngày --}}
                    <div class="py-3.5 border-b border-stone-100">
                        <p class="text-xs font-bold text-stone-800 mb-2">1. Chọn ngày</p>
                        <div class="bg-white rounded-xl p-3 border border-stone-200/80">
                            <div class="flex items-center justify-between mb-2">
                                <button type="button" id="btn-thang-truoc" class="px-2 text-stone-600 hover:text-[#9E1B1B] font-bold">‹</button>
                                <span id="tieu-de-thang" class="text-xs font-bold text-stone-800"></span>
                                <button type="button" id="btn-thang-sau" class="px-2 text-stone-600 hover:text-[#9E1B1B] font-bold">›</button>
                            </div>
                            <div class="grid grid-cols-7 text-center text-[10px] font-semibold text-stone-400 mb-1">
                                <span>T2</span><span>T3</span><span>T4</span><span>T5</span><span>T6</span><span>T7</span><span>CN</span>
                            </div>
                            <div id="luoi-lich-thang" class="grid grid-cols-7 gap-1 text-center"></div>
                            <p class="text-[10px] text-stone-400 mt-2 flex items-center gap-1.5">
                                <span class="inline-block w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Ngày có lịch mở đăng ký
                            </p>
                        </div>
                    </div>

                    {{-- 2. Chọn ca --}}
                    <div class="py-3.5 border-b border-stone-100">
                        <p class="text-xs font-bold text-stone-800 mb-2">
                            2. Chọn ca – <span id="nhan-ngay-dang-chon" class="text-[#9E1B1B]"></span>
                        </p>
                        <div id="danh-sach-ca" class="space-y-2"></div>
                    </div>

                    {{-- 3. Số lượng khách --}}
                    <div class="py-3.5 space-y-2.5">
                        <p class="text-xs font-bold text-stone-800">3. Số lượng khách</p>

                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-bold text-stone-800">Người lớn</p>
                                <p class="text-[10px] text-stone-400">Từ 13 tuổi</p>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <button type="button" class="nut-tron-sl btn-thay-doi-khach" data-loai="nl" data-delta="-1">−</button>
                                <span id="so-nguoi-lon" class="w-4 text-center text-xs font-bold">2</span>
                                <button type="button" class="nut-tron-sl btn-thay-doi-khach" data-loai="nl" data-delta="1">+</button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-bold text-stone-800">Trẻ em</p>
                                <p class="text-[10px] text-stone-400">5 – 12 tuổi</p>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <button type="button" class="nut-tron-sl btn-thay-doi-khach" data-loai="te" data-delta="-1">−</button>
                                <span id="so-tre-em" class="w-4 text-center text-xs font-bold">0</span>
                                <button type="button" class="nut-tron-sl btn-thay-doi-khach" data-loai="te" data-delta="1">+</button>
                            </div>
                        </div>

                        <div class="pt-2.5 border-t border-stone-100 space-y-1 text-xs text-stone-500">
                            <div class="flex justify-between">
                                <span id="dong-tinh-nl">2 × {{ number_format($traiNghiem->GiaNguoiLon, 0, ',', '.') }}đ</span>
                                <span id="tien-nl">{{ number_format($traiNghiem->GiaNguoiLon * 2, 0, ',', '.') }}đ</span>
                            </div>
                            <div id="khung-tinh-te" class="hidden flex justify-between">
                                <span id="dong-tinh-te">0 × {{ number_format($traiNghiem->GiaTreEm ?? 0, 0, ',', '.') }}đ</span>
                                <span id="tien-te">0đ</span>
                            </div>
                            <div class="flex items-baseline justify-between pt-1.5">
                                <span class="font-bold text-stone-800">Tạm tính</span>
                                <span id="tong-tam-tinh" class="text-xl font-bold text-[#9E1B1B]">
                                    {{ number_format($traiNghiem->GiaNguoiLon * 2, 0, ',', '.') }}đ
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Hoạt động bị Quản lý "Tạm ngưng" thì không cho đặt lịch mới --}}
                    @if ($traiNghiem->TrangThai === 'Đang mở')
                    <form action="{{ route('datlich.create', $traiNghiem->MaTN) }}" method="GET" id="form-dat-lich">
                        <input type="hidden" name="MaLich" id="input-ma-lich" value="">
                        <input type="hidden" name="SLNguoiLon" id="input-so-nl" value="2">
                        <input type="hidden" name="SLTreEm" id="input-so-te" value="0">

                        <button type="submit" id="btn-dat-lich-ngay"
                                class="w-full bg-[#9E1B1B] hover:bg-[#7F1D1D] text-white font-semibold py-3 px-4 rounded-xl text-sm transition flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                            </svg>
                            <span>Đặt lịch ngay</span>
                        </button>
                    </form>
                    @else
                        <button type="button" disabled
                                class="w-full bg-stone-200 text-stone-500 font-semibold py-3 px-4 rounded-xl text-sm cursor-not-allowed">
                            Hoạt động đang tạm ngưng nhận đặt lịch
                        </button>
                    @endif

                    <p class="text-[10px] text-center text-stone-400 mt-2">
                        ✓ Hủy miễn phí trước 7 ngày • Nhận vé QR sau thanh toán
                    </p>
                </div>
            </div>

        </div>

        {{-- 5. TRẢI NGHIỆM TƯƠNG TỰ --}}
        @if($traiNghiemTuongTu->isNotEmpty())
            <section class="mt-12">
                <h2 class="text-xl font-bold text-stone-900 mb-5 font-playfair-nv">Trải nghiệm tương tự</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach($traiNghiemTuongTu as $tt)
                        @php
                            $phutTT = (int) ($tt->ThoiLuong ?? 0);
                            $gioTT  = intdiv($phutTT, 60);
                            $leTT   = $phutTT % 60;
                            $chuoiTT = $phutTT > 0
                                ? ($gioTT > 0 ? ($gioTT . ' giờ' . ($leTT > 0 ? ' ' . $leTT . ' phút' : '')) : ($leTT . ' phút'))
                                : 'Chưa cập nhật dữ liệu';

                            $fileAnhTT = ltrim($tt->HinhAnh ?? '', '/');
                            $fileAnhTT = preg_replace('#^storage/#', '', $fileAnhTT);
                            $srcAnhTT  = $fileAnhTT !== '' ? \Illuminate\Support\Facades\Storage::url($fileAnhTT) : null;
                        @endphp
                        <div class="bg-white rounded-2xl overflow-hidden border border-stone-200/70 flex flex-col justify-between">
                            <div>
                                <div class="khung-anh-trong h-36 border-0 border-b border-stone-200/70">
                                    @if($srcAnhTT)
                                        <img src="{{ $srcAnhTT }}" alt="{{ $tt->TenTN }}" onerror="this.style.display='none'">
                                    @endif
                                    @if($tt->danhMuc)
                                        <span class="absolute top-2.5 left-2.5 bg-white/95 text-stone-800 text-[10px] font-semibold px-2.5 py-0.5 rounded-full">
                                            {{ $tt->danhMuc->TenDM }}
                                        </span>
                                    @endif
                                    <span class="absolute top-2.5 right-2.5 w-6 h-6 rounded-full bg-white/90 text-stone-500 flex items-center justify-center">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                                        </svg>
                                    </span>
                                </div>
                                <div class="p-3.5">
                                    <h3 class="font-bold text-stone-900 text-xs line-clamp-1 mb-1">{{ $tt->TenTN }}</h3>
                                    <p class="text-[11px] text-stone-500 flex items-center gap-1">
                                        <svg class="w-3 h-3 text-[#9E1B1B] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path d="M12 21s-6-5.33-6-10a6 6 0 1 1 12 0c0 4.67-6 10-6 10z"/><circle cx="12" cy="11" r="2.2"/>
                                        </svg>
                                        <span>
                                            {{ $tt->diaDiem->TenTinh ?? 'Chưa cập nhật dữ liệu' }}{{ !empty($tt->diaDiem->TenDD) ? ' • ' . $tt->diaDiem->TenDD : '' }}
                                        </span>
                                    </p>
                                    <p class="text-[11px] text-stone-500 mt-0.5 flex items-center gap-1">
                                        <svg class="w-3 h-3 text-stone-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
                                        </svg>
                                        <span>{{ $chuoiTT }}</span>
                                    </p>
                                </div>
                            </div>
                            <div class="px-3.5 pb-3.5 pt-2 border-t border-stone-100 flex items-center justify-between">
                                <div>
                                    <span class="text-[10px] text-stone-400">Từ </span>
                                    <span class="font-bold textQ-[#9E1B1B] text-xs">{{ number_format($tt->GiaNguoiLon, 0, ',', '.') }}đ</span>
                                </div>
                                <a href="{{ route('trainghiem.chitiet', $tt->MaTN) }}"
                                   class="bg-[#9E1B1B] hover:bg-[#7F1D1D] text-white text-[11px] font-semibold px-3 py-1 rounded-lg transition">
                                    Đặt ngay
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

    </div>
</div>

<script src="{{ asset('js/chi-tiet-trai-nghiem.js') }}"></script>
@endsection