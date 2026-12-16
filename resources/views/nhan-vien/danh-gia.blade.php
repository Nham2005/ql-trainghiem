@extends('giao-dien.nhan-vien')

@section('title', 'Quản lý đánh giá khách hàng')

@push('styles')
<style>
    .dg-bo-loc { display: flex; flex-wrap: wrap; gap: 12px; justify-content: space-between; align-items: center; padding: 18px 20px 14px; border-bottom: 1px solid #f0e6de; }
    .dg-tabs { display: flex; flex-wrap: wrap; gap: 8px; }
    .dg-tab { padding: 7px 14px; border-radius: 999px; font-size: 13px; font-weight: 600; text-decoration: none; color: #5c4b45; background: #f6efe9; border: 1px solid #eadcd1; transition: .15s; }
    .dg-tab:hover { border-color: #b3141b; color: #b3141b; }
    .dg-tab.is-active { background: #7f0e12; color: #fff; border-color: #7f0e12; }

    .dg-sap-xep { display: flex; align-items: center; gap: 8px; font-size: 13px; color: #6e5d56; }
    .dg-sap-xep select { padding: 7px 12px; border: 1px solid #dfd2c7; border-radius: 10px; font-size: 13.5px; font-family: inherit; color: #2d221e; background: #fff; cursor: pointer; }
    .dg-sap-xep select:focus { outline: none; border-color: #7f0e12; }

    /* Bảng kéo sát 2 mép khung card để thanh thead phủ hết chiều rộng */
    .dg-card-body { padding: 0 0 18px; }
    .dg-card-body .table-wrap { width: 100%; overflow-x: auto; }
    .dg-card-body .table { width: 100%; border-collapse: collapse; }
    .dg-card-body .table th:first-child,
    .dg-card-body .table td:first-child { padding-left: 20px; }
    .dg-card-body .table th:last-child,
    .dg-card-body .table td:last-child { padding-right: 20px; }

    .dg-phan-hoi-box { margin-top: 8px; padding: 8px 12px; background: #fbf6f1; border-left: 3px solid #d4a017; border-radius: 6px; font-size: 13px; color: #4a3b35; }
    .dg-phan-hoi-box small { display: block; color: #8c7a72; margin-top: 3px; font-size: 11.5px; }

    /* Các nút thao tác xếp gọn và có kích thước bằng nhau */
    .dg-actions { display: flex; flex-direction: column; gap: 6px; align-items: flex-start; }
    .dg-actions form { margin: 0; }
    .dg-btn-action { width: 118px; height: 32px; padding: 0 10px; font-size: 12.5px; font-weight: 600; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; white-space: nowrap; box-sizing: border-box; cursor: pointer; transition: .15s; }

    .btn-phan-hoi { background: #d4a017; color: #fff; border: 1px solid #c29010; }
    .btn-phan-hoi:hover { background: #b8890e; }
    .btn-phan-hoi.da-co { background: #fff8e6; color: #9a6e05; border: 1px solid #e6c667; }
    .btn-phan-hoi.da-co:hover { background: #faecc3; }

    /* Thanh phân trang */
    .dg-phan-trang { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; padding: 16px 20px 0; border-top: 1px solid #f0e6de; margin-top: 4px; font-size: 13px; color: #7a6a64; }
    .dg-trang-list { display: flex; align-items: center; gap: 6px; }
    .dg-trang-btn { display: inline-flex; align-items: center; justify-content: center; min-width: 34px; height: 34px; padding: 0 10px; border-radius: 8px; border: 1px solid #e5d8ce; background: #fff; color: #4a3b35; font-weight: 600; text-decoration: none; transition: .15s; }
    .dg-trang-btn:hover { border-color: #7f0e12; color: #7f0e12; }
    .dg-trang-btn.is-active { background: #7f0e12; border-color: #7f0e12; color: #fff; }
    .dg-trang-btn.is-disabled { opacity: .45; pointer-events: none; background: #f8f3ef; }

    .dg-modal-body { display: grid; gap: 12px; margin: 14px 0; }
    .dg-quote { background: #fbf6f1; border: 1px solid #eadcd1; border-radius: 10px; padding: 10px 12px; font-size: 13px; color: #4a3b35; }
    .dg-textarea { width: 100%; min-height: 110px; padding: 10px 12px; border: 1px solid #d8c8bc; border-radius: 10px; font-family: inherit; font-size: 14px; resize: vertical; }
    .dg-textarea:focus { outline: none; border-color: #7f0e12; }
    .dg-loi { color: #b3141b; font-size: 13px; font-weight: 500; margin-top: 4px; }
</style>
@endpush

@section('content')
    <div class="page-head">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('employee.dashboard') }}">Nhân viên</a><span>›</span><span class="hien-tai">Đánh giá khách hàng</span>
            </div>
            <h1>Quản lý đánh giá khách hàng</h1>
        </div>
    </div>

    {{-- 4 thẻ thống kê nhanh --}}
    <div class="stats bon">
        <div class="stat">
            <div>
                <div class="stat-label">Tổng đánh giá</div>
                <div class="stat-value">{{ $dem['tat_ca'] }}</div>
                <div class="xu-huong">Tất cả trải nghiệm</div>
            </div>
            <span class="stat-icon xanh">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'don'])</span>
        </div>
        <div class="stat">
            <div>
                <div class="stat-label">Chờ duyệt</div>
                <div class="stat-value">{{ $dem['cho_duyet'] }}</div>
                <div class="xu-huong">Ưu tiên kiểm duyệt</div>
            </div>
            <span class="stat-icon vang">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'canh-bao'])</span>
        </div>
        <div class="stat">
            <div>
                <div class="stat-label">Đang hiển thị</div>
                <div class="stat-value">{{ $dem['hien_thi'] }}</div>
                <div class="xu-huong">Công khai &amp; có thể phản hồi</div>
            </div>
            <span class="stat-icon xanh">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'ok'])</span>
        </div>
        <div class="stat">
            <div>
                <div class="stat-label">Đã ẩn</div>
                <div class="stat-value">{{ $dem['an'] }}</div>
                <div class="xu-huong">Nội dung không phù hợp</div>
            </div>
            <span class="stat-icon do">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'huy'])</span>
        </div>
    </div>

    <section class="card" style="padding: 0;">
        {{-- Thanh lọc trạng thái & sắp xếp thời gian --}}
        <div class="dg-bo-loc">
            <div class="dg-tabs">
                <a href="{{ route('nhanvien.danhgia.index', ['sap_xep' => $sapXep]) }}"
                   @class(['dg-tab', 'is-active' => $trangThai === 'tat-ca'])>
                    Tất cả ({{ $dem['tat_ca'] }})
                </a>
                <a href="{{ route('nhanvien.danhgia.index', ['trang_thai' => 'Chờ duyệt', 'sap_xep' => $sapXep]) }}"
                   @class(['dg-tab', 'is-active' => $trangThai === 'Chờ duyệt'])>
                    Chờ duyệt ({{ $dem['cho_duyet'] }})
                </a>
                <a href="{{ route('nhanvien.danhgia.index', ['trang_thai' => 'Hiển thị', 'sap_xep' => $sapXep]) }}"
                   @class(['dg-tab', 'is-active' => $trangThai === 'Hiển thị'])>
                    Hiển thị ({{ $dem['hien_thi'] }})
                </a>
                <a href="{{ route('nhanvien.danhgia.index', ['trang_thai' => 'Ẩn', 'sap_xep' => $sapXep]) }}"
                   @class(['dg-tab', 'is-active' => $trangThai === 'Ẩn'])>
                    Ẩn ({{ $dem['an'] }})
                </a>
            </div>

            <form class="dg-sap-xep" method="GET" action="{{ route('nhanvien.danhgia.index') }}">
                @if ($trangThai !== 'tat-ca')
                    <input type="hidden" name="trang_thai" value="{{ $trangThai }}">
                @endif
                <label for="sap-xep">Sắp xếp:</label>
                <select id="sap-xep" name="sap_xep" onchange="this.form.submit()">
                    <option value="mac-dinh" {{ $sapXep === 'mac-dinh' ? 'selected' : '' }}>Mặc định (Chờ duyệt lên đầu)</option>
                    <option value="moi-nhat" {{ $sapXep === 'moi-nhat' ? 'selected' : '' }}>Thời gian: Mới nhất → Cũ nhất</option>
                    <option value="cu-nhat"  {{ $sapXep === 'cu-nhat'  ? 'selected' : '' }}>Thời gian: Cũ nhất → Mới nhất</option>
                </select>
            </form>
        </div>

        <div class="dg-card-body">
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 56px;">STT</th>
                            <th>Khách hàng</th>
                            <th>Trải nghiệm</th>
                            <th>Số sao</th>
                            <th style="width: 33%;">Nội dung &amp; Phản hồi</th>
                            <th>Ngày gửi</th>
                            <th>Trạng thái</th>
                            <th style="width: 140px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($danhGias as $dg)
                            <tr>
                                <td class="so">{{ $danhGias->firstItem() + $loop->index }}</td>
                                <td><strong>{{ $dg->khachHang?->HoTen ?? 'Khách hàng' }}</strong></td>
                                <td>{{ $dg->hoatDong?->TenTN ?? 'Trải nghiệm' }}</td>
                                <td class="so" style="color: #d4a017; white-space: nowrap;">
                                    {{ str_repeat('★', (int) $dg->SoSao) }}{{ str_repeat('☆', 5 - (int) $dg->SoSao) }}
                                </td>
                                <td>
                                    <div>{{ $dg->NoiDung ?: 'Khách hàng không để lại lời nhận xét.' }}</div>
                                    @if ($dg->NoiDungPH)
                                        <div class="dg-phan-hoi-box">
                                            <strong>Phản hồi của Nét Việt:</strong> {{ $dg->NoiDungPH }}
                                            <small>
                                                {{ $dg->nhanVien?->HoTen ?? 'Nhân viên' }}
                                                @if ($dg->TGPhanHoi) · {{ $dg->TGPhanHoi->format('d/m/Y H:i') }} @endif
                                            </small>
                                        </div>
                                    @endif
                                </td>
                                <td class="so">{{ $dg->TGDanhGia?->format('d/m/Y H:i') }}</td>
                                <td>
                                    <span @class([
                                        'pill',
                                        'vang' => $dg->TrangThai === 'Chờ duyệt',
                                        'xanh' => $dg->TrangThai === 'Hiển thị',
                                        'do'   => $dg->TrangThai === 'Ẩn',
                                    ])>
                                        {{ $dg->TrangThai }}
                                    </span>
                                </td>
                                <td>
                                    <div class="dg-actions">
                                        {{-- Nút Phản hồi / Sửa phản hồi (cho đánh giá đang Hiển thị) --}}
                                        @if ($dg->TrangThai === 'Hiển thị')
                                            <button type="button"
                                                    class="dg-btn-action btn-phan-hoi {{ $dg->NoiDungPH ? 'da-co' : '' }} js-mo-phan-hoi"
                                                    data-id="{{ $dg->MaDG }}"
                                                    data-url="{{ route('nhanvien.danhgia.phan-hoi', $dg->MaDG) }}"
                                                    data-khach="{{ $dg->khachHang?->HoTen ?? 'Khách hàng' }}"
                                                    data-noidung="{{ $dg->NoiDung ?: 'Khách hàng không để lại lời nhận xét.' }}"
                                                    data-phanhoi="{{ $dg->NoiDungPH ?? '' }}">
                                                {{ $dg->NoiDungPH ? 'Sửa phản hồi' : 'Phản hồi' }}
                                            </button>
                                        @endif

                                        {{-- Nút Duyệt hiển thị --}}
                                        @if ($dg->TrangThai !== 'Hiển thị')
                                            <form method="POST"
                                                  action="{{ route('nhanvien.danhgia.trang-thai', $dg->MaDG) }}"
                                                  data-xac-nhan="Duyệt cho phép đánh giá của {{ $dg->khachHang?->HoTen ?? 'khách hàng' }} hiển thị công khai?"
                                                  data-tieu-de="Duyệt hiển thị đánh giá"
                                                  data-nut="Duyệt hiển thị"
                                                  data-kieu="xanh">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="TrangThai" value="Hiển thị">
                                                <button type="submit" class="btn btn-primary dg-btn-action">Duyệt hiển thị</button>
                                            </form>
                                        @endif

                                        {{-- Nút Ẩn đánh giá --}}
                                        @if ($dg->TrangThai !== 'Ẩn')
                                            <form method="POST"
                                                  action="{{ route('nhanvien.danhgia.trang-thai', $dg->MaDG) }}"
                                                  data-xac-nhan="Bạn chắc chắn muốn ẩn đánh giá này khỏi trang trải nghiệm?"
                                                  data-tieu-de="Ẩn đánh giá"
                                                  data-nut="Ẩn đánh giá"
                                                  data-kieu="do">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="TrangThai" value="Ẩn">
                                                <button type="submit" class="btn btn-light dg-btn-action">Ẩn đánh giá</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="empty">Không có đánh giá nào phù hợp điều kiện lọc.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Phân trang --}}
            @if ($danhGias->hasPages())
                <div class="dg-phan-trang">
                    <div>
                        Hiển thị <strong>{{ $danhGias->firstItem() }}–{{ $danhGias->lastItem() }}</strong>
                        trên tổng <strong>{{ $danhGias->total() }}</strong> đánh giá
                    </div>
                    <nav class="dg-trang-list" aria-label="Phân trang đánh giá">
                        @if ($danhGias->onFirstPage())
                            <span class="dg-trang-btn is-disabled">‹ Trước</span>
                        @else
                            <a class="dg-trang-btn" href="{{ $danhGias->previousPageUrl() }}">‹ Trước</a>
                        @endif

                        @foreach ($danhGias->getUrlRange(1, $danhGias->lastPage()) as $trang => $url)
                            @if ($trang == $danhGias->currentPage())
                                <span class="dg-trang-btn is-active">{{ $trang }}</span>
                            @else
                                <a class="dg-trang-btn" href="{{ $url }}">{{ $trang }}</a>
                            @endif
                        @endforeach

                        @if ($danhGias->hasMorePages())
                            <a class="dg-trang-btn" href="{{ $danhGias->nextPageUrl() }}">Sau ›</a>
                        @else
                            <span class="dg-trang-btn is-disabled">Sau ›</span>
                        @endif
                    </nav>
                </div>
            @endif
        </div>
    </section>

    {{-- Hộp thoại Form phản hồi đánh giá --}}
    <dialog class="hop-thoai" id="hop-phan-hoi" style="max-width: 520px; width: 92%;">
        <form method="POST" id="form-phan-hoi" action="{{ old('form_action', '') }}">
            @csrf
            <input type="hidden" name="ma_dg" id="ph-ma-dg" value="{{ old('ma_dg') }}">
            <input type="hidden" name="form_action" id="ph-form-action" value="{{ old('form_action') }}">
            <input type="hidden" name="khach_ten" id="ph-khach-ten" value="{{ old('khach_ten') }}">
            <input type="hidden" name="dg_goc" id="ph-dg-goc" value="{{ old('dg_goc') }}">

            <div class="hop-thoai-dau">
                <span class="hop-thoai-icon">@include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'ok'])</span>
                <h2 id="ph-tieu-de">Phản hồi đánh giá</h2>
            </div>

            <div class="dg-modal-body">
                <div class="dg-quote">
                    <strong id="ph-khach-hien-thi">{{ old('khach_ten') }}</strong>
                    <p id="ph-noidung-goc" style="margin: 4px 0 0;">{{ old('dg_goc') }}</p>
                </div>

                <div>
                    <label for="ph-input" style="display: block; font-weight: 600; font-size: 13.5px; margin-bottom: 6px;">
                        Nội dung phản hồi của Nét Việt <span style="color: #b3141b;">*</span>
                    </label>
                    <textarea id="ph-input"
                              name="NoiDungPH"
                              class="dg-textarea"
                              maxlength="1000"
                              placeholder="Nhập lời cảm ơn hoặc giải đáp gửi tới khách hàng...">{{ old('NoiDungPH') }}</textarea>
                    @error('NoiDungPH')
                        <div class="dg-loi">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="hop-thoai-nut">
                <button type="button" class="btn btn-light" id="ph-nut-huy">Hủy</button>
                <button type="submit" class="btn btn-primary">Gửi phản hồi</button>
            </div>
        </form>
    </dialog>
@endsection

@push('scripts')
<script>
    (() => {
        const dialog = document.getElementById('hop-phan-hoi');
        const form = document.getElementById('form-phan-hoi');
        const input = document.getElementById('ph-input');
        const tieuDe = document.getElementById('ph-tieu-de');
        const khachHienThi = document.getElementById('ph-khach-hien-thi');
        const noiDungGoc = document.getElementById('ph-noidung-goc');

        document.querySelectorAll('.js-mo-phan-hoi').forEach((btn) => {
            btn.addEventListener('click', () => {
                const phanHoiCu = btn.dataset.phanhoi || '';
                form.action = btn.dataset.url;
                document.getElementById('ph-ma-dg').value = btn.dataset.id;
                document.getElementById('ph-form-action').value = btn.dataset.url;
                document.getElementById('ph-khach-ten').value = btn.dataset.khach;
                document.getElementById('ph-dg-goc').value = btn.dataset.noidung;

                tieuDe.textContent = phanHoiCu ? 'Sửa phản hồi đánh giá' : 'Phản hồi đánh giá';
                khachHienThi.textContent = btn.dataset.khach;
                noiDungGoc.textContent = btn.dataset.noidung;
                input.value = phanHoiCu;

                const loi = dialog.querySelector('.dg-loi');
                if (loi) loi.remove();

                dialog.showModal();
                input.focus();
            });
        });

        document.getElementById('ph-nut-huy').addEventListener('click', () => dialog.close());

        @if ($errors->has('NoiDungPH') && old('form_action'))
            dialog.showModal();
        @endif
    })();
</script>
@endpush