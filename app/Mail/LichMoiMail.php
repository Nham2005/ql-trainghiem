<?php

namespace App\Mail;

use App\Models\LichTraiNghiem;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LichMoiMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public LichTraiNghiem $lich,
        public string $senderEmail,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address($this->senderEmail, 'Nét Việt'),
            to: [$this->lich->huongDanVien->Email],
            subject: 'Thông báo lịch trải nghiệm mới - Nét Việt',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'thu-dien-tu.lich-moi',
        );
    }
}
