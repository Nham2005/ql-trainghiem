@extends('layouts.client')

@section('title', 'Hồ sơ của tôi - Nét Việt')

@section('content')
@php
    $kh = $khachHang ?? \Illuminate\Support\Facades\Auth::guard('web')->user();
    $hoTen = old('HoTen', $kh?->HoTen ?? $kh?->name ?? '');
    $sdt = old('SDT', $kh?->SDT ?? $kh?->SoDienThoai ?? '');
    $email = $kh?->Email ?? $kh?->email ?? '';

    $words = preg_split('/\s+/u', trim($hoTen ?: 'Khách hàng')) ?: ['KH'];
    $initials = mb_strtoupper(
        mb_substr($words[count($words) - 2] ?? '', 0, 1) .
        mb_substr($words[count($words) - 1] ?? 'K', 0, 1)
    );

    $avatarRaw = $kh?->AnhDaiDien ?? $kh?->Avatar ?? null;
    if ($avatarRaw && \Illuminate\Support\Str::startsWith($avatarRaw, ['http://', 'https://'])) {
        $avatarUrl = $avatarRaw;
    } elseif ($avatarRaw) {
        $cleanAvatar = ltrim(str_replace(['public/', 'storage/'], '', $avatarRaw), '/');
        $avatarUrl = asset('storage/' . $cleanAvatar);
    } else {
        $avatarUrl = null;
    }
@endphp

<div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-10 py-8">
    <div class="text-xs text-stone-400 mb-6">
        <a href="{{ route('home') }}" class="hover:text-nv-red">Trang chủ</a>
        <span class="mx-1.5">/</span>
        <span>Tài khoản</span>
        <span class="mx-1.5">/</span>
        <span class="text-stone-700 font-medium">Hồ sơ của tôi</span>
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

    @if($errors->any())
        <div class="mb-5 bg-red-50 border border-red-200 text-nv-red px-4 py-3 rounded-xl text-xs space-y-1">
            @foreach($errors->all() as $err)
                <div>✕ {{ $err }}</div>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
        <div class="lg:col-span-3">
            @include('client.account.sidebar')
        </div>

        <div class="lg:col-span-9 space-y-6">
            <!-- Khối 1: Thông tin hồ sơ -->
            <div class="bg-white rounded-2xl border border-stone-200/80 shadow-sm p-6 sm:p-8">
                <div class="flex flex-wrap items-start justify-between gap-3 pb-6 border-b border-stone-100">
                    <div>
                        <h2 class="font-serif text-2xl font-bold text-gray-900">Hồ sơ của tôi</h2>
                        <p class="text-xs text-stone-500 mt-1">Quản lý thông tin cá nhân để đặt lịch nhanh hơn</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                        ● Tài khoản đang hoạt động
                    </span>
                </div>

                <form action="{{ \Illuminate\Support\Facades\Route::has('khachhang.hoso.capnhat') ? route('khachhang.hoso.capnhat') : '#' }}"
                      method="POST" enctype="multipart/form-data" class="mt-6">
                    @csrf
                    @method('PUT')

                    <div class="flex flex-col md:flex-row items-start gap-7">
                        <!-- Avatar + Đổi ảnh -->
                        <div class="flex flex-col items-center shrink-0 mx-auto md:mx-0">
                            <img id="avatar-preview"
                                 src="{{ $avatarUrl ?? '' }}"
                                 alt="{{ $hoTen }}"
                                 class="{{ $avatarUrl ? '' : 'hidden' }} w-24 h-24 rounded-full object-cover border border-stone-200 shadow-sm">

                            <div id="avatar-initials"
                                 class="{{ $avatarUrl ? 'hidden' : 'flex' }} w-24 h-24 rounded-full bg-nv-red text-white font-bold text-3xl items-center justify-center shadow-sm">
                                {{ $initials }}
                            </div>

                            <label class="mt-3 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl border border-stone-200 hover:border-stone-300 bg-white text-stone-700 text-xs font-medium cursor-pointer transition">
                                <i class="fa-solid fa-camera text-stone-500"></i>
                                <span>Đổi ảnh</span>
                                <input type="file" name="AnhDaiDien" accept="image/*" class="hidden" onchange="xemTruocAnh(this)">
                            </label>
                        </div>

                        <!-- Các trường thông tin -->
                        <div class="flex-1 w-full space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-800 mb-1.5">
                                        Họ và tên <span class="text-nv-red">*</span>
                                    </label>
                                    <input type="text" name="HoTen" value="{{ $hoTen }}" required
                                           class="w-full bg-white border border-stone-200 rounded-xl px-3.5 py-2.5 text-sm text-gray-900 focus:outline-none focus:border-nv-red">
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-800 mb-1.5">
                                        Số điện thoại <span class="text-nv-red">*</span>
                                    </label>
                                    <input type="text" name="SDT" value="{{ $sdt }}" required
                                           class="w-full bg-white border border-stone-200 rounded-xl px-3.5 py-2.5 text-sm text-gray-900 focus:outline-none focus:border-nv-red">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gray-800 mb-1.5">
                                    Email đăng nhập
                                </label>
                                <div class="relative">
                                    <input type="email" value="{{ $email }}" readonly disabled
                                           class="w-full bg-stone-50 border border-stone-200/80 rounded-xl pl-3.5 pr-10 py-2.5 text-sm text-stone-500 cursor-not-allowed">
                                    <i class="fa-solid fa-lock text-stone-400 text-xs absolute right-3.5 top-3.5"></i>
                                </div>
                                <p class="text-[11px] text-stone-400 mt-1.5">Email dùng để đăng nhập và nhận vé, không thể thay đổi</p>
                            </div>

                            <div class="flex items-center justify-end gap-3 pt-3">
                                <button type="reset"
                                        class="px-5 py-2.5 rounded-xl border border-stone-200 hover:bg-stone-50 text-stone-700 text-xs font-semibold transition">
                                    Hủy
                                </button>
                                <button type="submit"
                                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-nv-red hover:bg-nv-red-dark text-white text-xs font-semibold shadow-sm transition">
                                    <i class="fa-regular fa-floppy-disk"></i>
                                    <span>Lưu thay đổi</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Khối 2: Đổi mật khẩu -->
            <div class="bg-white rounded-2xl border border-stone-200/80 shadow-sm p-6 sm:p-8">
                <h3 class="font-serif text-xl font-bold text-gray-900 mb-5">Đổi mật khẩu</h3>

                <form action="{{ \Illuminate\Support\Facades\Route::has('khachhang.matkhau.capnhat') ? route('khachhang.matkhau.capnhat') : '#' }}"
                      method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-800 mb-1.5">
                                Mật khẩu hiện tại <span class="text-nv-red">*</span>
                            </label>
                            <input type="password" name="MatKhauHienTai" required placeholder="••••••••"
                                   class="w-full bg-white border border-stone-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-nv-red">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-800 mb-1.5">
                                Mật khẩu mới <span class="text-nv-red">*</span>
                            </label>
                            <input type="password" name="MatKhauMoi" required placeholder="••••••••"
                                   class="w-full bg-white border border-stone-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-nv-red">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-800 mb-1.5">
                                Nhập lại mật khẩu mới <span class="text-nv-red">*</span>
                            </label>
                            <input type="password" name="MatKhauMoi_confirmation" required placeholder="••••••••"
                                   class="w-full bg-white border border-stone-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-nv-red">
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mt-5">
                        <p class="text-xs text-stone-400">Mật khẩu tối thiểu 8 ký tự, gồm chữ và số</p>
                        <button type="submit"
                                class="px-5 py-2.5 rounded-xl border border-nv-red text-nv-red hover:bg-red-50 text-xs font-semibold transition self-end sm:self-auto">
                            Cập nhật mật khẩu
                        </button>
                    </div>
                </form>
            </div>

            <!-- Khối 3: 3 thẻ thống kê -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white rounded-2xl border border-stone-200/80 shadow-sm p-5 flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-red-50 text-nv-red flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-ticket text-base"></i>
                    </div>
                    <div>
                        <div class="text-xl font-bold text-gray-900">{{ $soLuotDatLich ?? 0 }}</div>
                        <div class="text-xs text-stone-500">Lượt đặt lịch</div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-stone-200/80 shadow-sm p-5 flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <i class="fa-regular fa-circle-check text-base"></i>
                    </div>
                    <div>
                        <div class="text-xl font-bold text-gray-900">{{ $soDaThamGia ?? 0 }}</div>
                        <div class="text-xs text-stone-500">Đã tham gia</div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-stone-200/80 shadow-sm p-5 flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0">
                        <i class="fa-regular fa-star text-base"></i>
                    </div>
                    <div>
                        <div class="text-xl font-bold text-gray-900">{{ $soDanhGiaDaViet ?? 0 }}</div>
                        <div class="text-xs text-stone-500">Đánh giá đã viết</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function xemTruocAnh(input) {
        if (!input.files || !input.files[0]) return;
        const reader = new FileReader();
        reader.onload = function (e) {
            const img = document.getElementById('avatar-preview');
            const initials = document.getElementById('avatar-initials');
            img.src = e.target.result;
            img.classList.remove('hidden');
            if (initials) initials.classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
</script>
@endsection