{{-- Ảnh đại diện HDV: có ảnh thì hiện ảnh, không có thì hiện chữ viết tắt (VD: Lê Văn Hòa -> VH) --}}
@php
    $tu = preg_split('/\s+/u', trim($hdv->TenHDV));
    $vietTat = mb_strtoupper(mb_substr($tu[max(count($tu) - 2, 0)], 0, 1) . (count($tu) > 1 ? mb_substr(end($tu), 0, 1) : ''));
    $mau = ['#b3141b', '#a57800', '#7f0e12', '#2f5c96', '#2f7a45', '#6b3fa0'][$hdv->MaHDV % 6];
    $coAnh = $hdv->HinhAnh && Storage::disk('public')->exists($hdv->HinhAnh);
@endphp
<span @class(['avatar', 'lon' => $lon ?? false]) style="background: {{ $mau }}">
    @if ($coAnh)
        <img src="{{ asset('storage/' . $hdv->HinhAnh) }}" alt="{{ $hdv->TenHDV }}">
    @else
        {{ $vietTat }}
    @endif
</span>
