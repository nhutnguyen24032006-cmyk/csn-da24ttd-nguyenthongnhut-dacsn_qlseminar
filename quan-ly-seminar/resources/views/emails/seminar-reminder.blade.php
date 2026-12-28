<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
</head>
<body style="font-family: Arial, sans-serif; color: #0f172a; line-height: 1.6; background: #f8fafc; padding: 24px;">
  <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 28px;">
    @php
      $seminar = $registration->seminar;
      $user = $registration->user;
      $ticketCode = 'REG-' . str_pad((string) $registration->id, 5, '0', STR_PAD_LEFT);
    @endphp
    <h2 style="margin-top: 0; color: #ea580c;">Nhắc lịch: Seminar diễn ra trong 24 giờ tới</h2>
    <p>Xin chào <strong>{{ $user->name }}</strong>,</p>
    <p>Đây là email nhắc lịch tự động cho buổi seminar mà bạn đã đăng ký tham dự:</p>

    <div style="background: #f1f5f9; border-radius: 8px; padding: 16px; margin: 16px 0;">
      <p style="margin: 4px 0;"><strong>Chuyên đề:</strong> {{ $seminar->title }}</p>
      <p style="margin: 4px 0;"><strong>Diễn giả:</strong> {{ $seminar->speaker }}</p>
      <p style="margin: 4px 0;"><strong>Thời gian:</strong> {{ $seminar->starts_at->format('H:i') }} – {{ $seminar->ends_at->format('H:i, d/m/Y') }}</p>
      <p style="margin: 4px 0;"><strong>Địa điểm:</strong> {{ $seminar->location }}</p>
      <p style="margin: 4px 0;"><strong>Mã vé điện tử:</strong> <code>{{ $ticketCode }}</code></p>
    </div>

    <p>Vui lòng có mặt trước 15 phút và chuẩn bị sẵn mã vé QR tại mục <strong>Seminar của tôi</strong> để làm thủ tục điểm danh.</p>
    <p>
      <a href="{{ route('seminars.my') }}" style="display: inline-block; background: #1d4ed8; color: #ffffff; text-decoration: none; font-weight: bold; padding: 10px 18px; border-radius: 8px;">
        Mở vé QR của tôi
      </a>
    </p>
    <p style="font-size: 12px; color: #64748b; margin-top: 24px;">
      Trân trọng,<br>Ban tổ chức SeminarHub - Khoa Công nghệ thông tin · Trường Kỹ thuật và Công nghệ · Đại học Trà Vinh
    </p>
  </div>
</body>
</html>
