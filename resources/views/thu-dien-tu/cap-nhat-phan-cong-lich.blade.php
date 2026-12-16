<!DOCTYPE html>
<html lang="vi">
<head><meta charset="utf-8"></head>
<body style="margin:0;padding:24px;background:#FFFAF2;font-family:Arial,Helvetica,sans-serif;color:#2b1a18;">
<div style="max-width:560px;margin:auto;background:#ffffff;border:1px solid #eee2d8;border-top:4px solid #B3141B;border-radius:8px;padding:28px;">
    <h2 style="margin:0 0 4px;color:#B3141B;font-family:Georgia,serif;">Nét Việt</h2>
    <p style="margin:0 0 20px;color:#9b6a08;font-size:11px;letter-spacing:2px;font-weight:bold;">TRẢI NGHIỆM VĂN HÓA</p>

    <p>Xin chào <strong>{{ $hoTen }}</strong>,</p>
    <p>{{ $thongBao }} (vai trò: <strong>{{ $vaiTro }}</strong>).</p>

    <table style="width:100%;border-collapse:collapse;margin:16px 0;font-size:14px;">
        <tr>
            <td style="padding:8px 12px;border-bottom:1px solid #eee2d8;color:#7a6a64;width:40%">Hoạt động</td>
            <td style="padding:8px 12px;border-bottom:1px solid #eee2d8;font-weight:600">{{ $lich->hoatDong?->TenTN ?? '—' }}</td>
        </tr>
        <tr>
            <td style="padding:8px 12px;border-bottom:1px solid #eee2d8;color:#7a6a64">Ngày diễn ra</td>
            <td style="padding:8px 12px;border-bottom:1px solid #eee2d8;font-weight:600">{{ $lich->NgayDienRa?->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td style="padding:8px 12px;border-bottom:1px solid #eee2d8;color:#7a6a64">Giờ bắt đầu</td>
            <td style="padding:8px 12px;border-bottom:1px solid #eee2d8;font-weight:600">{{ substr((string) $lich->GioBD, 0, 5) }}</td>
        </tr>
        <tr>
            <td style="padding:8px 12px;border-bottom:1px solid #eee2d8;color:#7a6a64">Hướng dẫn viên hiện tại</td>
            <td style="padding:8px 12px;border-bottom:1px solid #eee2d8;font-weight:600">{{ $lich->huongDanVien?->TenHDV ?? '—' }}</td>
        </tr>
        <tr>
            <td style="padding:8px 12px;border-bottom:1px solid #eee2d8;color:#7a6a64">Nhân viên hiện tại</td>
            <td style="padding:8px 12px;border-bottom:1px solid #eee2d8;font-weight:600">{{ $lich->nhanVien?->HoTen ?? '—' }}</td>
        </tr>
        <tr>
            <td style="padding:8px 12px;border-bottom:1px solid #eee2d8;color:#7a6a64">Số chỗ tối đa</td>
            <td style="padding:8px 12px;border-bottom:1px solid #eee2d8;font-weight:600">{{ $lich->SoChoToiDa }}</td>
        </tr>
        <tr>
            <td style="padding:8px 12px;color:#7a6a64">Trạng thái</td>
            <td style="padding:8px 12px;font-weight:600">{{ $lich->TrangThai }}</td>
        </tr>
    </table>

    <p style="margin-top:20px;">Trân trọng,<br><strong>Đội ngũ Nét Việt</strong></p>
</div>
</body>
</html>
