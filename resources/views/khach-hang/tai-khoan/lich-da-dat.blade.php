@extends('giao-dien.khach-hang')

@section('title', 'Lịch đã đặt - Nét Việt')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/review-modal.css') }}">
@endpush

@section('content')
@php
    $currentTab = $trangThai ?? request('trang_thai', 'tat-ca');
    $searchQuery = $tuKhoa ?? request('q', '');

    $tabs = [
    'tat-ca'         => ['label' => 'Tất cả',             'count' => $demTatCa ?? 0],
    'cho-thanh-toan' => ['label' => 'Chờ thanh toán',     'count' => $demChoTT ?? 0],
    'sap-dien-ra'    => ['label' => 'Sắp diễn ra',        'count' => $demSapDienRa ?? 0],
    'da-tham-gia'    => ['label' => 'Đã check-in',        'count' => $demDaThamGia ?? 0],
    'da-huy'         => ['label' => 'Đã hủy / Hoàn tiền', 'count' => $demDaHuy ?? 0],
];
@endphp

<div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-10 py-8">
    <div class="text-xs text-gray-400 mb-6">
        <a href="{{ route('home') }}" class="hover:text-nv-red">Trang chủ</a> /
        <span>Tài khoản</span> /
        <span class="text-gray-700 font-medium">Lịch đã đặt</span>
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
                <div class="pb-5 border-b border-stone-100 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <h1 class="font-serif text-2xl sm:text-3xl font-bold text-gray-900">Lịch đã đặt</h1>

                        <form action="{{ route('khachhang.dondat') }}" method="GET" class="w-full sm:w-80">
                            @if(!empty($currentTab) && $currentTab !== 'tat-ca')
                                <input type="hidden" name="trang_thai" value="{{ $currentTab }}">
                            @endif

                            <div class="relative flex items-center">
                                <i class="fa-solid fa-magnifying-glass text-stone-400 text-xs absolute left-4 pointer-events-none"></i>
                                <input type="text"
                                       name="q"
                                       value="{{ $searchQuery }}"
                                       placeholder="Tìm theo mã vé, tên trải nghiệm..."
                                       class="w-full bg-stone-50/70 border border-stone-200/90 rounded-full pl-10 pr-16 py-2.5 text-xs sm:text-sm text-gray-800 placeholder:text-stone-400 focus:bg-white focus:outline-none focus:border-nv-red transition">

                                @if(!empty($searchQuery))
                                    <a href="{{ route('khachhang.dondat', $currentTab !== 'tat-ca' ? ['trang_thai' => $currentTab] : []) }}"
                                       title="Xóa từ khóa"
                                       class="text-[11px] font-medium text-stone-400 hover:text-nv-red absolute right-3.5">
                                        Xóa
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        @foreach($tabs as $key => $tab)
                            @php
                                $isActive = ($currentTab === $key);
                                $queryParams = [];
                                if ($key !== 'tat-ca') {
                                    $queryParams['trang_thai'] = $key;
                                }
                                if (!empty($searchQuery)) {
                                    $queryParams['q'] = $searchQuery;
                                }
                                $tabUrl = route('khachhang.dondat', $queryParams);
                            @endphp

                            <a href="{{ $tabUrl }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-semibold border transition {{ $isActive
                                   ? 'bg-nv-red text-white border-nv-red shadow-sm'
                                   : 'bg-white text-stone-600 border-stone-200/80 hover:border-stone-300 hover:text-gray-900' }}">
                                <span>{{ $tab['label'] }}</span>
                                <span class="{{ $isActive ? 'text-white/90' : 'text-stone-400' }}">({{ $tab['count'] }})</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="mt-5 space-y-4">
                    @forelse($danhSachDon as $don)
                        @php
                            $lich = $don->lich;
                            $choPhanHoi = $don->TrangThaiXacNhanDoi === 'ChoXacNhan'
                                && in_array($don->TrangThai, ['Chờ thanh toán', 'Đã thanh toán', 'Sắp diễn ra'], true);
                            $lichDeXuat = $don->lichDeXuat;
                            $hd = $lich?->hoatDong;
                            $hdv = $lich?->huongDanVien;
                            $trangThaiDon = trim((string) ($don->TrangThai ?? ''));
                            $trangThaiLower = mb_strtolower($trangThaiDon);

                            $coTheDoiHuy = !$choPhanHoi && in_array($don->TrangThai, ['Chờ thanh toán', 'Đã thanh toán', 'Sắp diễn ra']);
                            $coTheXemVe = !$choPhanHoi && in_array($trangThaiLower, ['đã thanh toán', 'sắp diễn ra', 'đã check-in', 'đã checkin'], true);
$coTheDanhGia = in_array($trangThaiLower, ['đã check-in', 'đã checkin'], true);
                            $conDuoi2Ngay = $lich?->NgayDienRa
                                ? \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($lich->NgayDienRa), false) < 2
                                : true;
                            $qua24Gio = $don->ThoiGianDat
                                ? \Carbon\Carbon::parse($don->ThoiGianDat)->diffInHours(now()) >= 24
                                : true;
                            $khongDuocHuy = $conDuoi2Ngay || $qua24Gio;
                            $duocHoanTien = !$qua24Gio && ($don->ThoiGianTT || in_array($don->TrangThai, ['Đã thanh toán', 'Sắp diễn ra']));

                            $thuMap = ['CN', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7'];
                            $ngayText = $lich?->NgayDienRa
                                ? (($thuMap[$lich->NgayDienRa->dayOfWeek] ?? '') . ', ' . $lich->NgayDienRa->format('d/m/Y'))
                                : '';
                            $gioText = $lich?->GioBD ? substr((string) $lich->GioBD, 0, 5) : '';

                            $soNgayConLai = null;
                            if ($lich?->NgayDienRa && in_array($don->TrangThai, ['Đã thanh toán', 'Sắp diễn ra'])) {
                                $diff = now()->startOfDay()->diffInDays($lich->NgayDienRa->copy()->startOfDay(), false);
                                if ($diff > 0) {
                                    $soNgayConLai = 'Còn ' . $diff . ' ngày';
                                } elseif ($diff === 0) {
                                    $soNgayConLai = 'Diễn ra hôm nay';
                                }
                            }

                            $anhRaw = $hd?->HinhAnh
                                ?? $hd?->AnhDaiDien
                                ?? $hd?->AnhBia
                                ?? $hd?->HinhAnhDaiDien
                                ?? null;

                            if ($anhRaw && \Illuminate\Support\Str::startsWith($anhRaw, ['http://', 'https://'])) {
                                $anhUrl = $anhRaw;
                            } elseif ($anhRaw) {
                                $cleanPath = ltrim(str_replace(['public/', 'storage/'], '', $anhRaw), '/');
                                if (!\Illuminate\Support\Str::startsWith($cleanPath, 'hoat-dong/')) {
                                    $cleanPath = 'hoat-dong/' . $cleanPath;
                                }
                                $anhUrl = asset('storage/' . $cleanPath);
                            } else {
                                $anhUrl = null;
                            }
                        @endphp

                        <div class="border rounded-2xl p-5 transition {{ $choPhanHoi ? 'border-red-500 bg-red-50' : 'border-gray-200 hover:border-gray-300' }}">
                            @if($choPhanHoi)
                                <div class="mb-4 rounded-xl border border-red-300 bg-red-50 p-4 text-red-900">
                                    <p class="font-bold">Lịch của bạn đã thay đổi. Bạn có muốn đồng ý với lịch mới không?</p>
                                    @if($lichDeXuat)
                                        <p>{{ $lichDeXuat->NgayDienRa?->format('d/m/Y') }} · {{ substr((string) $lichDeXuat->GioBD, 0, 5) }}</p>
                                        <p>{{ $lichDeXuat->hoatDong?->diaDiem?->TenDD }} · {{ $lichDeXuat->huongDanVien?->TenHDV }}</p>
                                    @endif
                                    @if($lich?->LyDoDoi)
                                        <p>Lý do: {{ $lich->LyDoDoi }}</p>
                                    @endif
                                    <form class="mt-3 flex gap-2" method="POST" action="{{ route('khachhang.phan-hoi-lich', $don->MaDon) }}">
                                        @csrf
                                        <button class="rounded-lg bg-red-700 px-4 py-2 font-semibold text-white" name="phan_hoi" value="dong-y" @disabled(!$lichDeXuat)>Đồng ý</button>
                                        <button class="rounded-lg border border-red-400 bg-white px-4 py-2 font-semibold" name="phan_hoi" value="tu-choi">Từ chối</button>
                                    </form>
                                </div>
                            @endif
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-5">
                                <div class="flex flex-col sm:flex-row items-start gap-4 min-w-0 flex-1">
                                    <div class="w-full sm:w-24 h-24 rounded-xl overflow-hidden bg-stone-100 border border-stone-200/80 shrink-0 flex items-center justify-center">
                                        @if($anhUrl)
                                            <img src="{{ $anhUrl }}"
                                                 alt="{{ $hd?->TenTN ?? 'Trải nghiệm làng nghề' }}"
                                                 class="w-full h-full object-cover"
                                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                            <span class="hidden w-full h-full items-center justify-center text-stone-400 text-xl">
                                                <i class="fa-regular fa-image"></i>
                                            </span>
                                        @else
                                            <span class="text-stone-400 text-xl">
                                                <i class="fa-regular fa-image"></i>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="space-y-1.5 min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2 text-xs">
                                            <span class="px-2.5 py-0.5 rounded-full font-semibold
                                                @if(in_array($don->TrangThai, ['Đã hủy', 'Chờ hoàn tiền', 'Đã hoàn tiền'])) bg-red-50 text-nv-red
                                                @elseif($don->TrangThai === 'Chờ thanh toán') bg-amber-50 text-amber-700
                                                @else bg-emerald-50 text-emerald-700 @endif">
                                                ● {{ $don->TrangThai }}
                                            </span>
                                            <span class="text-stone-400">Mã vé: <strong class="text-stone-600 font-semibold">{{ $don->MaVe ?? ('NV-' . $don->MaDon) }}</strong></span>
                                        </div>

                                        <h3 class="font-bold text-base text-gray-900">{{ $hd?->TenTN ?? 'Hoạt động trải nghiệm' }}</h3>

                                        <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-stone-500">
                                            @if($ngayText || $gioText)
                                                <span class="inline-flex items-center gap-1.5">
                                                    <i class="fa-regular fa-calendar text-stone-400"></i>
                                                    {{ trim($ngayText . ($gioText ? ' ' . $gioText : '')) }}
                                                </span>
                                            @endif
                                            <span class="inline-flex items-center gap-1.5">
                                                <i class="fa-regular fa-user text-stone-400"></i>
                                                {{ $don->SLNguoiLon }} NL{{ $don->SLTreEm > 0 ? ' · ' . $don->SLTreEm . ' TE' : '' }}
                                            </span>
                                            <span class="inline-flex items-center gap-1.5">
                                                <i class="fa-solid fa-location-dot text-stone-400"></i>
                                                {{ $hd?->diaDiem?->TenTinh ?? 'Việt Nam' }}
                                            </span>
                                        </div>

                                        @if($hdv)
                                            <p class="text-xs text-stone-500 flex items-center gap-1.5">
                                                <i class="fa-regular fa-id-badge text-stone-400"></i>
                                                <span>HDV: <strong class="text-stone-700 font-medium">{{ $hdv->TenHDV }}</strong> ({{ $hdv->SDT }})</span>
                                            </p>
                                        @endif

                                        @if($soNgayConLai)
                                            <p class="text-xs text-stone-400 flex items-center gap-1.5">
                                                <i class="fa-regular fa-clock text-stone-400"></i>
                                                <span>{{ $soNgayConLai }}</span>
                                            </p>
                                        @endif

                                        @if($don->hoanTien)
                                            <p class="text-xs text-stone-500 flex items-center gap-1.5 pt-0.5">
                                                <i class="fa-solid fa-rotate-left text-stone-400"></i>
                                                <span>Mã GD hoàn: <strong class="text-stone-700 font-medium">{{ $don->hoanTien->MaGDHoan }}</strong> · {{ number_format($don->hoanTien->SoTienHoan, 0, ',', '.') }}đ</span>
                                            </p>
                                        @endif
                                    </div>
                                </div>

                                <div class="flex flex-row md:flex-col items-center md:items-end justify-between border-t md:border-t-0 pt-3 md:pt-0 border-gray-100 shrink-0 md:min-w-[190px]">
                                    <span class="font-bold text-lg text-nv-red">
                                        {{ number_format($don->TongTien, 0, ',', '.') }}đ
                                    </span>

                                    <div class="flex flex-wrap md:justify-end gap-2 mt-2">
                                        @if($coTheXemVe)
                                            <a href="{{ route('datlich.ve', $don->MaDon) }}"
                                               class="inline-flex items-center gap-1.5 border border-stone-200 hover:border-stone-300 bg-white text-stone-700 px-3 py-1.5 rounded-lg text-xs font-medium transition">
                                                <i class="fa-solid fa-qrcode text-stone-400"></i>
                                                <span>Xem vé QR</span>
                                            </a>
                                        @endif

                                        @if(!$choPhanHoi && $don->TrangThai === 'Chờ thanh toán')
                                            <a href="{{ route('thanhtoan.show', $don->MaDon) }}"
                                               class="inline-flex items-center gap-1.5 bg-nv-red hover:bg-nv-red-dark text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                                                <i class="fa-regular fa-credit-card text-white/85"></i>
                                                <span>Thanh toán tiếp</span>
                                            </a>
                                        @endif

                                        @if($coTheDoiHuy)
                                            @if($conDuoi2Ngay)
                                                <button type="button"
                                                        disabled
                                                        title="Không thể đổi lịch khi còn dưới 2 ngày trước ngày diễn ra"
                                                        class="border border-gray-200 bg-gray-100 text-gray-400 px-3 py-1.5 rounded-lg text-xs font-medium opacity-60 cursor-not-allowed">
                                                    Đổi lịch
                                                </button>
                                            @else
                                                <button type="button" onclick="moModal('modal-doi-{{ $don->MaDon }}')"
                                                        class="border border-stone-200 hover:border-stone-300 text-stone-700 px-3 py-1.5 rounded-lg text-xs font-medium transition">
                                                    Đổi lịch
                                                </button>
                                            @endif

                                            @if($khongDuocHuy)
                                                <button type="button"
                                                        disabled
                                                        title="{{ $conDuoi2Ngay ? 'Không thể hủy khi còn dưới 2 ngày trước ngày diễn ra' : 'Đã quá 24 giờ kể từ lúc đặt lịch' }}"
                                                        class="border border-gray-200 bg-gray-100 text-gray-400 px-3 py-1.5 rounded-lg text-xs font-medium opacity-60 cursor-not-allowed">
                                                    Hủy lịch
                                                </button>
                                            @else
                                                <button type="button" onclick="moModal('modal-huy-{{ $don->MaDon }}')"
                                                        class="border border-red-200/80 hover:border-nv-red text-nv-red px-3 py-1.5 rounded-lg text-xs font-medium transition">
                                                    Hủy lịch
                                                </button>
                                            @endif
                                        @endif

                                        @if($coTheDanhGia)
                                            <button type="button"
                                                    onclick="moModalDanhGia('modal-danhgia-{{ $don->MaDon }}')"
                                                    class="inline-flex items-center gap-1.5 border border-amber-300 bg-amber-50/70 hover:bg-amber-100/70 text-amber-800 px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                                                <i class="fa-regular fa-star text-amber-600"></i>
                                                <span>Viết đánh giá</span>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($coTheDoiHuy)
                        <div id="modal-doi-{{ $don->MaDon }}" class="hidden fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4">
                            <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl relative">
                                <button type="button" onclick="dongModal('modal-doi-{{ $don->MaDon }}')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700">
                                    <i class="fa-solid fa-xmark text-lg"></i>
                                </button>

                                <h3 class="font-serif text-xl font-bold text-gray-900 mb-4">Đổi lịch trải nghiệm</h3>

                                <div class="bg-nv-cream border border-amber-200/80 rounded-xl p-3.5 mb-4 text-xs">
                                    <span class="text-gray-400 uppercase font-semibold block">Ca hiện tại</span>
                                    <strong class="text-sm text-gray-900 block mt-0.5">
                                        {{ $lich?->NgayDienRa ? $lich->NgayDienRa->format('d/m/Y') : '' }} ({{ $lich?->GioBD }})
                                    </strong>
                                    <span class="text-gray-500">HDV: {{ $hdv?->TenHDV ?? 'Đang cập nhật' }}</span>
                                </div>

                                <form action="{{ route('khachhang.doilich', $don->MaDon) }}" method="POST">
                                    @csrf
                                    <label class="block text-xs font-bold text-gray-700 mb-2">Chọn ca mới còn chỗ:</label>

                                    <div class="space-y-2 max-h-56 overflow-y-auto mb-4">
                                        @forelse($lichThayThe[$don->MaDon] ?? [] as $caMoi)
                                            @php $duCho = $caMoi->cho_trong >= ($don->SLNguoiLon + $don->SLTreEm); @endphp
                                            <label class="flex items-center justify-between border rounded-xl p-3 text-xs cursor-pointer {{ $duCho ? 'hover:border-nv-red' : 'opacity-50 bg-gray-50 cursor-not-allowed' }}">
                                                <div class="flex items-center space-x-2.5">
                                                    <input type="radio" name="MaLichMoi" value="{{ $caMoi->MaLich }}" {{ $duCho ? 'required' : 'disabled' }}>
                                                    <div>
                                                        <strong class="text-gray-900">{{ $caMoi->NgayDienRa->format('d/m/Y') }} • {{ $caMoi->GioBD }}</strong>
                                                        <span class="block text-gray-500">HDV: {{ $caMoi->huongDanVien?->TenHDV ?? 'Chưa phân công' }}</span>
                                                    </div>
                                                </div>
                                                <span class="px-2 py-0.5 rounded-full font-semibold {{ $duCho ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-200 text-gray-500' }}">
                                                    {{ $duCho ? 'Còn ' . $caMoi->cho_trong . ' chỗ' : 'Hết chỗ' }}
                                                </span>
                                            </label>
                                        @empty
                                            <p class="text-xs text-gray-500 italic py-3">Hiện chưa có ca nào khác mở đăng ký cho trải nghiệm này.</p>
                                        @endforelse
                                    </div>

                                    <div class="flex justify-end space-x-2.5 pt-3 border-t border-gray-100">
                                        <button type="button" onclick="dongModal('modal-doi-{{ $don->MaDon }}')" class="px-4 py-2 border border-gray-200 rounded-xl text-xs font-semibold">Hủy</button>
                                        <button type="submit" class="px-5 py-2 bg-nv-red hover:bg-nv-red-dark text-white rounded-xl text-xs font-semibold">Xác nhận đổi lịch</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div id="modal-huy-{{ $don->MaDon }}" class="hidden fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4">
                            <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl relative">
                                <button type="button" onclick="dongModal('modal-huy-{{ $don->MaDon }}')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700">
                                    <i class="fa-solid fa-xmark text-lg"></i>
                                </button>

                                <h3 class="font-serif text-xl font-bold text-gray-900 mb-4">Hủy lịch trải nghiệm</h3>

                                <div class="bg-nv-cream rounded-xl p-3.5 mb-4 text-xs space-y-1.5">
                                    <strong class="text-sm text-gray-900 block">{{ $hd?->TenTN }}</strong>
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Tổng tiền đơn:</span>
                                        <strong class="text-gray-900">{{ number_format($don->TongTien, 0, ',', '.') }}đ</strong>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Số tiền dự kiến hoàn:</span>
                                        <strong class="text-nv-red text-sm">
                                            {{ $duocHoanTien ? number_format($don->TongTien, 0, ',', '.') . 'đ' : '0đ' }}
                                        </strong>
                                    </div>
                                </div>

                                <form action="{{ route('khachhang.huylich', $don->MaDon) }}" method="POST" class="space-y-3.5">
                                    @csrf
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Lý do hủy <span class="text-nv-red">*</span></label>
                                        <select name="LyDoHuy" required class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-xs focus:outline-none focus:border-nv-red">
                                            <option value="Thay đổi kế hoạch cá nhân">Thay đổi kế hoạch cá nhân</option>
                                            <option value="Đặt nhầm ngày / số lượng vé">Đặt nhầm ngày / số lượng vé</option>
                                            <option value="Lý do sức khỏe / thời tiết">Lý do sức khỏe / thời tiết</option>
                                            <option value="Lý do khác">Lý do khác</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Mô tả thêm</label>
                                        <textarea name="MoTaThem" rows="2" placeholder="Nhập ghi chú thêm (không bắt buộc)..."
                                                  class="w-full border border-gray-200 rounded-xl px-3 py-2 text-xs focus:outline-none focus:border-nv-red"></textarea>
                                    </div>

                                    <p class="text-[11px] bg-amber-50 text-amber-800 p-3 rounded-xl">
                                        ⚠ Nếu đơn đã thanh toán, trạng thái sẽ chuyển sang <strong>Chờ hoàn tiền</strong> và hệ thống tự động tạo phiếu hoàn tiền để nhân viên xử lý.
                                    </p>

                                    <div class="flex justify-end space-x-2.5 pt-2">
                                        <button type="button" onclick="dongModal('modal-huy-{{ $don->MaDon }}')" class="px-4 py-2 border border-gray-200 rounded-xl text-xs font-semibold">Quay lại</button>
                                        <button type="submit" class="px-5 py-2 bg-nv-red hover:bg-nv-red-dark text-white rounded-xl text-xs font-semibold">Xác nhận hủy lịch</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        @endif

                        @if($coTheDanhGia)
                        <div id="modal-danhgia-{{ $don->MaDon }}"
                             class="nv-modal-backdrop"
                             data-review-modal
                             onclick="dongModalNeuClickNen(event, 'modal-danhgia-{{ $don->MaDon }}')">
                            <div class="nv-review-modal" role="dialog" aria-modal="true">
                                <div class="nv-review-header">
                                    <h3 class="nv-review-title">Đánh giá trải nghiệm</h3>
                                    <button type="button"
                                            class="nv-review-close"
                                            aria-label="Đóng"
                                            onclick="dongModalDanhGia('modal-danhgia-{{ $don->MaDon }}')">
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>
                                </div>

                                <form action="{{ route('khachhang.danhgia', $don->MaDon) }}" method="POST" class="nv-review-body">
                                    @csrf

                                    <div class="nv-review-activity-card">
                                        @if($anhUrl)
                                            <img src="{{ $anhUrl }}" alt="{{ $hd?->TenTN ?? 'Trải nghiệm' }}" class="nv-review-thumb">
                                        @else
                                            <div class="nv-review-thumb-fallback">
                                                <i class="fa-regular fa-image"></i>
                                            </div>
                                        @endif

                                        <div>
                                            <div class="nv-review-activity-title">{{ $hd?->TenTN ?? 'Hoạt động trải nghiệm' }}</div>
                                            <div class="nv-review-activity-meta">
                                                @if($lich?->NgayDienRa)
                                                    Tham gia ngày {{ $lich->NgayDienRa->format('d/m/Y') }}
                                                @endif
                                                @if($hdv?->TenHDV)
                                                    {{ $lich?->NgayDienRa ? ' · ' : '' }}HDV {{ $hdv->TenHDV }}
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="nv-rating-box">
                                        <div class="nv-rating-prompt">Bạn cảm thấy trải nghiệm thế nào?</div>
                                        <input type="hidden" name="SoSao" value="5" data-star-input>

                                        <div class="nv-stars-group" data-stars-group>
                                            @for($s = 1; $s <= 5; $s++)
                                                <button type="button"
                                                        class="nv-star-btn {{ $s <= 5 ? 'is-active' : '' }}"
                                                        data-star-value="{{ $s }}"
                                                        aria-label="{{ $s }} sao"
                                                        onclick="chonSoSao(this, {{ $s }})">
                                                    <i class="fa-solid fa-star"></i>
                                                </button>
                                            @endfor
                                        </div>

                                        <div class="nv-rating-label" data-rating-label>Tuyệt vời</div>
                                    </div>

                                    <div>
                                        <label class="nv-field-label">Nội dung đánh giá</label>
                                        <textarea name="NoiDung"
                                                  maxlength="1000"
                                                  required
                                                  placeholder="Chia sẻ cảm nhận của bạn về nghệ nhân, hướng dẫn viên và hoạt động..."
                                                  class="nv-review-textarea"
                                                  oninput="capNhatBoDemDanhGia(this)"></textarea>
                                        <div class="nv-review-counter" data-char-counter>0/1000</div>
                                    </div>

                                    <div class="nv-review-note">
                                        <i class="fa-solid fa-circle-info"></i>
                                        <span>Đánh giá sẽ hiển thị công khai sau khi được Nét Việt kiểm duyệt</span>
                                    </div>

                                    <div class="nv-review-footer">
                                        <button type="button"
                                                class="nv-btn-secondary"
                                                onclick="dongModalDanhGia('modal-danhgia-{{ $don->MaDon }}')">
                                            Để sau
                                        </button>
                                        <button type="submit" class="nv-btn-submit">
                                            <i class="fa-solid fa-paper-plane"></i>
                                            <span>Gửi đánh giá</span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        @endif

                    @empty
                        <div class="text-center py-12 text-sm text-gray-500">
                            Bạn chưa có đơn đặt lịch nào trong mục này.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/review-modal.js') }}"></script>
@endpush
