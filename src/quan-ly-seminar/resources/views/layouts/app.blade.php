<!doctype html>
<html lang="vi" data-theme="light" data-bs-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'SeminarHub - Khoa CNTT · Đại học Trà Vinh')</title>
<meta name="description" content="Cổng đăng ký, quản lý hội thảo khoa học & seminar học thuật - Khoa Công nghệ thông tin, Trường Kỹ thuật và Công nghệ, Đại học Trà Vinh (TVU)">
<link rel="manifest" href="{{ asset('manifest.json') }}">
<meta name="theme-color" content="#E86A17">
<link rel="icon" type="image/png" href="{{ asset('images/logo_chinh_csn-transparent.png') }}">

{{-- Script khởi tạo giao diện sáng/tối sớm để tránh nhấp nháy trước khi tải CSS (FOUC) --}}
<script>
  (function() {
    const saved = localStorage.getItem('seminar_theme');
    const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
    const theme = saved ? saved : (prefersDark ? 'dark' : 'light');
    document.documentElement.setAttribute('data-theme', theme);
    document.documentElement.setAttribute('data-bs-theme', theme);
  })();
</script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400&family=JetBrains+Mono:wght@500;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<link href="{{ asset('css/theme/base.css') }}?v={{ filemtime(public_path('css/theme/base.css')) }}" rel="stylesheet">
<link href="{{ asset('css/theme/layout.css') }}?v={{ filemtime(public_path('css/theme/layout.css')) }}" rel="stylesheet">
<link href="{{ asset('css/theme/components.css') }}?v={{ filemtime(public_path('css/theme/components.css')) }}" rel="stylesheet">
@stack('styles')
</head>
<body>

{{-- ─── Thanh chỉ báo tiến độ cuộn trang Liquid Glass ở trên cùng ─── --}}
<div class="scroll-progress-bar" id="scrollProgressBar" aria-hidden="true"></div>

{{-- ─── Nền lụa Apple Silk Liquid (tạo hiệu ứng khúc xạ phía sau mọi lớp kính) ─── --}}
<div class="liquid-wallpaper" aria-hidden="true">
  <div class="lw-ribbon lw-ribbon-1"></div>
  <div class="lw-ribbon lw-ribbon-2"></div>
  <div class="lw-ribbon lw-ribbon-3"></div>
  <div class="lw-ribbon lw-ribbon-4"></div>
  <div class="lw-caustic"></div>
</div>

@include('layouts.partials.navbar')
@include('layouts.partials.admin-subnav')

{{-- ─── Thông báo nổi (Flash Messages) ─── --}}
@if(session('ok'))
  <div class="alert alert-float alert-success" id="flash-ok">
    <i class="bi bi-check-circle-fill me-1" style="font-size:1.1rem"></i>
    <span>{{ session('ok') }}</span>
  </div>
@endif
@if(session('err'))
  <div class="alert alert-float alert-danger" id="flash-err">
    <i class="bi bi-exclamation-triangle-fill me-1" style="font-size:1.1rem"></i>
    <span>{{ session('err') }}</span>
  </div>
@endif

{{-- ─── Nội dung chính ─── --}}
<main class="page-enter">
  @yield('content')
</main>

@include('layouts.partials.footer')
@include('layouts.partials.modals')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
<script src="{{ asset('js/app-ui.js') }}?v={{ filemtime(public_path('js/app-ui.js')) }}" defer></script>
@stack('scripts')
</body>
</html>
