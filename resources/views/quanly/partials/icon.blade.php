{{-- Bộ icon dùng chung cho khu quản lý. Cách dùng: @include('quanly.partials.icon', ['ten' => 'sua']) --}}
@php
    $duongVe = [
        'tong-quan'   => '<path d="M4 20V10m6 10V4m6 16v-7m4 7H2"/>',
        'hdv'         => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
        'danh-muc'    => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
        'dia-diem'    => '<path d="M12 21s7-6.2 7-11.5a7 7 0 0 0-14 0C5 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/>',
        'hoat-dong'   => '<path d="M12 3a9 9 0 1 0 9 9c0-1.4-1.1-2-2.2-2H16a2 2 0 0 1-2-2V6.2C14 4.1 13.4 3 12 3Z"/><circle cx="7.5" cy="11" r="1"/><circle cx="10" cy="7" r="1"/><circle cx="9" cy="15.5" r="1"/>',
        'lich'        => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4m8-4v4"/>',
        'khuyen-mai'  => '<path d="M3 9V5a2 2 0 0 1 2-2h4l12 12-6 6L3 9Z"/><circle cx="7.5" cy="7.5" r="1.5"/>',
        'tin-tuc'     => '<path d="M5 4h11a2 2 0 0 1 2 2v14H6a2 2 0 0 1-2-2V5a1 1 0 0 1 1-1Z"/><path d="M18 9h2v9a2 2 0 0 1-2 2M8 8h6m-6 4h6m-6 4h4"/>',
        'bao-cao'     => '<path d="M3 3v18h18"/><path d="m7 15 4-4 3 3 5-6"/>',
        'them'        => '<path d="M12 5v14M5 12h14"/>',
        'sua'         => '<path d="M4 20h4L19 9a2.8 2.8 0 0 0-4-4L4 16v4Z"/><path d="m13.5 6.5 4 4"/>',
        'xoa'         => '<path d="M4 7h16M10 11v6m4-6v6M6 7l1 13h10l1-13M9 7V4h6v3"/>',
        'xem'         => '<path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z"/><circle cx="12" cy="12" r="3"/>',
        'ngung'       => '<path d="M12 3v9"/><path d="M6.3 6.8a8 8 0 1 0 11.4 0"/>',
        'khoi-phuc'   => '<path d="M4 4v6h6"/><path d="M4.5 15a8 8 0 1 0 1.9-8.3L4 10"/>',
        'tim'         => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
        'luu'         => '<path d="M5 3h11l3 3v15H5z"/><path d="M8 3v6h8V3M8 21v-7h8v7"/>',
        'quay-lai'    => '<path d="M15 18 9 12l6-6"/>',
        'tiep'        => '<path d="m9 18 6-6-6-6"/>',
        'dang-xuat'   => '<path d="M14 5h4a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-4M10 16l-4-4 4-4m-4 4h11"/>',
        'ok'          => '<circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>',
        'canh-bao'    => '<path d="M12 3 2 20h20L12 3Z"/><path d="M12 10v4m0 3h.01"/>',
        'thong-tin'   => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5m0-8h.01"/>',
        'tam-dung'    => '<circle cx="12" cy="12" r="9"/><path d="M10 9v6m4-6v6"/>',
        'tai-len'     => '<path d="M12 16V4m-5 5 5-5 5 5M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3"/>',
        'ket-thuc'    => '<circle cx="12" cy="12" r="9"/><rect x="9" y="9" width="6" height="6" rx="1"/>',
        'dong-ho'     => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'trong'       => '<path d="M4 7h16v12a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7Z"/><path d="m4 7 2-4h12l2 4M9 12h6"/>',
    ];
@endphp
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $duongVe[$ten] ?? '' !!}</svg>
