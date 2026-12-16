@extends('giao-dien.quan-tri-vien')
@section('title', 'Tài khoản khách hàng')

@section('content')
    <div class="mb-6">
        <div class="text-xs text-gray-400 mb-1">
            <span>Admin</span> <span class="mx-1.5">›</span> <span>Tài khoản</span> <span class="mx-1.5">›</span> <span class="text-nv-red font-semibold">Khách hàng</span>
        </div>
        <h1 class="font-serif text-3xl font-bold text-gray-900">Tài khoản khách hàng</h1>
    </div>

    <!-- 3 Thẻ thống kê -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-6">
        <div class="bg-white rounded-2xl border border-amber-900/10 p-5 flex justify-between items-center shadow-xs">
            <div>
                <span class="text-xs text-gray-500">Tổng khách hàng</span>
                <strong class="font-serif text-3xl font-bold text-gray-900 block mt-1">{{ number_format($tongSo, 0, ',', '.') }}</strong>
            </div>
            <div class="w-10 h-10 rounded-xl bg-red-50 text-nv-red flex items-center justify-center"><i class="fa-solid fa-users"></i></div>
        </div>

        <div class="bg-white rounded-2xl border border-amber-900/10 p-5 flex justify-between items-center shadow-xs">
            <div>
                <span class="text-xs text-gray-500">Đang hoạt động</span>
                <strong class="font-serif text-3xl font-bold text-gray-900 block mt-1">{{ number_format($soHoatDong, 0, ',', '.') }}</strong>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center"><i class="fa-solid fa-user-check"></i></div>
        </div>

        <div class="bg-white rounded-2xl border border-amber-900/10 p-5 flex justify-between items-center shadow-xs">
            <div>
                <span class="text-xs text-gray-500">Bị khóa</span>
                <strong class="font-serif text-3xl font-bold text-gray-900 block mt-1">{{ number_format($soBiKhoa, 0, ',', '.') }}</strong>
            </div>
            <div class="w-10 h-10 rounded-xl bg-gray-100 text-gray-600 flex items-center justify-center"><i class="fa-solid fa-user-xmark"></i></div>
        </div>
    </div>

    <!-- Bảng danh sách khách hàng -->
    <div class="bg-white rounded-2xl border border-amber-900/10 shadow-xs overflow-hidden">
        <form method="GET" action="{{ route('admin.khach-hang.index') }}" class="p-4 border-b border-gray-100 flex flex-wrap gap-3">
            <div class="relative w-full sm:w-72">
                <i class="fa-solid fa-magnifying-glass text-gray-400 text-xs absolute left-3.5 top-3"></i>
                <input type="text" name="tu_khoa" value="{{ request('tu_khoa') }}" placeholder="Tìm theo tên, email, SĐT..."
                       class="w-full border border-gray-200 rounded-xl pl-9 pr-3 py-2 text-xs focus:outline-none focus:border-nv-red">
            </div>

            <select name="trang_thai" onchange="this.form.submit()" class="border border-gray-200 rounded-xl px-3.5 py-2 text-xs text-gray-700 bg-white">
                <option value="">Trạng thái: Tất cả</option>
                <option value="Hoạt động" {{ request('trang_thai') === 'Hoạt động' ? 'selected' : '' }}>Hoạt động</option>
                <option value="Bị khóa" {{ request('trang_thai') === 'Bị khóa' ? 'selected' : '' }}>Bị khóa</option>
            </select>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-nv-cream/70 text-gray-500 font-semibold border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-3.5">Mã KH</th>
                        <th class="px-4 py-3.5">Khách hàng</th>
                        <th class="px-4 py-3.5">Số điện thoại</th>
                        <th class="px-4 py-3.5">Số đơn</th>
                        <th class="px-4 py-3.5">Trạng thái</th>
                        <th class="px-6 py-3.5 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @php $colors = ['bg-nv-red', 'bg-amber-700', 'bg-emerald-700', 'bg-blue-700', 'bg-purple-700']; @endphp
                    @forelse($khachHangs as $idx => $kh)
                        @php
                            $w = explode(' ', trim($kh->HoTen));
                            $ini = mb_strtoupper(mb_substr($w[0], 0, 1) . mb_substr(end($w), 0, 1));
                        @endphp
                        <tr class="hover:bg-amber-50/30">
                            <td class="px-6 py-4 font-bold text-gray-700">KH{{ str_pad($kh->MaKH, 4, '0', STR_PAD_LEFT) }}</td>
                            <td class="px-4 py-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-9 h-9 rounded-full {{ $colors[$idx % 5] }} text-white font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ $ini }}
                                    </div>
                                    <div>
                                        <strong class="text-gray-900 block">{{ $kh->HoTen }}</strong>
                                        <span class="text-gray-400 text-[11px]">{{ $kh->Email }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 text-gray-700">{{ $kh->SDT }}</td>
                            <td class="px-4 py-4 font-bold text-gray-800">{{ $kh->don_dat_lichs_count }} đơn</td>
                            <td class="px-4 py-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $kh->TrangThai === 'Hoạt động' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-nv-red' }}">
                                    ● {{ $kh->TrangThai }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('admin.khach-hang.show', $kh) }}" title="Xem chi tiết"
                                       class="w-7 h-7 rounded-lg border border-gray-200 hover:border-gray-400 text-gray-600 flex items-center justify-center">
                                        <i class="fa-regular fa-eye"></i>
                                    </a>

                                    @if($kh->TrangThai === 'Hoạt động')
                                        <button type="button" onclick="moModalKhoa('{{ route('admin.khach-hang.trang-thai', $kh) }}', '{{ $kh->HoTen }}', '{{ $kh->Email }}', '{{ $kh->don_dat_lichs_count }}', '{{ $ini }}')"
                                                class="border border-red-200 text-nv-red hover:bg-red-50 px-3 py-1.5 rounded-lg font-semibold flex items-center space-x-1">
                                            <i class="fa-solid fa-lock"></i>
                                            <span>Khóa</span>
                                        </button>
                                    @else
                                        <form method="POST" action="{{ route('admin.khach-hang.trang-thai', $kh) }}">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="bg-emerald-700 hover:bg-emerald-800 text-white px-3 py-1.5 rounded-lg font-semibold flex items-center space-x-1">
                                                <i class="fa-solid fa-lock-open"></i>
                                                <span>Mở khóa</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-8 text-center text-gray-400">Không tìm thấy khách hàng nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-100">
            {{ $khachHangs->links() }}
        </div>
    </div>

    <!-- MODAL KHÓA TÀI KHOẢN KHÁCH HÀNG (Khớp ảnh A04) -->
    <div id="modalKhoaKH" class="hidden fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                <h3 class="font-serif text-xl font-bold text-gray-900 flex items-center space-x-2">
                    <i class="fa-solid fa-lock text-nv-red text-base"></i>
                    <span>Khóa tài khoản khách hàng</span>
                </h3>
                <button type="button" onclick="dongModalKhoa()" class="text-gray-400 hover:text-gray-700">✕</button>
            </div>

            <div class="bg-nv-cream rounded-xl p-3.5 my-4 flex items-center space-x-3">
                <div id="modalAvatar" class="w-10 h-10 rounded-full bg-blue-700 text-white font-bold text-xs flex items-center justify-center">KH</div>
                <div class="text-xs">
                    <strong id="modalTen" class="text-gray-900 block text-sm">Khách hàng</strong>
                    <span id="modalSub" class="text-gray-500">email@gmail.com · 0 đơn đã đặt</span>
                </div>
            </div>

            <form id="formKhoaKH" method="POST" action="">
                @csrf @method('PATCH')
                <div class="mb-4 text-xs">
                    <label class="block font-bold text-gray-700 mb-1">Lý do khóa <span class="text-nv-red">*</span></label>
                    <textarea name="ly_do" rows="3" required placeholder="Nhập lý do khóa tài khoản (VD: Nhiều lần đặt giữ chỗ nhưng không thanh toán...)"
                              class="w-full border border-gray-200 rounded-xl p-3 focus:outline-none focus:border-nv-red"></textarea>
                </div>

                <div class="bg-amber-50 border border-amber-200/80 rounded-xl p-3 text-[11px] text-amber-800 mb-5">
                    ⚠ Khách hàng sẽ không thể đăng nhập và đặt lịch. Các đơn đã thanh toán vẫn được giữ nguyên.
                </div>

                <div class="flex justify-end space-x-2.5 text-xs">
                    <button type="button" onclick="dongModalKhoa()" class="px-4 py-2.5 rounded-xl border border-gray-200 font-semibold text-gray-700">Hủy</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-nv-red hover:bg-nv-red-dark text-white font-semibold flex items-center space-x-1.5">
                        <i class="fa-solid fa-lock"></i>
                        <span>Khóa tài khoản</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function moModalKhoa(actionUrl, ten, email, soDon, ini) {
        document.getElementById('formKhoaKH').action = actionUrl;
        document.getElementById('modalTen').innerText = ten;
        document.getElementById('modalSub').innerText = email + ' · ' + soDon + ' đơn đã đặt';
        document.getElementById('modalAvatar').innerText = ini;
        document.getElementById('modalKhoaKH').classList.remove('hidden');
    }
    function dongModalKhoa() {
        document.getElementById('modalKhoaKH').classList.add('hidden');
    }
</script>
@endpush