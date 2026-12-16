@extends('giao-dien.khach-hang')

@section('title', 'Tin nhắn tư vấn & Hỗ trợ - Nét Việt')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="text-xs text-gray-400 mb-6">
        <a href="{{ route('home') }}" class="hover:text-nv-red">Trang chủ</a> /
        <span>Tài khoản</span> /
        <span class="text-gray-700 font-medium">Tin nhắn tư vấn</span>
    </div>

    @if(session('thanh_cong'))
        <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm">
            ✓ {{ session('thanh_cong') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 items-start">
        <!-- Sidebar trái -->
        <div class="lg:col-span-1">
            @include('khach-hang.tai-khoan.dieu-huong')
        </div>

        <!-- Hộp thư hỗ trợ 2 chiều bên phải -->
        <div class="lg:col-span-3">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <!-- Header hộp thư -->
                <div class="bg-nv-red text-white px-6 py-4 flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-full bg-nv-gold text-nv-red-dark font-serif font-bold flex items-center justify-center">NV</div>
                        <div>
                            <h2 class="font-bold text-base">Hộp thư Hỗ trợ Khách hàng</h2>
                            <p class="text-xs text-white/80">Lịch sử trao đổi trực tiếp với nhân viên tư vấn Nét Việt</p>
                        </div>
                    </div>
                </div>

                <!-- Khung hiển thị lịch sử tin đã gửi & phản hồi từ nhân viên -->
                <div class="p-6 h-96 overflow-y-auto bg-nv-cream space-y-4 text-sm">
                    <div class="flex justify-start">
                        <div class="bg-white border border-gray-200 rounded-2xl rounded-tl-none p-3.5 max-w-[75%] text-xs text-gray-700 shadow-xs">
                            Xin chào <strong>{{ $kh->HoTen }}</strong>! Mọi câu hỏi về lịch trình, đổi vé hoặc hoàn tiền của bạn sẽ được đội ngũ CSKH phản hồi tại đây.
                        </div>
                    </div>

                    @forelse($lichSuTinNhan as $tin)
                        @if(mb_strtolower(trim($tin->NguoiGui)) === 'khách hàng' || $tin->NguoiGui === 'KhachHang')
                            <!-- Tin nhắn của Khách hàng -->
                            <div class="flex flex-col items-end">
                                <div class="bg-nv-red text-white rounded-2xl rounded-tr-none px-4 py-3 max-w-[75%] text-xs shadow-xs">
                                    {{ $tin->NoiDung }}
                                </div>
                                <span class="text-[11px] text-gray-400 mt-1">
                                    Bạn • {{ $tin->ThoiGian ? $tin->ThoiGian->format('H:i d/m/Y') : '' }}
                                </span>
                            </div>
                        @else
                            <!-- Phản hồi từ Nhân viên -->
                            <div class="flex flex-col items-start">
                                <div class="bg-white border border-gray-200 text-gray-800 rounded-2xl rounded-tl-none px-4 py-3 max-w-[75%] text-xs shadow-xs">
                                    <span class="block text-[11px] font-bold text-nv-red mb-1">
                                        {{ $tin->nhanVien?->HoTen ?? 'Nhân viên CSKH' }} đã phản hồi:
                                    </span>
                                    {{ $tin->NoiDung }}
                                </div>
                                <span class="text-[11px] text-gray-400 mt-1">
                                    {{ $tin->ThoiGian ? $tin->ThoiGian->format('H:i d/m/Y') : '' }}
                                </span>
                            </div>
                        @endif
                    @empty
                        <p class="text-center text-xs text-gray-400 py-8">Bạn chưa gửi tin nhắn hỗ trợ nào.</p>
                    @endforelse
                </div>

                <!-- Form gửi câu hỏi / yêu cầu mới -->
                <form action="{{ route('khachhang.tinnhan.gui') }}" method="POST" class="p-4 bg-white border-t border-gray-100">
                    @csrf
                    <label class="block text-xs font-semibold text-gray-700 mb-2">Gửi câu hỏi hoặc yêu cầu hỗ trợ mới:</label>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <input type="text" name="NoiDung" required maxlength="1000"
                               placeholder="Ví dụ: Cho mình hỏi ca 8h30 ngày 20/12 làm gốm Bát Tràng còn chỗ cho 3 người không ạ?"
                               class="flex-1 border border-gray-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-nv-red">
                        <button type="submit" class="bg-nv-red hover:bg-nv-red-dark text-white font-semibold px-6 py-2.5 rounded-xl text-xs transition shrink-0">
                            <i class="fa-solid fa-paper-plane mr-1.5"></i> Gửi yêu cầu
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection