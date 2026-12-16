<?php

namespace App\Mail;

use App\Models\DonDatLich;
use App\Models\GDHoanTien;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class XacNhanHoanTienMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public DonDatLich $don,
        public GDHoanTien $gdHoanTien,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Xác nhận hoàn tiền đơn đặt lịch ' . $this->don->MaVe . ' - Nét Việt',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'thu-dien-tu.xac-nhan-hoan-tien',
        );
    }

    public function attachments(): array
    {
        $duongDan = $this->gdHoanTien->AnhGDHoan;

        if (! empty($duongDan) && Storage::disk('public')->exists($duongDan)) {
            $duoiFile = pathinfo($duongDan, PATHINFO_EXTENSION) ?: 'jpg';

            return [
                Attachment::fromStorageDisk('public', $duongDan)
                    ->as('Bien-lai-hoan-tien-' . $this->don->MaVe . '.' . $duoiFile),
            ];
        }

        return [];
    }
}