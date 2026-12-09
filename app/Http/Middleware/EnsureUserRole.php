<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    public function handle(Request $request, Closure $next, string $requiredRole): Response
    {
        $staff = $request->user('staff');
        $roleName = mb_strtolower(trim((string) $staff?->vaiTro?->TenVT));

        $actualRole = match ($roleName) {
            'admin', 'quản trị viên' => 'admin',
            'quản lý' => 'manager',
            'nhân viên' => 'employee',
            default => null,
        };

        abort_unless($actualRole === $requiredRole, 403);

        return $next($request);
    }
}
