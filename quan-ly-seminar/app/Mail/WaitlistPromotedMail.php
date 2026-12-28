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
 * Mailable thông báo tự động khi người trong danh sách chờ được đôn lên vé chính thức.
 */
class WaitlistPromotedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Registration $registration) {}

    /** Thiết lập tiêu đề email thông báo đã có chỗ chính thức. */
    public function envelope(): Envelope
    {
        $seminar = $this->registration->seminar;

        return new Envelope(
            subject: '[Đã có chỗ chính thức] '.$seminar->title,
        );
    }

    /** Trỏ tới template HTML email đôn từ hàng chờ. */
    public function content(): Content
    {
        return new Content(
            view: 'emails.waitlist-promoted',
        );
    }
}
