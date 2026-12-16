@extends('giao-dien.quan-tri-vien')
@section('title', 'Chỉnh sửa thông tin khách hàng')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <div class="text-xs text-gray-400 mb-1">
                <span>Admin</span> <span class="mx-1.5">›</span>
                <a href="{{ route('admin.khach-hang.index') }}" class="hover:text-nv-red">Tài khoản khách hàng</a>
                <span class="mx-1.5">›</span>
                <span class="text-nv-red font-semibold">Chỉnh sửa</span>
            </div>
            <h1 class="font-serif text-3xl font-bold text-gray-900">Chỉnh sửa: {{ $khachHang->HoTen }}</h1>
        </div>

        <a href="{{ route('admin.khach-hang.show', $khachHang) }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-xs font-semibold text-gray-700 transition">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Quay lại</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-amber-900/10 p-6 lg:p-8 shadow-2xs max-w-2xl">
        <form method="POST" action="{{ route('admin.khach-hang.update', $khachHang) }}" class="space-y-4 text-xs">
            @csrf @method('PUT')

            <div>
                <label class="block font-bold text-gray-700 mb-1">Họ và tên <span class="text-nv-red">*</span></label>
                <input type="text" name="HoTen" value="{{ old('HoTen', $khachHang->HoTen) }}" required
                       class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-nv-red">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Email đăng nhập <span class="text-nv-red">*</span></label>
                    <input type="email" name="Email" value="{{ old('Email', $khachHang->Email) }}" required
                           class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-nv-red">
                </div>

                <div>
                    <label class="block font-bold text-gray-700 mb-1">Số điện thoại <span class="text-nv-red">*</span></label>
                    <input type="text" name="SDT" value="{{ old('SDT', $khachHang->SDT) }}" required
                           class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-nv-red">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-gray-100">
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Mật khẩu mới (để trống nếu không đổi)</label>
                    <input type="password" name="MatKhau" minlength="8"
                           class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-nv-red">
                </div>

                <div>
                    <label class="block font-bold text-gray-700 mb-1">Xác nhận mật khẩu mới</label>
                    <input type="password" name="MatKhau_confirmation" minlength="8"
                           class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-nv-red">
                </div>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3">
                <a href="{{ route('admin.khach-hang.show', $khachHang) }}"
                   class="px-4 py-2.5 rounded-xl border border-gray-200 font-semibold text-gray-700 hover:bg-gray-50">
                    Hủy
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-nv-red hover:bg-nv-red-dark text-white font-semibold transition">
                    Lưu thay đổi
                </button>
            </div>
        </form>
    </div>
@endsection