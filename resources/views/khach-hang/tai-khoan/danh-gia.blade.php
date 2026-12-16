@extends('giao-dien.khach-hang')

@section('title', 'Đánh giá của tôi - Nét Việt')

@section('content')
<div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-10 py-8">
    <div class="text-xs text-stone-400 mb-6">
        <a href="{{ route('home') }}" class="hover:text-nv-red">Trang chủ</a>
        <span class="mx-1.5">/</span>
        <span>Tài khoản</span>
        <span class="mx-1.5">/</span>
        <span class="text-stone-700 font-medium">Đánh giá của tôi</span>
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

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
        <div class="lg:col-span-3">
            @include('khach-hang.tai-khoan.dieu-huong')
        </div>

        <div class="lg:col-span-9">
            <div class="bg-white rounded-2xl border border-stone-200/80 shadow-sm p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-stone-100">
                    <div>
                        <h2 class="font-serif text-2xl font-bold text-gray-900">Đánh giá của tôi</h2>
                        <p class="text-xs text-stone-500 mt-1">Xem lại các nhận xét bạn đã gửi cho trải nghiệm làng nghề</p>
                    </div>

                    <a href="{{ route('khachhang.dondat', ['trang_thai' => 'da-tham-gia']) }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-stone-200 hover:border-nv-red hover:text-nv-red text-xs font-semibold text-stone-700 transition self-start sm:self-auto">
                        <i class="fa-regular fa-pen-to-square"></i>
                        <span>Đánh giá chuyến đi đã tham gia</span>
                    </a>
                </div>

                <div class="mt-5 space-y-4">
                    @forelse($danhSachDanhGia as $dg)
                        @php
                            $hd = $dg->hoatDong ?? $dg->hdTraiNghiem ?? null;
                            $soSao = (int) ($dg->SoSao ?? 5);
                            $tg = $dg->TGDanhGia ?? $dg->created_at ?? null;
                        @endphp

                        <div class="border border-stone-200/80 rounded-2xl p-5 hover:border-stone-300 transition">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h3 class="font-bold text-base text-gray-900">
                                        {{ $hd?->TenTN ?? 'Hoạt động trải nghiệm' }}
                                    </h3>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="text-amber-400 text-sm tracking-tight">
                                            {{ str_repeat('★', max(1, min(5, $soSao))) }}{{ str_repeat('☆', max(0, 5 - max(1, min(5, $soSao)))) }}
                                        </span>
                                        <span class="text-xs font-semibold text-stone-700">{{ $soSao }}/5</span>
                                        @if($tg)
                                            <span class="text-xs text-stone-400">
                                                · {{ \Carbon\Carbon::parse($tg)->format('d/m/Y H:i') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                @if(!empty($dg->TrangThai))
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $dg->TrangThai === 'Hiển thị' ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-600' }}">
                                        {{ $dg->TrangThai }}
                                    </span>
                                @endif
                            </div>

                            <p class="text-sm text-stone-600 mt-3 leading-relaxed">
                                {{ $dg->NoiDung }}
                            </p>
                            @if(!empty($dg->NoiDungPH))
                                <div class="mt-3 ml-3 sm:ml-6 bg-amber-50/70 border-l-4 border-nv-red rounded-r-xl p-3.5 text-xs space-y-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-bold text-nv-red inline-flex items-center gap-1.5">
                                            <i class="fa-solid fa-reply"></i>
                                            Phản hồi từ Nét Việt
                                            @if($dg->nhanVien)
                                                <span class="font-normal text-stone-500">({{ $dg->nhanVien->HoTen ?? $dg->nhanVien->TenNV ?? 'CSKH' }})</span>
                                            @endif
                                        </span>
                                        @if($dg->TGPhanHoi)
                                            <span class="text-[11px] text-stone-400">
                                                {{ \Carbon\Carbon::parse($dg->TGPhanHoi)->format('H:i d/m/Y') }}
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-gray-700 leading-relaxed">{{ $dg->NoiDungPH }}</p>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="text-center py-12 text-sm text-stone-500">
                            Bạn chưa viết đánh giá nào. Hãy vào mục <strong>Lịch đã đặt</strong> để đánh giá trải nghiệm đã tham gia nhé.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection