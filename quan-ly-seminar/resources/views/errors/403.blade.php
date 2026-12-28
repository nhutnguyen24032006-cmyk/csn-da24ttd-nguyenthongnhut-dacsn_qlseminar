@extends('layouts.app')
@section('title', '403 - Không có quyền truy cập · SeminarHub ĐH Trà Vinh')
@section('content')
<div class="container py-5">
  <div class="panel mx-auto text-center p-4 p-md-5" style="max-width:580px">
    <div style="width:76px;height:76px;margin:0 auto 1.25rem;border-radius:22px;background:var(--danger-soft);color:var(--danger);display:flex;align-items:center;justify-content:center;font-size:2.1rem;border:1px solid rgba(239,68,68,.25)">
      <i class="bi bi-shield-lock-fill"></i>
    </div>
    <span class="badge font-mono-tech mb-2" style="background:var(--danger-soft);color:var(--danger);font-size:.75rem;padding:.32rem .75rem;border-radius:999px">
      HTTP 403 · TỪ CHỐI TRUY CẬP
    </span>
    <h3 style="font-weight:900;letter-spacing:-.025em;margin-bottom:.6rem">Bạn không có quyền truy cập trang này</h3>
    <p style="color:var(--text-secondary);font-size:.92rem;line-height:1.7;margin-bottom:1.75rem">
      {{ $exception->getMessage() ?: 'Tài khoản hiện tại của bạn chưa được cấp quyền thực hiện chức năng này trên hệ thống SeminarHub — Khoa CNTT (ĐH Trà Vinh).' }}
    </p>
    <div class="d-flex justify-content-center gap-2 flex-wrap">
      <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('home') }}" class="btn btn-outline-secondary" style="border-radius:12px;font-weight:700;padding:.6rem 1.25rem">
        <i class="bi bi-arrow-left me-1"></i>Quay lại
      </a>
      <a href="{{ route('home') }}" class="btn-primary-custom">
        <i class="bi bi-house-door-fill"></i>Về Trang chủ
      </a>
    </div>
  </div>
</div>
@endsection
