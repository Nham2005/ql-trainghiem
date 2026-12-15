<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác nhận hoàn tiền Nét Việt - {{ $don->MaVe }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #F7F2E7; font-family: Arial, Helvetica, sans-serif; color: #1C1917;">

@php
    $khachHang = $don->khachHang;
    $tenKhach = $khachHang?->HoTen ?? 'Quý khách';
    $hoatDong = $don->lich?->hoatDong;
    $tenTN = $hoatDong?->TenTN ?? 'Trải nghiệm làng nghề';

    $ngayDienRa = $don->lich?->NgayDienRa;
    $ngayHienThi = $ngayDienRa ? $ngayDienRa->format('d/m/Y') : 'Chưa cập nhật';
    $gioHienThi = ! empty($don->lich?->GioBD)
        ? ' · Lúc ' . substr((string) $don->lich->GioBD, 0, 5)
        : '';

    $tgHoanHienThi = $gdHoanTien->TGHoanTien
        ? $gdHoanTien->TGHoanTien->format('H:i d/m/Y')
        : now()->format('H:i d/m/Y');

    $soVeParts = [];
    if ((int) $don->SLNguoiLon > 0) $soVeParts[] = (int) $don->SLNguoiLon . ' người lớn';
    if ((int) $don->SLTreEm > 0)    $soVeParts[] = (int) $don->SLTreEm . ' trẻ em';
    $soVeText = ! empty($soVeParts) ? implode(' · ', $soVeParts) : '—';
@endphp

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #F7F2E7; padding: 28px 12px;">
    <tr>
        <td align="center">
            <table role="presentation" width="620" cellspacing="0" cellpadding="0" border="0" style="max-width: 620px; width: 100%;">

                <!-- THẺ CHỨNG TỪ HOÀN TIỀN -->
                <tr>
                    <td>
                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #FFFDF8; border: 1.5px solid #D9B36C; border-radius: 14px; overflow: hidden;">
                            <!-- Banner đỏ đô trên đầu -->
                            <tr>
                                <td style="background-color: #9E1B1B; border-bottom: 3px solid #D99B26; padding: 15px 22px;">
                                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                        <tr>
                                            <td valign="middle">
                                                <table role="presentation" cellspacing="0" cellpadding="0" border="0">
                                                    <tr>
                                                        <td style="width: 32px; height: 32px; border-radius: 50%; background-color: #D99B26; color: #6E1113; font-family: Georgia, serif; font-weight: bold; font-size: 12px; text-align: center; vertical-align: middle;">
                                                            NV
                                                        </td>
                                                        <td style="padding-left: 10px; vertical-align: middle;">
                                                            <div style="font-family: Georgia, serif; font-size: 17px; font-weight: bold; color: #FFFFFF; line-height: 1.1;">
                                                                Nét Việt
                                                            </div>
                                                            <div style="font-size: 9px; letter-spacing: 0.8px; color: #FDE68A; text-transform: uppercase; margin-top: 2px;">
                                                                TRẢI NGHIỆM LÀNG NGHỀ
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                            <td align="right" valign="middle">
                                                <div style="font-size: 9.5px; letter-spacing: 0.8px; color: #FDE68A; text-transform: uppercase;">
                                                    CHỨNG TỪ HOÀN TIỀN
                                                </div>
                                                <div style="font-size: 14px; font-weight: bold; color: #FFFFFF; margin-top: 2px; letter-spacing: 0.4px;">
                                                    {{ $don->MaVe }}
                                                </div>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>

                            <!-- Thân thư -->
                            <tr>
                                <td style="padding: 24px 24px 20px;">
                                    <h2 style="margin: 0 0 10px; font-family: Georgia, 'Times New Roman', serif; font-size: 20px; color: #1C1917;">
                                        Xác nhận hoàn tiền thành công
                                    </h2>
                                    <p style="margin: 0 0 18px; font-size: 13.5px; color: #44403C; line-height: 1.6;">
                                        Xin chào <strong>{{ $tenKhach }}</strong>,<br>
                                        Nét Việt đã hoàn tất đối soát và chuyển khoản hoàn trả <strong>100% giá trị đơn đặt lịch</strong> của bạn. Chi tiết giao dịch như sau:
                                    </p>

                                    <!-- Hộp nổi bật số tiền hoàn -->
                                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #FAF3E3; border: 1px solid #E5C88B; border-radius: 10px; margin-bottom: 18px;">
                                        <tr>
                                            <td style="padding: 14px 18px;" valign="middle">
                                                <div style="font-size: 11.5px; color: #78716C;">Số tiền đã hoàn trả (100%)</div>
                                                <div style="font-size: 22px; font-weight: bold; color: #9E1B1B; margin-top: 2px;">
                                                    {{ number_format((float) $gdHoanTien->SoTienHoan, 0, ',', '.') }}đ
                                                </div>
                                            </td>
                                            <td align="right" style="padding: 14px 18px;" valign="middle">
                                                <span style="display: inline-block; background-color: #DCFCE7; color: #166534; font-size: 11.5px; font-weight: bold; padding: 5px 12px; border-radius: 999px;">
                                                    ● Đã hoàn tiền
                                                </span>
                                            </td>
                                        </tr>
                                    </table>

                                    <!-- Bảng chi tiết đối soát -->
                                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="font-size: 13px; border-top: 1px dashed #D6D3D1;">
                                        <tr>
                                            <td style="padding: 10px 0; border-bottom: 1px dashed #E7E5E4; color: #78716C; width: 40%;">Mã đơn / Mã vé:</td>
                                            <td style="padding: 10px 0; border-bottom: 1px dashed #E7E5E4; font-weight: bold; color: #1C1917; text-align: right;">#{{ $don->MaDon }} · {{ $don->MaVe }}</td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 10px 0; border-bottom: 1px dashed #E7E5E4; color: #78716C;">Hoạt động trải nghiệm:</td>
                                            <td style="padding: 10px 0; border-bottom: 1px dashed #E7E5E4; font-weight: bold; color: #1C1917; text-align: right;">{{ $tenTN }}</td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 10px 0; border-bottom: 1px dashed #E7E5E4; color: #78716C;">Lịch &amp; Số lượng vé:</td>
                                            <td style="padding: 10px 0; border-bottom: 1px dashed #E7E5E4; font-weight: bold; color: #1C1917; text-align: right;">{{ $ngayHienThi }}{{ $gioHienThi }} ({{ $soVeText }})</td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 10px 0; border-bottom: 1px dashed #E7E5E4; color: #78716C;">Mã giao dịch hoàn tiền:</td>
                                            <td style="padding: 10px 0; border-bottom: 1px dashed #E7E5E4; font-weight: bold; color: #9E1B1B; text-align: right;">{{ $gdHoanTien->MaGDHoan }}</td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 10px 0; border-bottom: 1px dashed #E7E5E4; color: #78716C;">Thời gian hoàn tiền:</td>
                                            <td style="padding: 10px 0; border-bottom: 1px dashed #E7E5E4; font-weight: bold; color: #1C1917; text-align: right;">{{ $tgHoanHienThi }}</td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 10px 0; color: #78716C;">Lý do hoàn:</td>
                                            <td style="padding: 10px 0; font-weight: bold; color: #1C1917; text-align: right;">{{ $don->LyDoHuy ?: 'Hủy đơn / Thay đổi lịch trình' }}</td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Khung lưu ý vàng nhạt đính kèm biên lai -->
                <tr>
                    <td style="padding-top: 14px;">
                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #FEF7E0; border: 1px solid #F3D999; border-radius: 10px;">
                            <tr>
                                <td style="padding: 12px 16px; font-size: 12.5px; color: #6B4F1D; line-height: 1.55;">
                                    ⓘ Ảnh chụp biên lai giao dịch chuyển khoản được <strong>đính kèm trực tiếp</strong> trong email này để bạn đối chiếu. Nếu cần hỗ trợ thêm, vui lòng liên hệ Hotline <strong>1900 6868</strong> hoặc nhắn tin trực tiếp trên website Nét Việt.
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Footer -->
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