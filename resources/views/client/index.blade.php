@extends('layouts.client')
@section('title', 'Câu chuyện làng nghề - Tin tức văn hóa')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="text-center max-w-2xl mx-auto mb-10">
        <span class="text-xs font-bold text-nv-gold uppercase tracking-wider">✦ Góc văn hóa di sản</span>
        <h1 class="font-serif text-3xl sm:text-4xl font-bold text-gray-900 mt-1">Câu chuyện làng nghề Việt</h1>
        <p class="text-xs sm:text-sm text-gray-500 mt-2">Khám phá lịch sử, bí quyết chế tác thủ công và hành trình giữ lửa của các nghệ nhân.</p>
    </div>

    <!-- Bộ lọc theo danh mục tin tức -->
    <div class="flex flex-wrap justify-center gap-2 mb-8 text-xs">
        <a href="{{ route('tintuc.index') }}"
           class="px-4 py-2 rounded-full font-semibold transition {{ !request('danh_muc') ? 'bg-nv-red text-white' : 'bg-white border border-gray-200 text-gray-600 hover:border-nv-red' }}">
            Tất cả bài viết
        </a>
        @foreach($danhMucTin as $dm)
            <a href="{{ route('tintuc.index', ['danh_muc' => $dm->MaDM]) }}"
               class="px-4 py-2 rounded-full font-semibold transition {{ request('danh_muc') == $dm->MaDM ? 'bg-nv-red text-white' : 'bg-white border border-gray-200 text-gray-600 hover:border-nv-red' }}">
                {{ $dm->TenDM }} ({{ $dm->tin_tucs_count }})
            </a>
        @endforeach
    </div>

    <!-- Lưới bài viết -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($tinTucs as $tt)
            <article class="bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                <div class="h-48 bg-gradient-to-tr from-nv-red-dark to-nv-red flex items-center justify-center text-nv-gold overflow-hidden">
                    @if($tt->HinhAnh)
                        <img src="{{ asset('storage/' . $tt->HinhAnh) }}" alt="{{ $tt->TenTT }}" class="w-full h-full object-cover" onerror="this.style.display='none'">
                    @else
                        <i class="fa-solid fa-dharmachakra text-5xl opacity-60"></i>
                    @endif
                </div>
                <div class="p-5 flex-grow flex flex-col justify-between">
                    <div>
                        <span class="text-[11px] text-nv-gold font-semibold">
                            {{ $tt->danhMuc?->TenDM ?? 'Văn hóa' }} • {{ $tt->NgayTao ? $tt->NgayTao->format('d/m/Y') : '' }}
                        </span>
                        <h3 class="font-bold text-base text-gray-900 mt-1.5 mb-2 line-clamp-2 hover:text-nv-red">
                            <a href="{{ route('tintuc.chitiet', $tt->MaTT) }}">{{ $tt->TenTT }}</a>
                        </h3>
                        <p class="text-xs text-gray-500 line-clamp-3 leading-relaxed">{{ strip_tags($tt->NoiDung) }}</p>
                    </div>
                    <a href="{{ route('tintuc.chitiet', $tt->MaTT) }}" class="text-xs font-bold text-nv-red mt-4 inline-block hover:underline">
                        Đọc chi tiết →
                    </a>
                </div>
            </article>
        @empty
            <p class="col-span-3 text-center text-sm text-gray-500 py-10">Chưa có bài viết nào trong chuyên mục này.</p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $tinTucs->links() }}
    </div>
</div>
@endsection