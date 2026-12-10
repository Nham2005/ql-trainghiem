@extends('layouts.client')

@section('title', 'Lịch đã đặt - Nét Việt')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="text-xs text-gray-400 mb-6">
        <a href="{{ route('home') }}" class="hover:text-nv-red">Trang chủ</a> /
        <span>Tài khoản</span> /
        <span class="text-gray-700 font-medium">Lịch đã đặt</span>
    </div>

    @if(session('thanh_cong'))
        <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm">
            ✓ {{ session('thanh_cong') }}
        </div>
    @endif
    @if(session('loi'))
        <div class="mb-5 bg-red-50 border border-red-200 text-nv-red px-4 py-3 rounded-xl text-sm">
            ✕ {{ session('loi') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 items-start">
        <!-- Sidebar trái -->
        <div class="lg:col-span-1">
            @include('client.account.sidebar')
        </div>

        <!-- Danh sách đơn bên phải -->
        <div class="lg:col-span-3">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <!-- Tiêu đề & Ô tìm kiếm -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-gray-100">
                    <h2 class="font-serif text-2xl font-bold text-gray-900">Lịch đã đặt</h2>
                    <form method="GET" action="{{ route('khachhang.dondat') }}" class="relative w-full sm:w-64">
                        <input type="hidden" name="trang_thai" value="{{ $trangThai }}">
                        <input type="text" name="q" value="{{ $tuKhoa }}" placeholder="Tìm mã vé, tên trải nghiệm..."
                               class="w-full bg-gray-50 border border-gray-200 rounded-xl pl-9 pr-3 py-2 text-xs focus:outline-none focus:border-nv-red">
                        <i class="fa-solid fa-magnifying-glass text-gray-400 text-xs absolute left-3 top-2.5"></i>
                    </form>
                </div>

                <!-- Các Tab lọc theo trạng thái -->
                <div class="flex flex-wrap gap-2 py-4 border-b border-gray-100 text-xs">
                    <a href="{{ route('khachhang.dondat', ['trang_thai' => 'tat-ca']) }}"
                       class="px-3.5 py-2 rounded-xl font-semibold transition {{ $trangThai === 'tat-ca' ? 'bg-nv-red text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                        Tất cả ({{ $demTatCa }})
                    </a>
                    <a href="{{ route('khachhang.dondat', ['trang_thai' => 'cho-thanh-toan']) }}"
                       class="px-3.5 py-2 rounded-xl font-semibold transition {{ $trangThai === 'cho-thanh-toan' ? 'bg-nv-red text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                        Chờ thanh toán ({{ $demChoTT }})
                    </a>
                    <a href="{{ route('khachhang.dondat', ['trang_thai' => 'sap-dien-ra']) }}"
                       class="px-3.5 py-2 rounded-xl font-semibold transition {{ $trangThai === 'sap-dien-ra' ? 'bg-nv-red text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                        Sắp diễn ra ({{ $demSapDienRa }})
                    </a>
                    <a href="{{ route('khachhang.dondat', ['trang_thai' => 'da-tham-gia']) }}"
                       class="px-3.5 py-2 rounded-xl font-semibold transition {{ $trangThai === 'da-tham-gia' ? 'bg-nv-red text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                        Đã tham gia ({{ $demDaThamGia }})
                    </a>
                    <a href="{{ route('khachhang.dondat', ['trang_thai' => 'da-huy']) }}"
                       class="px-3.5 py-2 rounded-xl font-semibold transition {{ $trangThai === 'da-huy' ? 'bg-nv-red text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                        Đã hủy / Hoàn tiền ({{ $demDaHuy }})
                    </a>
                </div>

                <!-- Danh sách từng thẻ đơn -->
                <div class="mt-5 space-y-4">
                    @forelse($danhSachDon as $don)
                        @php
                            $lich = $don->lich;
                            $hd = $lich?->hoatDong;
                            $hdv = $lich?->huongDanVien;
                            $coTheDoiHuy = in_array($don->TrangThai, ['Chờ thanh toán', 'Đã thanh toán', 'Sắp diễn ra']);
                        @endphp

                        <div class="border border-gray-200 rounded-2xl p-4 sm:p-5 hover:border-nv-red/40 transition">
                            <div class="flex flex-col md:flex-row justify-between gap-4">
                                <!-- Thông tin bên trái -->
                                <div class="space-y-1.5">
                                    <div class="flex flex-wrap items-center gap-2 text-xs">
                                        <span class="px-2.5 py-0.5 rounded-full font-semibold
                                            @if(in_array($don->TrangThai, ['Đã hủy', 'Chờ hoàn tiền', 'Đã hoàn tiền'])) bg-red-50 text-nv-red
                                            @elseif($don->TrangThai === 'Chờ thanh toán') bg-amber-50 text-amber-700
                                            @else bg-emerald-50 text-emerald-700 @endif">
                                            ● {{ $don->TrangThai }}
                                        </span>
                                        <span class="text-gray-400">Mã vé: <strong class="text-gray-700">{{ $don->MaVe ?? ('NV-' . $don->MaDon) }}</strong></span>
                                    </div>

                                    <h3 class="font-bold text-base text-gray-900">{{ $hd?->TenTN ?? 'Hoạt động trải nghiệm' }}</h3>

                                    <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-gray-500">
                                        <span>
                                            <i class="fa-regular fa-calendar text-nv-red mr-1"></i>
                                            {{ $lich?->NgayDienRa ? $lich->NgayDienRa->format('d/m/Y') : '' }} - {{ $lich?->GioBD }}
                                        </span>
                                        <span>
                                            <i class="fa-solid fa-users text-nv-red mr-1"></i>
                                            {{ $don->SLNguoiLon }} NL{{ $don->SLTreEm > 0 ? ', ' . $don->SLTreEm . ' TE' : '' }}
                                        </span>
                                        <span>
                                            <i class="fa-solid fa-location-dot text-nv-red mr-1"></i>
                                            {{ $hd?->diaDiem?->TenTinh ?? 'Việt Nam' }}
                                        </span>
                                    </div>

                                    <!-- Thông tin Hướng dẫn viên phụ trách -->
                                    @if($hdv)
                                        <p class="text-xs text-gray-500">
                                            <i class="fa-solid fa-user-tie text-nv-gold mr-1"></i>
                                            Hướng dẫn viên: <strong class="text-gray-700">{{ $hdv->TenHDV }}</strong> ({{ $hdv->SDT }})
                                        </p>
                                    @endif

                                    <!-- Thông tin hoàn tiền nếu có -->
                                    @if($don->hoanTien)
                                        <p class="text-xs text-amber-700 bg-amber-50 inline-block px-2.5 py-1 rounded-lg mt-1">
                                            Mã GD hoàn: <strong>{{ $don->hoanTien->MaGDHoan }}</strong> • Số tiền hoàn: <strong>{{ number_format($don->hoanTien->SoTienHoan, 0, ',', '.') }}đ</strong>
                                        </p>
                                    @endif
                                </div>

                                <!-- Giá tiền & Nút thao tác bên phải -->
                                <div class="flex flex-row md:flex-col items-center md:items-end justify-between border-t md:border-t-0 pt-3 md:pt-0 border-gray-100 shrink-0">
                                    <span class="font-bold text-lg text-nv-red">
                                        {{ number_format($don->TongTien, 0, ',', '.') }}đ
                                    </span>

                                    <!-- ĐÂY LÀ KHỐI CHỨA CÁC NÚT THAO TÁC -->
                                    <div class="flex flex-wrap gap-2 mt-2">
                                        @if($don->TrangThai === 'Chờ thanh toán')
                                            <a href="{{ route('thanhtoan.show', $don->MaDon) }}"
                                               class="bg-nv-red hover:bg-nv-red-dark text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                                                Thanh toán tiếp
                                            </a>
                                        @endif

                                        @if($coTheDoiHuy)
                                            <!-- Nút mở Modal Đổi lịch (K15) -->
                                            <button onclick="moModal('modal-doi-{{ $don->MaDon }}')"
                                                    class="border border-gray-300 hover:border-nv-red text-gray-700 hover:text-nv-red px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                                                Đổi lịch
                                            </button>

                                            <!-- Nút mở Modal Hủy lịch (K14) -->
                                            <button onclick="moModal('modal-huy-{{ $don->MaDon }}')"
                                                    class="border border-red-200 bg-red-50 hover:bg-nv-red text-nv-red hover:text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                                                Hủy lịch
                                            </button>
                                        @endif

                                        @if($don->TrangThai === 'Đã tham gia')
                                            <button onclick="moModal('modal-danhgia-{{ $don->MaDon }}')"
                                                    class="bg-nv-gold hover:bg-amber-500 text-nv-red-dark px-3 py-1.5 rounded-lg text-xs font-bold transition">
                                                ★ Viết đánh giá
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ================= MODAL ĐỔI LỊCH (K15) ================= -->
                        @if($coTheDoiHuy)
                        <div id="modal-doi-{{ $don->MaDon }}" class="hidden fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4">
                            <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl relative">
                                <button onclick="dongModal('modal-doi-{{ $don->MaDon }}')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700">
                                    <i class="fa-solid fa-xmark text-lg"></i>
                                </button>

                                <h3 class="font-serif text-xl font-bold text-gray-900 mb-4">Đổi lịch trải nghiệm</h3>

                                <div class="bg-nv-cream border border-amber-200/80 rounded-xl p-3.5 mb-4 text-xs">
                                    <span class="text-gray-400 uppercase font-semibold block">Ca hiện tại</span>
                                    <strong class="text-sm text-gray-900 block mt-0.5">
                                        {{ $lich?->NgayDienRa ? $lich->NgayDienRa->format('d/m/Y') : '' }} ({{ $lich?->GioBD }})
                                    </strong>
                                    <span class="text-gray-500">HDV: {{ $hdv?->TenHDV ?? 'Đang cập nhật' }}</span>
                                </div>

                                <form action="{{ route('khachhang.doilich', $don->MaDon) }}" method="POST">
                                    @csrf
                                    <label class="block text-xs font-bold text-gray-700 mb-2">Chọn ca mới còn chỗ:</label>

                                    <div class="space-y-2 max-h-56 overflow-y-auto mb-4">
                                        @forelse($lichThayThe[$don->MaDon] ?? [] as $caMoi)
                                            @php $duCho = $caMoi->cho_trong >= ($don->SLNguoiLon + $don->SLTreEm); @endphp
                                            <label class="flex items-center justify-between border rounded-xl p-3 text-xs cursor-pointer {{ $duCho ? 'hover:border-nv-red' : 'opacity-50 bg-gray-50 cursor-not-allowed' }}">
                                                <div class="flex items-center space-x-2.5">
                                                    <input type="radio" name="MaLichMoi" value="{{ $caMoi->MaLich }}" {{ $duCho ? 'required' : 'disabled' }}>
                                                    <div>
                                                        <strong class="text-gray-900">{{ $caMoi->NgayDienRa->format('d/m/Y') }} • {{ $caMoi->GioBD }}</strong>
                                                        <span class="block text-gray-500">HDV: {{ $caMoi->huongDanVien?->TenHDV ?? 'Chưa phân công' }}</span>
                                                    </div>
                                                </div>
                                                <span class="px-2 py-0.5 rounded-full font-semibold {{ $duCho ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-200 text-gray-500' }}">
                                                    {{ $duCho ? 'Còn ' . $caMoi->cho_trong . ' chỗ' : 'Hết chỗ' }}
                                                </span>
                                            </label>
                                        @empty
                                            <p class="text-xs text-gray-500 italic py-3">Hiện chưa có ca nào khác mở đăng ký cho trải nghiệm này.</p>
                                        @endforelse
                                    </div>

                                    <div class="flex justify-end space-x-2.5 pt-3 border-t border-gray-100">
                                        <button type="button" onclick="dongModal('modal-doi-{{ $don->MaDon }}')" class="px-4 py-2 border border-gray-200 rounded-xl text-xs font-semibold">Hủy</button>
                                        <button type="submit" class="px-5 py-2 bg-nv-red hover:bg-nv-red-dark text-white rounded-xl text-xs font-semibold">Xác nhận đổi lịch</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- ================= MODAL HỦY LỊCH (K14) ================= -->
                        <div id="modal-huy-{{ $don->MaDon }}" class="hidden fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4">
                            <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl relative">
                                <button onclick="dongModal('modal-huy-{{ $don->MaDon }}')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700">
                                    <i class="fa-solid fa-xmark text-lg"></i>
                                </button>

                                <h3 class="font-serif text-xl font-bold text-gray-900 mb-4">Hủy lịch trải nghiệm</h3>

                                <div class="bg-nv-cream rounded-xl p-3.5 mb-4 text-xs space-y-1.5">
                                    <strong class="text-sm text-gray-900 block">{{ $hd?->TenTN }}</strong>
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Tổng tiền đơn:</span>
                                        <strong class="text-gray-900">{{ number_format($don->TongTien, 0, ',', '.') }}đ</strong>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Số tiền dự kiến hoàn:</span>
                                        <strong class="text-nv-red text-sm">
                                            {{ ($don->ThoiGianTT || in_array($don->TrangThai, ['Đã thanh toán', 'Sắp diễn ra'])) ? number_format($don->TongTien, 0, ',', '.') . 'đ' : '0đ (Chưa thanh toán)' }}
                                        </strong>
                                    </div>
                                </div>

                                <form action="{{ route('khachhang.huylich', $don->MaDon) }}" method="POST" class="space-y-3.5">
                                    @csrf
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Lý do hủy <span class="text-nv-red">*</span></label>
                                        <select name="LyDoHuy" required class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-xs focus:outline-none focus:border-nv-red">
                                            <option value="Thay đổi kế hoạch cá nhân">Thay đổi kế hoạch cá nhân</option>
                                            <option value="Đặt nhầm ngày / số lượng vé">Đặt nhầm ngày / số lượng vé</option>
                                            <option value="Lý do sức khỏe / thời tiết">Lý do sức khỏe / thời tiết</option>
                                            <option value="Lý do khác">Lý do khác</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Mô tả thêm</label>
                                        <textarea name="MoTaThem" rows="2" placeholder="Nhập ghi chú thêm (không bắt buộc)..."
                                                  class="w-full border border-gray-200 rounded-xl px-3 py-2 text-xs focus:outline-none focus:border-nv-red"></textarea>
                                    </div>

                                    <p class="text-[11px] bg-amber-50 text-amber-800 p-3 rounded-xl">
                                        ⚠ Nếu đơn đã thanh toán, trạng thái sẽ chuyển sang <strong>Chờ hoàn tiền</strong> và hệ thống tự động tạo phiếu hoàn tiền để nhân viên xử lý.
                                    </p>

                                    <div class="flex justify-end space-x-2.5 pt-2">
                                        <button type="button" onclick="dongModal('modal-huy-{{ $don->MaDon }}')" class="px-4 py-2 border border-gray-200 rounded-xl text-xs font-semibold">Quay lại</button>
                                        <button type="submit" class="px-5 py-2 bg-nv-red hover:bg-nv-red-dark text-white rounded-xl text-xs font-semibold">Xác nhận hủy lịch</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        @endif

                        <!-- ================= MODAL ĐÁNH GIÁ TRẢI NGHIỆM ================= -->
                        @if($don->TrangThai === 'Đã tham gia')
                        <div id="modal-danhgia-{{ $don->MaDon }}" class="hidden fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4">
                            <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative">
                                <button onclick="dongModal('modal-danhgia-{{ $don->MaDon }}')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700">
                                    <i class="fa-solid fa-xmark text-lg"></i>
                                </button>

                                <h3 class="font-serif text-xl font-bold text-gray-900 mb-2">Đánh giá trải nghiệm</h3>
                                <p class="text-xs text-gray-500 mb-4">{{ $hd?->TenTN }}</p>

                                <form action="{{ route('khachhang.danhgia', $don->MaDon) }}" method="POST" class="space-y-4">
                                    @csrf
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Mức độ hài lòng *</label>
                                        <select name="SoSao" required class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm text-amber-500 font-bold">
                                            <option value="5">★★★★★ (5 sao - Tuyệt vời)</option>
                                            <option value="4">★★★★☆ (4 sao - Rất hài lòng)</option>
                                            <option value="3">★★★☆☆ (3 sao - Bình thường)</option>
                                            <option value="2">★★☆☆☆ (2 sao - Chưa tốt)</option>
                                            <option value="1">★☆☆☆☆ (1 sao - Không hài lòng)</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Nhận xét của bạn *</label>
                                        <textarea name="NoiDung" rows="3" required placeholder="Chia sẻ cảm nhận của bạn về nghệ nhân, hướng dẫn viên và hoạt động..."
                                                  class="w-full border border-gray-200 rounded-xl px-3 py-2 text-xs focus:outline-none focus:border-nv-red"></textarea>
                                    </div>

                                    <div class="flex justify-end space-x-2">
                                        <button type="button" onclick="dongModal('modal-danhgia-{{ $don->MaDon }}')" class="px-4 py-2 border border-gray-200 rounded-xl text-xs font-semibold">Đóng</button>
                                        <button type="submit" class="px-5 py-2 bg-nv-red text-white rounded-xl text-xs font-semibold">Gửi đánh giá</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        @endif

                    @empty
                        <div class="text-center py-12 text-sm text-gray-500">
                            Bạn chưa có đơn đặt lịch nào trong mục này.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function moModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }
    function dongModal(id) {
        document.getElementById(id).classList.add('hidden');
    }
</script>
@endsection