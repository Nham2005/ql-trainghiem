{{-- Avatar chữ viết tắt của nhân viên (VD: Hồ Minh Tâm -> MT) --}}
@php
    $tu = preg_split('/\s+/u', trim($nv->HoTen));
    $vietTat = mb_strtoupper(mb_substr($tu[max(count($tu) - 2, 0)], 0, 1) . (count($tu) > 1 ? mb_substr(end($tu), 0, 1) : ''));
    $mau = ['#2f5c96', '#2f7a45', '#6b3fa0', '#c2551a', '#b3141b', '#a57800'][$nv->MaNV % 6];
@endphp
<span @class(['avatar', 'lon' => $lon ?? false]) style="background: {{ $mau }}">{{ $vietTat }}</span>
