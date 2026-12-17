<?php

namespace App\Services;

use App\Mail\DoiLichMail;
use App\Mail\CapNhatPhanCongLichMail;
use App\Mail\LichMoiMail;
use App\Models\LichTraiNghiem;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class GoogleMailService
{
    public function assertConfigured(): void
    {
        $configuration = config('mail.mailers.schedule', []);

        if (
            ($configuration['transport'] ?? null) !== 'smtp'
            || strtolower((string) ($configuration['host'] ?? '')) !== 'smtp.gmail.com'
            || filter_var($configuration['username'] ?? null, FILTER_VALIDATE_EMAIL) === false
            || empty($configuration['password'])
        ) {
            throw new GoogleMailException('Hãy cấu hình SCHEDULE_MAIL_USERNAME và SCHEDULE_MAIL_PASSWORD trong file .env rồi chạy php artisan config:clear.');
        }
    }

    public function sendScheduleEmail(
        LichTraiNghiem $schedule,
        string $recipientEmail,
        string $recipientName,
        string $recipientRole,
    ): void
    {
        $this->assertConfigured();
        $schedule->loadMissing(['hoatDong', 'huongDanVien', 'nhanVien']);

        try {
            Mail::mailer('schedule')->send(new LichMoiMail(
                $schedule,
                (string) config('mail.mailers.schedule.username'),
                $recipientEmail,
                $recipientName,
                $recipientRole,
            ));
        } catch (TransportExceptionInterface $exception) {
            throw new GoogleMailException('Gmail SMTP không gửi được thư. Hãy kiểm tra địa chỉ Gmail và App Password.', 0, $exception);
        }
    }

    public function sendScheduleChangeEmail(DoiLichMail $mail): void
    {
        $this->assertConfigured();

        try {
            Mail::mailer('schedule')->send($mail);
        } catch (TransportExceptionInterface $exception) {
            throw new GoogleMailException('Gmail SMTP không gửi được email thông báo dời lịch.', 0, $exception);
        }
    }

    public function sendScheduleAssignmentUpdateEmail(CapNhatPhanCongLichMail $mail): void
    {
        $this->assertConfigured();

        try {
            Mail::mailer('schedule')->send($mail);
        } catch (TransportExceptionInterface $exception) {
            throw new GoogleMailException('Gmail SMTP không gửi được email cập nhật phân công lịch.', 0, $exception);
        }
    }
}
