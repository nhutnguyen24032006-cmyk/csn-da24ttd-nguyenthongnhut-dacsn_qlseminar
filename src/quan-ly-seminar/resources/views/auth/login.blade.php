@extends('layouts.app')
@section('title', 'Đăng nhập - SeminarHub Khoa CNTT')
@section('content')
<div class="auth-wrapper">
  <div class="auth-split-card">
    <div class="row g-0">
      {{-- Khung giới thiệu thương hiệu bên trái --}}
      <div class="col-lg-5 d-none d-lg-flex auth-showcase-pane">
        <div>
          <div class="d-flex align-items-center gap-2 mb-3">
            <img src="{{ asset('images/logo_chinh_csn-transparent.png') }}" alt="SeminarHub TVU" class="auth-showcase-logo">
            <span class="auth-showcase-badge">
              ĐẠI HỌC TRÀ VINH · KHOA CNTT
            </span>
          </div>
          <h3 style="font-weight:900;letter-spacing:-.03em;line-height:1.25;margin-bottom:.75rem">
            Cổng đăng ký &amp; quản lý Seminar học thuật
          </h3>
          <p class="auth-showcase-desc">
            Hỗ trợ sinh viên, giảng viên và Ban tổ chức đăng ký tham dự, điểm danh bằng mã QR và quản lý điểm rèn luyện trực tuyến.
          </p>
          <div class="d-flex flex-column gap-3">
            <div class="auth-feature-item">
              <span class="auth-feature-icon is-orange"><i class="bi bi-qr-code-scan"></i></span>
              <span>Điểm danh nhanh bằng mã QR cá nhân</span>
            </div>
            <div class="auth-feature-item">
              <span class="auth-feature-icon is-blue"><i class="bi bi-award-fill"></i></span>
              <span>Tự động tích lũy điểm rèn luyện học kỳ</span>
            </div>
            <div class="auth-feature-item">
              <span class="auth-feature-icon is-teal"><i class="bi bi-file-earmark-pdf-fill"></i></span>
              <span>Tải Giấy chứng nhận tham dự PDF xác thực</span>
            </div>
          </div>
        </div>
        <div class="auth-showcase-footer">
          Đại học Trà Vinh · Trường Kỹ thuật và Công nghệ (CET)
        </div>
      </div>

      {{-- Khung biểu mẫu đăng nhập bên phải --}}
      <div class="col-lg-7 p-4 p-lg-5">
        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
          <a href="{{ route('home') }}" class="auth-back-link">
            <i class="bi bi-arrow-left"></i><span>Trang chào mừng</span>
          </a>
          <div class="auth-mobile-brand d-flex d-lg-none mb-0">
            <img src="{{ asset('images/logo_chinh_csn-transparent.png') }}" alt="SeminarHub TVU">
            <span class="fw-bold" style="font-size:.82rem;color:var(--text)">SeminarHub TVU</span>
          </div>
        </div>
        <div class="mb-4">
          <h3 style="font-weight:900;letter-spacing:-.03em;margin-bottom:.25rem">Đăng nhập tài khoản</h3>
          <p class="text-secondary mb-0" style="font-size:.88rem">Đăng nhập để đăng ký tham dự hoặc quản lý buổi seminar</p>
        </div>

        <form method="post" action="{{ route('login') }}" id="loginForm">
          @csrf
          <div class="mb-3">
            <label for="loginEmail" class="form-label" style="font-size:.82rem;font-weight:700">Địa chỉ Email</label>
            <div class="input-group auth-input-group">
              <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
              <input type="email" name="email" id="loginEmail" autocomplete="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="name@example.com" required autofocus>
            </div>
            @error('email')<div class="text-danger mt-1" style="font-size:.8rem"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>@enderror
          </div>

          <div class="mb-3">
            <label for="loginPassword" class="form-label" style="font-size:.82rem;font-weight:700">Mật khẩu</label>
            <div class="input-group auth-input-group">
              <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
              <input type="password" name="password" id="loginPassword" autocomplete="current-password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" required>
              <button class="btn btn-outline-secondary" type="button" id="toggleLoginPassBtn" aria-label="Hiện hoặc ẩn mật khẩu">
                <i class="bi bi-eye" id="toggleLoginPassIcon"></i>
              </button>
            </div>
            @error('password')<div class="text-danger mt-1" style="font-size:.8rem"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>@enderror
          </div>

          <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="remember" id="remember">
              <label class="form-check-label" for="remember" style="font-size:.82rem;color:var(--text-secondary);cursor:pointer">
                Ghi nhớ đăng nhập
              </label>
            </div>
            <a href="{{ route('password.request') }}" style="font-size:.82rem;font-weight:700;color:var(--primary);text-decoration:none">
              Quên mật khẩu?
            </a>
          </div>

          <button type="submit" class="btn-primary-custom w-100" style="padding:.75rem;font-size:.95rem">
            <i class="bi bi-box-arrow-in-right me-1"></i>Đăng nhập ngay
          </button>
        </form>

        @if(app()->isLocal())
        {{-- Điền nhanh tài khoản dùng thử chỉ với 1 lần nhấn (chỉ hiển thị ở môi trường local) --}}
        <div class="mt-4 p-3 auth-demo-box">
          <div style="font-weight:800;font-size:.78rem;color:var(--text);margin-bottom:.55rem">
            <i class="bi bi-lightning-charge-fill text-warning me-1"></i>Tài khoản dùng thử (nhấn để điền nhanh):
          </div>
          <div class="row g-2">
            <div class="col-6 col-sm-3">
              <button type="button" class="demo-role-chip js-demo-login" data-email="admin@seminar.test" data-pass="123456" data-role="Quản trị viên">
                <i class="bi bi-shield-lock-fill text-danger"></i>
                <span class="text-truncate">Quản trị</span>
              </button>
            </div>
            <div class="col-6 col-sm-3">
              <button type="button" class="demo-role-chip js-demo-login" data-email="btc@seminar.test" data-pass="123456" data-role="Ban tổ chức">
                <i class="bi bi-shield-fill-check text-warning"></i>
                <span class="text-truncate">Ban tổ chức</span>
              </button>
            </div>
            <div class="col-6 col-sm-3">
              <button type="button" class="demo-role-chip js-demo-login" data-email="staff@seminar.test" data-pass="123456" data-role="CTV Điểm danh">
                <i class="bi bi-qr-code-scan text-info"></i>
                <span class="text-truncate">CTV Điểm danh</span>
              </button>
            </div>
            <div class="col-6 col-sm-3">
              <button type="button" class="demo-role-chip js-demo-login" data-email="110124142@st.tvu.edu.vn" data-pass="123456" data-role="Sinh viên">
                <i class="bi bi-mortarboard-fill text-success"></i>
                <span class="text-truncate">Sinh viên</span>
              </button>
            </div>
          </div>
        </div>
        @endif

        <div class="text-center mt-4" style="padding-top:1rem;border-top:1px solid var(--border-subtle)">
          <span style="font-size:.88rem;color:var(--text-secondary)">Chưa có tài khoản?</span>
          <a href="{{ route('register') }}" style="font-size:.88rem;font-weight:700;color:var(--primary);text-decoration:none"> Đăng ký ngay</a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/auth-forms.js') }}?v={{ filemtime(public_path('js/auth-forms.js')) }}"></script>
@endpush
