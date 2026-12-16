<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vé điện tử Nét Việt - {{ $don->MaVe }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #F7F2E7; font-family: Arial, Helvetica, sans-serif; color: #1C1917;">

@php
    $hoatDong = $don->lich?->hoatDong;
    $ngayDienRa = $don->lich?->NgayDienRa;
    $thuMap = ['CN', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7'];
    $ngayHienThi = $ngayDienRa
        ? ($thuMap[$ngayDienRa->dayOfWeek] ?? '') . ', ' . $ngayDienRa->format('d/m/Y')
        : 'Chưa cập nhật';

    $gioHienThi = (!empty($don->lich?->GioBD) && !empty($don->lich?->GioKT))
        ? substr((string) $don->lich->GioBD, 0, 5) . ' – ' . substr((string) $don->lich->GioKT, 0, 5)
        : (substr((string) ($don->lich?->GioBD ?? ''), 0, 5) ?: 'Chưa cập nhật');

    $tenHDV = $don->lich?->huongDanVien?->TenHDV ?? 'Đang phân công';
    $diaDiemText = collect([
        $hoatDong?->diaDiem?->TenDD,
        $hoatDong?->diaDiem?->TenTinh,
    ])->filter()->implode(', ');
    $diaDiemText = $diaDiemText !== '' ? $diaDiemText : 'Chưa cập nhật';

    $tenKhach = $don->khachHang?->HoTen ?? 'Quý khách';

    $soVeParts = [];
    if ((int) $don->SLNguoiLon > 0) $soVeParts[] = (int) $don->SLNguoiLon . ' người lớn';
    if ((int) $don->SLTreEm > 0)    $soVeParts[] = (int) $don->SLTreEm . ' trẻ em';
    $soVeText = !empty($soVeParts) ? implode(' · ', $soVeParts) : 'Chưa cập nhật';

    $hanHuyText = $ngayDienRa
        ? $ngayDienRa->copy()->subDays(7)->format('d/m/Y')
        : 'trước ngày diễn ra';
@endphp

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #F7F2E7; padding: 28px 12px;">
    <tr>
        <td align="center">
            <!-- Khung ngoài 640px -->
            <table role="presentation" width="640" cellspacing="0" cellpadding="0" border="0" style="max-width: 640px; width: 100%;">

                <!-- THẺ VÉ ĐIỆN TỬ CHÍNH -->
                <tr>
                    <td>
                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #FFFDF8; border: 1.5px solid #D9B36C; border-radius: 14px; overflow: hidden;">
                            <tr>
                                <!-- CỘT TRÁI: THÔNG TIN VÉ -->
                                <td valign="top" style="width: 68%; padding: 0; border-right: 1.5px dashed #D9B36C;">

                                    <!-- Banner đỏ đô trên đầu vé -->
                                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #9E1B1B; border-bottom: 3px solid #D99B26;">
                                        <tr>
                                            <td style="padding: 14px 18px; vertical-align: middle;">
                                                <table role="presentation" cellspacing="0" cellpadding="0" border="0">
                                                    <tr>
                                                        <td style="width: 30px; height: 30px; border-radius: 50%; background-color: #D99B26; color: #6E1113; font-family: Georgia, serif; font-weight: bold; font-size: 12px; text-align: center; vertical-align: middle;">
                                                            NV
                                                        </td>
                                                        <td style="padding-left: 9px; vertical-align: middle;">
                                                            <div style="font-family: Georgia, serif; font-size: 16px; font-weight: bold; color: #FFFFFF; line-height: 1.1;">
                                                                Nét Việt
                                                            </div>
                                                            <div style="font-size: 9px; letter-spacing: 0.8px; color: #FDE68A; text-transform: uppercase; margin-top: 2px;">
                                                                TRẢI NGHIỆM LÀNG NGHỀ
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                            <td align="right" style="padding: 14px 18px; vertical-align: middle;">
                                                <div style="font-size: 9.5px; letter-spacing: 0.8px; color: #FDE68A; text-transform: uppercase;">
                                                    VÉ ĐIỆN TỬ
                                                </div>
                                                <div style="font-size: 14px; font-weight: bold; color: #FFFFFF; margin-top: 2px; letter-spacing: 0.4px;">
                                                    {{ $don->MaVe }}
                                                </div>
                                            </td>
                                        </tr>
                                    </table>

                                    <!-- Thân vé bên trái -->
                                    <div style="padding: 18px 20px;">
                                        @if($hoatDong?->danhMuc?->TenDM)
                                            <span style="display: inline-block; background-color: #F6E9C8; color: #8A5A00; font-size: 11px; font-weight: bold; padding: 3px 10px; border-radius: 999px; margin-bottom: 8px;">
                                                {{ $hoatDong->danhMuc->TenDM }}
                                            </span>
                                        @endif

                                        <h2 style="margin: 4px 0 14px; font-family: Georgia, 'Times New Roman', serif; font-size: 20px; color: #1C1917; line-height: 1.3;">
                                            {{ $hoatDong?->TenTN ?? 'Trải nghiệm làng nghề' }}
                                        </h2>

                                        <!-- Lưới thông tin 3 cột x 2 hàng -->
                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="font-size: 12.5px;">
                                            <tr>
                                                <td valign="top" style="width: 34%; padding: 0 8px 12px 0;">
                                                    <div style="font-size: 11px; color: #78716C; margin-bottom: 2px;">Ngày</div>
                                                    <div style="font-weight: bold; color: #1C1917;">{{ $ngayHienThi }}</div>
                                                </td>
                                                <td valign="top" style="width: 34%; padding: 0 8px 12px 0;">
                                                    <div style="font-size: 11px; color: #78716C; margin-bottom: 2px;">Giờ</div>
                                                    <div style="font-weight: bold; color: #1C1917;">{{ $gioHienThi }}</div>
                                                </td>
                                                <td valign="top" style="width: 32%; padding: 0 0 12px 0;">
                                                    <div style="font-size: 11px; color: #78716C; margin-bottom: 2px;">Hướng dẫn viên</div>
                                                    <div style="font-weight: bold; color: #1C1917;">{{ $tenHDV }}</div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td valign="top" style="padding: 0 8px 12px 0;">
                                                    <div style="font-size: 11px; color: #78716C; margin-bottom: 2px;">Địa điểm</div>
                                                    <div style="font-weight: bold; color: #1C1917;">{{ $diaDiemText }}</div>
                                                </td>
                                                <td valign="top" style="padding: 0 8px 12px 0;">
                                                    <div style="font-size: 11px; color: #78716C; margin-bottom: 2px;">Khách hàng</div>
                                                    <div style="font-weight: bold; color: #1C1917;">{{ $tenKhach }}</div>
                                                </td>
                                                <td valign="top" style="padding: 0 0 12px 0;">
                                                    <div style="font-size: 11px; color: #78716C; margin-bottom: 2px;">Số vé</div>
                                                    <div style="font-weight: bold; color: #1C1917;">{{ $soVeText }}</div>
                                                </td>
                                            </tr>
                                        </table>

                                        <!-- Đường kẻ đứt nét & Tổng tiền -->
                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-top: 1px dashed #D6D3D1; margin-top: 4px; padding-top: 12px;">
                                            <tr>
                                                <td valign="middle">
                                                    <div style="font-size: 11px; color: #78716C;">Đã thanh toán</div>
                                                    <div style="font-size: 19px; font-weight: bold; color: #9E1B1B; margin-top: 2px;">
                                                        {{ number_format((int) $don->TongTien, 0, ',', '.') }}đ
                                                    </div>
                                                </td>
                                                <td align="right" valign="middle">
                                                    <span style="display: inline-block; background-color: #EBF5FF; color: #1D4ED8; font-size: 11px; font-weight: bold; padding: 5px 11px; border-radius: 999px;">
                                                        ● {{ $don->TrangThai ?? 'Đã thanh toán' }}
                                                    </span>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </td>

                                <!-- CỘT PHẢI: KHUNG MÃ QR CHECK-IN -->
                                <td valign="middle" align="center" style="width: 32%; background-color: #FFFCF5; padding: 20px 14px; text-align: center;">
                                    <div style="display: inline-block; background-color: #FFFFFF; padding: 8px; border: 1px solid #E7E5E4; border-radius: 10px;">
                                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&margin=4&data={{ urlencode($don->MaVe) }}"
                                             alt="Mã QR {{ $don->MaVe }}"
                                             width="136"
                                             height="136"
                                             style="display: block; border: 0;">
                                    </div>
                                    <div style="font-size: 12.5px; font-weight: bold; color: #1C1917; margin-top: 10px; letter-spacing: 0.4px;">
                                        {{ $don->MaVe }}
                                    </div>
                                    <p style="margin: 5px 0 0; font-size: 11px; color: #78716C; line-height: 1.4;">
                                        Xuất trình mã QR này cho nhân viên khi check-in
                                    </p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Nút xem vé trực tuyến -->
                <tr>
                    <td align="center" style="padding: 18px 0 14px;">
                        <a href="{{ route('datlich.ve', $don->MaDon) }}"
                           style="display: inline-block; background-color: #9E1B1B; color: #FFFFFF; text-decoration: none; font-size: 13px; font-weight: bold; padding: 11px 24px; border-radius: 8px;">
                            Mở vé điện tử trên Nét Việt
                        </a>
                    </td>
                </tr>

                <!-- Khung lưu ý vàng nhạt giống trên web -->
                <tr>
                    <td>
                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #FEF7E0; border: 1px solid #F3D999; border-radius: 10px;">
                            <tr>
                                <td style="padding: 12px 16px; font-size: 12px; color: #6B4F1D; line-height: 1.55;">
                                    ⓘ Vui lòng có mặt trước giờ bắt đầu 15 phút. Bạn có thể hủy trước
                                    <strong>{{ $hanHuyText }}</strong> hoặc đổi sang ca khác trong mục
                                    <strong>Lịch đã đặt</strong>.
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Footer nhỏ -->
                <tr>
                    <td align="center" style="padding-top: 16px; font-size: 11px; color: #78716C;">
                        © 2026 Nét Việt – Tinh hoa làng nghề truyền thống Việt Nam · Hotline: 1900 6868
                    </td>
                </tr>

            </table>
        </td>
    </tr>
</table>

</body>
</html>