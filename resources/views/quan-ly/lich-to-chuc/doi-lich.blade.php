@extends('giao-dien.quan-ly')
@section('title', 'Dời lịch #' . $lich->MaLich)

@section('content')

<div class="page-head">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('manager.dashboard') }}">Quản lý</a><span>›</span>
            <a href="{{ route('quanly.lich-to-chuc.index') }}">Lịch tổ chức</a><span>›</span>
            <a href="{{ route('quanly.lich-to-chuc.show', $lich) }}">Lịch #{{ $lich->MaLich }}</a><span>›</span>
            <span class="hien-tai">Dời lịch</span>
        </div>
        <h1>Dời lịch tổ chức</h1>
    </div>
    <a class="btn btn-light" href="{{ route('quanly.lich-to-chuc.show', $lich) }}">
        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'quay-lai']) Quay lại
    </a>
</div>

<form method="POST" action="{{ route('quanly.lich-to-chuc.xu-ly-doi-lich', $lich) }}">
@csrf

<div class="dl-layout">

    {{-- ═══ Cột trái: form ═══ --}}
    <div class="dl-col-form">

        {{-- Thông tin lịch cũ --}}
        <section class="card">
            <div class="dl-section-head">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'canh-bao'])
                <span>Lịch đang bị sự cố</span>
            </div>
            <div class="card-body" style="padding-top:14px;">
                <div class="dl-info-row">
                    <div class="dl-info-item">
                        <span class="dl-info-label">Hoạt động</span>
                        <span class="dl-info-val">{{ $lich->hoatDong?->TenTN ?? '—' }}</span>
                    </div>
                    <div class="dl-info-item">
                        <span class="dl-info-label">Địa điểm</span>
                        <span class="dl-info-val">{{ $lich->hoatDong?->diaDiem?->TenDD ?? '—' }}</span>
                    </div>
                    <div class="dl-info-item">
                        <span class="dl-info-label">Ngày diễn ra</span>
                        <span class="dl-info-val">{{ $lich->NgayDienRa?->format('d/m/Y') }}</span>
                    </div>
                    <div class="dl-info-item">
                        <span class="dl-info-label">Giờ bắt đầu</span>
                        <span class="dl-info-val">{{ substr((string)$lich->GioBD, 0, 5) }}</span>
                    </div>
                    <div class="dl-info-item">
                        <span class="dl-info-label">Khách cần chuyển</span>
                        <span class="dl-info-val">
                            <span class="pill do">{{ $soKhachHienCo }} khách</span>
                        </span>
                    </div>
                </div>
            </div>
        </section>

        {{-- Lỗi --}}
        @if ($errors->any())
            <div class="alert error">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'canh-bao'])
                <p>{{ $errors->first() }}</p>
            </div>
        @endif

        {{-- Chọn lịch thay thế --}}
        <section class="card">
            <div class="dl-section-head dl-section-head--blue">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'lich'])
                <span>Chọn lịch thay thế</span>
                <span class="dl-section-hint">Cùng danh mục · Cùng khu vực · Ngày khác · Còn đủ {{ $soKhachHienCo }} chỗ</span>
            </div>
            <div class="card-body" style="padding-top:14px;">
                @if ($lichThayThe->isEmpty())
                    <div class="alert error">
                        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'canh-bao'])
                        <p>Không có lịch thay thế phù hợp. Vui lòng tạo thêm lịch mới trước.</p>
                    </div>
                @else
                    <div class="dl-lich-list">
                        @foreach ($lichThayThe as $lt)
                            @php
                                $daDat  = $lt->donDatLichs()
                                    ->whereIn('TrangThai', ['Đã thanh toán', 'Chờ thanh toán'])
                                    ->sum(\Illuminate\Support\Facades\DB::raw('SLNguoiLon + SLTreEm'));
                                $conLai = $lt->SoChoToiDa - $daDat;
                            @endphp
                            <label class="dl-lich-opt">
                                <input type="radio" name="MaLichMoi" value="{{ $lt->MaLich }}"
                                       @checked(old('MaLichMoi') == $lt->MaLich)>
                                <div class="dl-lich-body">
                                    <div class="dl-lich-ten">{{ $lt->hoatDong?->TenTN }}</div>
                                    <div class="dl-lich-meta">
                                        <span>📅 {{ $lt->NgayDienRa?->format('d/m/Y') }}</span>
                                        <span>🕐 {{ substr((string)$lt->GioBD, 0, 5) }}</span>
                                        <span>📍 {{ $lt->hoatDong?->diaDiem?->TenDD ?? '—' }}</span>
                                    </div>
                                </div>
                                <span class="pill xanh" style="flex-shrink:0;">Còn {{ $conLai }} chỗ</span>
                            </label>
                        @endforeach
                    </div>
                    @error('MaLichMoi')
                        <span class="error" style="margin-top:8px;display:block;">{{ $message }}</span>
                    @enderror
                @endif
            </div>
        </section>

        {{-- Lý do --}}
        <section class="card">
            <div class="dl-section-head">
                @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'gui'])
                <span>Lý do dời lịch</span>
                <span class="dl-section-hint">Sẽ được gửi đến email khách hàng · Tối thiểu 10 ký tự</span>
            </div>
            <div class="card-body" style="padding-top:14px;">
                <textarea id="LyDoDoi" name="LyDoDoi" maxlength="500" required rows="4"
                          style="width:100%;resize:vertical;min-height:100px;"
                          @class(['is-invalid' => $errors->has('LyDoDoi')])
                          placeholder="VD: Hướng dẫn viên bị ốm đột xuất, cần dời sang ngày khác để đảm bảo chất lượng trải nghiệm...">{{ old('LyDoDoi') }}</textarea>
                @error('LyDoDoi')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>
        </section>

        {{-- Nút hành động --}}
        <section class="card">
            <div class="card-body">
                <div style="display:flex;justify-content:flex-end;gap:10px;">
                    <a class="btn btn-light" href="{{ route('quanly.lich-to-chuc.show', $lich) }}">Hủy</a>
                    <button class="btn btn-danger" type="submit"
                            @if($lichThayThe->isEmpty()) disabled title="Cần có lịch thay thế trước khi dời" @endif>
                        @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'chuyen'])
                        Xác nhận dời lịch
                    </button>
                </div>
            </div>
        </section>

    </div>

    {{-- ═══ Cột phải: danh sách khách ═══ --}}
    <section class="card dl-col-khach">
        <div class="dl-section-head dl-section-head--red">
            @include('quan-ly.thanh-phan.bieu-tuong', ['ten' => 'khach'])
            <span>Khách bị ảnh hưởng</span>
            <span class="pill" style="background:rgba(255,255,255,.2);color:#fff;border:none;margin-left:auto;">
                {{ $soKhachHienCo }} khách
            </span>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Mã vé</th>
                        <th>Khách hàng</th>
                        <th>NL</th>
                        <th>TE</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($lich->donDatLichs->whereIn('TrangThai', ['Đã thanh toán','Chờ thanh toán']) as $don)
                        <tr>
                            <td><strong style="font-size:12px;">{{ $don->MaVe }}</strong></td>
                            <td>
                                {{ $don->khachHang?->HoTen ?? '—' }}
                                @if($don->khachHang?->Email)
                                    <div style="font-size:11.5px;color:var(--chu-phu);">{{ $don->khachHang->Email }}</div>
                                @endif
                            </td>
                            <td class="so">{{ $don->SLNguoiLon }}</td>
                            <td class="so">{{ $don->SLTreEm }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="empty">Không có đơn nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>
</form>

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lich-to-chuc.css') }}">
<style>
    /* Layout tổng thể */
    .dl-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr);
        gap: 20px;
        align-items: start;
    }
    @media (max-width: 900px) { .dl-layout { grid-template-columns: 1fr; } }

    .dl-col-form   { display: flex; flex-direction: column; gap: 16px; }
    .dl-col-khach  { position: sticky; top: 88px; }

    /* Section header */
    .dl-section-head {
        display: flex; align-items: center; gap: 9px;
        padding: 13px 20px;
        background: var(--kem); border-bottom: 1px solid var(--vien);
        font-size: 14px; font-weight: 600; color: var(--chu);
        border-radius: 10px 10px 0 0;
    }
    .dl-section-head svg { width: 16px; height: 16px; color: var(--do); flex-shrink: 0; }
    .dl-section-head--red {
        background: var(--do); color: #fff;
    }
    .dl-section-head--red svg { color: #fff; }
    .dl-section-head--blue {
        background: #eef3fb; border-bottom-color: #ccdaf5;
    }
    .dl-section-head--blue svg { color: #2f5c96; }
    .dl-section-hint {
        font-size: 11.5px; font-weight: 400;
        color: var(--chu-phu); margin-left: 4px;
    }
    .dl-section-head--red .dl-section-hint { color: rgba(255,255,255,.75); }

    /* Info row lịch cũ */
    .dl-info-row {
        display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px 20px;
    }
    .dl-info-item { display: flex; flex-direction: column; gap: 2px; }
    .dl-info-label { font-size: 11.5px; color: var(--chu-phu); }
    .dl-info-val   { font-size: 14px; font-weight: 600; color: var(--chu); }

    /* Lịch thay thế */
    .dl-lich-list { display: flex; flex-direction: column; gap: 10px; }
    .dl-lich-opt {
        display: flex; align-items: center; gap: 14px;
        padding: 12px 16px;
        border: 1.5px solid var(--vien); border-radius: 10px;
        cursor: pointer; transition: border-color .15s, background .15s;
    }
    .dl-lich-opt:hover { border-color: var(--do); background: var(--do-nhat); }
    .dl-lich-opt:has(input:checked) { border-color: var(--do); background: var(--do-nhat); }
    .dl-lich-opt input[type="radio"] { accent-color: var(--do); width: 16px; height: 16px; flex-shrink: 0; }
    .dl-lich-body  { flex: 1; }
    .dl-lich-ten   { font-weight: 600; font-size: 14px; color: var(--chu); margin-bottom: 4px; }
    .dl-lich-meta  { display: flex; gap: 12px; font-size: 12.5px; color: var(--chu-phu); flex-wrap: wrap; }

    /* Footer */
    .dl-footer {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .dl-footer-alert {
        margin: 0;
        width: 100%;
        box-sizing: border-box;
        align-items: flex-start;
        display: flex !important;
    }
    .dl-footer-alert svg { margin-top: 2px; flex-shrink: 0; }
    .dl-footer-actions {
        display: flex; gap: 10px;
        justify-content: flex-end;
        width: 100%;
    }

    /* Textarea */
    #LyDoDoi {
        width: 100%;
        min-height: 110px;
        resize: vertical;
        font-family: inherit;
        font-size: 14px;
        line-height: 1.6;
        padding: 10px 14px;
        border: 1.5px solid var(--vien);
        border-radius: 8px;
        color: var(--chu);
        background: #fff;
        transition: border-color .15s;
        box-sizing: border-box;
    }
    #LyDoDoi:focus { outline: none; border-color: var(--do); }
    #LyDoDoi.is-invalid { border-color: var(--do); }
</style>
@endpush
