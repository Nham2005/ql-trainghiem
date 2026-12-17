{{-- Font chữ dùng chung cho toàn bộ website (cả 2 font đều hỗ trợ đầy đủ tiếng Việt):
     - Be Vietnam Pro: chữ thường, nút, bảng, form
     - Lora: tiêu đề, logo
     Trang nào cũng @include file này trong <head> để không bị lỗi dấu (VD: "Tuyế t"). --}}
<link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}?v={{ filemtime(public_path('images/logo.png')) }}">
<link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v={{ filemtime(public_path('favicon.ico')) }}">
<link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}?v={{ filemtime(public_path('images/logo.png')) }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Lora:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap&subset=vietnamese" rel="stylesheet">
