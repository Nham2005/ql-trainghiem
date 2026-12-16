<?php

namespace App\Mail;

use App\Models\LichTraiNghiem;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DoiLichMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $emailNhan,
        public string $emailGui,
        public string $hoTen,
        public LichTraiNghiem $lichCu,
        public LichTraiNghiem $lichMoi,
        public string $lyDo,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address($this->emailGui, 'Nét Việt'),
            to: [new Address($this->emailNhan)],
            subject: 'Thông báo thay đổi lịch trải nghiệm - Nét Việt',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'thu-dien-tu.doi-lich',
        );
    }
}
