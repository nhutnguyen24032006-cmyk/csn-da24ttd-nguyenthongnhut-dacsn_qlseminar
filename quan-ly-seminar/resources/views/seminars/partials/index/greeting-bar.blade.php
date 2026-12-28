{{-- ─── Dải chào mừng đầu trang (cá nhân hóa cho thành viên hoặc gợi ý đăng nhập cho khách vãng lai) ─── --}}
@auth
@php
  $hour = now()->hour;
  $greetingText = $hour < 12 ? 'Chào buổi sáng' : ($hour < 18 ? 'Chào buổi chiều' : 'Chào buổi tối');
  $myRegsMap = $myRegistrations ?? collect();
  $quickStats = $myQuickStats ?? ['upcoming' => 0, 'training_points' => 0];
@endphp
<div class="container pt-3 pb-1">
  <div class="home-greeting-bar">
    <div class="d-flex align-items-center gap-3 min-w-0">
      <div class="home-greeting-avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</div>
      <div class="min-w-0">
        <div class="home-greeting-title text-truncate">
          {{ $greetingText }}, <span>{{ auth()->user()->name }}</span>
        </div>
        <div class="home-greeting-sub">
          @if(auth()->user()->isAdmin())
            <i class="bi bi-shield-lock-fill text-danger me-1"></i>Quản trị viên hệ thống · Khoa Công nghệ thông tin
          @elseif(auth()->user()->isOrganizer())
            <i class="bi bi-shield-check text-primary me-1"></i>Ban tổ chức · Khoa Công nghệ thông tin
          @elseif(auth()->user()->canCheckIn())
            <i class="bi bi-qr-code-scan text-info me-1"></i>Cộng tác viên điểm danh · Khoa CNTT
          @else
            <i class="bi bi-mortarboard-fill text-primary me-1"></i>{{ auth()->user()->student_code ? 'MSSV ' . auth()->user()->student_code . ' · ' : '' }}Sinh viên Khoa Công nghệ thông tin
          @endif
        </div>
      </div>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2 ms-auto">
      <a href="{{ route('seminars.my') }}" class="greeting-stat-pill">
        <i class="bi bi-ticket-perforated-fill text-primary"></i>
        <span>Vé của tôi: <strong>{{ $quickStats['upcoming'] }}</strong></span>
        <span class="greeting-pill-sep"></span>
        <span class="font-mono-tech" style="color:var(--accent);font-weight:800">+{{ $quickStats['training_points'] }} ĐRL</span>
      </a>
      @if(auth()->user()->canManageSeminars())
        <a href="{{ route('admin.dashboard') }}" class="greeting-stat-pill">
          <i class="bi bi-bar-chart-line-fill text-success"></i>
          <span>Thống kê</span>
        </a>
        <a href="{{ route('admin.seminars.create') }}" class="btn-primary-custom" style="padding:.44rem .95rem;font-size:.8rem">
          <i class="bi bi-plus-lg"></i><span>Đăng Seminar</span>
        </a>
      @elseif(auth()->user()->canCheckIn())
        <a href="{{ route('admin.seminars.index') }}" class="btn-primary-custom" style="padding:.44rem .95rem;font-size:.8rem">
          <i class="bi bi-qr-code-scan"></i><span>Điểm danh QR</span>
        </a>
      @endif
    </div>
  </div>
</div>
@else
<div class="container pt-3 pb-1">
  <div class="home-greeting-bar">
    <div class="d-flex align-items-center gap-3 min-w-0">
      <div class="home-greeting-avatar"><i class="bi bi-compass-fill"></i></div>
      <div class="min-w-0">
        <div class="home-greeting-title text-truncate">
          Lịch hội thảo <span>Khoa CNTT · ĐH Trà Vinh</span>
        </div>
        <div class="home-greeting-sub">
          <i class="bi bi-calendar2-check text-primary me-1"></i>Khách tham quan có thể xem chi tiết, tải lịch .ics hoặc đăng nhập để giữ chỗ &amp; nhận vé QR
        </div>
      </div>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2 ms-auto">
      <a href="{{ route('login') }}" class="greeting-stat-pill">
        <i class="bi bi-box-arrow-in-right text-primary"></i>
        <span>Đăng nhập</span>
      </a>
      <a href="{{ route('register') }}" class="btn-primary-custom" style="padding:.44rem .95rem;font-size:.8rem">
        <i class="bi bi-person-plus-fill"></i><span>Tạo tài khoản</span>
      </a>
    </div>
  </div>
</div>
@endauth

