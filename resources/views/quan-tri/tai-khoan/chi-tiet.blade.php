@extends('giao-dien.quan-tri-vien')
@section('title', 'Chi tiết tài khoản nhân viên')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <div class="text-xs text-gray-400 mb-1">
                <span>Admin</span> <span class="mx-1.5">›</span>
                <a href="{{ route('admin.tai-khoan.index') }}" class="hover:text-nv-red">Tài khoản nhân viên</a>
                <span class="mx-1.5">›</span>
                <span class="text-nv-red font-semibold">Chi tiết</span>
            </div>
            <h1 class="font-serif text-3xl font-bold text-gray-900">{{ $taiKhoan->HoTen }}</h1>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.tai-khoan.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-xs font-semibold text-gray-700 transition">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Quay lại</span>
            </a>

            <a href="{{ route('admin.tai-khoan.edit', $taiKhoan) }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-nv-red hover:bg-nv-red-dark text-white text-xs font-semibold transition">
                <i class="fa-solid fa-pen"></i>
                <span>Chỉnh sửa</span>
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-amber-900/10 p-6 lg:p-8 shadow-2xs">
        <div class="flex items-center justify-between pb-5 border-b border-gray-100">
            <div>
                <h2 class="font-bold text-base text-gray-900">Thông tin tài khoản</h2>
                <p class="text-xs text-gray-400 mt-0.5">Trạng thái truy cập và vai trò hiện tại trong hệ thống</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $taiKhoan->TrangThai === 'Hoạt động' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-nv-red' }}">
                ● {{ $taiKhoan->TrangThai }}
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 py-6 text-xs">
            <div class="border-b border-gray-100 pb-4">
                <span class="text-gray-400 block mb-1">Họ và tên</span>
                <strong class="text-sm text-gray-900">{{ $taiKhoan->HoTen }}</strong>
            </div>

            <div class="border-b border-gray-100 pb-4">
                <span class="text-gray-400 block mb-1">Mã nhân viên</span>
                <strong class="text-sm text-gray-900">NV{{ str_pad($taiKhoan->MaNV, 4, '0', STR_PAD_LEFT) }}</strong>
            </div>

            <div class="border-b border-gray-100 pb-4">
                <span class="text-gray-400 block mb-1">Email đăng nhập</span>
                <strong class="text-sm text-gray-900">{{ $taiKhoan->Email }}</strong>
            </div>

            <div class="border-b border-gray-100 pb-4">
                <span class="text-gray-400 block mb-1">Số điện thoại</span>
                <strong class="text-sm text-gray-900">{{ $taiKhoan->SDT }}</strong>
            </div>

            <div>
                <span class="text-gray-400 block mb-1">Vai trò hệ thống</span>
                <strong class="text-sm text-nv-red">{{ $taiKhoan->vaiTro?->TenVT ?? 'Chưa phân vai trò' }}</strong>
            </div>
        </div>
    </div>
@endsection