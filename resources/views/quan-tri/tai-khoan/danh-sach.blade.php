@extends('giao-dien.quan-tri-vien')
@section('title', 'Tài khoản nhân viên')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <div class="text-xs text-gray-400 mb-1">
                <span>Admin</span> <span class="mx-1.5">›</span> <span>Tài khoản</span> <span class="mx-1.5">›</span> <span class="text-nv-red font-semibold">Nhân viên</span>
            </div>
            <h1 class="font-serif text-3xl font-bold text-gray-900">Tài khoản nhân viên</h1>
        </div>

        <button type="button" onclick="moDrawerThem()"
                class="bg-nv-red hover:bg-nv-red-dark text-white font-semibold text-xs px-4 py-2.5 rounded-xl shadow-xs flex items-center space-x-2 transition">
            <i class="fa-solid fa-plus"></i>
            <span>Thêm tài khoản</span>
        </button>
    </div>

    <div class="bg-white rounded-2xl border border-amber-900/10 shadow-xs overflow-hidden">
        <!-- Thanh lọc tìm kiếm -->
        <form method="GET" action="{{ route('admin.tai-khoan.index') }}" class="p-4 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3 flex-1">
                <div class="relative w-full sm:w-64">
                    <i class="fa-solid fa-magnifying-glass text-gray-400 text-xs absolute left-3.5 top-3"></i>
                    <input type="text" name="tu_khoa" value="{{ request('tu_khoa') }}" placeholder="Tìm theo tên, email, SĐT..."
                           class="w-full border border-gray-200 rounded-xl pl-9 pr-3 py-2 text-xs focus:outline-none focus:border-nv-red">
                </div>

                <select name="MaVT" onchange="this.form.submit()" class="border border-gray-200 rounded-xl px-3.5 py-2 text-xs text-gray-700 bg-white">
                    <option value="">Vai trò: Tất cả</option>
                    @foreach($vaiTros as $vt)
                        <option value="{{ $vt->MaVT }}" {{ request('MaVT') == $vt->MaVT ? 'selected' : '' }}>Vai trò: {{ $vt->TenVT }}</option>
                    @endforeach
                </select>

                <select name="trang_thai" onchange="this.form.submit()" class="border border-gray-200 rounded-xl px-3.5 py-2 text-xs text-gray-700 bg-white">
                    <option value="">Trạng thái: Tất cả</option>
                    <option value="Hoạt động" {{ request('trang_thai') === 'Hoạt động' ? 'selected' : '' }}>Hoạt động</option>
                    <option value="Bị khóa" {{ request('trang_thai') === 'Bị khóa' ? 'selected' : '' }}>Bị khóa</option>
                </select>
            </div>
        </form>

        <!-- Bảng dữ liệu -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-nv-cream/70 text-gray-500 font-semibold border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-3.5">Mã NV</th>
                        <th class="px-4 py-3.5">Nhân viên</th>
                        <th class="px-4 py-3.5">Số điện thoại</th>
                        <th class="px-4 py-3.5">Vai trò</th>
                        <th class="px-4 py-3.5">Trạng thái</th>
                        <th class="px-6 py-3.5 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @php $colors = ['bg-nv-red', 'bg-amber-700', 'bg-blue-700', 'bg-emerald-700', 'bg-purple-700']; @endphp
                    @forelse($taiKhoans as $idx => $nv)
                        @php
                            $w = explode(' ', trim($nv->HoTen));
                            $ini = mb_strtoupper(mb_substr($w[0], 0, 1) . mb_substr(end($w), 0, 1));
                            $tenVT = $nv->vaiTro?->TenVT ?? 'Nhân viên';
                            $badgeVT = str_contains($tenVT, 'Admin') ? 'bg-red-50 text-nv-red' : (str_contains($tenVT, 'Quản lý') ? 'bg-amber-50 text-amber-800' : 'bg-blue-50 text-blue-700');
                        @endphp
                        <tr class="hover:bg-amber-50/30">
                            <td class="px-6 py-4 font-bold text-gray-700">NV{{ str_pad($nv->MaNV, 3, '0', STR_PAD_LEFT) }}</td>
                            <td class="px-4 py-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-9 h-9 rounded-full {{ $colors[$idx % 5] }} text-white font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ $ini }}
                                    </div>
                                    <div>
                                        <strong class="text-gray-900 block">{{ $nv->HoTen }}</strong>
                                        <span class="text-gray-400 text-[11px]">{{ $nv->Email }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 text-gray-700">{{ $nv->SDT }}</td>
                            <td class="px-4 py-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $badgeVT }}">● {{ $tenVT }}</span>
                            </td>
                            <td class="px-4 py-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $nv->TrangThai === 'Hoạt động' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-nv-red' }}">
                                    ● {{ $nv->TrangThai }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end space-x-1.5">
                                    <a href="{{ route('admin.tai-khoan.show', $nv) }}" title="Xem chi tiết"
                                       class="w-7 h-7 rounded-lg border border-gray-200 hover:border-gray-400 text-gray-600 flex items-center justify-center">
                                        <i class="fa-regular fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.tai-khoan.edit', $nv) }}" title="Chỉnh sửa"
                                       class="w-7 h-7 rounded-lg border border-gray-200 hover:border-amber-400 text-gray-600 flex items-center justify-center">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.tai-khoan.trang-thai', $nv) }}" onsubmit="return confirm('Xác nhận thay đổi trạng thái tài khoản này?')">
                                        @csrf @method('PATCH')
                                        <button type="submit" title="{{ $nv->TrangThai === 'Hoạt động' ? 'Khóa tài khoản' : 'Mở khóa tài khoản' }}"
                                                class="w-7 h-7 rounded-lg border {{ $nv->TrangThai === 'Hoạt động' ? 'border-red-200 text-nv-red hover:bg-red-50' : 'border-emerald-200 text-emerald-700 hover:bg-emerald-50' }} flex items-center justify-center">
                                            <i class="fa-solid {{ $nv->TrangThai === 'Hoạt động' ? 'fa-lock' : 'fa-lock-open' }}"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-8 text-center text-gray-400">Không tìm thấy tài khoản phù hợp.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-100">
            {{ $taiKhoans->links() }}
        </div>
    </div>

    <!-- DRAWER TRƯỢT BÊN PHẢI: THÊM TÀI KHOẢN NHÂN VIÊN (Khớp ảnh A03) -->
    <div id="drawerThemNV" class="{{ $errors->any() ? '' : 'hidden' }} fixed inset-0 z-50 bg-black/50 flex justify-end">
        <div class="bg-white w-full max-w-md h-full flex flex-col justify-between shadow-2xl overflow-y-auto">
            <div class="p-6">
                <div class="flex items-center justify-between pb-4 border-b border-gray-100">
                    <h2 class="font-serif text-xl font-bold text-gray-900">Thêm tài khoản nhân viên</h2>
                    <button type="button" onclick="dongDrawerThem()" class="text-gray-400 hover:text-gray-700 text-lg">✕</button>
                </div>

                <form id="formThemNV" method="POST" action="{{ route('admin.tai-khoan.store') }}" class="mt-5 space-y-4 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Họ và tên <span class="text-nv-red">*</span></label>
                        <input type="text" name="HoTen" value="{{ old('HoTen') }}" required placeholder="Nhập họ và tên nhân viên"
                               class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-nv-red">
                    </div>

                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Email đăng nhập <span class="text-nv-red">*</span></label>
                        <input type="email" name="Email" value="{{ old('Email') }}" required placeholder="nhanvien@netviet.vn"
                               class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-nv-red">
                    </div>

                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Số điện thoại <span class="text-nv-red">*</span></label>
                        <input type="text" name="SDT" value="{{ old('SDT') }}" required placeholder="0938 765 432"
                               class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-nv-red">
                    </div>

                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Mật khẩu tạm thời <span class="text-nv-red">*</span></label>
                        <div class="relative">
                            <input type="password" id="inputMatKhauTam" name="MatKhau" required minlength="8" placeholder="Tối thiểu 8 ký tự"
                                   class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 pr-28 focus:outline-none focus:border-nv-red">
                            <button type="button" onclick="taoMatKhauNgauNhien()"
                                    class="absolute right-3 top-2.5 text-nv-red font-bold hover:underline">
                                Tạo ngẫu nhiên
                            </button>
                        </div>
                        <input type="hidden" id="inputMatKhauConfirm" name="MatKhau_confirmation">
                        <span class="text-[11px] text-gray-400 block mt-1">Nhân viên nên đổi mật khẩu sau lần đăng nhập đầu tiên</span>
                    </div>

                    <div>
                        <label class="block font-bold text-gray-700 mb-2">Vai trò <span class="text-nv-red">*</span></label>
                        <div class="space-y-2.5">
                            @php
                                $moTaVT = [
                                    'Admin' => 'Quản lý tài khoản và phân quyền',
                                    'Quản lý' => 'Quản lý hoạt động, lịch, khuyến mãi, báo cáo',
                                    'Nhân viên' => 'Check-in, đánh giá, tư vấn, hoàn tiền',
                                ];
                            @endphp
                            @foreach($vaiTros as $vt)
                                <label class="flex items-start space-x-3 border border-gray-200 has-[:checked]:border-nv-red has-[:checked]:bg-red-50/40 rounded-xl p-3 cursor-pointer">
                                    <input type="radio" name="MaVT" value="{{ $vt->MaVT }}" class="mt-0.5 accent-nv-red" {{ old('MaVT') == $vt->MaVT ? 'checked' : '' }} required>
                                    <div>
                                        <strong class="text-gray-900 block">{{ $vt->TenVT }}</strong>
                                        <span class="text-gray-500 text-[11px]">{{ $moTaVT[$vt->TenVT] ?? 'Nhân sự vận hành hệ thống' }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <div>
                            <strong class="text-gray-900 block">Trạng thái hoạt động</strong>
                            <span class="text-gray-400 text-[11px]">Tắt để khóa tài khoản</span>
                        </div>
                        <input type="checkbox" name="trang_thai_hoat_dong" value="1" checked class="w-5 h-5 accent-emerald-600">
                    </div>
                </form>
            </div>

            <div class="p-5 border-t border-gray-100 bg-gray-50/70 flex justify-end space-x-2.5 text-xs">
                <button type="button" onclick="dongDrawerThem()" class="px-4 py-2.5 rounded-xl border border-gray-200 bg-white font-semibold text-gray-700">Hủy</button>
                <button type="submit" form="formThemNV" onclick="dongBoMatKhau()" class="px-5 py-2.5 rounded-xl bg-nv-red hover:bg-nv-red-dark text-white font-semibold">
                    <i class="fa-regular fa-floppy-disk mr-1.5"></i> Lưu tài khoản
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function moDrawerThem() { document.getElementById('drawerThemNV').classList.remove('hidden'); }
    function dongDrawerThem() { document.getElementById('drawerThemNV').classList.add('hidden'); }
    function dongBoMatKhau() {
        document.getElementById('inputMatKhauConfirm').value = document.getElementById('inputMatKhauTam').value;
    }
    function taoMatKhauNgauNhien() {
        const pass = 'NV@' + Math.floor(100000 + Math.random() * 900000);
        const inp = document.getElementById('inputMatKhauTam');
        inp.type = 'text';
        inp.value = pass;
        dongBoMatKhau();
    }
</script>
@endpush