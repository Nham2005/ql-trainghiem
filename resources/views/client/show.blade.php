@extends('layouts.client')
@section('title', $tinTuc->TenTT . ' - Nét Việt')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="text-xs text-gray-400 mb-6">
        <a href="{{ route('home') }}" class="hover:text-nv-red">Trang chủ</a> /
        <a href="{{ route('tintuc.index') }}" class="hover:text-nv-red">Tin tức</a> /
        <span class="text-gray-700">{{ $tinTuc->danhMuc?->TenDM }}</span>
    </div>

    <article class="bg-white rounded-2xl border border-gray-100 p-6 sm:p-10 shadow-sm">
        <span class="bg-red-50 text-nv-red text-xs font-bold px-3 py-1 rounded-full">
            {{ $tinTuc->danhMuc?->TenDM ?? 'Câu chuyện làng nghề' }}
        </span>
        <h1 class="font-serif text-2xl sm:text-4xl font-bold text-gray-900 mt-4 leading-snug">{{ $tinTuc->TenTT }}</h1>

        <div class="flex items-center space-x-4 text-xs text-gray-400 mt-3 pb-6 border-b border-gray-100">
            <span><i class="fa-regular fa-user mr-1"></i> Tác giả: {{ $tinTuc->nhanVien?->HoTen ?? 'Ban biên tập Nét Việt' }}</span>
            <span><i class="fa-regular fa-calendar mr-1"></i> {{ $tinTuc->NgayTao ? $tinTuc->NgayTao->format('d/m/Y H:i') : '' }}</span>
        </div>

        @if($tinTuc->HinhAnh)
            <div class="my-6 rounded-xl overflow-hidden max-h-96">
                <img src="{{ asset('storage/' . $tinTuc->HinhAnh) }}" alt="{{ $tinTuc->TenTT }}" class="w-full object-cover" onerror="this.style.display='none'">
            </div>
        @endif

        <div class="mt-6 text-sm sm:text-base text-gray-700 leading-relaxed space-y-4">
            {!! nl2br(e($tinTuc->NoiDung)) !!}
        </div>
    </article>
</div>
@endsection