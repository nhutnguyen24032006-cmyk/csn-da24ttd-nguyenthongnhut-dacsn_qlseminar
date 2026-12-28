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
 * Mailable gửi email xác nhận ngay sau khi sinh viên đăng ký seminar
 * (tự động đổi tiêu đề theo trạng thái: chính thức / hàng chờ / chờ phê duyệt).
 */
class SeminarRegisteredMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /** Nhận đối tượng Registration kèm quan hệ seminar và user. */
    public function __construct(public Registration $registration) {}

    /** Thiết lập tiêu đề email phù hợp với trạng thái đăng ký. */
    public function envelope(): Envelope
    {
        $seminar = $this->registration->seminar;
        if ($this->registration->isPendingApproval()) {
            $prefix = '[Chờ phê duyệt] ';
        } elseif ($this->registration->isWaitlisted()) {
            $prefix = '[Danh sách chờ] ';
        } else {
            $prefix = '[Xác nhận đăng ký] ';
        }

        return new Envelope(
            subject: $prefix.$seminar->title,
        );
    }

    /** Trỏ tới template HTML của email xác nhận. */
    public function content(): Content
    {
        return new Content(
            view: 'emails.seminar-registered',
        );
    }
}
