<!DOCTYPE html>
<html lang="vi">
<head><meta charset="utf-8"></head>
<body style="margin:0;padding:24px;background:#FFFAF2;font-family:Arial,Helvetica,sans-serif;color:#2b1a18;">
<div style="max-width:520px;margin:auto;background:#ffffff;border:1px solid #eee2d8;border-top:4px solid #B3141B;border-radius:8px;padding:28px;">

    <h2 style="margin:0 0 4px;color:#B3141B;font-family:Georgia,serif;">Nét Việt</h2>
    <p style="margin:0 0 20px;color:#9b6a08;font-size:11px;letter-spacing:2px;font-weight:bold;">TRẢI NGHIỆM VĂN HÓA</p>

    <p>Xin chào <strong>{{ $hoTen }}</strong>,</p>
    <p>Chúng tôi xin thông báo lịch trải nghiệm của bạn đã được thay đổi do sự cố phát sinh.</p>

    {{-- Lý do --}}
    <div style="margin:16px 0;padding:12px 16px;background:#fff3d7;border-left:4px solid #d4a017;border-radius:6px;">
        <strong style="color:#7F0E12;">Lý do:</strong> {{ $lyDo }}
    </div>

    {{-- Lịch cũ --}}
    <table style="width:100%;border-collapse:collapse;margin:16px 0;font-size:14px;">
        <tr>
            <td style="padding:8px 12px;background:#fdecec;font-weight:bold;color:#B3141B;border-radius:6px 6px 0 0;" colspan="2">
                📅 Lịch cũ (đã dời)
            </td>
        </tr>
        <tr>
            <td style="padding:8px 12px;border-bottom:1px solid #eee2d8;color:#7a6a64;width:40%">Hoạt động</td>
            <td style="padding:8px 12px;border-bottom:1px solid #eee2d8;font-weight:600">{{ $lichCu->hoatDong?->TenTN ?? '—' }}</td>
        </tr>
        <tr>
            <td style="padding:8px 12px;border-bottom:1px solid #eee2d8;color:#7a6a64">Ngày diễn ra</td>
            <td style="padding:8px 12px;border-bottom:1px solid #eee2d8;font-weight:600">{{ $lichCu->NgayDienRa?->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td style="padding:8px 12px;color:#7a6a64">Giờ bắt đầu</td>
            <td style="padding:8px 12px;font-weight:600">{{ substr((string)$lichCu->GioBD, 0, 5) }}</td>
        </tr>
    </table>

    {{-- Lịch mới --}}
    <table style="width:100%;border-collapse:collapse;margin:16px 0;font-size:14px;">
        <tr>
            <td style="padding:8px 12px;background:#e9f6ec;font-weight:bold;color:#2f7a45;border-radius:6px 6px 0 0;" colspan="2">
                ✅ Lịch mới (thay thế)
            </td>
        </tr>
        <tr>
            <td style="padding:8px 12px;border-bottom:1px solid #eee2d8;color:#7a6a64;width:40%">Hoạt động</td>
            <td style="padding:8px 12px;border-bottom:1px solid #eee2d8;font-weight:600">{{ $lichMoi->hoatDong?->TenTN ?? '—' }}</td>
        </tr>
        <tr>
            <td style="padding:8px 12px;border-bottom:1px solid #eee2d8;color:#7a6a64">Địa điểm</td>
            <td style="padding:8px 12px;border-bottom:1px solid #eee2d8;font-weight:600">{{ $lichMoi->hoatDong?->diaDiem?->TenDD ?? '—' }}</td>
        </tr>
        <tr>
            <td style="padding:8px 12px;border-bottom:1px solid #eee2d8;color:#7a6a64">Ngày diễn ra</td>
            <td style="padding:8px 12px;border-bottom:1px solid #eee2d8;font-weight:600">{{ $lichMoi->NgayDienRa?->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td style="padding:8px 12px;color:#7a6a64">Giờ bắt đầu</td>
            <td style="padding:8px 12px;font-weight:600">{{ substr((string)$lichMoi->GioBD, 0, 5) }}</td>
        </tr>
    </table>

    <p style="color:#8a7b74;font-size:13px;margin-top:20px;">
        Nếu bạn có thắc mắc, vui lòng liên hệ với chúng tôi qua hệ thống hỗ trợ.
        Chúng tôi xin lỗi vì sự bất tiện này.
    </p>
    <p style="font-size:13px;margin-top:16px;">
        Vui lòng vào <a href="{{ route('khachhang.dondat') }}">Lịch đã đặt</a> để xem ca đề xuất và chọn Đồng ý hoặc Từ chối.
    </p>
    <p style="margin-top:16px;">Trân trọng,<br><strong>Đội ngũ Nét Việt</strong></p>
</div>
</body>
</html>
