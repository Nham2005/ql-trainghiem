<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Xác nhận đăng ký tài khoản</title>
</head>
<body style="margin:0; padding:24px; background:#faf6ee; font-family:Arial,sans-serif; color:#1f1a17;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
        <tr>
            <td align="center">
                <table role="presentation" width="520" cellspacing="0" cellpadding="0" style="max-width:520px; width:100%; background:#ffffff; border-radius:14px; padding:28px; border:1px solid #ece5dc;">
                    <tr>
                        <td>
                            <h2 style="margin:0 0 12px; color:#a81c1c;">Xác nhận địa chỉ email</h2>
                            <p style="margin:0 0 12px; font-size:14px; line-height:1.6;">
                                Xin chào <strong>{{ $hoTen }}</strong>,
                            </p>
                            <p style="margin:0 0 20px; font-size:14px; line-height:1.6;">
                                Vui lòng nhấn nút bên dưới để hoàn tất đăng ký tài khoản Nét Việt (liên kết có hiệu lực trong 30 phút):
                            </p>
                            <p style="margin:0 0 20px; text-align:center;">
                                <a href="{{ $linkXacNhan }}"
                                   style="display:inline-block; background:#a81c1c; color:#ffffff; text-decoration:none; font-weight:bold; font-size:14px; padding:12px 24px; border-radius:10px;">
                                    Xác nhận email
                                </a>
                            </p>
                            <p style="margin:0; font-size:12px; color:#78716c;">
                                Nếu bạn không yêu cầu đăng ký tài khoản này, vui lòng bỏ qua email.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>