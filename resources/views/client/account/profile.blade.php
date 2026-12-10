@extends('layouts.client')
@section('title', 'Hồ sơ của tôi - Nét Việt')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 items-start">
        <div class="lg:col-span-1">
            @include('client.account.sidebar')
        </div>
        <div class="lg:col-span-3 space-y-6">
            @include('shared.ho_so_form')

            <!-- 3 thẻ thống kê riêng của Khách hàng -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white rounded-2xl border border-gray-100 p-5">
                    <strong class="text-xl block">{{ $tongDon }}</strong>
                    <span class="text-xs text-gray-500">Lượt đặt lịch</span>
                </div>
                <div class="bg-white rounded-2xl border border-gray-100 p-5">
                    <strong class="text-xl block">{{ $daThamGia }}</strong>
                    <span class="text-xs text-gray-500">Đã tham gia</span>
                </div>
                <div class="bg-white rounded-2xl border border-gray-100 p-5">
                    <strong class="text-xl block">{{ $tongDanhGia }}</strong>
                    <span class="text-xs text-gray-500">Đánh giá đã viết</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection