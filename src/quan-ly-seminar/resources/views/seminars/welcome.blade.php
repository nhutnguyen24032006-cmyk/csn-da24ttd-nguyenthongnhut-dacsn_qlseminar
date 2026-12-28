@extends('layouts.app')
@section('title', 'SeminarHub - Cổng Hội thảo Học thuật · Khoa CNTT · ĐH Trà Vinh')
@section('hide_footer', '1')
@section('content')

{{-- ─── Màn hình chào mừng toàn màn hình phong cách Apple Keynote (chỉ dành cho khách chưa đăng nhập) ─── --}}
<section class="hero hero-guest-landing text-center">
  <div class="apple-hero-glow" aria-hidden="true"></div>
  <div class="hero-light-shafts" aria-hidden="true">
    <span class="hero-shaft hero-shaft-1"></span>
    <span class="hero-shaft hero-shaft-2"></span>
    <span class="hero-shaft hero-shaft-3"></span>
  </div>

  {{-- Các widget kính nổi không gian 3D giới thiệu tính năng (màn hình Desktop / Laptop) --}}
  <div class="spatial-glass-widget spatial-widget-left hero-fade" style="--d:.42s" aria-hidden="true">
    <div class="spatial-icon-box spatial-qr-scan">
      <i class="bi bi-qr-code-scan"></i>
    </div>
    <div>
      <div class="spatial-widget-title">Điểm danh bằng mã QR</div>
      <div class="spatial-widget-sub">Vé điện tử cá nhân</div>
    </div>
  </div>
  <div class="spatial-glass-widget spatial-widget-right hero-fade" style="--d:.48s" aria-hidden="true">
    <div class="spatial-icon-box is-indigo">
      <i class="bi bi-patch-check-fill"></i>
    </div>
    <div>
      <div class="spatial-widget-title">+ Điểm rèn luyện TVU</div>
      <div class="spatial-widget-sub">Chứng nhận PDF xác thực</div>
    </div>
  </div>

  <div class="container position-relative my-auto" style="z-index:2">
    <div class="apple-hero-eyebrow hero-fade" style="--d:.04s">
      <span class="apple-eyebrow-dot" aria-hidden="true"></span>
      <span>Đại học Trà Vinh · Khoa Công nghệ thông tin</span>
    </div>

    <h1>
      <span class="hero-line-mask"><span class="hero-line-inner" style="--ld:.08s">Kết nối Tri thức.</span></span><br>
      <span class="hero-line-mask"><span class="hero-line-inner apple-hero-gradient" style="--ld:.22s">Hội thảo Học thuật.</span></span>
    </h1>

    <p class="lead hero-fade" style="--d:.30s">
      Cổng đăng ký hội thảo học thuật, báo cáo chuyên đề NCKH và workshop thực tiễn tại <strong>Đại học Trà Vinh</strong>. Đăng ký tham dự trực tuyến, điểm danh bằng mã QR và theo dõi điểm rèn luyện học kỳ.
    </p>

    {{-- Các nút kêu gọi hành động dạng viên thuốc -> Xem lịch hội thảo, Đăng nhập & Tạo tài khoản --}}
    <div class="apple-cta-row hero-fade" style="--d:.36s">
      <a href="{{ route('login') }}" class="apple-btn-primary js-magnetic js-ripple">
        <i class="bi bi-box-arrow-in-right"></i>
        <span>Đăng nhập ngay</span>
      </a>
      <a href="{{ route('seminars.index') }}" class="apple-btn-secondary js-magnetic js-ripple">
        <i class="bi bi-compass-fill"></i>
        <span>Xem lịch hội thảo</span>
      </a>
      <a href="{{ route('register') }}" class="apple-btn-secondary js-magnetic js-ripple">
        <span>Tạo tài khoản</span>
        <i class="bi bi-chevron-right" style="font-size:.78rem"></i>
      </a>
    </div>

    {{-- Thanh chỉ số thống kê tối giản --}}
    <div class="hero-fade" style="--d:.42s">
      <div class="apple-metrics-strip">
        <div class="apple-metric-item">
          <span class="apple-metric-num hero-stat-num tabular-nums" data-count="{{ $heroStats['upcoming'] }}">{{ $heroStats['upcoming'] }}</span>
          <span class="apple-metric-label">Seminar đang mở</span>
        </div>
        <div class="apple-metric-item">
          <span class="apple-metric-num hero-stat-num tabular-nums" data-count="{{ $heroStats['registrations'] }}">{{ $heroStats['registrations'] }}</span>
          <span class="apple-metric-label">Lượt đăng ký</span>
        </div>
        <div class="apple-metric-item">
          <span class="apple-metric-num hero-stat-num tabular-nums" data-count="{{ $heroStats['speakers'] }}">{{ $heroStats['speakers'] }}</span>
          <span class="apple-metric-label">Diễn giả</span>
        </div>
      </div>
    </div>
  </div>

  <div class="guest-landing-footer hero-fade" style="--d:.5s">
    <span>© {{ date('Y') }} Đại học Trà Vinh · Trường Kỹ thuật và Công nghệ — Khoa Công nghệ thông tin</span>
  </div>
</section>
@endsection

@push('scripts')
<script>
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
document.querySelectorAll('.hero-stat-num[data-count]').forEach(el => {
  const target = parseInt(el.dataset.count, 10) || 0;
  if (target <= 0 || prefersReducedMotion) {
    return;
  }
  const duration = 1200;
  const start = performance.now();
  const step = (now) => {
    const progress = Math.min(1, (now - start) / duration);
    const eased = 1 - Math.pow(1 - progress, 3);
    el.textContent = Math.round(target * eased).toLocaleString('vi-VN');
    if (progress < 1) {
      requestAnimationFrame(step);
    }
  };
  el.textContent = '0';
  requestAnimationFrame(step);
});
</script>
@endpush
