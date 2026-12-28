<?php

namespace App\Mail;

use App\Models\Seminar;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Mailable dùng để gửi email thông báo hàng loạt từ Ban tổ chức tới danh sách người tham dự.
 */
class SeminarBulkMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public Seminar $seminar,
        public string $mailSubject,
        public string $messageBody,
        public string $recipientName = 'Người tham dự',
    ) {}

    /** Thiết lập tiêu đề email thông báo do Ban tổ chức soạn. */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[Thông báo Seminar] '.$this->mailSubject,
        );
    }

    /** Trỏ tới template HTML email thông báo chung. */
    public function content(): Content
    {
        return new Content(
            view: 'emails.seminar-bulk',
        );
    }
}
