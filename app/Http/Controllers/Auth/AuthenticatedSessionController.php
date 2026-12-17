<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\KhachHang;
use App\Models\NhanVien;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function home(): RedirectResponse
    {
        if (Auth::guard('web')->check()) {
            return redirect()->route('customer.dashboard');
        }

        if (Auth::guard('staff')->check()) {
            return $this->redirectStaff(Auth::guard('staff')->user());
        }

        return redirect()->route('login');
    }

    public function create(): View|RedirectResponse
    {
        if (Auth::guard('web')->check()) {
            return redirect()->route('customer.dashboard');
        }

        if (Auth::guard('staff')->check()) {
            return $this->redirectStaff(Auth::guard('staff')->user());
        }

        return view('tai-khoan.dang-nhap');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email:rfc', 'max:100'],
            'password' => ['required', 'string', 'max:255'],
            'remember' => ['nullable', 'boolean'],
        ], [
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email chưa đúng định dạng.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        $customer = KhachHang::query()->where('Email', $credentials['email'])->first();
        $staff = NhanVien::query()->with('vaiTro')->where('Email', $credentials['email'])->first();
        $remember = $request->boolean('remember');
        $customerMatches = $customer
            && $this->isActive($customer->TrangThai)
            && Hash::check($credentials['password'], $customer->getAuthPassword());
        $staffMatches = $staff
            && $this->isActive($staff->TrangThai)
            && Hash::check($credentials['password'], $staff->getAuthPassword());

        // File mẫu có email dùng chung; nếu mật khẩu khớp cả hai hồ sơ thì ưu tiên hồ sơ nhân viên.
        if ($staffMatches) {
            $destination = $this->staffDestination($staff);

            if ($destination === null) {
                return $this->invalidCredentials();
            }

            Auth::guard('web')->logout();
            Auth::guard('staff')->login($staff, $remember);
            $request->session()->regenerate();

            return redirect()->route($destination)
                ->with('auth_toast', 'Đăng nhập thành công.');
        }

        if ($customerMatches) {
            Auth::guard('staff')->logout();
            Auth::guard('web')->login($customer, $remember);
            $request->session()->regenerate();

            $redirect = $request->input('redirect');

            // Nếu có truyền link đặt lịch (bắt đầu bằng "/" và không phải "//") thì quay về đúng link đó
            if (is_string($redirect) && str_starts_with($redirect, '/') && !str_starts_with($redirect, '//')) {
                return redirect()->to($redirect)
                    ->with('auth_toast', 'Đăng nhập thành công.');
            }

            // Nếu không có (đăng nhập bình thường) thì về trang chủ
            return redirect()->route('home')
                ->with('auth_toast', 'Đăng nhập thành công.');
        }

        return $this->invalidCredentials();
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        Auth::guard('staff')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('auth_toast', 'Bạn đã đăng xuất thành công.');
    }

    private function invalidCredentials(): RedirectResponse
    {
        return back()
            ->withErrors(['email' => 'Email hoặc mật khẩu không chính xác, hoặc tài khoản đã bị khóa.'])
            ->onlyInput('email');
    }

    private function isActive(?string $status): bool
    {
        return mb_strtolower(trim((string) $status)) === mb_strtolower('Hoạt động');
    }

    private function staffDestination(NhanVien $staff): ?string
    {
        return match ($this->staffRole($staff)) {
            'admin' => 'admin.dashboard',
            'manager' => 'manager.dashboard',
            'employee' => 'employee.dashboard',
            default => null,
        };
    }

    private function staffRole(NhanVien $staff): ?string
    {
        $roleName = mb_strtolower(trim((string) $staff->vaiTro?->TenVT));

        return match ($roleName) {
            'admin', 'quản trị viên' => 'admin',
            'quản lý' => 'manager',
            'nhân viên' => 'employee',
            default => null,
        };
    }

    private function redirectStaff(NhanVien $staff): RedirectResponse
    {
        $destination = $this->staffDestination($staff);

        if ($destination) {
            return redirect()->route($destination);
        }

        Auth::guard('staff')->logout();

        return redirect()->route('login')->withErrors(['email' => 'Tài khoản chưa được gán vai trò hợp lệ.']);
    }

    private function resolveSafeRedirect(Request $request): ?string
    {
        $redirect = $request->input('redirect');

        if (!is_string($redirect)) {
            return null;
        }

        $redirect = trim($redirect);
        if ($redirect === '') {
            return null;
        }

        // Chỉ nhận đường dẫn nội bộ bắt đầu bằng "/" và không phải "//..." (chống open redirect)
        if (str_starts_with($redirect, '/') && !str_starts_with($redirect, '//')) {
            return $redirect;
        }

        $appHost = parse_url((string) config('app.url'), PHP_URL_HOST);
        $targetHost = parse_url($redirect, PHP_URL_HOST);

        if ($appHost && $targetHost && hash_equals((string) $appHost, (string) $targetHost)) {
            $path = parse_url($redirect, PHP_URL_PATH) ?: '/';
            $query = parse_url($redirect, PHP_URL_QUERY);

            return $path . ($query ? '?' . $query : '');
        }

        return null;
    }
}
