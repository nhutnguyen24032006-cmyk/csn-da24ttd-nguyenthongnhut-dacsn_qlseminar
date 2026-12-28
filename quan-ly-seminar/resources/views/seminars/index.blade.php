@extends('layouts.app')
@section('title', 'Lịch Seminar Học Thuật & Workshop - Khoa CNTT · ĐH Trà Vinh')
@section('content')
@php
  $myRegsMap = $myRegistrations ?? collect();
  $weekdays = [0 => 'CN', 1 => 'Thứ 2', 2 => 'Thứ 3', 3 => 'Thứ 4', 4 => 'Thứ 5', 5 => 'Thứ 6', 6 => 'Thứ 7'];
@endphp

@include('seminars.partials.index.greeting-bar')
@include('seminars.partials.index.featured-spotlight')
@include('seminars.partials.index.marquee')

{{-- ─── Thanh tìm kiếm & bộ lọc ─── --}}
<div class="container">
  @include('seminars.partials.index.search-filter')

  {{-- ─── Lưới danh sách seminar ─── --}}
  <div class="row g-4 mt-1 pb-4" id="seminarsContainer">
    @forelse($seminars as $s)
      @include('seminars.partials.index.seminar-card', ['s' => $s, 'loop' => $loop])
    @empty
      <div class="col-12">
        <div class="panel text-center py-5">
          <div style="width:64px;height:64px;background:var(--paper);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size:1.8rem;color:var(--text-muted)">
            <i class="bi bi-calendar-x"></i>
          </div>
          <h5 style="font-weight:800;color:var(--text);margin-bottom:.5rem">Chưa có seminar nào phù hợp</h5>
          <p style="color:var(--text-secondary);font-size:.9rem;max-width:46ch;margin:0 auto 1.25rem;text-wrap:pretty">
            Không tìm thấy buổi seminar nào khớp với từ khóa hoặc chủ đề bạn chọn. Hãy thử thay đổi bộ lọc.
          </p>
          <a href="{{ route('seminars.index') }}" class="btn-primary-custom" style="font-size:.85rem">
            <i class="bi bi-arrow-counterclockwise me-1"></i>Xem tất cả seminar
          </a>
        </div>
      </div>
    @endforelse
  </div>

  {{-- Phân trang --}}
  <div class="d-flex justify-content-center pb-4">
    {{ $seminars->links('pagination::bootstrap-5') }}
  </div>

  @include('seminars.partials.index.bento-steps')
  @include('seminars.partials.index.cta-banner')
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/seminars-index.js') }}?v={{ filemtime(public_path('js/seminars-index.js')) }}"></script>
@endpush
