<?php

namespace App\Mail;

use App\Models\Registration;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Mailable gửi email nhắc lịch tự động trước khi seminar bắt đầu trong vòng 24 giờ.
 */
class SeminarReminderMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Registration $registration) {}

    /** Thiết lập tiêu đề email nhắc lịch 24h. */
    public function envelope(): Envelope
    {
        $seminar = $this->registration->seminar;

        return new Envelope(
            subject: '[Nhắc lịch 24h] Seminar sắp diễn ra: '.$seminar->title,
        );
    }

    /** Trỏ tới template HTML email nhắc lịch. */
    public function content(): Content
    {
        return new Content(
            view: 'emails.seminar-reminder',
        );
    }
}
