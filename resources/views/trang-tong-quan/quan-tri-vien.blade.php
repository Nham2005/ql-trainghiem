@extends('giao-dien.quan-tri-vien')
@section('title', 'Tổng quan')

@section('content')
    <div class="text-xs text-gray-400 mb-2">
        <span>Admin</span> <span class="mx-1.5">›</span> <span class="text-nv-red font-semibold">Tổng quan</span>
    </div>

    <h1 class="font-serif text-3xl font-bold text-gray-900 mb-6">
        Xin chào, {{ $name }} 👋
    </h1>

    <?php
        $cardStyles = [
            ['bg' => 'bg-red-50', 'text' => 'text-nv-red', 'icon' => 'fa-users-gear'],
            ['bg' => 'bg-amber-50', 'text' => 'text-amber-600', 'icon' => 'fa-user'],
            ['bg' => 'bg-gray-100', 'text' => 'text-gray-600', 'icon' => 'fa-user-lock'],
            ['bg' => 'bg-blue-50', 'text' => 'text-blue-600', 'icon' => 'fa-user-plus'],
        ];
        $avatarColors = ['bg-nv-red', 'bg-amber-700', 'bg-emerald-700', 'bg-blue-700', 'bg-purple-700'];

        $totalStaff = max(1, ($roleCounts['admin'] ?? 0) + ($roleCounts['manager'] ?? 0) + ($roleCounts['employee'] ?? 0));
        $realTotal = ($roleCounts['admin'] ?? 0) + ($roleCounts['manager'] ?? 0) + ($roleCounts['employee'] ?? 0);
        $pAdmin = round((($roleCounts['admin'] ?? 0) / $totalStaff) * 100);
        $pManager = round((($roleCounts['manager'] ?? 0) / $totalStaff) * 100);
    ?>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-7">
        <?php foreach ($stats as $index => $stat): ?>
            <?php $st = $cardStyles[$index % 4]; ?>
            <div class="bg-white rounded-2xl border border-amber-900/10 p-5 flex justify-between items-start">
                <div>
                    <span class="text-xs text-gray-500 font-medium block">{{ $stat['label'] }}</span>
                    <strong class="font-serif text-3xl font-bold text-gray-900 block my-2">{{ $stat['value'] }}</strong>
                    <span class="text-[11px] text-emerald-600 font-medium">↗ {{ $stat['note'] }}</span>
                </div>
                <div class="w-10 h-10 rounded-xl {{ $st['bg'] }} {{ $st['text'] }} flex items-center justify-center">
                    <i class="fa-solid {{ $st['icon'] }}"></i>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-amber-900/10 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="font-bold text-base text-gray-900">Tài khoản khách hàng mới đăng ký</h2>
                <a href="{{ route('admin.khach-hang.index') }}" class="text-xs font-bold text-nv-red hover:underline">Xem tất cả</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-nv-cream/70 text-gray-500 font-semibold border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-3.5">Khách hàng</th>
                            <th class="px-4 py-3.5">Số điện thoại</th>
                            <th class="px-4 py-3.5">Mã KH</th>
                            <th class="px-6 py-3.5">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php if ($recentCustomers->isEmpty()): ?>
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-400">Chưa có khách hàng đăng ký.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($recentCustomers as $idx => $kh): ?>
                                <?php
                                    $words = explode(' ', trim($kh->HoTen));
                                    $acronym = mb_strtoupper(mb_substr($words[0], 0, 1) . mb_substr(end($words), 0, 1));
                                ?>
                                <tr class="hover:bg-amber-50/30">
                                    <td class="px-6 py-3.5">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-9 h-9 rounded-full {{ $avatarColors[$idx % 5] }} text-white font-bold text-xs flex items-center justify-center shrink-0">
                                                {{ $acronym }}
                                            </div>
                                            <div>
                                                <strong class="text-gray-900 block">{{ $kh->HoTen }}</strong>
                                                <span class="text-gray-400 text-[11px]">{{ $kh->Email }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5 text-gray-700 font-medium">{{ $kh->SDT }}</td>
                                    <td class="px-4 py-3.5 text-gray-500">KH{{ str_pad($kh->MaKH, 4, '0', STR_PAD_LEFT) }}</td>
                                    <td class="px-6 py-3.5">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $kh->TrangThai === 'Hoạt động' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-nv-red' }}">
                                            ● {{ $kh->TrangThai }}
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-amber-900/10 p-6">
                <h2 class="font-bold text-base text-gray-900 mb-5">Nhân viên theo vai trò</h2>
                <div class="flex items-center justify-between gap-4">
                    <div class="w-28 h-28 rounded-full flex items-center justify-center shrink-0"
                         style="background: conic-gradient(#8B1E1E 0% {{ $pAdmin }}%, #D4A017 {{ $pAdmin }}% {{ $pAdmin + $pManager }}%, #1D56A5 {{ $pAdmin + $pManager }}% 100%);">
                        <div class="w-16 h-16 rounded-full bg-white flex items-center justify-center font-serif text-xl font-bold text-gray-900">
                            {{ $realTotal }}
                        </div>
                    </div>

                    <div class="flex-1 space-y-2.5 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="flex items-center text-gray-600"><span class="w-2.5 h-2.5 rounded-xs bg-nv-red mr-2"></span>Admin</span>
                            <strong class="text-gray-900">{{ $roleCounts['admin'] ?? 0 }}</strong>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="flex items-center text-gray-600"><span class="w-2.5 h-2.5 rounded-xs bg-nv-gold mr-2"></span>Quản lý</span>
                            <strong class="text-gray-900">{{ $roleCounts['manager'] ?? 0 }}</strong>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="flex items-center text-gray-600"><span class="w-2.5 h-2.5 rounded-xs bg-blue-700 mr-2"></span>Nhân viên</span>
                            <strong class="text-gray-900">{{ $roleCounts['employee'] ?? 0 }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-amber-900/10 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-base text-gray-900">Tài khoản nội bộ</h2>
                    <a href="{{ route('admin.tai-khoan.index') }}" class="text-xs font-bold text-nv-red hover:underline">Chi tiết</a>
                </div>
                <div class="space-y-3.5 text-xs">
                    <?php foreach ($employees->take(4) as $emp): ?>
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded-full bg-red-50 text-nv-red flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-user-shield text-xs"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-gray-800 truncate"><strong>{{ $emp->HoTen }}</strong> · {{ $emp->vaiTro?->TenVT }}</p>
                                <span class="text-[11px] text-gray-400">{{ $emp->Email }}</span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
@endsection