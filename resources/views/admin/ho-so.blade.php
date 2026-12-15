@extends('layouts.admin')
@section('title', 'Thông tin cá nhân')

@section('content')
    <div class="mb-6">
        <div class="text-xs text-gray-400 mb-1">
            <span>Admin</span> <span class="mx-1.5">›</span> <span class="text-nv-red font-semibold">Thông tin cá nhân</span>
        </div>
        <h1 class="font-serif text-3xl font-bold text-gray-900">Thông tin cá nhân</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
        <!-- Form 1: Cập nhật thông tin hồ sơ -->
        <div class="bg-white rounded-2xl border border-amber-900/10 p-6 shadow-xs">
            <div class="flex items-center space-x-4 pb-5 border-b border-gray-100">
                <div class="w-14 h-14 rounded-full bg-nv-red text-white font-serif text-xl font-bold flex items-center justify-center">
                    {{ mb_strtoupper(mb_substr($admin->HoTen, 0, 1)) }}
                </div>
                <div>
                    <h2 class="font-bold text-base text-gray-900">{{ $admin->HoTen }}</h2>
                    <span class="inline-block mt-1 bg-red-50 text-nv-red text-[11px] font-bold px-2.5 py-0.5 rounded-full">
                        ● {{ $admin->vaiTro?->TenVT ?? 'Admin' }} · Mã NV{{ str_pad($admin->MaNV, 3, '0', STR_PAD_LEFT) }}
                    </span>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.ho-so.update') }}" class="mt-5 space-y-4 text-xs">
                @csrf @method('PUT')
                <input type="hidden" name="loai_cap_nhat" value="thong_tin">

                <div>
                    <label class="block font-bold text-gray-700 mb-1">Họ và tên <span class="text-nv-red">*</span></label>
                    <input type="text" name="HoTen" value="{{ old('HoTen', $admin->HoTen) }}" required
                           class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-nv-red">
                </div>

                <div>
                    <label class="block font-bold text-gray-700 mb-1">Email đăng nhập <span class="text-nv-red">*</span></label>
                    <input type="email" name="Email" value="{{ old('Email', $admin->Email) }}" required
                           class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-nv-red">
                </div>

                <div>
                    <label class="block font-bold text-gray-700 mb-1">Số điện thoại <span class="text-nv-red">*</span></label>
                    <input type="text" name="SDT" value="{{ old('SDT', $admin->SDT) }}" required
                           class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-nv-red">
                </div>

                <div class="pt-2">
                    <button type="submit" class="bg-nv-red hover:bg-nv-red-dark text-white font-semibold px-5 py-2.5 rounded-xl transition">
                        Lưu thay đổi thông tin
                    </button>
                </div>
            </form>
        </div>

        <!-- Form 2: Đổi mật khẩu -->
        <div class="bg-white rounded-2xl border border-amber-900/10 p-6 shadow-xs">
            <h2 class="font-bold text-base text-gray-900 pb-4 border-b border-gray-100">Đổi mật khẩu đăng nhập</h2>

            <form method="POST" action="{{ route('admin.ho-so.update') }}" class="mt-5 space-y-4 text-xs">
                @csrf @method('PUT')
                <input type="hidden" name="loai_cap_nhat" value="mat_khau">

                <div>
                    <label class="block font-bold text-gray-700 mb-1">Mật khẩu hiện tại <span class="text-nv-red">*</span></label>
                    <input type="password" name="mat_khau_cu" required placeholder="Nhập mật khẩu hiện tại"
                           class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-nv-red">
                </div>

                <div>
                    <label class="block font-bold text-gray-700 mb-1">Mật khẩu mới <span class="text-nv-red">*</span></label>
                    <input type="password" name="MatKhau" required minlength="8" placeholder="Tối thiểu 8 ký tự"
                           class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-nv-red">
                </div>

                <div>
                    <label class="block font-bold text-gray-700 mb-1">Xác nhận mật khẩu mới <span class="text-nv-red">*</span></label>
                    <input type="password" name="MatKhau_confirmation" required minlength="8" placeholder="Nhập lại mật khẩu mới"
                           class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-nv-red">
                </div>

                <div class="pt-2">
                    <button type="submit" class="bg-gray-900 hover:bg-black text-white font-semibold px-5 py-2.5 rounded-xl transition">
                        Cập nhật mật khẩu
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection