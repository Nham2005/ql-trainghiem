{{-- Nội dung email gửi mã OTP. Email nên dùng CSS inline vì nhiều ứng dụng mail không đọc thẻ <style>. --}}
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
</head>
<body style="margin:0;padding:24px;background:#FFFAF2;font-family:Arial,Helvetica,sans-serif;color:#2b1a18;">
    <div style="max-width:480px;margin:auto;background:#ffffff;border:1px solid #eee2d8;border-top:4px solid #B3141B;border-radius:8px;padding:28px;">
        <h2 style="margin:0 0 4px;color:#B3141B;font-family:Georgia,serif;">Nét Việt</h2>
        <p style="margin:0 0 20px;color:#9b6a08;font-size:11px;letter-spacing:2px;font-weight:bold;">TRẢI NGHIỆM VĂN HÓA</p>

        <p>Xin chào <strong>{{ $hoTen }}</strong>,</p>
        <p>Bạn vừa yêu cầu đặt lại mật khẩu. Mã xác thực của bạn là:</p>

        <p style="margin:24px 0;padding:14px;background:#fff3d7;border-radius:8px;text-align:center;font-size:32px;font-weight:bold;letter-spacing:10px;color:#7F0E12;">
            {{ $ma }}
        </p>

        <p>Mã có hiệu lực trong <strong>{{ $soPhut }} phút</strong>. Vui lòng không chia sẻ mã này cho bất kỳ ai.</p>
        <p style="color:#8a7b74;font-size:13px;">Nếu bạn không yêu cầu đặt lại mật khẩu, hãy bỏ qua email này. Mật khẩu của bạn vẫn được giữ nguyên.</p>
    </div>
</body>
</html>
