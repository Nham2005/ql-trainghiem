<?php

// MENU BÊN TRÁI CỦA KHU QUẢN LÝ (layouts/quanly.blade.php đọc file này)
// Gồm đủ 8 chức năng của Quản lý trong báo cáo nhóm:
//   1. Theo dõi báo cáo và thống kê         -> Báo cáo thống kê > Tổng quan, Báo cáo chi tiết
//   2. DM trải nghiệm, xem chi tiết         -> Trải nghiệm > Hoạt động trải nghiệm
//   3. Quản lý lịch tổ chức                 -> Lịch tổ chức
//   4. Quản lý thông tin cá nhân            -> Thông tin cá nhân
//   5. Quản lý hướng dẫn viên               -> Hướng dẫn viên
//   6. Danh mục hoạt động trải nghiệm       -> Trải nghiệm > Danh mục trải nghiệm
//   7. Quản lý khuyến mãi                   -> Khuyến mãi
//   8. Danh mục tin tức                     -> Tin tức > Danh mục tin, Bài viết
//   (+) Xem nhân viên (mockup B02, chỉ xem) -> Nhân viên
//
// CÁCH THÊM CHỨC NĂNG MỚI: chỉ cần đặt route trong nhóm 'quanly.' của routes/web.php
// ĐÚNG TÊN ghi ở 'route' bên dưới (vd Route::resource('lich-to-chuc', ...) -> quanly.lich-to-chuc.index).
// Khi route đã tồn tại, menu tự đổi từ "Sắp có" thành link, không cần sửa file này.
//   - 'route' : trang mở ra khi bấm vào mục
//   - 'nhom'  : các route coi là "thuộc" mục này để tô sáng (cho phép dấu *)
//   - 'con'   : menu con xổ xuống (giống mục Tin tức trong mockup B15)

return [
    [
        'tieu_de' => 'TỔNG QUAN',
        'muc' => [
            ['nhan' => 'Báo cáo thống kê', 'icon' => 'tong-quan', 'con' => [
                ['nhan' => 'Tổng quan',          'route' => 'manager.dashboard',       'nhom' => 'manager.dashboard'],
                ['nhan' => 'Báo cáo chi tiết',   'route' => 'quanly.bao-cao.index',    'nhom' => 'quanly.bao-cao.*'],
            ]],
        ],
    ],
    [
        'tieu_de' => 'NHÂN SỰ',
        'muc' => [
            ['nhan' => 'Nhân viên',      'icon' => 'nhan-vien', 'route' => 'quanly.nhan-vien.index',      'nhom' => 'quanly.nhan-vien.*'],
            ['nhan' => 'Hướng dẫn viên', 'icon' => 'hdv',       'route' => 'quanly.huong-dan-vien.index', 'nhom' => 'quanly.huong-dan-vien.*'],
        ],
    ],
    [
        'tieu_de' => 'VẬN HÀNH',
        'muc' => [
            ['nhan' => 'Trải nghiệm', 'icon' => 'hoat-dong', 'con' => [
                ['nhan' => 'Danh mục trải nghiệm',  'route' => 'quanly.danh-muc-trai-nghiem.index', 'nhom' => 'quanly.danh-muc-trai-nghiem.*'],
                ['nhan' => 'Hoạt động trải nghiệm', 'route' => 'quanly.hoat-dong.index',            'nhom' => 'quanly.hoat-dong.*'],
            ]],
            ['nhan' => 'Lịch tổ chức',   'icon' => 'lich',       'route' => 'quanly.lich-to-chuc.index',   'nhom' => 'quanly.lich-to-chuc.*'],
            ['nhan' => 'Khuyến mãi',     'icon' => 'khuyen-mai', 'route' => 'quanly.khuyen-mai.index',     'nhom' => 'quanly.khuyen-mai.*'],
            ['nhan' => 'Tin tức', 'icon' => 'tin-tuc', 'con' => [
                ['nhan' => 'Danh mục tin', 'route' => 'quanly.danh-muc-tin-tuc.index', 'nhom' => 'quanly.danh-muc-tin-tuc.*'],
                ['nhan' => 'Bài viết',     'route' => 'quanly.tin-tuc.index',          'nhom' => 'quanly.tin-tuc.*'],
            ]],
        ],
    ],
    [
        'tieu_de' => 'TÀI KHOẢN',
        'muc' => [
            ['nhan' => 'Thông tin cá nhân', 'icon' => 'ca-nhan', 'route' => 'quanly.ca-nhan.index', 'nhom' => 'quanly.ca-nhan.*'],
        ],
    ],
];
