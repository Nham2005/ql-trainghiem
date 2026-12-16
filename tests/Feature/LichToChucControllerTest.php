<?php

namespace Tests\Feature;

use App\Mail\CapNhatPhanCongLichMail;
use App\Mail\DoiLichMail;
use App\Mail\LichMoiMail;
use App\Models\HDTraiNghiem;
use App\Models\HuongDanVien;
use App\Models\KhachHang;
use App\Models\LichTraiNghiem;
use App\Models\NhanVien;
use App\Models\VaiTro;
use App\Services\GoogleMailException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Mail\Mailer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Mockery;
use Tests\TestCase;

class LichToChucControllerTest extends TestCase
{
    protected NhanVien $manager;

    protected HDTraiNghiem $activity;

    protected HuongDanVien $guide;

    protected NhanVien $employee;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'mail.mailers.schedule' => [
                'transport' => 'smtp',
                'scheme' => 'smtp',
                'host' => 'smtp.gmail.com',
                'port' => 587,
                'username' => 'manager@gmail.com',
                'password' => 'abcdefghijklmnop',
            ],
        ]);

        Schema::create('vai_tro', function (Blueprint $table): void {
            $table->increments('MaVT');
            $table->string('TenVT', 50);
        });
        Schema::create('nhan_vien', function (Blueprint $table): void {
            $table->increments('MaNV');
            $table->string('HoTen', 50);
            $table->string('MatKhau', 255);
            $table->string('Email', 100);
            $table->string('SDT', 15);
            $table->string('TrangThai', 20);
            $table->integer('MaVT');
        });
        Schema::create('huong_dan_vien', function (Blueprint $table): void {
            $table->increments('MaHDV');
            $table->string('TenHDV', 50);
            $table->string('SDT', 15);
            $table->string('Email', 100);
            $table->string('TrangThai', 20);
        });
        Schema::create('hd_trai_nghiem', function (Blueprint $table): void {
            $table->integer('MaTN')->primary();
            $table->string('TenTN', 200);
            $table->string('TrangThai', 20);
            $table->date('NgayBD')->nullable();
            $table->date('NgayKT')->nullable();
            $table->integer('MaDM')->nullable();
            $table->integer('MaDD')->nullable();
        });
        Schema::create('lich_trai_nghiem', function (Blueprint $table): void {
            $table->increments('MaLich');
            $table->date('NgayDienRa');
            $table->time('GioBD');
            $table->integer('SoChoToiDa');
            $table->string('TrangThai', 20);
            $table->integer('MaTN');
            $table->integer('MaHDV');
            $table->integer('MaNV');
            $table->string('LyDoDoi', 500)->nullable();
            $table->integer('MaLichMoi')->nullable();
        });
        Schema::create('khach_hang', function (Blueprint $table): void {
            $table->increments('MaKH');
            $table->string('HoTen', 100);
            $table->string('Email', 100)->nullable();
        });
        Schema::create('don_dat_lich', function (Blueprint $table): void {
            $table->increments('MaDon');
            $table->integer('MaKH');
            $table->integer('MaLich');
            $table->integer('SLNguoiLon')->default(1);
            $table->integer('SLTreEm')->default(0);
            $table->string('TrangThai', 30);
            $table->string('LyDoHuy', 500)->nullable();
        });
        VaiTro::create(['TenVT' => 'Quản lý']);
        VaiTro::create(['TenVT' => 'Nhân viên']);
        VaiTro::create(['TenVT' => 'Admin']);
        $this->manager = NhanVien::create([
            'HoTen' => 'Quản lý',
            'MatKhau' => 'password',
            'Email' => 'manager@example.com',
            'SDT' => '0900000001',
            'TrangThai' => 'Hoạt động',
            'MaVT' => 1,
        ]);
        $this->employee = $this->createEmployee(2, 'employee@example.com');
        $this->guide = $this->createGuide(1, 'guide@example.com');

        $this->activity = HDTraiNghiem::create([
            'MaTN' => 1,
            'TenTN' => 'Trải nghiệm văn hóa',
            'TrangThai' => 'Đang mở',
            'NgayBD' => today()->toDateString(),
            'NgayKT' => today()->addMonth()->toDateString(),
        ]);
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('don_dat_lich');
        Schema::dropIfExists('khach_hang');
        Schema::dropIfExists('lich_trai_nghiem');
        Schema::dropIfExists('hd_trai_nghiem');
        Schema::dropIfExists('huong_dan_vien');
        Schema::dropIfExists('nhan_vien');
        Schema::dropIfExists('vai_tro');

        parent::tearDown();
    }

    public function test_creating_schedule_emails_the_assigned_guide(): void
    {
        $mailer = Mockery::mock(Mailer::class);
        $mailer->shouldReceive('send')
            ->once()
            ->withArgs(function (LichMoiMail $message): bool {
                $envelope = $message->envelope();

                return $message->senderEmail === 'manager@gmail.com'
                    && $envelope->from->address === 'manager@gmail.com'
                    && $envelope->hasTo('guide@example.com')
                    && str_contains(view('thu-dien-tu.lich-moi', ['lich' => $message->lich])->render(), 'Trải nghiệm văn hóa');
            });
        Mail::shouldReceive('mailer')
            ->once()
            ->with('schedule')
            ->andReturn($mailer);

        $this->actingAs($this->manager, 'staff')
            ->post(route('quanly.lich-to-chuc.store'), $this->scheduleData())
            ->assertRedirect(route('quanly.lich-to-chuc.index'));

        $this->assertDatabaseCount('lich_trai_nghiem', 1);
    }

    public function test_schedule_email_can_be_resent_to_the_guide(): void
    {
        $schedule = $this->createSchedule($this->guide, $this->employee);
        $mailer = Mockery::mock(Mailer::class);
        $mailer->shouldReceive('send')
            ->once()
            ->withArgs(fn (LichMoiMail $message): bool => $message->envelope()->hasTo('guide@example.com'));
        Mail::shouldReceive('mailer')
            ->once()
            ->with('schedule')
            ->andReturn($mailer);

        $this->actingAs($this->manager, 'staff')
            ->post(route('quanly.lich-to-chuc.gui-email-hdv', $schedule))
            ->assertSessionHas('toast_ok', 'Đã gửi lại thông tin lịch đến hướng dẫn viên.');
    }

    public function test_schedule_is_not_created_without_smtp_credentials_in_configuration(): void
    {
        config(['mail.mailers.schedule.password' => null]);

        $this->actingAs($this->manager, 'staff')
            ->post(route('quanly.lich-to-chuc.store'), $this->scheduleData())
            ->assertSessionHasErrors('gmail');

        $this->assertDatabaseCount('lich_trai_nghiem', 0);
    }

    public function test_schedule_is_rejected_when_the_guide_is_already_booked_at_that_time(): void
    {
        $otherEmployee = $this->createEmployee(3, 'other-employee@example.com');
        $this->createSchedule($this->guide, $otherEmployee);

        $this->actingAs($this->manager, 'staff')
            ->post(route('quanly.lich-to-chuc.store'), $this->scheduleData())
            ->assertSessionHasErrors('MaHDV');

        $this->assertDatabaseCount('lich_trai_nghiem', 1);
    }

    public function test_exact_duplicate_schedule_is_rejected(): void
    {
        $this->createSchedule($this->guide, $this->employee);

        $this->actingAs($this->manager, 'staff')
            ->post(route('quanly.lich-to-chuc.store'), $this->scheduleData())
            ->assertSessionHasErrors(['MaHDV', 'MaNV']);

        $this->assertDatabaseCount('lich_trai_nghiem', 1);
    }

    public function test_schedule_is_rejected_when_the_employee_is_already_booked_at_that_time(): void
    {
        $otherGuide = $this->createGuide(2, 'other-guide@example.com');
        $this->createSchedule($otherGuide, $this->employee);

        $this->actingAs($this->manager, 'staff')
            ->post(route('quanly.lich-to-chuc.store'), $this->scheduleData())
            ->assertSessionHasErrors('MaNV');

        $this->assertDatabaseCount('lich_trai_nghiem', 1);
    }

    public function test_schedule_edit_keeps_activity_date_and_time_and_marks_full_capacity(): void
    {
        $schedule = $this->createSchedule($this->guide, $this->employee);
        $customer = $this->createCustomer('customer@example.com');
        $this->createBooking($customer, $schedule, 'Đã thanh toán', 1, 1);
        $newGuide = $this->createGuide(2, 'new-guide@example.com');
        $newEmployee = $this->createEmployee(3, 'new-employee@example.com');

        $this->actingAs($this->manager, 'staff')
            ->get(route('quanly.lich-to-chuc.edit', $schedule))
            ->assertOk()
            ->assertDontSee('name="MaTN"', false)
            ->assertDontSee('name="NgayDienRa"', false)
            ->assertDontSee('name="GioBD"', false);

        $this->put(route('quanly.lich-to-chuc.update', $schedule), [
            'MaTN' => 999,
            'NgayDienRa' => today()->addDays(10)->toDateString(),
            'GioBD' => '15:30',
            'MaHDV' => $newGuide->MaHDV,
            'MaNV' => $newEmployee->MaNV,
            'SoChoToiDa' => 2,
            'TrangThai' => 'Còn chỗ',
        ])->assertRedirect(route('quanly.lich-to-chuc.index'));

        $this->assertDatabaseHas('lich_trai_nghiem', [
            'MaLich' => $schedule->MaLich,
            'MaTN' => $this->activity->MaTN,
            'NgayDienRa' => today()->addDays(3)->startOfDay()->toDateTimeString(),
            'GioBD' => '09:00:00',
            'MaHDV' => $newGuide->MaHDV,
            'MaNV' => $newEmployee->MaNV,
            'SoChoToiDa' => 2,
            'TrangThai' => 'Hết chỗ',
        ]);
    }

    public function test_schedule_assignment_changes_email_old_and_new_guide_and_employee(): void
    {
        $schedule = $this->createSchedule($this->guide, $this->employee);
        $newGuide = $this->createGuide(2, 'new-guide@example.com');
        $newEmployee = $this->createEmployee(3, 'new-employee@example.com');
        $recipients = [];
        $mailer = Mockery::mock(Mailer::class);
        $mailer->shouldReceive('send')
            ->times(4)
            ->withArgs(function (CapNhatPhanCongLichMail $mail) use (&$recipients): bool {
                $recipients[$mail->emailNhan] = [$mail->vaiTro, $mail->thongBao];

                return str_contains(view('thu-dien-tu.cap-nhat-phan-cong-lich', [
                    'hoTen' => $mail->hoTen,
                    'vaiTro' => $mail->vaiTro,
                    'thongBao' => $mail->thongBao,
                    'lich' => $mail->lich,
                ])->render(), 'Trải nghiệm văn hóa');
            });
        Mail::shouldReceive('mailer')
            ->times(4)
            ->with('schedule')
            ->andReturn($mailer);

        $this->actingAs($this->manager, 'staff')
            ->put(route('quanly.lich-to-chuc.update', $schedule), [
                'MaHDV' => $newGuide->MaHDV,
                'MaNV' => $newEmployee->MaNV,
                'SoChoToiDa' => 10,
                'TrangThai' => 'Còn chỗ',
            ])
            ->assertRedirect(route('quanly.lich-to-chuc.index'))
            ->assertSessionHas('toast_ok');

        ksort($recipients);
        $this->assertSame([
            'employee@example.com' => [
                'Nhân viên phụ trách',
                'Bạn không còn được phân công cho lịch này sau khi cập nhật.',
            ],
            'guide@example.com' => [
                'Hướng dẫn viên',
                'Bạn không còn được phân công cho lịch này sau khi cập nhật.',
            ],
            'new-employee@example.com' => [
                'Nhân viên phụ trách',
                'Bạn được phân công phụ trách lịch này sau khi cập nhật.',
            ],
            'new-guide@example.com' => [
                'Hướng dẫn viên',
                'Bạn được phân công phụ trách lịch này sau khi cập nhật.',
            ],
        ], $recipients);
        $this->assertDatabaseHas('lich_trai_nghiem', [
            'MaLich' => $schedule->MaLich,
            'MaHDV' => $newGuide->MaHDV,
            'MaNV' => $newEmployee->MaNV,
        ]);
    }

    public function test_assignment_change_is_not_saved_without_email_configuration(): void
    {
        config(['mail.mailers.schedule.password' => null]);
        $schedule = $this->createSchedule($this->guide, $this->employee);
        $newGuide = $this->createGuide(2, 'new-guide@example.com');

        $this->actingAs($this->manager, 'staff')
            ->put(route('quanly.lich-to-chuc.update', $schedule), [
                'MaHDV' => $newGuide->MaHDV,
                'MaNV' => $this->employee->MaNV,
                'SoChoToiDa' => 10,
                'TrangThai' => 'Còn chỗ',
            ])
            ->assertSessionHas('toast_loi');

        $this->assertDatabaseHas('lich_trai_nghiem', [
            'MaLich' => $schedule->MaLich,
            'MaHDV' => $this->guide->MaHDV,
            'MaNV' => $this->employee->MaNV,
        ]);
    }

    public function test_schedule_forms_only_offer_employees_not_managers_or_admins(): void
    {
        $admin = NhanVien::create([
            'HoTen' => 'Tài khoản Admin',
            'MatKhau' => 'password',
            'Email' => 'admin@example.com',
            'SDT' => '0900000099',
            'TrangThai' => 'Hoạt động',
            'MaVT' => 3,
        ]);

        $this->actingAs($this->manager, 'staff')
            ->get(route('quanly.lich-to-chuc.create'))
            ->assertOk()
            ->assertViewHas('nhanViens', fn ($nhanViens) => $nhanViens->pluck('MaNV')->all() === [$this->employee->MaNV]);

        $schedule = $this->createSchedule($this->guide, $this->employee);
        $this->get(route('quanly.lich-to-chuc.edit', $schedule))
            ->assertOk()
            ->assertViewHas('nhanViens', fn ($nhanViens) => $nhanViens->pluck('MaNV')->all() === [$this->employee->MaNV]);

        foreach ([$this->manager->MaNV, $admin->MaNV] as $maNV) {
            $this->post(route('quanly.lich-to-chuc.store'), array_merge(
                $this->scheduleData(),
                ['MaNV' => $maNV]
            ))->assertSessionHasErrors('MaNV');
        }

        $this->assertDatabaseCount('lich_trai_nghiem', 1);
    }

    public function test_schedule_with_active_bookings_cannot_be_cancelled(): void
    {
        $schedule = $this->createSchedule($this->guide, $this->employee);
        $customer = $this->createCustomer('customer@example.com');
        $this->createBooking($customer, $schedule, 'Đã thanh toán');

        $this->actingAs($this->manager, 'staff')
            ->put(route('quanly.lich-to-chuc.update', $schedule), [
                'MaHDV' => $this->guide->MaHDV,
                'MaNV' => $this->employee->MaNV,
                'SoChoToiDa' => 10,
                'TrangThai' => 'Đã hủy',
            ])
            ->assertSessionHasErrors('TrangThai');

        $this->assertDatabaseHas('lich_trai_nghiem', [
            'MaLich' => $schedule->MaLich,
            'TrangThai' => 'Còn chỗ',
        ]);
    }

    public function test_schedule_without_active_bookings_can_be_cancelled(): void
    {
        $schedule = $this->createSchedule($this->guide, $this->employee);

        $this->actingAs($this->manager, 'staff')
            ->put(route('quanly.lich-to-chuc.update', $schedule), [
                'MaHDV' => $this->guide->MaHDV,
                'MaNV' => $this->employee->MaNV,
                'SoChoToiDa' => 10,
                'TrangThai' => 'Đã hủy',
            ])
            ->assertRedirect(route('quanly.lich-to-chuc.index'));

        $this->assertDatabaseHas('lich_trai_nghiem', [
            'MaLich' => $schedule->MaLich,
            'TrangThai' => 'Đã hủy',
        ]);
    }

    public function test_rescheduling_emails_each_affected_customer_and_only_moves_active_bookings(): void
    {
        $oldSchedule = $this->createSchedule($this->guide, $this->employee);
        $newSchedule = $this->createSchedule($this->guide, $this->employee);
        $newSchedule->update(['NgayDienRa' => today()->addDays(5)->toDateString()]);
        $firstCustomer = $this->createCustomer('first@example.com');
        $secondCustomer = $this->createCustomer('second@example.com');
        $this->createBooking($firstCustomer, $oldSchedule, 'Đã thanh toán');
        $this->createBooking($firstCustomer, $oldSchedule, 'Chờ thanh toán');
        $this->createBooking($secondCustomer, $oldSchedule, 'Đã thanh toán');
        $this->createBooking($secondCustomer, $oldSchedule, 'Đã hủy');

        $sentTo = [];
        $mailer = Mockery::mock(Mailer::class);
        $mailer->shouldReceive('send')
            ->twice()
            ->withArgs(function (DoiLichMail $message) use (&$sentTo): bool {
                $sentTo[] = $message->emailNhan;
                $emailBody = view('thu-dien-tu.doi-lich', [
                    'hoTen' => $message->hoTen,
                    'lichCu' => $message->lichCu,
                    'lichMoi' => $message->lichMoi,
                    'lyDo' => $message->lyDo,
                ])->render();

                return $message->envelope()->hasTo($message->emailNhan)
                    && $message->envelope()->from->address === 'manager@gmail.com'
                    && $message->lichCu->MaLich === 1
                    && $message->lichMoi->MaLich === 2
                    && str_contains($emailBody, 'Vui lòng truy cập website Nét Việt để kiểm tra và xác nhận thông tin lịch mới.');
            });
        Mail::shouldReceive('mailer')
            ->twice()
            ->with('schedule')
            ->andReturn($mailer);

        $this->actingAs($this->manager, 'staff')
            ->post(route('quanly.lich-to-chuc.xu-ly-doi-lich', $oldSchedule), [
                'MaLichMoi' => $newSchedule->MaLich,
                'LyDoDoi' => 'Do thời tiết xấu',
            ])
            ->assertRedirect(route('quanly.lich-to-chuc.index'))
            ->assertSessionHas('toast_ok', 'Đã dời lịch #1 sang lịch #2. Đã gửi email thông báo tới 2 khách hàng.');

        sort($sentTo);
        $this->assertSame(['first@example.com', 'second@example.com'], $sentTo);
        $this->assertDatabaseHas('lich_trai_nghiem', [
            'MaLich' => $oldSchedule->MaLich,
            'TrangThai' => 'Đã dời',
            'MaLichMoi' => $newSchedule->MaLich,
        ]);
        $this->assertDatabaseCount('don_dat_lich', 4);
        $this->assertSame(
            3,
            DB::table('don_dat_lich')->where('MaLich', $newSchedule->MaLich)->count()
        );
        $this->assertSame(
            1,
            DB::table('don_dat_lich')->where('TrangThai', 'Đã hủy')->where('MaLich', $oldSchedule->MaLich)->count()
        );
    }

    public function test_reschedule_mail_failure_is_reported_after_schedule_move(): void
    {
        $oldSchedule = $this->createSchedule($this->guide, $this->employee);
        $newSchedule = $this->createSchedule($this->guide, $this->employee);
        $newSchedule->update(['NgayDienRa' => today()->addDays(5)->toDateString()]);
        $customer = $this->createCustomer('customer@example.com');
        $this->createBooking($customer, $oldSchedule, 'Đã thanh toán');

        $mailer = Mockery::mock(Mailer::class);
        $mailer->shouldReceive('send')->once()->andThrow(new GoogleMailException('SMTP unavailable'));
        Mail::shouldReceive('mailer')->once()->with('schedule')->andReturn($mailer);

        $this->actingAs($this->manager, 'staff')
            ->post(route('quanly.lich-to-chuc.xu-ly-doi-lich', $oldSchedule), [
                'MaLichMoi' => $newSchedule->MaLich,
                'LyDoDoi' => 'Do thời tiết xấu',
            ])
            ->assertRedirect(route('quanly.lich-to-chuc.index'))
            ->assertSessionHas('toast_loi', 'Đã dời lịch #1 sang lịch #2. Gửi thành công 0 email, thất bại 1 email.');

        $this->assertDatabaseHas('don_dat_lich', [
            'MaLich' => $newSchedule->MaLich,
            'TrangThai' => 'Đã thanh toán',
        ]);
    }

    public function test_rescheduling_is_blocked_when_smtp_is_not_configured_for_affected_customers(): void
    {
        config(['mail.mailers.schedule.password' => null]);

        $oldSchedule = $this->createSchedule($this->guide, $this->employee);
        $newSchedule = $this->createSchedule($this->guide, $this->employee);
        $newSchedule->update(['NgayDienRa' => today()->addDays(5)->toDateString()]);
        $customer = $this->createCustomer('customer@example.com');
        $this->createBooking($customer, $oldSchedule, 'Đã thanh toán');

        $this->actingAs($this->manager, 'staff')
            ->post(route('quanly.lich-to-chuc.xu-ly-doi-lich', $oldSchedule), [
                'MaLichMoi' => $newSchedule->MaLich,
                'LyDoDoi' => 'Do thời tiết xấu',
            ])
            ->assertRedirect()
            ->assertSessionHas('toast_loi', 'Chưa dời lịch vì email thông báo chưa được cấu hình. Hãy kiểm tra cấu hình hệ thống.');

        $this->assertDatabaseHas('don_dat_lich', [
            'MaLich' => $oldSchedule->MaLich,
            'TrangThai' => 'Đã thanh toán',
        ]);
        $this->assertDatabaseHas('lich_trai_nghiem', [
            'MaLich' => $oldSchedule->MaLich,
            'TrangThai' => 'Còn chỗ',
        ]);
    }

    private function scheduleData(): array
    {
        return [
            'MaTN' => $this->activity->MaTN,
            'MaHDV' => $this->guide->MaHDV,
            'MaNV' => $this->employee->MaNV,
            'NgayDienRa' => today()->addDays(3)->toDateString(),
            'GioBD' => '09:00',
            'SoChoToiDa' => 10,
            'TrangThai' => 'Còn chỗ',
        ];
    }

    private function createEmployee(int $id, string $email): NhanVien
    {
        return NhanVien::create([
            'HoTen' => 'Nhân viên '.$id,
            'MatKhau' => 'password',
            'Email' => $email,
            'SDT' => '090000000'.$id,
            'TrangThai' => 'Hoạt động',
            'MaVT' => 2,
        ]);
    }

    private function createGuide(int $id, string $email): HuongDanVien
    {
        return HuongDanVien::create([
            'TenHDV' => 'Hướng dẫn viên '.$id,
            'SDT' => '091000000'.$id,
            'Email' => $email,
            'TrangThai' => 'Đang hoạt động',
        ]);
    }

    private function createSchedule(HuongDanVien $guide, NhanVien $employee): LichTraiNghiem
    {
        return LichTraiNghiem::create([
            'NgayDienRa' => today()->addDays(3)->toDateString(),
            'GioBD' => '09:00:00',
            'SoChoToiDa' => 10,
            'TrangThai' => 'Còn chỗ',
            'MaTN' => $this->activity->MaTN,
            'MaHDV' => $guide->MaHDV,
            'MaNV' => $employee->MaNV,
        ]);
    }

    private function createCustomer(string $email): KhachHang
    {
        return KhachHang::create([
            'HoTen' => 'Khách hàng',
            'Email' => $email,
        ]);
    }

    private function createBooking(
        KhachHang $customer,
        LichTraiNghiem $schedule,
        string $status,
        int $adults = 1,
        int $children = 0,
    ): void
    {
        $schedule->donDatLichs()->create([
            'MaKH' => $customer->MaKH,
            'SLNguoiLon' => $adults,
            'SLTreEm' => $children,
            'TrangThai' => $status,
        ]);
    }
}
