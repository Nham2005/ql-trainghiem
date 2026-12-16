<!-- Thông báo thành công / lỗi -->
@if(session('thanh_cong'))
    <div style="background:#ecfdf5; border:1px solid #a7f3d0; color:#047857; padding:12px 16px; border-radius:12px; margin-bottom:16px; font-size:14px;">
        ✓ {{ session('thanh_cong') }}
    </div>
@endif

@if($errors->any())
    <div style="background:#fef2f2; border:1px solid #fecaca; color:#9e1b1e; padding:12px 16px; border-radius:12px; margin-bottom:16px; font-size:14px;">
        <ul style="margin:0; padding-left:18px;">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- 1. Form Cập nhật thông tin cá nhân -->
<div style="background:#fff; border:1px solid #e5e7eb; border-radius:16px; padding:24px; margin-bottom:24px;">
    <div style="display:flex; justify-content:space-between; align-items:center; padding-bottom:16px; border-bottom:1px solid #f3f4f6;">
        <div>
            <h2 style="margin:0; font-size:20px; font-weight:700; color:#111827;">Hồ sơ của tôi</h2>
            <p style="margin:4px 0 0; font-size:12px; color:#6b7280;">Quản lý thông tin cá nhân và tài khoản đăng nhập</p>
        </div>
        <span style="background:#ecfdf5; color:#047857; font-size:12px; font-weight:600; padding:4px 12px; border-radius:999px;">
            ● {{ $nguoiDung->TrangThai ?? 'Hoạt động' }}
        </span>
    </div>

    <form action="{{ route('taikhoan.hoso.update') }}" method="POST" style="margin-top:20px;">
        @csrf
        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:16px;">
            <div>
                <label style="display:block; font-size:12px; font-weight:600; color:#374151; margin-bottom:6px;">Họ và tên *</label>
                <input type="text" name="HoTen" value="{{ old('HoTen', $nguoiDung->HoTen) }}" required
                       style="width:100%; border:1px solid #d1d5db; border-radius:10px; padding:10px 12px; font-size:14px;">
            </div>
            <div>
                <label style="display:block; font-size:12px; font-weight:600; color:#374151; margin-bottom:6px;">Số điện thoại *</label>
                <input type="text" name="SDT" value="{{ old('SDT', $nguoiDung->SDT) }}" required
                       style="width:100%; border:1px solid #d1d5db; border-radius:10px; padding:10px 12px; font-size:14px;">
            </div>
        </div>

        <div style="margin-top:16px;">
            <label style="display:block; font-size:12px; font-weight:600; color:#374151; margin-bottom:6px;">Email đăng nhập</label>
            <input type="email" name="Email" value="{{ old('Email', $nguoiDung->Email) }}" required
                   style="width:100%; background:#fff; border:1px solid #d1d5db; color:#111827; border-radius:10px; padding:10px 12px; font-size:14px;">
            <small style="color:#9ca3af; font-size:11px;">Email dùng để đăng nhập hệ thống.</small>
        </div>

        <div style="margin-top:20px; text-align:right;">
            <button type="submit" style="background:#9e1b1e; color:#fff; border:none; padding:10px 20px; border-radius:10px; font-size:13px; font-weight:600; cursor:pointer;">
                Lưu thay đổi
            </button>
        </div>
    </form>
</div>

<!-- 2. Form Đổi mật khẩu -->
<div id="doi-mat-khau" style="background:#fff; border:1px solid #e5e7eb; border-radius:16px; padding:24px;">
    <h2 style="margin:0 0 16px; padding-bottom:12px; border-bottom:1px solid #f3f4f6; font-size:20px; font-weight:700; color:#111827;">
        Đổi mật khẩu
    </h2>

    <form action="{{ route('taikhoan.doimatkhau') }}" method="POST">
        @csrf
        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:16px;">
            <div>
                <label style="display:block; font-size:12px; font-weight:600; color:#374151; margin-bottom:6px;">Mật khẩu hiện tại *</label>
                <input type="password" name="MatKhauCu" required placeholder="••••••••"
                       style="width:100%; border:1px solid #d1d5db; border-radius:10px; padding:10px 12px; font-size:14px;">
            </div>
            <div>
                <label style="display:block; font-size:12px; font-weight:600; color:#374151; margin-bottom:6px;">Mật khẩu mới *</label>
                <input type="password" name="MatKhauMoi" required placeholder="••••••••"
                       style="width:100%; border:1px solid #d1d5db; border-radius:10px; padding:10px 12px; font-size:14px;">
            </div>
            <div>
                <label style="display:block; font-size:12px; font-weight:600; color:#374151; margin-bottom:6px;">Nhập lại mật khẩu mới *</label>
                <input type="password" name="NhapLaiMatKhau" required placeholder="••••••••"
                       style="width:100%; border:1px solid #d1d5db; border-radius:10px; padding:10px 12px; font-size:14px;">
            </div>
        </div>

        <div style="margin-top:16px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
            <small style="color:#6b7280; font-size:12px;">Mật khẩu tối thiểu 8 ký tự, gồm cả chữ và số.</small>
            <button type="submit" style="background:#fff; color:#9e1b1e; border:1px solid #9e1b1e; padding:9px 18px; border-radius:10px; font-size:13px; font-weight:600; cursor:pointer;">
                Cập nhật mật khẩu
            </button>
        </div>
    </form>
</div>