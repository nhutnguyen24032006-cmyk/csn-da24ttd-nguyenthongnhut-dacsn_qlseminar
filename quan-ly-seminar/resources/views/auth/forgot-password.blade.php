@extends('layouts.app')
@section('title', 'Quên mật khẩu - Khoa CNTT · ĐH Trà Vinh')
@section('content')
<div class="auth-wrapper">
  <div class="auth-split-card" style="max-width:860px">
    <div class="row g-0">
      <div class="col-lg-5 d-none d-lg-flex auth-showcase-pane">
        <div>
          <div class="d-flex align-items-center gap-2 mb-3">
            <img src="{{ asset('images/logo_chinh_csn-transparent.png') }}" alt="SeminarHub TVU" class="auth-showcase-logo">
            <span class="auth-showcase-badge">
              <i class="bi bi-key-fill"></i>KHÔI PHỤC TÀI KHOẢN
            </span>
          </div>
          <h3 style="font-weight:900;letter-spacing:-.03em;line-height:1.25;margin-bottom:.75rem">
            Khôi phục mật khẩu tài khoản
          </h3>
          <p class="auth-showcase-desc mb-0">
            Hệ thống sẽ gửi đường dẫn xác thực có thời hạn tới địa chỉ email sinh viên / giảng viên mà bạn đã đăng ký trên cổng SeminarHub.
          </p>
        </div>
        <div class="auth-showcase-footer">
          Đại học Trà Vinh · Khoa Công nghệ thông tin
        </div>
      </div>

      <div class="col-lg-7 p-4 p-lg-5">
        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
          <a href="{{ route('login') }}" class="auth-back-link">
            <i class="bi bi-arrow-left"></i><span>Quay lại đăng nhập</span>
          </a>
          <div class="auth-mobile-brand d-flex d-lg-none mb-0">
            <img src="{{ asset('images/logo_chinh_csn-transparent.png') }}" alt="SeminarHub TVU">
            <span class="fw-bold" style="font-size:.82rem;color:var(--text)">SeminarHub TVU</span>
          </div>
        </div>
        <div class="mb-4">
          <h3 style="font-weight:900;letter-spacing:-.03em;margin-bottom:.25rem">Quên mật khẩu?</h3>
          <p class="text-secondary mb-0" style="font-size:.88rem">Nhập địa chỉ email của bạn để nhận liên kết đặt lại mật khẩu</p>
        </div>

        <form method="post" action="{{ route('password.email') }}">
          @csrf
          <div class="mb-4">
            <label for="forgotEmail" class="form-label" style="font-size:.82rem;font-weight:700">Địa chỉ Email đã đăng ký</label>
            <div class="input-group auth-input-group">
              <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
              <input type="email" id="forgotEmail" name="email" autocomplete="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="110124001@st.tvu.edu.vn" required autofocus>
            </div>
            @error('email')<div class="text-danger mt-1" style="font-size:.8rem"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>@enderror
          </div>

          <button type="submit" class="btn-primary-custom w-100" style="padding:.75rem;font-size:.95rem">
            <i class="bi bi-send-fill me-1"></i>Gửi liên kết đặt lại mật khẩu
          </button>
        </form>

        <div class="text-center mt-4" style="padding-top:1rem;border-top:1px solid var(--border-subtle)">
          <a href="{{ route('login') }}" style="font-size:.88rem;font-weight:700;color:var(--primary);text-decoration:none">
            <i class="bi bi-arrow-left me-1"></i>Quay lại trang đăng nhập
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
