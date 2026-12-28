<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
</head>
<body style="font-family: Arial, sans-serif; color: #0f172a; line-height: 1.6; background: #f8fafc; padding: 24px;">
  <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 28px;">
    <h2 style="margin-top: 0; color: #1d4ed8;">{{ $mailSubject }}</h2>
    <p>Xin chào <strong>{{ $recipientName }}</strong>,</p>
    <p>Ban tổ chức buổi seminar <strong>{{ $seminar->title }}</strong> gửi đến bạn thông báo sau:</p>

    <div style="background: #f1f5f9; border-left: 4px solid #1d4ed8; border-radius: 8px; padding: 16px; margin: 16px 0; white-space: pre-line;">{{ $messageBody }}</div>

    <div style="font-size: 13px; color: #475569; margin-top: 16px;">
      <p style="margin: 4px 0;"><strong>Chuyên đề:</strong> {{ $seminar->title }}</p>
      <p style="margin: 4px 0;"><strong>Thời gian:</strong> {{ $seminar->starts_at->format('H:i') }} – {{ $seminar->ends_at->format('H:i, d/m/Y') }}</p>
      <p style="margin: 4px 0;"><strong>Địa điểm:</strong> {{ $seminar->location }}</p>
      @if($seminar->meeting_url)
        <p style="margin: 4px 0;"><strong>Link tham dự trực tuyến:</strong> <a href="{{ $seminar->meeting_url }}">{{ $seminar->meeting_url }}</a></p>
      @endif
    </div>

    <p style="font-size: 12px; color: #64748b; margin-top: 24px;">
      Trân trọng,<br>Ban tổ chức SeminarHub - Khoa Công nghệ thông tin · Trường Kỹ thuật và Công nghệ · Đại học Trà Vinh
    </p>
  </div>
</body>
</html>
