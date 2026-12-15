@php
    $kh = \Illuminate\Support\Facades\Auth::guard('web')->user();
    $hoTen = $kh?->HoTen ?? $kh?->name ?? 'Khách hàng';
    $email = $kh?->Email ?? $kh?->email ?? '';
    $words = preg_split('/\s+/u', trim($hoTen)) ?: ['KH'];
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

    $currentRoute = request()->route()?->getName() ?? '';
@endphp

<div class="bg-white rounded-2xl border border-stone-200/80 shadow-sm p-6">
    <div class="flex flex-col items-center text-center pb-5 border-b border-stone-100">
        @if($avatarUrl)
            <img src="{{ $avatarUrl }}" alt="{{ $hoTen }}"
                 class="w-20 h-20 rounded-full object-cover border border-stone-200 mb-3">
        @else
            <div class="w-20 h-20 rounded-full bg-nv-red text-white font-bold text-2xl flex items-center justify-center mb-3 shadow-sm">
                {{ $initials }}
            </div>
        @endif

        <h3 class="font-bold text-base text-gray-900">{{ $hoTen }}</h3>
        @if($email)
            <p class="text-xs text-stone-400 mt-0.5 break-all">{{ $email }}</p>
        @endif
    </div>

    <nav class="mt-4 space-y-1 text-sm">
        <a href="{{ \Illuminate\Support\Facades\Route::has('khachhang.hoso') ? route('khachhang.hoso') : '#' }}"
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition {{ str_contains($currentRoute, 'hoso') ? 'bg-red-50/80 text-nv-red font-semibold' : 'text-stone-600 hover:bg-stone-50' }}">
            <i class="fa-regular fa-user w-4 text-center"></i>
            <span>Hồ sơ của tôi</span>
        </a>

        <a href="{{ route('khachhang.dondat') }}"
            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition {{ (str_contains($currentRoute, 'dondat') || $currentRoute === 'customer.dashboard') ? 'bg-red-50/80 text-nv-red font-semibold' : 'text-stone-600 hover:bg-stone-50' }}">
            <i class="fa-solid fa-ticket w-4 text-center"></i>
            <span>Lịch đã đặt</span>
        </a>

        <a href="{{ \Illuminate\Support\Facades\Route::has('khachhang.danhgia.index') ? route('khachhang.danhgia.index') : '#' }}"
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition {{ str_contains($currentRoute, 'danhgia') ? 'bg-red-50/80 text-nv-red font-semibold' : 'text-stone-600 hover:bg-stone-50' }}">
            <i class="fa-regular fa-star w-4 text-center"></i>
            <span>Đánh giá của tôi</span>
        </a>

        @if(\Illuminate\Support\Facades\Route::has('logout'))
            <form method="POST" action="{{ route('logout') }}" class="pt-2 mt-2 border-t border-stone-100">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-stone-600 hover:bg-red-50/60 hover:text-nv-red transition text-left">
                    <i class="fa-solid fa-arrow-right-from-bracket w-4 text-center"></i>
                    <span>Đăng xuất</span>
                </button>
            </form>
        @endif
    </nav>
</div>