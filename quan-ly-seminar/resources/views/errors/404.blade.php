@extends('layouts.app')
@section('title', '404 - Không tìm thấy trang · SeminarHub ĐH Trà Vinh')
@section('content')
<div class="container py-5">
  <div class="panel mx-auto text-center p-4 p-md-5" style="max-width:580px">
    <div style="width:76px;height:76px;margin:0 auto 1.25rem;border-radius:22px;background:var(--blue-soft);color:var(--primary);display:flex;align-items:center;justify-content:center;font-size:2.1rem;border:1px solid rgba(29,78,216,.22)">
      <i class="bi bi-compass"></i>
    </div>
    <span class="badge font-mono-tech mb-2" style="background:var(--blue-soft);color:var(--primary);font-size:.75rem;padding:.32rem .75rem;border-radius:999px">
      HTTP 404 · KHÔNG TÌM THẤY NỘI DUNG
    </span>
    <h3 style="font-weight:900;letter-spacing:-.025em;margin-bottom:.6rem">Trang hoặc buổi seminar không tồn tại</h3>
    <p style="color:var(--text-secondary);font-size:.92rem;line-height:1.7;margin-bottom:1.75rem">
      Liên kết bạn truy cập có thể đã thay đổi, buổi seminar đang ở chế độ bản nháp nội bộ hoặc đã được gỡ khỏi hệ thống.
    </p>
    <div class="d-flex justify-content-center gap-2 flex-wrap">
      <a href="{{ route('seminars.index') }}" class="btn-primary-custom">
        <i class="bi bi-compass-fill"></i>Xem lịch hội thảo
      </a>
      @auth
        <a href="{{ route('seminars.my') }}" class="btn btn-outline-secondary" style="border-radius:12px;font-weight:700;padding:.6rem 1.25rem">
          <i class="bi bi-ticket-perforated me-1"></i>Seminar của tôi
        </a>
      @endauth
    </div>
  </div>
</div>
@endsection
