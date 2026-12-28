@extends('layouts.app')
@section('title', 'Tạo tài khoản - SeminarHub Khoa CNTT')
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
              THÀNH VIÊN MỚI
            </span>
          </div>
          <h3 style="font-weight:900;letter-spacing:-.03em;line-height:1.25;margin-bottom:.75rem">
            Tạo tài khoản sinh viên TVU
          </h3>
          <p class="auth-showcase-desc">
            Đăng ký tài khoản để tham dự các buổi báo cáo chuyên đề, nhận mã vé QR điểm danh và theo dõi điểm rèn luyện học kỳ.
          </p>
          <div class="d-flex flex-column gap-3">
            <div class="auth-feature-item">
              <span class="auth-feature-icon is-orange"><i class="bi bi-lightning-charge-fill"></i></span>
              <span>Đăng ký giữ chỗ &amp; hàng chờ tự động</span>
            </div>
            <div class="auth-feature-item">
              <span class="auth-feature-icon is-blue"><i class="bi bi-calendar2-check-fill"></i></span>
              <span>Lưu lịch Google Calendar &amp; nhắc hẹn trước 24 giờ</span>
            </div>
            <div class="auth-feature-item">
              <span class="auth-feature-icon is-teal"><i class="bi bi-patch-check-fill"></i></span>
              <span>Lưu lịch sử tham dự &amp; tải giấy chứng nhận PDF</span>
            </div>
          </div>
        </div>
        <div class="auth-showcase-footer">
          Đại học Trà Vinh · Khoa Công nghệ thông tin (CET)
        </div>
      </div>

      {{-- Khung biểu mẫu đăng ký bên phải --}}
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
          <h3 style="font-weight:900;letter-spacing:-.03em;margin-bottom:.25rem">Đăng ký tài khoản</h3>
          <p class="text-secondary mb-0" style="font-size:.88rem">Tạo tài khoản để tham gia các buổi hội thảo và tích lũy điểm rèn luyện</p>
        </div>

        <form method="post" action="{{ route('register') }}">
          @csrf
          <div class="mb-3">
            <label for="regName" class="form-label" style="font-size:.82rem;font-weight:700">Họ và tên <span class="text-danger">*</span></label>
            <div class="input-group auth-input-group">
              <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
              <input type="text" id="regName" name="name" autocomplete="name" value="{{ old('name') }}" placeholder="Ví dụ: Nguyễn Văn An" class="form-control @error('name') is-invalid @enderror" required autofocus>
            </div>
            @error('name')<div class="text-danger mt-1" style="font-size:.8rem"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>@enderror
          </div>

          <div class="mb-3">
            <label for="regEmail" class="form-label" style="font-size:.82rem;font-weight:700">Địa chỉ Email <span class="text-danger">*</span></label>
            <div class="input-group auth-input-group">
              <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
              <input type="email" id="regEmail" name="email" autocomplete="email" value="{{ old('email') }}" placeholder="110124001@st.tvu.edu.vn" class="form-control @error('email') is-invalid @enderror" required>
            </div>
            @error('email')<div class="text-danger mt-1" style="font-size:.8rem"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>@enderror
          </div>

          <div class="row g-2 mb-3">
            <div class="col-md-6">
              <label for="regStudentCode" class="form-label" style="font-size:.82rem;font-weight:700">Mã số SV / Cán bộ</label>
              <div class="input-group auth-input-group">
                <span class="input-group-text"><i class="bi bi-card-heading"></i></span>
                <input type="text" id="regStudentCode" name="student_code" value="{{ old('student_code') }}" placeholder="Ví dụ: 110124001" class="form-control @error('student_code') is-invalid @enderror">
              </div>
              @error('student_code')<div class="text-danger mt-1" style="font-size:.8rem">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label for="regPhone" class="form-label" style="font-size:.82rem;font-weight:700">Số điện thoại</label>
              <div class="input-group auth-input-group">
                <span class="input-group-text"><i class="bi bi-telephone-fill"></i></span>
                <input type="text" id="regPhone" name="phone" autocomplete="tel" value="{{ old('phone') }}" placeholder="0901234567" class="form-control @error('phone') is-invalid @enderror">
              </div>
              @error('phone')<div class="text-danger mt-1" style="font-size:.8rem">{{ $message }}</div>@enderror
            </div>
          </div>

          <div class="row g-2 mb-3">
            <div class="col-md-6">
              <label for="regPassword" class="form-label" style="font-size:.82rem;font-weight:700">Mật khẩu <span class="text-danger">*</span></label>
              <div class="input-group auth-input-group">
                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                <input type="password" id="regPassword" name="password" autocomplete="new-password" placeholder="Tối thiểu 6 ký tự" class="form-control @error('password') is-invalid @enderror" required>
                <button class="btn btn-outline-secondary js-toggle-pw" type="button" data-target="regPassword" aria-label="Hiện hoặc ẩn mật khẩu">
                  <i class="bi bi-eye"></i>
                </button>
              </div>
              <div class="mt-2">
                <div class="pw-strength-track">
                  <div class="pw-strength-fill" id="regPwBar"></div>
                </div>
                <div class="d-flex justify-content-between mt-1" style="font-size:.72rem;color:var(--text-muted)">
                  <span>Độ mạnh mật khẩu</span>
                  <span id="regPwLabel" class="fw-bold">Chưa nhập</span>
                </div>
              </div>
              @error('password')<div class="text-danger mt-1" style="font-size:.8rem">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label for="regPasswordConfirm" class="form-label" style="font-size:.82rem;font-weight:700">Xác nhận mật khẩu <span class="text-danger">*</span></label>
              <div class="input-group auth-input-group">
                <span class="input-group-text"><i class="bi bi-shield-lock-fill"></i></span>
                <input type="password" id="regPasswordConfirm" name="password_confirmation" autocomplete="new-password" placeholder="Nhập lại mật khẩu" class="form-control" required>
                <button class="btn btn-outline-secondary js-toggle-pw" type="button" data-target="regPasswordConfirm" aria-label="Hiện hoặc ẩn mật khẩu xác nhận">
                  <i class="bi bi-eye"></i>
                </button>
              </div>
            </div>
          </div>

          <button type="submit" class="btn-primary-custom w-100 mt-2" style="padding:.75rem;font-size:.95rem">
            <i class="bi bi-person-check-fill me-1"></i>Hoàn tất đăng ký
          </button>
        </form>

        <div class="text-center mt-4" style="padding-top:1rem;border-top:1px solid var(--border-subtle)">
          <span style="font-size:.88rem;color:var(--text-secondary)">Đã có tài khoản?</span>
          <a href="{{ route('login') }}" style="font-size:.88rem;font-weight:700;color:var(--primary);text-decoration:none"> Đăng nhập tại đây</a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/auth-forms.js') }}?v={{ filemtime(public_path('js/auth-forms.js')) }}"></script>
@endpush
