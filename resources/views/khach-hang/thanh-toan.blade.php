@extends('giao-dien.khach-hang')
@section('title', 'Thanh toán đơn đặt lịch - Nét Việt')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    @if(session('loi'))
        <div class="mb-5 bg-red-50 border border-red-200 text-nv-red px-4 py-3 rounded-xl text-sm">
            ✕ {{ session('loi') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8">
        <div class="flex flex-wrap items-center justify-between gap-2 pb-5 border-b border-gray-100">
            <div>
                <h1 class="font-serif text-2xl font-bold text-gray-900">Thanh toán trải nghiệm</h1>
                <p class="text-xs text-gray-500 mt-1">Mã vé: <strong class="text-nv-red">{{ $don->MaVe }}</strong></p>
            </div>
            <span class="bg-amber-50 text-amber-700 text-xs font-bold px-3.5 py-1.5 rounded-full">
                ● {{ $don->TrangThai }}
            </span>
        </div>

        <!-- Thông tin tóm tắt đơn -->
        <div class="bg-nv-cream rounded-xl p-4 my-6 text-xs space-y-2">
            <strong class="text-base text-gray-900 block">{{ $don->lich?->hoatDong?->TenTN }}</strong>
            <p class="text-gray-600">
                Thời gian: <strong>{{ $don->lich?->NgayDienRa?->format('d/m/Y') }} ({{ $don->lich?->GioBD }})</strong> •
                Số khách: <strong>{{ $don->SLNguoiLon }} NL, {{ $don->SLTreEm }} TE</strong>
            </p>
            @if($don->khuyenMai)
                <p class="text-emerald-700">✓ Đã áp dụng mã khuyến mãi: <strong>{{ $don->khuyenMai->MaCode }}</strong></p>
            @endif
            <div class="pt-2 border-t border-amber-200/60 flex justify-between items-center">
                <span class="font-semibold text-gray-700">Tổng số tiền thanh toán:</span>
                <span class="font-serif text-2xl font-bold text-nv-red">{{ number_format($don->TongTien, 0, ',', '.') }}đ</span>
            </div>
        </div>

        <!-- 2 Phương thức thanh toán thật -->
        <h2 class="font-bold text-sm text-gray-900 mb-4">Chọn phương thức thanh toán trực tuyến:</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Cách 1: Cổng thanh toán VNPay Sandbox thật -->
            <div class="border border-gray-200 rounded-2xl p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="font-bold text-base text-blue-700">VNPAY-QR / Thẻ ATM</span>
                        <span class="text-[11px] bg-blue-50 text-blue-700 px-2.5 py-0.5 rounded-full font-semibold">Khuyên dùng</span>
                    </div>
                    <p class="text-xs text-gray-500 leading-relaxed mb-4">
                        Chuyển hướng sang cổng thanh toán trực tuyến VNPay. Hỗ trợ thẻ ATM nội địa, thẻ quốc tế và ví VNPay.
                    </p>
                    <div class="bg-gray-50 rounded-xl p-3 text-[11px] text-gray-500 space-y-1 mb-4">
                        <strong class="text-gray-700 block">Thông tin thẻ test VNPay Sandbox:</strong>
                        <span>Ngân hàng: <strong>NCB</strong> | Số thẻ: <strong>9704198526191432198</strong></span><br>
                        <span>Tên chủ thẻ: <strong>NGUYEN VAN A</strong> | Ngày PH: <strong>07/15</strong> | OTP: <strong>123456</strong></span>
                    </div>
                </div>

                <form action="{{ route('thanhtoan.vnpay', $don->MaDon) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl text-xs transition">
                        Thanh toán ngay qua VNPay →
                    </button>
                </form>
            </div>

            <!-- Cách 2: Chuyển khoản nhanh VietQR -->
            <div class="border border-gray-200 rounded-2xl p-5 flex flex-col justify-between text-center">
                <div>
                    <span class="font-bold text-base text-nv-red block mb-1">Quét mã VietQR ngân hàng</span>
                    <p class="text-xs text-gray-500 mb-3">Mở ứng dụng ngân hàng hoặc MoMo để quét mã bên dưới</p>

                    @php
                        $qrUrl = "https://img.vietqr.io/image/MB-0912345678-compact2.png?amount=" . (int)$don->TongTien . "&addInfo=" . urlencode($don->MaVe);
                    @endphp
                    <img src="{{ $qrUrl }}" alt="Mã QR thanh toán" class="w-44 h-44 mx-auto rounded-xl border border-gray-100 mb-3">
                </div>

                <form action="{{ route('thanhtoan.qr', $don->MaDon) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full bg-nv-red hover:bg-nv-red-dark text-white font-bold py-3 rounded-xl text-xs transition">
                        Tôi đã chuyển khoản xong
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection