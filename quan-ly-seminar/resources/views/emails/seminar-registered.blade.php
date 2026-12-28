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
    <h2 style="margin-top: 0; color: #1d4ed8;">
      @if($registration->isPendingApproval())
        Đã tiếp nhận yêu cầu đăng ký (Chờ phê duyệt)
      @elseif($registration->isWaitlisted())
        Đã ghi nhận vào danh sách chờ
      @else
        Xác nhận đăng ký tham dự Seminar
      @endif
    </h2>
    <p>Xin chào <strong>{{ $user->name }}</strong>,</p>
    @if($registration->isPendingApproval())
      <p>Yêu cầu đăng ký tham dự của bạn đã được gửi tới <strong>Ban tổ chức</strong>. Bạn sẽ nhận được email xác nhận kèm vé QR ngay khi đăng ký được phê duyệt.</p>
    @elseif($registration->isWaitlisted())
      <p>Bạn đã được đưa vào <strong>danh sách chờ (Waitlist)</strong> cho buổi seminar dưới đây. Ngay khi có người hủy chỗ, hệ thống sẽ tự động chuyển bạn lên danh sách chính thức và gửi thông báo qua email.</p>
    @else
      <p>Bạn đã đăng ký thành công tham dự buổi seminar. Dưới đây là thông tin chi tiết và mã vé điểm danh của bạn:</p>
    @endif

    <div style="background: #f1f5f9; border-radius: 8px; padding: 16px; margin: 16px 0;">
      <p style="margin: 4px 0;"><strong>Chuyên đề:</strong> {{ $seminar->title }}</p>
      <p style="margin: 4px 0;"><strong>Diễn giả:</strong> {{ $seminar->speaker }}</p>
      <p style="margin: 4px 0;"><strong>Thời gian:</strong> {{ $seminar->starts_at->format('H:i') }} – {{ $seminar->ends_at->format('H:i, d/m/Y') }}</p>
      <p style="margin: 4px 0;"><strong>Địa điểm:</strong> {{ $seminar->location }}</p>
      @if(!$registration->isWaitlisted() && !$registration->isPendingApproval())
        <p style="margin: 4px 0;"><strong>Mã vé điện tử:</strong> <code>{{ $ticketCode }}</code> (Nội dung QR: <code>SEMINAR:{{ $seminar->id }}:REG:{{ $registration->id }}</code>)</p>
      @endif
    </div>

    <p>
      <a href="{{ route('seminars.my') }}" style="display: inline-block; background: #ea580c; color: #ffffff; text-decoration: none; font-weight: bold; padding: 10px 18px; border-radius: 8px;">
        Xem trạng thái tại Seminar của tôi
      </a>
    </p>
    <p style="font-size: 12px; color: #64748b; margin-top: 24px;">
      Trân trọng,<br>Ban tổ chức SeminarHub - Khoa Công nghệ thông tin · Trường Kỹ thuật và Công nghệ · Đại học Trà Vinh
    </p>
  </div>
</body>
</html>
