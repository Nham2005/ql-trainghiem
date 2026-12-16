@extends('giao-dien.khach-hang')

@section('title', 'Nét Việt - Trải nghiệm làng nghề truyền thống')

@section('content')

<!-- ================= 1. HERO BANNER + FORM TÌM KIẾM ================= -->
<section class="relative overflow-hidden text-white py-14 md:py-24"
         style="background: url('{{ asset('css/trong-dong.svg') }}') no-repeat right -110px center / 620px 620px, linear-gradient(to right, #5A1214, #8B1E1E, #4A0E10);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <span class="inline-block text-nv-gold text-xs font-semibold tracking-widest uppercase mb-3">
                ✦ Khám phá di sản văn hóa Việt
            </span>
            <h1 class="font-serif text-3xl sm:text-4xl md:text-5xl font-bold leading-tight mb-4">
                Chạm vào nét Việt – <br>

                <span class="md:whitespace-nowrap">
                    <span class="text-nv-gold italic font-normal">Trải nghiệm làng nghề</span> truyền thống
                </span>
            </h1>
            <p class="text-sm sm:text-base text-white/80 mb-8 leading-relaxed">
                Tự tay nặn gốm, in tranh, dệt lụa cùng nghệ nhân địa phương tại các làng nghề trăm năm tuổi trên khắp Việt Nam.
            </p>
        </div>

        <!-- Form tìm kiếm thật gửi về trang chủ -->
        <form action="{{ route('home') }}#trai-nghiem" method="GET" class="bg-white rounded-2xl p-3 sm:p-4 shadow-xl text-gray-800 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 items-center">
            <div class="px-3 py-2 border-b sm:border-b-0 sm:border-r border-gray-200">
                <label class="block text-[11px] font-semibold text-gray-400 uppercase">Địa điểm</label>
                <input type="text" name="dia_diem" value="{{ request('dia_diem') }}" placeholder="Hà Nội, Huế, Hội An..." class="w-full text-sm font-medium focus:outline-none mt-0.5">
            </div>
            <div class="px-3 py-2 border-b lg:border-b-0 lg:border-r border-gray-200">
                <label class="block text-[11px] font-semibold text-gray-400 uppercase">Danh mục</label>
                <select name="danh_muc" class="w-full text-sm font-medium focus:outline-none mt-0.5 bg-transparent">
                    <option value="">Tất cả làng nghề</option>
                    @foreach($danhMucs as $dm)
                        <option value="{{ $dm->MaDM }}" {{ request('danh_muc') == $dm->MaDM ? 'selected' : '' }}>
                            {{ $dm->TenDM }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="px-3 py-2 border-b sm:border-b-0 sm:border-r border-gray-200">
                <label class="block text-[11px] font-semibold text-gray-400 uppercase">Ngày tham gia</label>
                <input type="date" name="ngay" value="{{ request('ngay') }}" class="w-full text-sm font-medium focus:outline-none mt-0.5">
            </div>
            <div class="px-1">
                <button type="submit" class="w-full bg-nv-gold hover:bg-amber-500 text-nv-red-dark font-bold py-3.5 px-6 rounded-xl transition flex items-center justify-center space-x-2 shadow">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span>Tìm trải nghiệm</span>
                </button>
            </div>
        </form>
    </div>
</section>

<!-- ================= 2. DANH MỤC TRẢI NGHIỆM TRÒN ================= -->
<section class="py-10 bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-3 sm:grid-cols-6 gap-4 sm:gap-6 text-center">
            @php
                $icons = ['fa-jar', 'fa-palette', 'fa-scissors', 'fa-shirt', 'fa-utensils', 'fa-drum'];
            @endphp

            @forelse($danhMucs as $index => $dm)
                <a href="{{ route('home', ['danh_muc' => $dm->MaDM]) }}#trai-nghiem" class="group flex flex-col items-center">
                    <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full flex items-center justify-center mb-2.5 transition shadow-sm
                        {{ request('danh_muc') == $dm->MaDM ? 'bg-nv-red text-white' : 'bg-nv-cream border border-amber-200/70 text-nv-red group-hover:bg-nv-red group-hover:text-white' }}">
                        <i class="fa-solid {{ $icons[$index % count($icons)] }} text-lg sm:text-xl"></i>
                    </div>
                    <span class="text-xs sm:text-sm font-semibold text-gray-800 group-hover:text-nv-red">{{ $dm->TenDM }}</span>
                    <span class="text-[11px] text-gray-400 mt-0.5">{{ $dm->hoat_dongs_count }} trải nghiệm</span>
                </a>
            @empty
                <p class="col-span-6 text-xs text-gray-400">Chưa có dữ liệu danh mục trong bảng dm_trai_nghiem.</p>
            @endforelse
        </div>
    </div>
</section>

<!-- ================= 3. TRẢI NGHIỆM NỔI BẬT (DỮ LIỆU THẬT TỪ HDTraiNghiem) ================= -->
<section id="trai-nghiem" class="py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
            <div>
                <span class="text-xs font-bold text-nv-gold uppercase tracking-wider">✦ Được yêu thích nhất</span>
                <h2 class="font-serif text-2xl sm:text-3xl font-bold text-gray-900 mt-1">Trải nghiệm nổi bật</h2>
            </div>
            @if(request()->hasAny(['danh_muc', 'dia_diem']))
                <a href="{{ route('home') }}#trai-nghiem" class="text-xs font-semibold text-nv-red hover:underline">
                    ✕ Xóa bộ lọc (Xem tất cả)
                </a>
            @endif
        </div>

        @php
            $khachHienTai = \Illuminate\Support\Facades\Auth::guard('web')->user();
            $daDangNhap = $khachHienTai !== null;
            $userKey = $daDangNhap ? ($khachHienTai->MaKH ?? $khachHienTai->id ?? 'user') : 'guest';
        @endphp

        <div id="featuredGrid"
             data-logged-in="{{ $daDangNhap ? '1' : '0' }}"
             data-user-key="{{ $userKey }}"
             class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($traiNghiems as $index => $tn)
                @php
                    $diemTB = $tn->danhGias->avg('SoSao') ? number_format($tn->danhGias->avg('SoSao'), 1) : '5.0';
                    $soDanhGia = $tn->danhGias->count();
                @endphp
                <div data-exp-id="{{ $tn->MaTN }}"
                     data-original-order="{{ $index }}"
                     class="featured-exp-card bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition overflow-hidden flex flex-col">
                    <!-- Ảnh hoạt động -->
                    <div class="relative h-44 bg-gradient-to-br from-amber-100 to-orange-200 flex items-center justify-center overflow-hidden">
                        @if($tn->HinhAnh)
                            <img src="{{ asset('storage/' . $tn->HinhAnh) }}" alt="{{ $tn->TenTN }}" class="w-full h-full object-cover"
                                 onerror="this.style.display='none'">
                        @endif
                        <span class="absolute top-3 left-3 bg-white/90 text-nv-red text-[11px] font-semibold px-2.5 py-1 rounded-full">
                            {{ $tn->danhMuc?->TenDM ?? 'Làng nghề' }}
                        </span>
                        <button type="button"
                                onclick="return xuLyYeuThich(event, '{{ $tn->MaTN }}')"
                                data-exp-id="{{ $tn->MaTN }}"
                                class="btn-fav-heart absolute top-3 right-3 w-7 h-7 rounded-full bg-white/85 hover:bg-white text-gray-500 hover:text-nv-red flex items-center justify-center transition">
                            <i class="fa-regular fa-heart text-xs"></i>
                        </button>
                    </div>

                    <!-- Nội dung thẻ -->
                    <div class="p-4 flex-grow flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-gray-900 text-sm line-clamp-2 hover:text-nv-red transition">
                                <a href="{{ route('trainghiem.chitiet', $tn->MaTN) }}">{{ $tn->TenTN }}</a>
                            </h3>
                            <p class="text-xs text-gray-500 mt-2 flex items-center">
                                <i class="fa-solid fa-location-dot text-nv-red mr-1.5"></i>
                                {{ $tn->diaDiem ? ($tn->diaDiem->TenDD . ', ' . $tn->diaDiem->TenTinh) : 'Việt Nam' }}
                            </p>
                            <div class="flex items-center justify-between text-xs text-gray-500 mt-1.5">
                                <span><i class="fa-regular fa-clock mr-1"></i> {{ $tn->ThoiLuong ?? '3 giờ' }}</span>
                                <span class="text-amber-500 font-semibold">
                                    <i class="fa-solid fa-star mr-0.5"></i> {{ $diemTB }} ({{ $soDanhGia }})
                                </span>
                            </div>
                        </div>

                        <div class="pt-3 mt-3 border-t border-gray-100 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] text-gray-400 block">Giá người lớn</span>
                                <span class="text-nv-red font-bold text-sm">
                                    {{ number_format($tn->GiaNguoiLon, 0, ',', '.') }}đ
                                </span>
                            </div>
                            <a href="{{ route('datlich.create', $tn->MaTN) }}"
                               onclick="return yeuCauDangNhap(event, 'đặt lịch trải nghiệm này')"
                               class="bg-nv-red hover:bg-nv-red-dark text-white text-xs font-semibold px-3.5 py-2 rounded-lg transition">
                                Đặt ngay
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-4 bg-white rounded-2xl p-8 text-center text-sm text-gray-500 border border-gray-100">
                    Không tìm thấy hoạt động trải nghiệm phù hợp. Hãy kiểm tra dữ liệu trong bảng <code>hd_trai_nghiem</code>.
                </div>
            @endforelse
        </div>
    </div>
</section>

<script>
(function () {
    function getGrid() {
        return document.getElementById('featuredGrid');
    }

    function getStorageKey(grid) {
        return 'nv_yeu_thich_' + (grid?.dataset.userKey || 'guest');
    }

    function getLikedIds(grid) {
        if (!grid || grid.dataset.loggedIn !== '1') return [];
        try {
            return JSON.parse(localStorage.getItem(getStorageKey(grid)) || '[]').map(String);
        } catch (e) {
            return [];
        }
    }

    function saveLikedIds(grid, ids) {
        if (!grid || grid.dataset.loggedIn !== '1') return;
        localStorage.setItem(getStorageKey(grid), JSON.stringify(ids));
    }

    function sapXepVaCapNhatTim() {
        const grid = getGrid();
        if (!grid) return;

        const likedIds = getLikedIds(grid);
        const cards = Array.from(grid.querySelectorAll('.featured-exp-card'));

        cards.forEach(card => {
            const id = String(card.dataset.expId);
            const btn = card.querySelector('.btn-fav-heart');
            const icon = btn ? btn.querySelector('i') : null;
            const daThich = likedIds.includes(id);

            if (btn && icon) {
                btn.classList.toggle('text-nv-red', daThich);
                btn.classList.toggle('text-gray-500', !daThich);
                icon.classList.toggle('fa-solid', daThich);
                icon.classList.toggle('fa-regular', !daThich);
            }
        });

        cards.sort((a, b) => {
            const idA = String(a.dataset.expId);
            const idB = String(b.dataset.expId);
            const idxA = likedIds.indexOf(idA);
            const idxB = likedIds.indexOf(idB);

            const likedA = idxA !== -1;
            const likedB = idxB !== -1;

            if (likedA && !likedB) return -1;
            if (!likedA && likedB) return 1;
            if (likedA && likedB) return idxB - idxA; // Thẻ vừa thả tim gần nhất lên vị trí đầu tiên

            return Number(a.dataset.originalOrder) - Number(b.dataset.originalOrder);
        });

        cards.forEach(card => grid.appendChild(card));
    }

    window.xuLyYeuThich = function (event, maTN) {
        // Nếu chưa đăng nhập -> gọi luôn popup có sẵn của hệ thống và dừng lại
        if (typeof yeuCauDangNhap === 'function' && !yeuCauDangNhap(event, 'lưu trải nghiệm yêu thích')) {
            return false;
        }

        event.preventDefault();
        const grid = getGrid();
        if (!grid || grid.dataset.loggedIn !== '1') return false;

        const id = String(maTN);
        let likedIds = getLikedIds(grid);

        if (likedIds.includes(id)) {
            likedIds = likedIds.filter(item => item !== id);
        } else {
            likedIds.push(id);
        }

        saveLikedIds(grid, likedIds);
        sapXepVaCapNhatTim();
        return false;
    };

    document.addEventListener('DOMContentLoaded', sapXepVaCapNhatTim);
    window.addEventListener('pageshow', sapXepVaCapNhatTim);
})();
</script>
<!-- ================= 4. KHÁM PHÁ THEO VÙNG MIỀN ================= -->
<section id="vung-mien" class="py-12 bg-nv-cream-dark">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <span class="text-xs font-bold text-nv-gold uppercase tracking-wider">✦ Hành trình di sản</span>
            <h2 class="font-serif text-2xl sm:text-3xl font-bold text-gray-900 mt-1">Khám phá theo vùng miền</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @php
                $bgColors = [
                    'from-black/80 via-nv-red to-red-700',
                    'from-black/80 via-amber-800 to-yellow-600',
                    'from-black/80 via-orange-800 to-amber-600',
                    'from-black/80 via-emerald-900 to-green-700',
                    'from-black/80 via-blue-900 to-sky-700',
                ];
            @endphp

            @foreach($diaDiems as $idx => $dd)
                <a href="{{ route('home', ['dia_diem' => $dd->TenTinh]) }}#trai-nghiem"
                    class="group relative h-44 rounded-2xl overflow-hidden bg-gradient-to-t {{ $bgColors[$idx % count($bgColors)] }} p-6 flex flex-col justify-end text-white shadow">
                    @if($dd->HinhAnh)
                        <img src="{{ asset('storage/' . $dd->HinhAnh) }}"
                            alt="{{ $dd->TenTinh }}"
                            class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-300"
                            onerror="this.style.display='none'">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
                    @endif

                    <div class="relative z-10">
                        <h3 class="font-serif text-xl font-bold group-hover:text-nv-gold transition">{{ $dd->TenTinh }}</h3>
                        <p class="text-xs text-white/80 mt-1">{{ $dd->TenDD }} • {{ $dd->hoat_dongs_count }} trải nghiệm</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- ================= 5. CAM KẾT CHẤT LƯỢNG ================= -->
<section class="py-12 md:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <span class="text-xs font-bold text-nv-gold uppercase tracking-wider">✦ Cam kết chất lượng</span>
            <h2 class="font-serif text-2xl sm:text-3xl font-bold text-gray-900 mt-1">Trải nghiệm trọn vẹn cùng Nét Việt</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="border border-gray-100 border-t-4 border-t-nv-red rounded-xl p-5 shadow-sm">
                <div class="w-10 h-10 rounded-lg bg-red-50 text-nv-red flex items-center justify-center mb-3">
                    <i class="fa-solid fa-award"></i>
                </div>
                <h3 class="font-bold text-sm text-gray-900 mb-1.5">Nghệ nhân bản địa</h3>
                <p class="text-xs text-gray-500 leading-relaxed">Học hỏi trực tiếp từ các nghệ nhân tâm huyết gắn bó với nghề truyền thống.</p>
            </div>
            <div class="border border-gray-100 border-t-4 border-t-nv-red rounded-xl p-5 shadow-sm">
                <div class="w-10 h-10 rounded-lg bg-red-50 text-nv-red flex items-center justify-center mb-3">
                    <i class="fa-solid fa-qrcode"></i>
                </div>
                <h3 class="font-bold text-sm text-gray-900 mb-1.5">Đặt nhanh – mã QR</h3>
                <p class="text-xs text-gray-500 leading-relaxed">Nhận mã xác nhận ngay sau khi đặt lịch, thủ tục nhanh gọn tại điểm hẹn.</p>
            </div>
            <div class="border border-gray-100 border-t-4 border-t-nv-red rounded-xl p-5 shadow-sm">
                <div class="w-10 h-10 rounded-lg bg-red-50 text-nv-red flex items-center justify-center mb-3">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>
                <h3 class="font-bold text-sm text-gray-900 mb-1.5">Hủy linh hoạt</h3>
                <p class="text-xs text-gray-500 leading-relaxed">Hỗ trợ đổi lịch hoặc hoàn tiền theo quy định trước giờ khởi hành.</p>
            </div>
            <div class="border border-gray-100 border-t-4 border-t-nv-red rounded-xl p-5 shadow-sm">
                <div class="w-10 h-10 rounded-lg bg-red-50 text-nv-red flex items-center justify-center mb-3">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h3 class="font-bold text-sm text-gray-900 mb-1.5">Thanh toán an toàn</h3>
                <p class="text-xs text-gray-500 leading-relaxed">Bảo mật thông tin tài khoản và giao dịch của khách hàng.</p>
            </div>
        </div>
    </div>
</section>

<!-- ================= 6. ĐÁNH GIÁ KHÁCH HÀNG ================= -->
<section class="py-14 bg-nv-red text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <span class="text-xs font-bold text-nv-gold uppercase tracking-wider">✦ Khách hàng nói gì</span>
            <h2 class="font-serif text-2xl sm:text-3xl font-bold mt-1">Những trải nghiệm đáng nhớ</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($danhGias as $dg)
                <div class="bg-white text-gray-800 rounded-2xl p-6 shadow-md">
                    <div class="text-amber-400 text-xs mb-3">
                        @for($i = 1; $i <= 5; $i++)
                            {{ $i <= $dg->SoSao ? '★' : '☆' }}
                        @endfor
                    </div>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-4">
                        “{{ $dg->NoiDung }}”
                    </p>
                    <div class="flex items-center space-x-3 pt-3 border-t border-gray-100">
                        <div class="w-9 h-9 rounded-full bg-nv-red text-white font-bold text-xs flex items-center justify-center">
                            {{ mb_substr($dg->khachHang?->HoTen ?? 'K', 0, 1) }}
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-900">{{ $dg->khachHang?->HoTen ?? 'Khách hàng' }}</p>
                            <p class="text-[11px] text-gray-400">{{ $dg->hoatDong?->TenTN ?? 'Trải nghiệm văn hóa' }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <p class="col-span-3 text-xs text-white/80">Chưa có đánh giá nào từ khách hàng.</p>
            @endforelse
        </div>
    </div>
</section>

<!-- ================= 7. CÂU CHUYỆN LÀNG NGHỀ & BANNER MÃ GIẢM GIÁ ================= -->
<section id="tin-tuc" class="py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <span class="text-xs font-bold text-nv-gold uppercase tracking-wider">✦ Góc văn hóa</span>
            <h2 class="font-serif text-2xl sm:text-3xl font-bold text-gray-900 mt-1">Câu chuyện làng nghề</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            @forelse($tinTucs as $tt)
                <article class="bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm">
                    <div class="h-44 bg-gradient-to-tr from-nv-red-dark to-nv-red flex items-center justify-center text-nv-gold overflow-hidden">
                        @if($tt->HinhAnh)
                            <img src="{{ asset('storage/' . $tt->HinhAnh) }}" alt="{{ $tt->TenTT }}" class="w-full h-full object-cover"
                                 onerror="this.style.display='none'">
                        @else
                            <i class="fa-solid fa-dharmachakra text-5xl opacity-60"></i>
                        @endif
                    </div>
                    <div class="p-5">
                        <span class="text-[11px] text-nv-gold font-semibold">
                            {{ $tt->danhMuc?->TenDM ?? 'Tin tức' }} • {{ $tt->NgayTao ? $tt->NgayTao->format('d/m/Y') : '' }}
                        </span>
                        <h3 class="font-bold text-sm text-gray-900 mt-1 mb-2 line-clamp-2">{{ $tt->TenTT }}</h3>
                        <p class="text-xs text-gray-500 line-clamp-2 mb-3">{{ strip_tags($tt->NoiDung) }}</p>
                        <a href="{{ route('tintuc.chitiet', $tt->MaTT) }}" class="text-xs font-semibold text-nv-red hover:underline">Đọc tiếp →</a>
                    </div>
                </article>
            @empty
                <p class="col-span-3 text-xs text-gray-400">Chưa có bài viết tin tức nào.</p>
            @endforelse
        </div>

        <!-- Banner Khuyến mãi -->
        @if($khuyenMai)
        <div class="bg-[#FDF3E1] border border-amber-200 rounded-2xl p-6 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 rounded-xl bg-nv-red text-white flex items-center justify-center shrink-0 text-xl">
                    <i class="fa-solid fa-ticket"></i>
                </div>
                <div>
                    <h3 class="font-bold text-base sm:text-lg text-gray-900">{{ $khuyenMai->TenKM }}</h3>
                    <p class="text-xs text-gray-600">
                        Đơn tối thiểu {{ number_format($khuyenMai->DonToiThieu, 0, ',', '.') }}đ
                    </p>
                </div>
            </div>
            <div class="flex items-center space-x-3 w-full md:w-auto justify-end">
                <span class="bg-white border border-dashed border-nv-red text-nv-red font-mono font-bold text-xs px-4 py-2.5 rounded-lg">
                    {{ $khuyenMai->MaCode }}
                </span>
                <a href="{{ route('customer.dashboard') }}"
                   onclick="return yeuCauDangNhap(event, 'nhận mã ưu đãi {{ $khuyenMai->MaCode }}')"
                   class="bg-nv-red hover:bg-nv-red-dark text-white text-xs font-semibold px-5 py-2.5 rounded-lg transition shrink-0">
                    Nhận ưu đãi
                </a>
            </div>
        </div>
        @endif
    </div>
</section>

<div id="authPromptModal" class="nv-modal-backdrop" style="display: none;">
    <div class="nv-modal-box">
        <button type="button" class="nv-modal-close" id="closeAuthModal" aria-label="Đóng">&times;</button>

        <div style="text-align: center; margin-bottom: 16px;">
            <span style="display: inline-flex; width: 42px; height: 42px; border-radius: 50%; background: #9E1B1B; color: #FDE68A; font-family: Georgia, serif; font-weight: bold; align-items: center; justify-content: center; margin-bottom: 8px;">NV</span>
            <h3 style="margin: 0; font-family: Georgia, serif; font-size: 20px; color: #1C1917;">Lưu trải nghiệm yêu thích</h3>
            <p style="margin: 6px 0 0; font-size: 13.5px; color: #78716C;">Vui lòng đăng nhập hoặc tạo tài khoản để lưu và ghim trải nghiệm lên đầu.</p>
        </div>

        <div class="nv-modal-tabs">
            <button type="button" class="nv-tab-btn is-active" data-tab="loginTab">Đăng nhập</button>
            <button type="button" class="nv-tab-btn" data-tab="registerTab">Đăng ký</button>
        </div>

        {{-- Tab Đăng nhập --}}
        <form id="loginTab" method="POST" action="{{ Route::has('login') ? route('login') : url('/dang-nhap') }}" class="nv-tab-pane is-active">
            @csrf
            <div class="nv-field">
                <label>Email</label>
                <input type="email" name="Email" required placeholder="nhapemail@gmail.com">
            </div>
            <div class="nv-field">
                <label>Mật khẩu</label>
                <input type="password" name="MatKhau" required placeholder="••••••••">
            </div>
            <button type="submit" class="nv-submit-btn">Đăng nhập ngay</button>
        </form>

        {{-- Tab Đăng ký --}}
        <form id="registerTab" method="POST" action="{{ Route::has('register') ? route('register') : url('/dang-ky') }}" class="nv-tab-pane">
            @csrf
            <div class="nv-field">
                <label>Họ và tên</label>
                <input type="text" name="HoTen" required placeholder="Nguyễn Văn A">
            </div>
            <div class="nv-field">
                <label>Email</label>
                <input type="email" name="Email" required placeholder="nhapemail@gmail.com">
            </div>
            <div class="nv-field">
                <label>Số điện thoại</label>
                <input type="text" name="SDT" required placeholder="09xx xxx xxx">
            </div>
            <div class="nv-field">
                <label>Mật khẩu</label>
                <input type="password" name="MatKhau" required placeholder="Tối thiểu 6 ký tự">
            </div>
            <button type="submit" class="nv-submit-btn">Tạo tài khoản</button>
        </form>
    </div>
</div>
@endsection
<script src="{{ asset('js/yeu-thich-trai-nghiem.js') }}" defer></script>