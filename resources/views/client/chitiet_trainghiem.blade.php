@extends('layouts.client')
@section('title', $traiNghiem->TenTN . ' - Nét Việt')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb -->
    <div class="text-xs text-gray-400 mb-6">
        <a href="{{ route('home') }}" class="hover:text-nv-red">Trang chủ</a> /
        <span>{{ $traiNghiem->danhMuc?->TenDM ?? 'Trải nghiệm' }}</span> /
        <span class="text-gray-700 font-medium">{{ $traiNghiem->TenTN }}</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        <!-- Cột trái (2/3): Thông tin hoạt động, Lịch khởi hành, Đánh giá -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Ảnh bìa & Tiêu đề -->
            <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm">
                <div class="h-64 sm:h-80 bg-gradient-to-br from-amber-100 to-orange-200 flex items-center justify-center relative">
                    @if($traiNghiem->HinhAnh)
                        <img src="{{ asset('images/' . $traiNghiem->HinhAnh) }}" alt="{{ $traiNghiem->TenTN }}" class="w-full h-full object-cover" onerror="this.style.display='none'">
                    @endif
                    <span class="absolute top-4 left-4 bg-white/95 text-nv-red text-xs font-bold px-3 py-1 rounded-full shadow-xs">
                        {{ $traiNghiem->danhMuc?->TenDM ?? 'Làng nghề truyền thống' }}
                    </span>
                </div>

                <div class="p-6">
                    <h1 class="font-serif text-2xl sm:text-3xl font-bold text-gray-900">{{ $traiNghiem->TenTN }}</h1>

                    <div class="flex flex-wrap gap-4 text-xs text-gray-500 mt-3 pb-5 border-b border-gray-100">
                        <span><i class="fa-solid fa-location-dot text-nv-red mr-1"></i> {{ $traiNghiem->diaDiem?->TenDD }}, {{ $traiNghiem->diaDiem?->TenTinh }}</span>
                        <span><i class="fa-regular fa-clock text-nv-red mr-1"></i> Thời lượng: {{ $traiNghiem->ThoiLuong ?? '3 giờ' }}</span>
                        <span class="text-amber-500 font-semibold">
                            <i class="fa-solid fa-star mr-1"></i> {{ number_format($traiNghiem->danhGias->avg('SoSao') ?: 5, 1) }} ({{ $traiNghiem->danhGias->count() }} đánh giá)
                        </span>
                    </div>

                    <div class="mt-5">
                        <h3 class="font-bold text-base text-gray-900 mb-2">Giới thiệu trải nghiệm</h3>
                        <div class="text-sm text-gray-600 leading-relaxed space-y-2">
                            {!! nl2br(e($traiNghiem->MoTa)) !!}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Danh sách Lịch khởi hành & Hướng dẫn viên -->
            <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                <h2 class="font-serif text-xl font-bold text-gray-900 mb-4">Lịch khởi hành sắp tới</h2>

                <div class="space-y-3">
                    @forelse($cacLich as $lich)
                        <div class="border border-gray-200 rounded-xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-sm text-gray-900">
                                        <i class="fa-regular fa-calendar text-nv-red mr-1"></i>
                                        {{ $lich->NgayDienRa->format('d/m/Y') }} • {{ $lich->GioBD }}
                                    </span>
                                    <span class="text-xs px-2.5 py-0.5 rounded-full font-semibold {{ $lich->cho_trong > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">
                                        {{ $lich->cho_trong > 0 ? 'Còn ' . $lich->cho_trong . '/' . $lich->SoChoToiDa . ' chỗ' : 'Hết chỗ' }}
                                    </span>
                                </div>
                                <p class="text-xs text-gray-500">
                                    <i class="fa-solid fa-user-tie text-nv-gold mr-1"></i>
                                    Hướng dẫn viên: <strong class="text-gray-700">{{ $lich->huongDanVien?->TenHDV ?? 'Nghệ nhân bản địa' }}</strong>
                                    @if($lich->huongDanVien?->GioiThieu)
                                        — <span class="italic">{{ Str::limit($lich->huongDanVien->GioiThieu, 60) }}</span>
                                    @endif
                                </p>
                            </div>

                            @if($lich->cho_trong > 0)
                                <a href="{{ route('datlich.create', ['maTN' => $traiNghiem->MaTN, 'ma_lich' => $lich->MaLich]) }}"
                                   onclick="return yeuCauDangNhap(event, 'đặt lịch trải nghiệm này')"
                                   class="bg-nv-red hover:bg-nv-red-dark text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition text-center shrink-0">
                                    Chọn ca này
                                </a>
                            @else
                                <button disabled class="bg-gray-200 text-gray-400 text-xs font-semibold px-4 py-2.5 rounded-xl cursor-not-allowed shrink-0">
                                    Đã kín chỗ
                                </button>
                            @endif
                        </div>
                    @empty
                        <p class="text-xs text-gray-500 italic">Hiện chưa có lịch khởi hành mới cho trải nghiệm này.</p>
                    @endforelse
                </div>
            </div>

            <!-- Danh sách Đánh giá từ khách hàng -->
            <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                <h2 class="font-serif text-xl font-bold text-gray-900 mb-4">
                    Đánh giá từ du khách ({{ $traiNghiem->danhGias->count() }})
                </h2>

                <div class="space-y-4">
                    @forelse($traiNghiem->danhGias as $dg)
                        <div class="border-b border-gray-100 pb-4 last:border-b-0">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2.5">
                                    <div class="w-8 h-8 rounded-full bg-nv-red text-white text-xs font-bold flex items-center justify-center">
                                        {{ mb_substr($dg->khachHang?->HoTen ?? 'K', 0, 1) }}
                                    </div>
                                    <div>
                                        <strong class="text-xs text-gray-900 block">{{ $dg->khachHang?->HoTen ?? 'Khách hàng' }}</strong>
                                        <span class="text-amber-400 text-xs">
                                            @for($i = 1; $i <= 5; $i++) {{ $i <= $dg->SoSao ? '★' : '☆' }} @endfor
                                        </span>
                                    </div>
                                </div>
                                <span class="text-[11px] text-gray-400">{{ $dg->TGDanhGia ? $dg->TGDanhGia->format('d/m/Y') : '' }}</span>
                            </div>
                            <p class="text-xs text-gray-600 mt-2 leading-relaxed">{{ $dg->NoiDung }}</p>

                            @if($dg->NoiDungPH)
                                <div class="mt-2 ml-6 bg-nv-cream p-3 rounded-xl text-xs text-gray-600 border-l-2 border-nv-red">
                                    <strong class="text-nv-red">Phản hồi từ Nét Việt:</strong> {{ $dg->NoiDungPH }}
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-xs text-gray-500">Chưa có đánh giá nào cho trải nghiệm này.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Cột phải (1/3): Thẻ Giá vé & Nút Đặt ngay -->
        <div class="lg:col-span-1 bg-white rounded-2xl border border-gray-100 p-6 shadow-sm sticky top-24">
            <span class="text-xs text-gray-400 block">Giá vé người lớn</span>
            <span class="font-serif text-3xl font-bold text-nv-red block mt-1">
                {{ number_format($traiNghiem->GiaNguoiLon, 0, ',', '.') }}đ
            </span>
            @if($traiNghiem->GiaTreEm)
                <span class="text-xs text-gray-500 block mt-1">
                    Trẻ em: <strong>{{ number_format($traiNghiem->GiaTreEm, 0, ',', '.') }}đ</strong> / bé
                </span>
            @endif

            <div class="my-5 pt-4 border-t border-gray-100 space-y-2.5 text-xs text-gray-600">
                <p><i class="fa-solid fa-check text-emerald-600 mr-2"></i> Đã bao gồm nguyên liệu thực hành</p>
                <p><i class="fa-solid fa-check text-emerald-600 mr-2"></i> Mang sản phẩm tự làm về làm kỷ niệm</p>
                <p><i class="fa-solid fa-check text-emerald-600 mr-2"></i> Hướng dẫn viên & nghệ nhân đồng hành</p>
            </div>

            <a href="{{ route('datlich.create', $traiNghiem->MaTN) }}"
               onclick="return yeuCauDangNhap(event, 'đặt lịch trải nghiệm này')"
               class="block w-full bg-nv-red hover:bg-nv-red-dark text-white text-center font-bold py-3.5 rounded-xl text-sm transition shadow">
                Đặt lịch trải nghiệm ngay
            </a>
        </div>
    </div>
</div>
@endsection