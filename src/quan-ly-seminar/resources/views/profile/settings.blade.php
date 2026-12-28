@extends('layouts.app')
@section('title', 'Hồ sơ cá nhân - Khoa CNTT · ĐH Trà Vinh')
@section('content')
<section class="event-stage-hero">
  <div class="container position-relative" style="z-index:2;max-width:860px">
    <div class="d-flex align-items-center gap-3 flex-wrap">
      <div style="width:58px;height:58px;border-radius:50%;background:var(--text);color:var(--surface);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:1.45rem">
        {{ mb_substr($user->name, 0, 1) }}
      </div>
      <div>
        <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
          <span class="badge" style="background:var(--blue-soft);color:var(--primary);font-size:.72rem;font-weight:600;border-radius:999px;padding:.28rem .75rem">
            {{ $user->roleLabel() }}
          </span>
          @if($user->student_code)
            <span class="badge font-mono-tech" style="background:var(--glass-bg-inset);color:var(--text-secondary);border:1px solid var(--border);font-size:.72rem;border-radius:999px">
              MSSV/CB: {{ $user->student_code }}
            </span>
          @endif
        </div>
        <h3 style="font-weight:700;letter-spacing:-.03em;margin-bottom:.15rem;color:var(--text)">{{ $user->name }}</h3>
        <p style="color:var(--text-secondary);font-size:.86rem;margin:0">
          Cập nhật chính xác Họ tên và MSSV để điểm danh QR, ghi nhận điểm rèn luyện &amp; in giấy chứng nhận tại ĐH Trà Vinh
        </p>
      </div>
    </div>
  </div>
</section>

<div class="container stage-overlap-body pb-4" style="max-width:860px">

  <div class="row g-4">
    {{-- Thông tin hồ sơ cá nhân --}}
    <div class="col-md-7">
      <div class="panel h-100">
        <h5 style="font-weight:800;font-size:1rem;margin-bottom:1.25rem">
          <i class="bi bi-person-vcard text-primary me-1"></i>Thông tin tài khoản
        </h5>
        <form method="post" action="{{ route('profile.update') }}">
          @csrf @method('PUT')
          <div class="mb-3">
            <label class="form-label" style="font-size:.82rem;font-weight:700">Email đăng nhập</label>
            <input type="email" class="form-control" value="{{ $user->email }}" disabled style="opacity:.75">
          </div>

          <div class="mb-3">
            <label class="form-label" style="font-size:.82rem;font-weight:700">Họ và tên <span class="text-danger">*</span></label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="form-control @error('name') is-invalid @enderror">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <div class="row g-2 mb-4">
            <div class="col-sm-6">
              <label class="form-label" style="font-size:.82rem;font-weight:700">Mã số SV / Cán bộ</label>
              <input type="text" name="student_code" value="{{ old('student_code', $user->student_code) }}" placeholder="Ví dụ: 110124001" class="form-control @error('student_code') is-invalid @enderror">
              @error('student_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-sm-6">
              <label class="form-label" style="font-size:.82rem;font-weight:700">Số điện thoại</label>
              <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="0901234567" class="form-control @error('phone') is-invalid @enderror">
              @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
          </div>

          <button type="submit" class="btn-primary-custom">
            <i class="bi bi-check2-circle me-1"></i>Lưu thông tin
          </button>
        </form>
      </div>
    </div>

    {{-- Đổi mật khẩu tài khoản --}}
    <div class="col-md-5">
      <div class="panel h-100">
        <h5 style="font-weight:800;font-size:1rem;margin-bottom:1.25rem">
          <i class="bi bi-shield-lock text-warning me-1"></i>Đổi mật khẩu
        </h5>
        <form method="post" action="{{ route('profile.password') }}">
          @csrf @method('PUT')
          <div class="mb-3">
            <label class="form-label" style="font-size:.82rem;font-weight:700">Mật khẩu hiện tại</label>
            <input type="password" name="current_password" required class="form-control @error('current_password') is-invalid @enderror">
            @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <div class="mb-3">
            <label class="form-label" style="font-size:.82rem;font-weight:700">Mật khẩu mới</label>
            <input type="password" name="password" required class="form-control @error('password') is-invalid @enderror">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <div class="mb-4">
            <label class="form-label" style="font-size:.82rem;font-weight:700">Xác nhận mật khẩu mới</label>
            <input type="password" name="password_confirmation" required class="form-control">
          </div>

          <button type="submit" class="btn btn-blue-custom w-100">
            <i class="bi bi-key-fill me-1"></i>Cập nhật mật khẩu
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
