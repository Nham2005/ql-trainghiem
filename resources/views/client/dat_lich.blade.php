@extends('layouts.client')
@section('title', 'Đặt lịch trải nghiệm - Nét Việt')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="font-serif text-2xl sm:text-3xl font-bold text-gray-900 mb-6">Đặt lịch trải nghiệm</h1>

    @if(session('loi'))
        <div class="mb-5 bg-red-50 border border-red-200 text-nv-red px-4 py-3 rounded-xl text-sm">
            ✕ {{ session('loi') }}
        </div>
    @endif

    <form action="{{ route('datlich.store', $traiNghiem->MaTN) }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        @csrf

        <!-- Cột trái (2/3): Chọn lịch, Số khách, Mã giảm giá -->
        <div class="lg:col-span-2 space-y-6">
            <!-- 1. Chọn ngày & ca -->
            <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                <h2 class="font-bold text-base text-gray-900 mb-4">1. Chọn ngày và ca tham gia</h2>
                <div class="space-y-2.5">
                    @forelse($cacLich as $lich)
                        <label class="flex items-center justify-between border rounded-xl p-3.5 text-xs cursor-pointer {{ $lich->cho_trong > 0 ? 'hover:border-nv-red' : 'opacity-50 bg-gray-50 cursor-not-allowed' }}">
                            <div class="flex items-center space-x-3">
                                <input type="radio" name="MaLich" value="{{ $lich->MaLich }}"
                                       {{ ($maLichChon == $lich->MaLich || old('MaLich') == $lich->MaLich) ? 'checked' : '' }}
                                       {{ $lich->cho_trong > 0 ? 'required' : 'disabled' }}>
                                <div>
                                    <strong class="text-sm text-gray-900 block">{{ $lich->NgayDienRa->format('d/m/Y') }} • {{ $lich->GioBD }}</strong>
                                    <span class="text-gray-500">HDV: {{ $lich->huongDanVien?->TenHDV ?? 'Nghệ nhân bản địa' }}</span>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full font-semibold {{ $lich->cho_trong > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-200 text-gray-500' }}">
                                {{ $lich->cho_trong > 0 ? 'Còn ' . $lich->cho_trong . ' chỗ' : 'Hết chỗ' }}
                            </span>
                        </label>
                    @empty
                        <p class="text-xs text-nv-red">Hiện chưa có lịch mở đăng ký cho hoạt động này.</p>
                    @endforelse
                </div>
            </div>

            <!-- 2. Chọn số lượng khách -->
            <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                <h2 class="font-bold text-base text-gray-900 mb-4">2. Số lượng người tham gia</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="border border-gray-200 rounded-xl p-4 flex items-center justify-between">
                        <div>
                            <strong class="text-sm text-gray-900 block">Người lớn</strong>
                            <span class="text-xs text-nv-red font-semibold">{{ number_format($traiNghiem->GiaNguoiLon, 0, ',', '.') }}đ / khách</span>
                        </div>
                        <input type="number" id="sl_nl" name="SLNguoiLon" value="{{ old('SLNguoiLon', 1) }}" min="1" max="30" required
                               onchange="tinhTongTien()"
                               class="w-20 border border-gray-300 rounded-lg px-2.5 py-1.5 text-center font-bold text-sm">
                    </div>

                    <div class="border border-gray-200 rounded-xl p-4 flex items-center justify-between">
                        <div>
                            <strong class="text-sm text-gray-900 block">Trẻ em (dưới 12 tuổi)</strong>
                            <span class="text-xs text-nv-red font-semibold">{{ number_format($traiNghiem->GiaTreEm ?? 0, 0, ',', '.') }}đ / bé</span>
                        </div>
                        <input type="number" id="sl_te" name="SLTreEm" value="{{ old('SLTreEm', 0) }}" min="0" max="30"
                               onchange="tinhTongTien()"
                               class="w-20 border border-gray-300 rounded-lg px-2.5 py-1.5 text-center font-bold text-sm">
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Ghi chú cho nghệ nhân / HDV (không bắt buộc)</label>
                    <input type="text" name="GhiChu" value="{{ old('GhiChu') }}" placeholder="Ví dụ: Có trẻ nhỏ đi cùng, cần hỗ trợ thêm..."
                           class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs">
                </div>
            </div>

            <!-- 3. Nhập mã khuyến mãi -->
            <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                <h2 class="font-bold text-base text-gray-900 mb-3">3. Mã khuyến mãi (nếu có)</h2>
                <input type="text" id="ma_code" name="MaCode" value="{{ old('MaCode') }}" placeholder="Nhập mã giảm giá (VD: NETVIET15)"
                       class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm uppercase font-mono">

                @if($dsKhuyenMai->count() > 0)
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach($dsKhuyenMai as $km)
                            <button type="button" onclick="document.getElementById('ma_code').value='{{ $km->MaCode }}'"
                                    class="text-[11px] bg-amber-50 border border-dashed border-nv-gold text-amber-900 px-3 py-1 rounded-lg hover:bg-amber-100">
                                🎟 <strong>{{ $km->MaCode }}</strong>: {{ $km->TenKM }} (Đơn từ {{ number_format($km->DonToiThieu, 0, ',', '.') }}đ)
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Cột phải (1/3): Tóm tắt đơn & Nút tiếp tục thanh toán -->
        <div class="lg:col-span-1 bg-white rounded-2xl border border-gray-100 p-6 shadow-sm sticky top-24">
            <h3 class="font-serif text-lg font-bold text-gray-900 pb-3 border-b border-gray-100">Tóm tắt đặt lịch</h3>
            <p class="font-bold text-sm text-gray-900 mt-3">{{ $traiNghiem->TenTN }}</p>
            <p class="text-xs text-gray-500 mt-1"><i class="fa-solid fa-location-dot text-nv-red mr-1"></i> {{ $traiNghiem->diaDiem?->TenTinh }}</p>

            <div class="my-4 py-4 border-y border-gray-100 space-y-2 text-xs">
                <div class="flex justify-between">
                    <span class="text-gray-500">Tạm tính:</span>
                    <strong id="text_tam_tinh" class="text-gray-900">{{ number_format($traiNghiem->GiaNguoiLon, 0, ',', '.') }}đ</strong>
                </div>
                <p class="text-[11px] text-gray-400 italic">* Tiền giảm từ mã khuyến mãi (nếu hợp lệ) sẽ được trừ tự động khi tạo đơn.</p>
            </div>

            <button type="submit" class="w-full bg-nv-red hover:bg-nv-red-dark text-white font-bold py-3.5 rounded-xl text-sm transition shadow">
                Tiếp tục thanh toán →
            </button>
        </div>
    </form>
</div>

<script>
    const giaNL = {{ (int) $traiNghiem->GiaNguoiLon }};
    const giaTE = {{ (int) ($traiNghiem->GiaTreEm ?? 0) }};

    function tinhTongTien() {
        const nl = parseInt(document.getElementById('sl_nl').value) || 0;
        const te = parseInt(document.getElementById('sl_te').value) || 0;
        const tong = (nl * giaNL) + (te * giaTE);
        document.getElementById('text_tam_tinh').innerText = tong.toLocaleString('vi-VN') + 'đ';
    }
</script>
@endsection