@extends('giao-dien.quan-tri-vien')
@section('title', 'Chi tiết khách hàng')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <div class="text-xs text-gray-400 mb-1">
                <span>Admin</span> <span class="mx-1.5">›</span>
                <a href="{{ route('admin.khach-hang.index') }}" class="hover:text-nv-red">Tài khoản khách hàng</a>
                <span class="mx-1.5">›</span>
                <span class="text-nv-red font-semibold">Chi tiết</span>
            </div>
            <h1 class="font-serif text-3xl font-bold text-gray-900">{{ $khachHang->HoTen }}</h1>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.khach-hang.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-xs font-semibold text-gray-700 transition">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Quay lại</span>
            </a>

            <a href="{{ route('admin.khach-hang.edit', $khachHang) }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-nv-red hover:bg-nv-red-dark text-white text-xs font-semibold transition">
                <i class="fa-solid fa-pen"></i>
                <span>Chỉnh sửa</span>
            </a>
        </div>
    </div>

    <!-- Thẻ Thông tin khách hàng -->
    <div class="bg-white rounded-2xl border border-amber-900/10 p-6 lg:p-8 shadow-2xs mb-6">
        <div class="flex items-center justify-between pb-5 border-b border-gray-100">
            <div>
                <h2 class="font-bold text-base text-gray-900">Thông tin khách hàng</h2>
                <p class="text-xs text-gray-400 mt-0.5">Hồ sơ tài khoản và trạng thái sử dụng dịch vụ</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $khachHang->TrangThai === 'Hoạt động' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-nv-red' }}">
                ● {{ $khachHang->TrangThai }}
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 py-6 text-xs">
            <div class="border-b border-gray-100 pb-4">
                <span class="text-gray-400 block mb-1">Mã khách hàng</span>
                <strong class="text-sm text-gray-900">KH{{ str_pad($khachHang->MaKH, 4, '0', STR_PAD_LEFT) }}</strong>
            </div>

            <div class="border-b border-gray-100 pb-4">
                <span class="text-gray-400 block mb-1">Họ và tên</span>
                <strong class="text-sm text-gray-900">{{ $khachHang->HoTen }}</strong>
            </div>

            <div class="border-b border-gray-100 pb-4">
                <span class="text-gray-400 block mb-1">Email đăng nhập</span>
                <strong class="text-sm text-gray-900">{{ $khachHang->Email }}</strong>
            </div>

            <div>
                <span class="text-gray-400 block mb-1">Số điện thoại</span>
                <strong class="text-sm text-gray-900">{{ $khachHang->SDT }}</strong>
            </div>

            <div>
                <span class="text-gray-400 block mb-1">Tổng đơn đặt lịch</span>
                <strong class="text-sm text-gray-900">{{ $khachHang->don_dat_lichs_count }} đơn</strong>
            </div>

            <div>
                <span class="text-gray-400 block mb-1">Quyền truy cập</span>
                <strong class="text-sm {{ $khachHang->TrangThai === 'Hoạt động' ? 'text-emerald-700' : 'text-nv-red' }}">
                    {{ $khachHang->TrangThai === 'Hoạt động' ? 'Được phép đăng nhập & đặt lịch' : 'Đang bị tạm khóa' }}
                </strong>
            </div>
        </div>

        <div class="pt-4 border-t border-gray-100 flex justify-end">
            <form method="POST" action="{{ route('admin.khach-hang.trang-thai', $khachHang) }}" onsubmit="return confirm('Xác nhận thay đổi trạng thái tài khoản khách hàng này?')">
                @csrf @method('PATCH')
                <button type="submit"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold border transition {{ $khachHang->TrangThai === 'Hoạt động' ? 'border-red-200 text-nv-red hover:bg-red-50' : 'bg-emerald-700 text-white hover:bg-emerald-800 border-transparent' }}">
                    <i class="fa-solid {{ $khachHang->TrangThai === 'Hoạt động' ? 'fa-lock' : 'fa-lock-open' }}"></i>
                    <span>{{ $khachHang->TrangThai === 'Hoạt động' ? 'Khóa tài khoản' : 'Mở khóa tài khoản' }}</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Bảng Đơn đặt lịch gần đây -->
    <div class="bg-white rounded-2xl border border-amber-900/10 shadow-2xs overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h2 class="font-bold text-base text-gray-900">Đơn đặt lịch gần đây</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-nv-cream/70 text-gray-500 font-semibold border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-3.5">Mã vé</th>
                        <th class="px-4 py-3.5">Ngày đặt</th>
                        <th class="px-4 py-3.5">Trạng thái</th>
                        <th class="px-6 py-3.5 text-right">Tổng tiền</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if ($khachHang->donDatLichs->isEmpty()): ?>
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-gray-400">Khách hàng chưa có đơn đặt lịch nào.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($khachHang->donDatLichs as $don): ?>
                            <tr class="hover:bg-amber-50/30">
                                <td class="px-6 py-3.5 font-bold text-gray-800">{{ $don->MaVe ?? ('DON-' . $don->MaDon) }}</td>
                                <td class="px-4 py-3.5 text-gray-600">{{ $don->ThoiGianDat ? \Carbon\Carbon::parse($don->ThoiGianDat)->format('d/m/Y H:i') : '—' }}</td>
                                <td class="px-4 py-3.5">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800">
                                        {{ $don->TrangThaiTT ?? ($don->ThoiGianTT ? 'Đã thanh toán' : 'Chờ thanh toán') }}
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 text-right font-bold text-gray-900">{{ number_format((float) $don->TongTien, 0, ',', '.') }} đ</td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
@endsection