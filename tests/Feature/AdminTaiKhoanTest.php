<?php

namespace Tests\Feature;

use App\Models\NhanVien;
use App\Models\VaiTro;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use App\Models\KhachHang;
use Tests\TestCase;

class AdminTaiKhoanTest extends TestCase
{
    protected VaiTro $adminRole;
    protected VaiTro $employeeRole;
    protected NhanVien $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('vai_tro', function (Blueprint $table): void {
            $table->integer('MaVT')->primary();
            $table->string('TenVT', 50);
        });
        Schema::create('nhan_vien', function (Blueprint $table): void {
            $table->integer('MaNV')->primary();
            $table->string('HoTen', 50);
            $table->string('MatKhau', 255);
            $table->string('Email', 100)->unique();
            $table->string('SDT', 15);
            $table->string('TrangThai', 20);
            $table->integer('MaVT');
        });
        Schema::create('khach_hang', function (Blueprint $table): void {
            $table->integer('MaKH')->primary();
            $table->string('HoTen', 50);
            $table->string('Email', 100)->unique();
            $table->string('MatKhau', 255);
            $table->string('SDT', 15);
            $table->string('TrangThai', 20);
        });
        Schema::create('don_dat_lich', function (Blueprint $table): void {
            $table->integer('MaDon')->primary();
            $table->integer('MaKH');
            $table->string('MaVe', 50)->nullable();
            $table->dateTime('ThoiGianDat')->nullable();
            $table->string('TrangThai', 30)->nullable();
            $table->decimal('TongTien', 12, 0)->default(0);
        });

        $this->adminRole = VaiTro::create(['MaVT' => 1, 'TenVT' => 'Admin']);
        $this->employeeRole = VaiTro::create(['MaVT' => 3, 'TenVT' => 'Nhân viên']);
        $this->admin = NhanVien::create([
            'MaNV' => 1,
            'HoTen' => 'Quản trị viên',
            'MatKhau' => Hash::make('password123'),
            'Email' => 'admin@example.com',
            'SDT' => '0900000001',
            'TrangThai' => 'Hoạt động',
            'MaVT' => $this->adminRole->MaVT,
        ]);
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('don_dat_lich');
        Schema::dropIfExists('khach_hang');
        Schema::dropIfExists('nhan_vien');
        Schema::dropIfExists('vai_tro');
        parent::tearDown();
    }

    public function test_admin_can_create_update_lock_and_unlock_internal_account(): void
    {
        $this->actingAs($this->admin, 'staff');

        $this->post(route('admin.tai-khoan.store'), [
            'HoTen' => 'Nguyen Van A',
            'Email' => 'nhanvien@example.com',
            'SDT' => '0901234567',
            'MaVT' => $this->employeeRole->MaVT,
            'MatKhau' => 'password123',
            'MatKhau_confirmation' => 'password123',
        ])->assertRedirect(route('admin.tai-khoan.index'));

        $employee = NhanVien::where('Email', 'nhanvien@example.com')->firstOrFail();
        $this->get(route('admin.tai-khoan.show', $employee))->assertOk();

        $this->put(route('admin.tai-khoan.update', $employee), [
            'HoTen' => 'Nguyen Van B',
            'Email' => 'nhanvien@example.com',
            'SDT' => '0907654321',
            'MaVT' => $this->employeeRole->MaVT,
        ])->assertRedirect(route('admin.tai-khoan.show', $employee));

        $this->patch(route('admin.tai-khoan.trang-thai', $employee))
            ->assertRedirect();
        $this->assertSame('Bị khóa', $employee->fresh()->TrangThai);

        $this->patch(route('admin.tai-khoan.trang-thai', $employee))
            ->assertRedirect();
        $this->assertSame('Hoạt động', $employee->fresh()->TrangThai);
    }

    public function test_admin_cannot_lock_the_last_active_admin(): void
    {
        $this->actingAs($this->admin, 'staff');

        $this->patch(route('admin.tai-khoan.trang-thai', $this->admin))
            ->assertUnprocessable();
    }

    public function test_employee_email_cannot_match_customer_email(): void
    {
        $this->actingAs($this->admin, 'staff');

        \Illuminate\Support\Facades\DB::table('khach_hang')->insert([
            'MaKH' => 1,
            'HoTen' => 'Khach',
            'Email' => 'used@example.com',
            'MatKhau' => Hash::make('password123'),
            'SDT' => '0900000002',
            'TrangThai' => 'Hoạt động',
        ]);

        $this->post(route('admin.tai-khoan.store'), [
            'HoTen' => 'Nhan Vien',
            'Email' => 'used@example.com',
            'SDT' => '0901234567',
            'MaVT' => $this->employeeRole->MaVT,
            'MatKhau' => 'password123',
            'MatKhau_confirmation' => 'password123',
        ])->assertSessionHasErrors('Email');
    }

    public function test_admin_can_view_update_lock_and_unlock_customer(): void
    {
        $this->actingAs($this->admin, 'staff');
        $customer = KhachHang::create([
            'MaKH' => 10,
            'HoTen' => 'Khach Hang A',
            'Email' => 'khach@example.com',
            'MatKhau' => Hash::make('password123'),
            'SDT' => '0912345678',
            'TrangThai' => 'Hoạt động',
        ]);

        $this->get(route('admin.khach-hang.index'))->assertOk();
        $this->get(route('admin.khach-hang.show', $customer))->assertOk();
        $this->get(route('admin.khach-hang.edit', $customer))->assertOk();

        $this->put(route('admin.khach-hang.update', $customer), [
            'HoTen' => 'Khach Hang B',
            'Email' => 'khach-moi@example.com',
            'SDT' => '0987654321',
        ])->assertRedirect(route('admin.khach-hang.show', $customer));

        $this->assertSame('Khach Hang B', $customer->fresh()->HoTen);

        $this->patch(route('admin.khach-hang.trang-thai', $customer))
            ->assertRedirect();
        $this->assertSame('Bị khóa', $customer->fresh()->TrangThai);

        $this->patch(route('admin.khach-hang.trang-thai', $customer))
            ->assertRedirect();
        $this->assertSame('Hoạt động', $customer->fresh()->TrangThai);
    }

    public function test_admin_customer_update_rejects_employee_email(): void
    {
        $this->actingAs($this->admin, 'staff');
        $customer = KhachHang::create([
            'MaKH' => 11,
            'HoTen' => 'Khach Hang',
            'Email' => 'khach2@example.com',
            'MatKhau' => Hash::make('password123'),
            'SDT' => '0912345678',
            'TrangThai' => 'Hoạt động',
        ]);

        $this->put(route('admin.khach-hang.update', $customer), [
            'HoTen' => 'Khach Hang',
            'Email' => 'admin@example.com',
            'SDT' => '0912345678',
        ])->assertSessionHasErrors('Email');
    }

    public function test_admin_can_open_role_permission_matrix(): void
    {
        $this->actingAs($this->admin, 'staff');

        VaiTro::create(['MaVT' => 2, 'TenVT' => 'Quản lý']);

        $this->get(route('admin.vai-tro.index'))
            ->assertOk()
            ->assertSee('Vai trò & phân quyền')
            ->assertSee('Ma trận phân quyền');
    }

    public function test_all_four_roles_can_update_their_own_profile_through_the_shared_endpoint(): void
    {
        $managerRole = VaiTro::create(['MaVT' => 2, 'TenVT' => 'Quản lý']);
        $employee = NhanVien::create([
            'MaNV' => 2,
            'HoTen' => 'Nhan Vien',
            'MatKhau' => Hash::make('password123'),
            'Email' => 'employee@example.com',
            'SDT' => '0900000002',
            'TrangThai' => 'Hoạt động',
            'MaVT' => $this->employeeRole->MaVT,
        ]);
        $manager = NhanVien::create([
            'MaNV' => 3,
            'HoTen' => 'Quan Ly',
            'MatKhau' => Hash::make('password123'),
            'Email' => 'manager@example.com',
            'SDT' => '0900000003',
            'TrangThai' => 'Hoạt động',
            'MaVT' => $managerRole->MaVT,
        ]);
        $customer = KhachHang::create([
            'MaKH' => 10,
            'HoTen' => 'Khach Hang',
            'Email' => 'customer@example.com',
            'MatKhau' => Hash::make('password123'),
            'SDT' => '0900000010',
            'TrangThai' => 'Hoạt động',
        ]);

        foreach ([$this->admin, $manager, $employee] as $staff) {
            $this->actingAs($staff, 'staff')
                ->post(route('taikhoan.hoso.update'), [
                    'HoTen' => 'Ten da cap nhat',
                    'Email' => $staff->Email,
                    'SDT' => '0912345678',
                ])
                ->assertRedirect();

            $this->assertSame('Ten da cap nhat', $staff->fresh()->HoTen);
        }

        $this->actingAs($customer, 'web')
            ->get(route('taikhoan.hoso'))
            ->assertRedirect(route('khachhang.hoso'));

        $this->actingAs($customer, 'web')
            ->post(route('taikhoan.hoso.update'), [
                'HoTen' => 'Khach da cap nhat',
                'SDT' => '0987654321',
            ])
            ->assertRedirect();

        $this->assertSame('Khach da cap nhat', $customer->fresh()->HoTen);
        $this->assertSame('0987654321', $customer->fresh()->SDT);
    }
}
