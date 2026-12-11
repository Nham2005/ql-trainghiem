<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    /**
     * Chuẩn hóa tên vai trò trong CSDL về role nội bộ.
     * Dùng chung cho controller và middleware, tránh lệch logic ở 2 nơi.
     */
    public static function chuanHoaVaiTro(?string $tenVT): ?string
    {
        $roleName = mb_strtolower(trim((string) $tenVT));

        return match ($roleName) {
            'admin', 'quản trị viên' => 'admin',
            'quản lý' => 'manager',
            'nhân viên' => 'employee',
            default => null,
        };
    }

    /**
     * $requiredRole nhận 1 role ("admin") hoặc nhiều role ("admin,manager").
     */
    public function handle(Request $request, Closure $next, string $requiredRole): Response
    {
        $staff = $request->user('staff');

        $actualRole = self::chuanHoaVaiTro($staff?->vaiTro?->TenVT);

        $allowedRoles = array_map(
            fn (string $role): string => trim($role),
            explode(',', $requiredRole)
        );

        abort_unless(in_array($actualRole, $allowedRoles, true), 403);

        return $next($request);
    }
}
