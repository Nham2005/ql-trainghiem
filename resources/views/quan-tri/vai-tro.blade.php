@extends('giao-dien.quan-tri-vien')
@section('title', 'Vai trò & phân quyền')

@section('content')
    <div class="mb-6">
        <div class="text-xs text-gray-400 mb-1">
            <span>Admin</span> <span class="mx-1.5">›</span> <span class="text-nv-red font-semibold">Vai trò</span>
        </div>
        <h1 class="font-serif text-3xl font-bold text-gray-900">Vai trò & phân quyền</h1>
    </div>

    <!-- 3 Thẻ Vai trò trên cùng -->
    @php
        $roleCards = [
            ['border' => 'border-t-nv-red', 'iconBg' => 'bg-red-50 text-nv-red', 'icon' => 'fa-shield-halved', 'desc' => 'Quản trị tài khoản người dùng và phân vai trò'],
            ['border' => 'border-t-nv-gold', 'iconBg' => 'bg-amber-50 text-amber-700', 'icon' => 'fa-briefcase', 'desc' => 'Điều hành hoạt động kinh doanh, lịch tổ chức, báo cáo'],
            ['border' => 'border-t-blue-700', 'iconBg' => 'bg-blue-50 text-blue-700', 'icon' => 'fa-headset', 'desc' => 'Vận hành: check-in, chăm sóc khách hàng, hoàn tiền'],
        ];
    @endphp
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-7">
        @foreach($vaiTros as $idx => $vt)
            @php $rc = $roleCards[$idx % 3]; @endphp
            <div class="bg-white rounded-2xl border border-amber-900/10 border-t-4 {{ $rc['border'] }} p-6 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between">
                        <div class="w-10 h-10 rounded-xl {{ $rc['iconBg'] }} flex items-center justify-center">
                            <i class="fa-solid {{ $rc['icon'] }}"></i>
                        </div>
                        <span class="font-serif text-3xl font-bold text-gray-900">{{ $vt->so_tai_khoan }}</span>
                    </div>
                    <h3 class="font-bold text-base text-gray-900 mt-4">{{ $vt->TenVT }}</h3>
                    <p class="text-xs text-gray-500 mt-1">{{ $rc['desc'] }}</p>
                </div>

                <div class="mt-5 pt-3 border-t border-gray-100 flex items-center justify-between text-xs">
                    <span class="text-gray-400">{{ $vt->so_tai_khoan }} tài khoản</span>
                    <a href="{{ route('admin.tai-khoan.index', ['MaVT' => $vt->MaVT]) }}" class="font-bold text-nv-red hover:underline">
                        Xem danh sách →
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Bảng Ma trận phân quyền -->
    <div class="bg-white rounded-2xl border border-amber-900/10 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h2 class="font-bold text-base text-gray-900">Ma trận phân quyền</h2>
            <p class="text-xs text-gray-400 mt-0.5">Quyền được cố định theo thiết kế hệ thống (chỉ xem)</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-nv-cream/70 text-gray-500 font-semibold border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-3.5 text-left">Chức năng</th>
                        <th class="px-6 py-3.5 text-center w-32">Admin</th>
                        <th class="px-6 py-3.5 text-center w-32">Quản lý</th>
                        <th class="px-6 py-3.5 text-center w-32">Nhân viên</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($permissions as $perm)
                        <tr class="hover:bg-amber-50/30">
                            <td class="px-6 py-3.5 font-medium text-gray-800">{{ $perm[0] }}</td>
                            @for($col = 1; $col <= 3; $col++)
                                <td class="px-6 py-3.5 text-center">
                                    @if($perm[$col] !== '-')
                                        <span class="w-6 h-6 rounded-full bg-emerald-50 text-emerald-700 inline-flex items-center justify-center font-bold">✓</span>
                                    @else
                                        <span class="text-gray-300">—</span>
                                    @endif
                                </td>
                            @endfor
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection