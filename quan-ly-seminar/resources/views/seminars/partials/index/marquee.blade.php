{{-- ─── Băng rôn chủ đề chạy vô tận với nền kính mờ Liquid Glass ─── --}}
@php
  $marqueeItems = [
    ['icon' => 'bi-cpu-fill', 'text' => 'Trí tuệ nhân tạo & Học máy'],
    ['icon' => 'bi-code-slash', 'text' => 'Kỹ thuật phần mềm & Web Full-stack'],
    ['icon' => 'bi-shield-lock-fill', 'text' => 'An toàn thông tin & OWASP Top 10'],
    ['icon' => 'bi-qr-code-scan', 'text' => 'Điểm danh bằng mã QR tại hội trường'],
    ['icon' => 'bi-award-fill', 'text' => 'Tự động tích lũy Điểm rèn luyện TVU'],
    ['icon' => 'bi-patch-check-fill', 'text' => 'Giấy chứng nhận PDF & tra cứu xác thực'],
    ['icon' => 'bi-journal-richtext', 'text' => 'Nghiên cứu khoa học sinh viên'],
    ['icon' => 'bi-rocket-takeoff-fill', 'text' => 'Khởi nghiệp & Đổi mới sáng tạo'],
    ['icon' => 'bi-chat-dots-fill', 'text' => 'Hỏi đáp Q&A trực tiếp cùng diễn giả'],
    ['icon' => 'bi-calendar-check-fill', 'text' => 'Đồng bộ lịch Google Calendar (.ics)'],
  ];
@endphp
<div class="marquee-strip" aria-label="Chủ đề và tính năng nổi bật">
  <div class="marquee-fade-wrap">
    <div class="marquee-track">
      @foreach($marqueeItems as $item)
        <span class="marquee-item"><i class="bi {{ $item['icon'] }}"></i>{{ $item['text'] }}</span>
      @endforeach
      @foreach($marqueeItems as $item)
        <span class="marquee-item" aria-hidden="true"><i class="bi {{ $item['icon'] }}"></i>{{ $item['text'] }}</span>
      @endforeach
    </div>
  </div>
</div>

