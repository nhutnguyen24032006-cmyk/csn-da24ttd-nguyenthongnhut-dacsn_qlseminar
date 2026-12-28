@extends('layouts.app')
@section('title', 'Đặt lại mật khẩu - Khoa CNTT · ĐH Trà Vinh')
@section('content')
<div class="auth-wrapper">
  <div class="auth-split-card" style="max-width:860px">
    <div class="row g-0">
      <div class="col-lg-5 d-none d-lg-flex auth-showcase-pane">
        <div>
          <div class="d-flex align-items-center gap-2 mb-3">
            <img src="{{ asset('images/logo_chinh_csn-transparent.png') }}" alt="SeminarHub TVU" class="auth-showcase-logo">
            <span class="auth-showcase-badge">
              <i class="bi bi-shield-lock-fill"></i>BẢO MẬT TÀI KHOẢN
            </span>
          </div>
          <h3 style="font-weight:900;letter-spacing:-.03em;line-height:1.25;margin-bottom:.75rem">
            Thiết lập mật khẩu mới cho tài khoản
          </h3>
          <p class="auth-showcase-desc mb-0">
            Hãy chọn mật khẩu tối thiểu 6 ký tự dễ nhớ với bạn nhưng khó đoán với người khác để bảo vệ hồ sơ điểm rèn luyện và vé tham dự.
          </p>
        </div>
        <div class="auth-showcase-footer">
          Đại học Trà Vinh · Khoa Công nghệ thông tin
        </div>
      </div>

      <div class="col-lg-7 p-4 p-lg-5">
        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
          <a href="{{ route('login') }}" class="auth-back-link">
            <i class="bi bi-arrow-left"></i><span>Đăng nhập</span>
          </a>
          <div class="auth-mobile-brand d-flex d-lg-none mb-0">
            <img src="{{ asset('images/logo_chinh_csn-transparent.png') }}" alt="SeminarHub TVU">
            <span class="fw-bold" style="font-size:.82rem;color:var(--text)">SeminarHub TVU</span>
          </div>
        </div>
        <div class="mb-4">
          <h3 style="font-weight:900;letter-spacing:-.03em;margin-bottom:.25rem">Đặt mật khẩu mới</h3>
          <p class="text-secondary mb-0" style="font-size:.88rem">Hoàn tất bước xác nhận bên dưới để cập nhật mật khẩu</p>
        </div>

        <form method="post" action="{{ route('password.store') }}">
          @csrf
          <input type="hidden" name="token" value="{{ $token }}">

          <div class="mb-3">
            <label for="resetEmail" class="form-label" style="font-size:.82rem;font-weight:700">Địa chỉ Email</label>
            <div class="input-group auth-input-group">
              <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
              <input type="email" id="resetEmail" name="email" autocomplete="email" value="{{ old('email', $email) }}" class="form-control @error('email') is-invalid @enderror" required>
            </div>
            @error('email')<div class="text-danger mt-1" style="font-size:.8rem"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>@enderror
          </div>

          <div class="mb-3">
            <label for="resetPassword" class="form-label" style="font-size:.82rem;font-weight:700">Mật khẩu mới</label>
            <div class="input-group auth-input-group">
              <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
              <input type="password" id="resetPassword" name="password" autocomplete="new-password" class="form-control @error('password') is-invalid @enderror" placeholder="Ít nhất 6 ký tự" required autofocus>
              <button class="btn btn-outline-secondary js-toggle-reset-pw" type="button" data-target="resetPassword" aria-label="Hiện hoặc ẩn mật khẩu mới">
                <i class="bi bi-eye"></i>
              </button>
            </div>
            @error('password')<div class="text-danger mt-1" style="font-size:.8rem"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>@enderror
          </div>

          <div class="mb-4">
            <label for="resetPasswordConfirm" class="form-label" style="font-size:.82rem;font-weight:700">Xác nhận mật khẩu mới</label>
            <div class="input-group auth-input-group">
              <span class="input-group-text"><i class="bi bi-shield-lock-fill"></i></span>
              <input type="password" id="resetPasswordConfirm" name="password_confirmation" autocomplete="new-password" class="form-control" placeholder="Nhập lại mật khẩu mới" required>
              <button class="btn btn-outline-secondary js-toggle-reset-pw" type="button" data-target="resetPasswordConfirm" aria-label="Hiện hoặc ẩn mật khẩu xác nhận">
                <i class="bi bi-eye"></i>
              </button>
            </div>
          </div>

          <button type="submit" class="btn-primary-custom w-100" style="padding:.75rem;font-size:.95rem">
            <i class="bi bi-check2-circle me-1"></i>Lưu mật khẩu mới
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/auth-forms.js') }}?v={{ filemtime(public_path('js/auth-forms.js')) }}"></script>
@endpush
