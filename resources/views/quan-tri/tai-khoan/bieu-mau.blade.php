@extends('giao-dien.quan-tri-vien')
@section('title', $taoMoi ? 'Thêm tài khoản nhân viên' : 'Chỉnh sửa tài khoản nhân viên')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <div class="text-xs text-gray-400 mb-1">
                <span>Admin</span> <span class="mx-1.5">›</span>
                <a href="{{ route('admin.tai-khoan.index') }}" class="hover:text-nv-red">Tài khoản nhân viên</a>
                <span class="mx-1.5">›</span>
                <span class="text-nv-red font-semibold">{{ $taoMoi ? 'Thêm mới' : 'Chỉnh sửa' }}</span>
            </div>
            <h1 class="font-serif text-3xl font-bold text-gray-900">
                {{ $taoMoi ? 'Thêm tài khoản nhân viên' : 'Chỉnh sửa: ' . $taiKhoan->HoTen }}
            </h1>
        </div>

        <a href="{{ $taoMoi ? route('admin.tai-khoan.index') : route('admin.tai-khoan.show', $taiKhoan) }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-xs font-semibold text-gray-700 transition">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Quay lại</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-amber-900/10 p-6 lg:p-8 shadow-2xs max-w-2xl">
        <form method="POST" action="{{ $taoMoi ? route('admin.tai-khoan.store') : route('admin.tai-khoan.update', $taiKhoan) }}" class="space-y-4 text-xs">
            @csrf
            <?php if (!$taoMoi): ?> @method('PUT') <?php endif; ?>

            <div>
                <label class="block font-bold text-gray-700 mb-1">Họ và tên <span class="text-nv-red">*</span></label>
                <input type="text" name="HoTen" value="{{ old('HoTen', $taiKhoan->HoTen) }}" required
                       class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-nv-red">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Email đăng nhập <span class="text-nv-red">*</span></label>
                    <input type="email" name="Email" value="{{ old('Email', $taiKhoan->Email) }}" required
                           class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-nv-red">
                </div>

                <div>
                    <label class="block font-bold text-gray-700 mb-1">Số điện thoại <span class="text-nv-red">*</span></label>
                    <input type="text" name="SDT" value="{{ old('SDT', $taiKhoan->SDT) }}" required
                           class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-nv-red">
                </div>
            </div>

            <div>
                <label class="block font-bold text-gray-700 mb-1">Vai trò <span class="text-nv-red">*</span></label>
                <select name="MaVT" required class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 bg-white focus:outline-none focus:border-nv-red">
                    <?php foreach ($vaiTros as $vt): ?>
                        <option value="{{ $vt->MaVT }}" {{ old('MaVT', $taiKhoan->MaVT) == $vt->MaVT ? 'selected' : '' }}>
                            {{ $vt->TenVT }}
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-gray-100">
                <div>
                    <label class="block font-bold text-gray-700 mb-1">
                        {{ $taoMoi ? 'Mật khẩu *' : 'Mật khẩu mới (để trống nếu không đổi)' }}
                    </label>
                    <input type="password" name="MatKhau" {{ $taoMoi ? 'required' : '' }} minlength="8"
                           class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-nv-red">
                </div>

                <div>
                    <label class="block font-bold text-gray-700 mb-1">Xác nhận mật khẩu</label>
                    <input type="password" name="MatKhau_confirmation" {{ $taoMoi ? 'required' : '' }} minlength="8"
                           class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-nv-red">
                </div>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3">
                <a href="{{ $taoMoi ? route('admin.tai-khoan.index') : route('admin.tai-khoan.show', $taiKhoan) }}"
                   class="px-4 py-2.5 rounded-xl border border-gray-200 font-semibold text-gray-700 hover:bg-gray-50">
                    Hủy
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-nv-red hover:bg-nv-red-dark text-white font-semibold transition">
                    Lưu thông tin
                </button>
            </div>
        </form>
    </div>
@endsection