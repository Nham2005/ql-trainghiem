<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;

// Đọc config/menu_quanly.php (chia theo nhóm: Tổng quan, Vận hành, Tài khoản) và tính sẵn cho từng mục:
// - 'link'    : đường dẫn, null nếu route chưa có (hiện "Sắp có")
// - 'dang_mo' : true nếu trang hiện tại thuộc mục này
// - 'con'     : menu con (nếu có), mỗi mục con cũng có 'link' và 'dang_mo'
class MenuQuanLy
{
    public static function lay(): array
    {
        return array_map(function (array $nhom) {
            $nhom['muc'] = array_map(fn ($muc) => self::tinhMuc($muc), $nhom['muc']);

            return $nhom;
        }, config('menu_quanly', []));
    }

    private static function tinhMuc(array $muc): array
    {
        if (! empty($muc['con'])) {
            $muc['con'] = array_map(fn ($con) => self::tinh($con), $muc['con']);
            $muc['link'] = collect($muc['con'])->firstWhere('link', '!=', null)['link'] ?? null;
            $muc['dang_mo'] = collect($muc['con'])->contains('dang_mo', true);

            return $muc;
        }

        return self::tinh($muc) + ['con' => []];
    }

    private static function tinh(array $muc): array
    {
        $muc['link'] = Route::has($muc['route']) ? route($muc['route']) : null;
        $muc['dang_mo'] = request()->routeIs($muc['nhom']);

        return $muc;
    }
}
