@extends('giao-dien.nhan-vien')

@section('title', 'Hỗ trợ khách hàng - ' . ($khachHang->HoTen ?? 'Khách hàng'))

@push('styles')
<style>
    .htr-detail-grid {
        display: grid;
        grid-template-columns: 1.05fr 1.35fr;
        gap: 20px;
        align-items: start;
    }
    @media (max-width: 980px) {
        .htr-detail-grid { grid-template-columns: 1fr; }
    }

    /* Cột trái: Thông tin khách hàng & Danh sách đơn đặt lịch */
    .htr-left-box { padding: 20px 22px; }
    .htr-box-title {
        font-size: 16px;
        font-weight: 700;
        color: #2d221e;
        margin: 0 0 14px;
        padding-bottom: 11px;
        border-bottom: 1px solid #f0e6de;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .htr-kh-info {
        display: grid;
        gap: 7px;
        font-size: 13.5px;
        padding: 12px 14px;
        border-radius: 10px;
        background: #fdfaf7;
        border: 1px solid #e8dcd2;
        margin-bottom: 18px;
    }
    .htr-kh-row { display: flex; justify-content: space-between; gap: 12px; }
    .htr-kh-row span { color: #6e5d56; }
    .htr-kh-row strong { color: #2d221e; text-align: right; }

    .htr-don-list {
        display: grid;
        gap: 11px;
        max-height: 450px;
        overflow-y: auto;
        padding-right: 2px;
    }
    .htr-don-card {
        padding: 12px 14px;
        border-radius: 10px;
        border: 1px solid #e8dcd2;
        background: #fff;
        transition: .15s;
    }
    .htr-don-card:hover { border-color: #cbb5a4; }
    .htr-don-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-bottom: 6px;
    }
    .htr-ma-ve {
        font-family: monospace;
        font-weight: 700;
        font-size: 12.5px;
        padding: 2px 8px;
        border-radius: 6px;
        background: #f6efe9;
        color: #7f0e12;
        border: 1px solid #e5d8ce;
    }
    .htr-don-title {
        font-weight: 700;
        font-size: 14px;
        color: #2d221e;
        margin-bottom: 5px;
    }
    .htr-don-meta {
        font-size: 12.5px;
        color: #6e5d56;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 6px;
    }

    /* Cột phải: Khung trò chuyện */
    .htr-chat-card {
        display: flex;
        flex-direction: column;
        padding: 0;
        overflow: hidden;
        min-height: 610px;
    }
    .htr-chat-head {
        padding: 16px 20px;
        border-bottom: 1px solid #efe5dd;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        background: #fff;
    }
    .htr-chat-head h2 { margin: 0; font-size: 16px; color: #2d221e; }
    .htr-chat-head span { font-size: 12.5px; color: #7a6a64; }

    .htr-messages {
        flex: 1;
        padding: 18px 20px;
        overflow-y: auto;
        max-height: 460px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        background: #faf6f2;
    }
    .htr-msg-row {
        display: flex;
        flex-direction: column;
        max-width: 76%;
    }
    .htr-msg-row.is-khach { align-self: flex-start; }
    .htr-msg-row.is-nv { align-self: flex-end; align-items: flex-end; }
    .htr-bubble {
        padding: 10px 14px;
        border-radius: 14px;
        font-size: 14px;
        line-height: 1.5;
        white-space: pre-wrap;
        word-break: break-word;
    }
    .htr-msg-row.is-khach .htr-bubble {
        background: #fff;
        color: #2d221e;
        border: 1px solid #e6d9cf;
        border-bottom-left-radius: 4px;
    }
    .htr-msg-row.is-nv .htr-bubble {
        background: #7f0e12;
        color: #fff;
        border-bottom-right-radius: 4px;
    }
    .htr-msg-meta {
        font-size: 11.5px;
        color: #8c7a72;
        margin-top: 4px;
        padding: 0 4px;
    }

    .htr-compose {
        padding: 14px 18px;
        border-top: 1px solid #efe5dd;
        background: #fff;
        display: flex;
        gap: 10px;
        align-items: flex-end;
    }
    .htr-textarea {
        flex: 1;
        min-height: 42px;
        max-height: 120px;
        padding: 10px 14px;
        border: 1.5px solid #d8c8bc;
        border-radius: 10px;
        font-size: 14px;
        font-family: inherit;
        resize: vertical;
        box-sizing: border-box;
    }
    .htr-textarea:focus {
        outline: none;
        border-color: #7f0e12;
        box-shadow: 0 0 0 3px rgba(127, 14, 18, .08);
    }
    .htr-send-btn {
        height: 42px;
        padding: 0 20px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
    }
</style>
@endpush

@section('content')
    <div class="page-head">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('employee.dashboard') }}">Nhân viên</a><span>›</span>
                <a href="{{ route('nhanvien.ho-tro.index') }}">Hỗ trợ khách hàng</a><span>›</span>
                <span class="hien-tai">{{ $khachHang->HoTen ?? 'Khách hàng #' . $khachHang->MaKH }}</span>
            </div>
            <h1>Hỗ trợ khách hàng</h1>
        </div>
        <div>
            <a href="{{ route('nhanvien.ho-tro.index') }}" class="btn btn-light" style="height: 38px; padding: 0 16px; border-radius: 9px; display: inline-flex; align-items: center; text-decoration: none;">
                ‹ Quay lại danh sách
            </a>
        </div>
    </div>

    <div class="htr-detail-grid">
        {{-- CỘT TRÁI: Thông tin khách hàng & Danh sách các đơn đặt lịch --}}
        <section class="card htr-left-box">
            <div class="htr-box-title">
                <span>Thông tin khách hàng</span>
                <span style="font-size: 12.5px; color: #7a6a64; font-weight: 600;">Mã KH #{{ $khachHang->MaKH }}</span>
            </div>

            <div class="htr-kh-info">
                <div class="htr-kh-row">
                    <span>Họ và tên:</span>
                    <strong>{{ $khachHang->HoTen ?? '—' }}</strong>
                </div>
                <div class="htr-kh-row">
                    <span>Số điện thoại:</span>
                    <strong>{{ $khachHang->SDT ?? '—' }}</strong>
                </div>
                <div class="htr-kh-row">
                    <span>Email:</span>
                    <strong>{{ $khachHang->Email ?? '—' }}</strong>
                </div>
            </div>

            <div class="htr-box-title">
                <span>Danh sách đơn đặt lịch ({{ $donDatLichs->count() }})</span>
            </div>

            <div class="htr-don-list">
                @forelse ($donDatLichs as $don)
                    @php
                        $tt = trim((string) $don->TrangThai);
                        $pillClass = 'vang';
                        if (in_array($tt, ['Đã thanh toán', 'Đã check-in', 'Đã hoàn tiền'], true)) {
                            $pillClass = 'xanh';
                        } elseif (str_contains(mb_strtolower($tt), 'hủy')) {
                            $pillClass = 'do';
                        }
                    @endphp
                    <div class="htr-don-card">
                        <div class="htr-don-top">
                            <span class="htr-ma-ve">{{ $don->MaVe }}</span>
                            <span class="pill {{ $pillClass }}">{{ $don->TrangThai }}</span>
                        </div>
                        <div class="htr-don-title">
                            {{ $don->lich && $don->lich->hoatDong ? $don->lich->hoatDong->TenTN : 'Hoạt động trải nghiệm' }}
                        </div>
                        <div class="htr-don-meta">
                            <span>
                                Ngày: <strong>{{ $don->lich && $don->lich->NgayDienRa ? $don->lich->NgayDienRa->format('d/m/Y') : '—' }}</strong>
                                @if ($don->lich && $don->lich->GioBD)
                                    ({{ substr((string) $don->lich->GioBD, 0, 5) }})
                                @endif
                            </span>
                            <span>
                                {{ (int) $don->SLNguoiLon }} NL{{ (int) $don->SLTreEm > 0 ? ', ' . (int) $don->SLTreEm . ' TE' : '' }}
                                · <strong style="color: #7f0e12;">{{ number_format((float) $don->TongTien, 0, ',', '.') }} đ</strong>
                            </span>
                        </div>
                    </div>
                @empty
                    <div style="padding: 24px 14px; text-align: center; color: #7a6a64; font-size: 13.5px; background: #fdfaf7; border-radius: 10px; border: 1px dashed #e5d8ce;">
                        Khách hàng này chưa có đơn đặt lịch nào trên hệ thống.
                    </div>
                @endforelse
            </div>
        </section>

        {{-- CỘT PHẢI: Khung trò chuyện hỗ trợ --}}
        <section class="card htr-chat-card">
            <div class="htr-chat-head">
                <div>
                    <h2>Trao đổi với {{ $khachHang->HoTen ?? 'Khách hàng' }}</h2>
                    <span>Lịch sử trò chuyện trực tiếp</span>
                </div>
                <span id="badge-trang-thai-chat" class="pill {{ $choPhanHoi ? 'vang' : 'xanh' }}">
                    {{ $choPhanHoi ? 'Chờ phản hồi' : 'Đã phản hồi' }}
                </span>
            </div>

            <div class="htr-messages" id="khung-tin-nhan" data-ma-kh="{{ $khachHang->MaKH }}">
                @forelse ($tinNhans as $tn)
                    <div class="htr-msg-row {{ $tn->la_nhan_vien ? 'is-nv' : 'is-khach' }}" data-msg-id="{{ $tn->MaTinNhan }}">
                        <div class="htr-bubble">{{ $tn->NoiDung }}</div>
                        <div class="htr-msg-meta">
                            {{ $tn->la_nhan_vien ? ($tn->nhanVien ? $tn->nhanVien->HoTen : 'Nhân viên hỗ trợ') : ($khachHang->HoTen ?? 'Khách hàng') }}
                            · {{ $tn->ThoiGian ? $tn->ThoiGian->format('H:i d/m/Y') : '' }}
                        </div>
                    </div>
                @empty
                    <div id="empty-chat-note" style="margin: auto; text-align: center; color: #7a6a64; font-size: 14px;">
                        Chưa có tin nhắn nào. Nhập nội dung bên dưới để gửi tin nhắn hỗ trợ khách hàng.
                    </div>
                @endforelse
            </div>

            <form class="htr-compose"
                  id="form-gui-tin-nhan"
                  method="POST"
                  action="{{ route('nhanvien.ho-tro.gui', $khachHang->MaKH) }}">
                @csrf
                <textarea name="NoiDung"
                          id="input-noi-dung-tin"
                          class="htr-textarea"
                          rows="1"
                          placeholder="Nhập nội dung phản hồi khách hàng"
                          required></textarea>
                <button type="submit" class="btn btn-primary htr-send-btn" id="btn-gui-tin">Gửi phản hồi</button>
            </form>
        </section>
    </div>
@endsection

@push('scripts')
<script>
    (() => {
        const khungTin = document.getElementById('khung-tin-nhan');
        const formGui = document.getElementById('form-gui-tin-nhan');
        const inputNoiDung = document.getElementById('input-noi-dung-tin');
        const btnGui = document.getElementById('btn-gui-tin');
        const badgeTrangThai = document.getElementById('badge-trang-thai-chat');

        if (!khungTin) return;

        const maKH = khungTin.dataset.maKh;
        const urlLayMoi = @json(route('nhanvien.ho-tro.tin-nhan', ['maKH' => '__MAKH__'])).replace('__MAKH__', maKH);
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
            || formGui?.querySelector('input[name="_token"]')?.value;

        function cuonXuongCuoi() {
            khungTin.scrollTop = khungTin.scrollHeight;
        }

        cuonXuongCuoi();

        function layIdTinCuoi() {
            const items = khungTin.querySelectorAll('[data-msg-id]');
            if (!items.length) return 0;
            return parseInt(items[items.length - 1].dataset.msgId || '0', 10);
        }

        function themBongBongTin(item) {
            if (khungTin.querySelector('[data-msg-id="' + item.id + '"]')) {
                return;
            }
            const emptyNote = document.getElementById('empty-chat-note');
            if (emptyNote) emptyNote.remove();

            const row = document.createElement('div');
            row.className = 'htr-msg-row ' + (item.la_nhan_vien ? 'is-nv' : 'is-khach');
            row.dataset.msgId = item.id;

            const bubble = document.createElement('div');
            bubble.className = 'htr-bubble';
            bubble.textContent = item.noi_dung;

            const meta = document.createElement('div');
            meta.className = 'htr-msg-meta';
            meta.textContent = item.nguoi_gui_ten + ' · ' + item.thoi_gian;

            row.appendChild(bubble);
            row.appendChild(meta);
            khungTin.appendChild(row);
            cuonXuongCuoi();

            // Cập nhật lại badge trạng thái ở đầu khung chat
            if (badgeTrangThai) {
                if (item.la_nhan_vien) {
                    badgeTrangThai.className = 'pill xanh';
                    badgeTrangThai.textContent = 'Đã phản hồi';
                } else {
                    badgeTrangThai.className = 'pill vang';
                    badgeTrangThai.textContent = 'Chờ phản hồi';
                }
            }
        }

        inputNoiDung?.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                formGui?.requestSubmit();
            }
        });

        formGui?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const noiDung = (inputNoiDung.value || '').trim();
            if (!noiDung) return;

            btnGui.disabled = true;
            try {
                const res = await fetch(formGui.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ NoiDung: noiDung })
                });

                if (res.ok) {
                    const data = await res.json();
                    if (data.tin_nhan) {
                        themBongBongTin(data.tin_nhan);
                    }
                    inputNoiDung.value = '';
                    inputNoiDung.focus();
                } else {
                    formGui.submit();
                }
            } catch (err) {
                formGui.submit();
            } finally {
                btnGui.disabled = false;
            }
        });

        // Tự động kiểm tra tin nhắn mới từ khách mỗi 4 giây
        setInterval(async () => {
            try {
                const sauId = layIdTinCuoi();
                const res = await fetch(urlLayMoi + '?sau_id=' + sauId, {
                    headers: { 'Accept': 'application/json' }
                });
                if (!res.ok) return;
                const data = await res.json();
                if (Array.isArray(data.tin_nhans)) {
                    data.tin_nhans.forEach(themBongBongTin);
                }
            } catch (err) {}
        }, 4000);
    })();
</script>
@endpush