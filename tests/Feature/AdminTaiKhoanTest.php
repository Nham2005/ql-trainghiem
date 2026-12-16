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
        Schema::dropIfExists('khuyen_mai');
        Schema::dropIfExists('tin_tuc');
        Schema::dropIfExists('huong_dan_vien');
        Schema::dropIfExists('hd_trai_nghiem');
        Schema::dropIfExists('lich_trai_nghiem');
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

    public function test_admin_profile_uses_the_admin_layout_and_shared_profile_form(): void
    {
        $this->actingAs($this->admin, 'staff')
            ->get(route('taikhoan.hoso'))
            ->assertOk()
            ->assertSee('ql-sidebar', false)
            ->assertSee('Thông tin cá nhân')
            ->assertSee(route('taikhoan.hoso.update'))
            ->assertSee(route('taikhoan.doimatkhau'));

        $this->get(route('admin.ho-so'))
            ->assertOk()
            ->assertSee('ql-sidebar', false)
            ->assertSee('Thông tin cá nhân');
    }

    public function test_manager_and_employee_details_show_role_specific_information(): void
    {
        Schema::create('lich_trai_nghiem', function (Blueprint $table): void {
            $table->integer('MaLich')->primary();
            $table->date('NgayDienRa');
            $table->time('GioBD');
            $table->string('TrangThai', 20);
            $table->integer('MaNV');
            $table->integer('MaTN');
            $table->integer('MaHDV');
        });
        Schema::create('hd_trai_nghiem', function (Blueprint $table): void {
            $table->integer('MaTN')->primary();
            $table->string('TenTN');
        });
        Schema::create('huong_dan_vien', function (Blueprint $table): void {
            $table->integer('MaHDV')->primary();
            $table->string('TenHDV');
        });
        Schema::create('tin_tuc', function (Blueprint $table): void {
            $table->integer('MaTT')->primary();
            $table->integer('MaNV');
        });
        Schema::create('khuyen_mai', function (Blueprint $table): void {
            $table->integer('MaKM')->primary();
            $table->integer('MaNV');
        });

        $managerRole = VaiTro::create(['MaVT' => 2, 'TenVT' => 'Quản lý']);
        $manager = NhanVien::create([
            'MaNV' => 2,
            'HoTen' => 'Quan Ly',
            'MatKhau' => Hash::make('password123'),
            'Email' => 'manager@example.com',
            'SDT' => '0900000002',
            'TrangThai' => 'Hoạt động',
            'MaVT' => $managerRole->MaVT,
        ]);
        $employee = NhanVien::create([
            'MaNV' => 3,
            'HoTen' => 'Nhan Vien',
            'MatKhau' => Hash::make('password123'),
            'Email' => 'employee@example.com',
            'SDT' => '0900000003',
            'TrangThai' => 'Hoạt động',
            'MaVT' => $this->employeeRole->MaVT,
        ]);
        \Illuminate\Support\Facades\DB::table('hd_trai_nghiem')->insert([
            'MaTN' => 1,
            'TenTN' => 'Gốm thủ công',
        ]);
        \Illuminate\Support\Facades\DB::table('huong_dan_vien')->insert([
            'MaHDV' => 1,
            'TenHDV' => 'Hướng dẫn viên A',
        ]);
        \Illuminate\Support\Facades\DB::table('lich_trai_nghiem')->insert([
            'MaLich' => 1,
            'NgayDienRa' => today()->addDays(2)->toDateString(),
            'GioBD' => '10:00:00',
            'TrangThai' => 'Còn chỗ',
            'MaNV' => $employee->MaNV,
            'MaTN' => 1,
            'MaHDV' => 1,
        ]);
        \Illuminate\Support\Facades\DB::table('tin_tuc')->insert([
            'MaTT' => 1,
            'MaNV' => $manager->MaNV,
        ]);
        \Illuminate\Support\Facades\DB::table('khuyen_mai')->insert([
            'MaKM' => 1,
            'MaNV' => $manager->MaNV,
        ]);

        $this->actingAs($manager, 'staff')
            ->get(route('quanly.nhan-vien.index'))
            ->assertOk()
            ->assertSee('Ca trong tháng')
            ->assertSee('1 ca sắp tới');

        $this->get(route('quanly.nhan-vien.show', $employee))
            ->assertOk()
            ->assertSee('Ca phụ trách tháng này')
            ->assertSee('Các ca sắp tới phụ trách (check-in khách)')
            ->assertSee('Gốm thủ công')
            ->assertSee('Hướng dẫn viên A')
            ->assertDontSee('Tin tức đã đăng')
            ->assertDontSee('Khuyến mãi đã tạo');

        $this->get(route('quanly.nhan-vien.show', $manager))
            ->assertOk()
            ->assertSee('Tin tức đã đăng')
            ->assertSee('Khuyến mãi đã tạo')
            ->assertSee('1 bài')
            ->assertSee('1 mã')
            ->assertDontSee('Các ca sắp tới phụ trách (check-in khách)');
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
        $this->actingAs($employee, 'staff')
            ->get(route('taikhoan.hoso'))
            ->assertOk()
            ->assertSee(route('taikhoan.hoso.update'));

        $this->actingAs($manager, 'staff')
            ->get(route('quanly.ca-nhan.index'))
            ->assertOk()
            ->assertSee('Thông tin cá nhân')
            ->assertSee(route('taikhoan.hoso.update'))
            ->assertSee(route('taikhoan.doimatkhau'));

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
