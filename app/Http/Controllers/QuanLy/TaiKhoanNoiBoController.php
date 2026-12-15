<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Http\Middleware\EnsureUserRole;
use App\Models\NhanVien;
use App\Models\VaiTro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class TaiKhoanNoiBoController extends Controller
{
    private const HOAT_DONG = 'Hoạt động';
    private const BI_KHOA = 'Bị khóa';

    public function index(Request $request)
    {
        $vaiTros = $this->vaiTroNoiBo();
        $query = NhanVien::query()->with('vaiTro')->whereIn('MaVT', $vaiTros->pluck('MaVT'));
        $tuKhoa = trim((string) $request->query('tu_khoa'));

        $query->when($tuKhoa !== '', fn ($q) => $q->where(fn ($q) => $q
            ->where('HoTen', 'like', "%{$tuKhoa}%")
            ->orWhere('Email', 'like', "%{$tuKhoa}%")
            ->orWhere('SDT', 'like', "%{$tuKhoa}%")))
            ->when($request->filled('MaVT'), fn ($q) => $q->where('MaVT', $request->query('MaVT')))
            ->when($request->filled('trang_thai'), fn ($q) => $q->where('TrangThai', $request->query('trang_thai')));

        return view('admin.tai-khoan.index', array_merge($this->adminLayoutData(), [
            'taiKhoans' => $query->orderBy('MaNV')->paginate(12)->withQueryString(),
            'vaiTros' => $vaiTros,
            'tongSo' => NhanVien::whereIn('MaVT', $vaiTros->pluck('MaVT'))->count(),
            'soHoatDong' => NhanVien::whereIn('MaVT', $vaiTros->pluck('MaVT'))->where('TrangThai', self::HOAT_DONG)->count(),
            'soBiKhoa' => NhanVien::whereIn('MaVT', $vaiTros->pluck('MaVT'))->where('TrangThai', self::BI_KHOA)->count(),
        ]));
    }

    public function vaiTro()
    {
        $vaiTros = VaiTro::orderBy('MaVT')->get();
        $counts = $vaiTros->map(function (VaiTro $vaiTro) {
            $vaiTro->setAttribute('so_tai_khoan', NhanVien::where('MaVT', $vaiTro->MaVT)->count());
            return $vaiTro;
        });

        $permissions = [
            ['Quản lý tài khoản & vai trò', 'admin', '-', '-'],
            ['Báo cáo thống kê', 'admin', 'manager', '-'],
            ['Quản lý nhân viên, hướng dẫn viên', '-', 'manager', '-'],
            ['Danh mục, lịch, khuyến mãi, tin tức', '-', 'manager', '-'],
            ['Check-in khách hàng', '-', '-', 'employee'],
            ['Kiểm duyệt & phản hồi đánh giá', '-', '-', 'employee'],
            ['Trả lời tin nhắn tư vấn', '-', '-', 'employee'],
            ['Xử lý hoàn tiền', '-', '-', 'employee'],
        ];

        return view('admin.vai-tro.index', array_merge($this->adminLayoutData(), [
            'vaiTros' => $counts,
            'permissions' => $permissions,
        ]));
    }

    public function hoSoCaNhan()
    {
        $admin = auth('staff')->user();
        $admin->load('vaiTro');
        return view('admin.ho-so', array_merge($this->adminLayoutData(), compact('admin')));
    }

    public function capNhatHoSoCaNhan(Request $request)
    {
        /** @var \App\Models\NhanVien $admin */
        $admin = auth('staff')->user();

        if ($request->input('loai_cap_nhat') === 'mat_khau') {
            $request->validate([
                'mat_khau_cu' => ['required'],
                'MatKhau' => ['required', 'string', 'min:8', 'confirmed'],
            ], [
                'MatKhau.min' => 'Mật khẩu mới phải từ 8 ký tự trở lên.',
                'MatKhau.confirmed' => 'Xác nhận mật khẩu mới không khớp.',
            ]);

            if (!Hash::check($request->mat_khau_cu, $admin->MatKhau)) {
                return back()->withErrors(['mat_khau_cu' => 'Mật khẩu hiện tại không chính xác.']);
            }

            $admin->update(['MatKhau' => Hash::make($request->MatKhau)]);
            return back()->with('status', 'Đã đổi mật khẩu tài khoản Admin thành công.');
        }

        $data = $request->validate([
            'HoTen' => ['required', 'string', 'max:50'],
            'Email' => ['required', 'email', 'max:100', Rule::unique('nhan_vien', 'Email')->ignore($admin->MaNV, 'MaNV')],
            'SDT' => ['required', 'regex:/^[0-9]{9,15}$/'],
        ]);

        $admin->update($data);
        return back()->with('status', 'Đã cập nhật thông tin cá nhân.');
    }

    public function create()
    {
        return view('admin.tai-khoan.form', array_merge($this->adminLayoutData(), ['taiKhoan' => new NhanVien(), 'vaiTros' => $this->vaiTroNoiBo(), 'taoMoi' => true]));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['MatKhau'] = Hash::make($data['MatKhau']);
        $data['TrangThai'] = self::HOAT_DONG;
        NhanVien::create($data);

        return redirect()->route('admin.tai-khoan.index')->with('status', 'Đã cấp tài khoản nhân viên.');
    }

    public function show(NhanVien $taiKhoan)
    {
        $this->ensureInternalRole($taiKhoan);
        return view('admin.tai-khoan.show', array_merge($this->adminLayoutData(), compact('taiKhoan')));
    }

    public function edit(NhanVien $taiKhoan)
    {
        $this->ensureInternalRole($taiKhoan);
        return view('admin.tai-khoan.form', array_merge($this->adminLayoutData(), ['taiKhoan' => $taiKhoan, 'vaiTros' => $this->vaiTroNoiBo(), 'taoMoi' => false]));
    }

    public function update(Request $request, NhanVien $taiKhoan)
    {
        $this->ensureInternalRole($taiKhoan);
        $data = $this->validated($request, $taiKhoan);
        abort_if($taiKhoan->MaNV === auth('staff')->id() && (int) $data['MaVT'] !== (int) $taiKhoan->MaVT, 422, 'Bạn không thể tự đổi vai trò tài khoản đang đăng nhập.');
        if (empty($data['MatKhau'])) unset($data['MatKhau']);
        else $data['MatKhau'] = Hash::make($data['MatKhau']);

        $this->protectLastAdmin($taiKhoan, $data['MaVT']);
        $taiKhoan->update($data);
        return redirect()->route('admin.tai-khoan.show', $taiKhoan)->with('status', 'Đã cập nhật tài khoản.');
    }

    public function doiTrangThai(NhanVien $taiKhoan)
    {
        $this->ensureInternalRole($taiKhoan);
        abort_if($taiKhoan->MaNV === auth('staff')->id(), 422, 'Bạn không thể khóa tài khoản đang đăng nhập.');
        if ($taiKhoan->TrangThai === self::HOAT_DONG) {
            $this->protectLastAdmin($taiKhoan, $taiKhoan->MaVT, true);
            $taiKhoan->update(['TrangThai' => self::BI_KHOA]);
            $message = 'Đã khóa tài khoản.';
        } else {
            $taiKhoan->update(['TrangThai' => self::HOAT_DONG]);
            $message = 'Đã mở khóa tài khoản.';
        }
        return back()->with('status', $message);
    }

    private function adminLayoutData(): array
    {
        $admin = auth('staff')->user();
        return [
            'name' => $admin->HoTen,
            'role' => $admin->vaiTro?->TenVT ?? 'Quản trị viên',
            'roleKey' => 'admin',
            'menuItems' => [
                ['label' => 'Tài khoản & phân quyền', 'icon' => '♙', 'url' => route('admin.tai-khoan.index'), 'active' => 'admin.tai-khoan.*'],
                ['label' => 'Khách hàng', 'icon' => '♙', 'url' => route('admin.khach-hang.index'), 'active' => 'admin.khach-hang.*'],
                ['label' => 'Vai trò & phân quyền', 'icon' => '♙', 'url' => route('admin.vai-tro.index'), 'active' => 'admin.vai-tro.*'],
                ['label' => 'Thông tin cá nhân', 'icon' => '♙', 'url' => route('taikhoan.hoso'), 'active' => 'taikhoan.hoso'],
            ],
        ];
    }
    private function validated(Request $request, ?NhanVien $taiKhoan = null): array
    {
        $passwordRule = $taiKhoan ? ['nullable', 'string', 'min:8', 'confirmed'] : ['required', 'string', 'min:8', 'confirmed'];
        return $request->validate([
            'HoTen' => ['required', 'string', 'max:50'],
            'Email' => [
                'required',
                'email:rfc',
                'max:100',
                Rule::unique('nhan_vien', 'Email')->ignore($taiKhoan?->MaNV, 'MaNV'),
                Rule::unique('khach_hang', 'Email'),
            ],
            'SDT' => ['required', 'regex:/^[0-9]{9,15}$/'],
            'MaVT' => ['required', Rule::in($this->vaiTroNoiBo()->pluck('MaVT')->all())],
            'MatKhau' => $passwordRule,
        ], [
            'Email.unique' => 'Email này đã được sử dụng.',
            'MatKhau.confirmed' => 'Mật khẩu xác nhận không khớp.',
            'MatKhau.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'SDT.regex' => 'Số điện thoại chỉ gồm 9-15 chữ số.',
        ]);
    }

    private function vaiTroNoiBo()
    {
        return VaiTro::orderBy('MaVT')->get()->filter(fn ($role) => in_array(
            EnsureUserRole::chuanHoaVaiTro($role->TenVT), ['admin', 'manager', 'employee'], true
        ))->values();
    }

    private function ensureInternalRole(NhanVien $taiKhoan): void
    {
        abort_unless($this->vaiTroNoiBo()->pluck('MaVT')->contains($taiKhoan->MaVT), 404);
    }

    private function protectLastAdmin(NhanVien $taiKhoan, int|string $vaiTroMoi, bool $locking = false): void
    {
        $roleMoi = VaiTro::find($vaiTroMoi);
        $isAdmin = EnsureUserRole::chuanHoaVaiTro($taiKhoan->vaiTro?->TenVT) === 'admin';
        $staysAdmin = EnsureUserRole::chuanHoaVaiTro($roleMoi?->TenVT) === 'admin';
        if (!$isAdmin || ($staysAdmin && !$locking) || $taiKhoan->TrangThai !== self::HOAT_DONG) return;
        $adminsHoatDong = NhanVien::with('vaiTro')
            ->where('TrangThai', self::HOAT_DONG)
            ->get()
            ->filter(fn (NhanVien $nhanVien) => EnsureUserRole::chuanHoaVaiTro($nhanVien->vaiTro?->TenVT) === 'admin')
            ->count();
        abort_if($adminsHoatDong <= 1, 422, 'Không thể hạ quyền hoặc khóa Admin hoạt động cuối cùng.');
    }
}
