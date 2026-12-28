@extends('layouts.app')
@section('title', 'Nhật ký hoạt động hệ thống - Quản trị viên')
@section('content')
<div class="container py-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
      <h3 style="font-weight:800;letter-spacing:-.02em;margin-bottom:.2rem">
        <i class="bi bi-journal-text text-primary me-2"></i>Nhật ký hoạt động hệ thống
      </h3>
      <p style="color:var(--text-secondary);font-size:.875rem;margin:0">Theo dõi lịch sử thao tác quản trị, điểm danh QR, xuất báo cáo và cập nhật dữ liệu trên hệ thống</p>
    </div>
  </div>

  <div class="panel p-3 mb-4">
    <form method="get" action="{{ route('admin.logs.index') }}" class="row g-2 align-items-center">
      <div class="col-12 col-md-9">
        <div class="input-group input-group-sm">
          <span class="input-group-text" style="background:var(--paper);border-color:var(--border)"><i class="bi bi-search"></i></span>
          <input type="text" name="q" value="{{ request('q') }}" placeholder="Tìm theo nội dung thao tác hoặc mã hành động (seminar.*, registration.*, report.*)..." class="form-control" style="border-color:var(--border)">
        </div>
      </div>
      <div class="col-12 col-md-3 d-flex gap-1 justify-content-end">
        <button type="submit" class="btn btn-sm btn-primary-custom flex-grow-1">
          <i class="bi bi-funnel-fill me-1"></i>Lọc nhật ký
        </button>
        @if(request()->filled('q'))
          <a href="{{ route('admin.logs.index') }}" class="btn btn-sm btn-outline-secondary" style="border-radius:var(--radius-sm)" title="Xóa bộ lọc">
            <i class="bi bi-arrow-counterclockwise"></i>
          </a>
        @endif
      </div>
    </form>
  </div>

  <div class="panel p-0" style="overflow:hidden">
    <div class="table-responsive">
      <table class="table table-custom mb-0">
        <thead>
          <tr>
            <th>Thời gian</th>
            <th>Người thực hiện</th>
            <th>Hành động</th>
            <th>Chi tiết</th>
            <th>Địa chỉ IP</th>
          </tr>
        </thead>
        <tbody>
          @forelse($logs as $log)
            @php
              $actBg = str_starts_with($log->action, 'registration.') ? 'var(--success-soft)' : (str_starts_with($log->action, 'user.') ? 'var(--orange-soft)' : (str_starts_with($log->action, 'report.') ? 'var(--info-soft)' : 'var(--blue-soft)'));
              $actColor = str_starts_with($log->action, 'registration.') ? 'var(--success)' : (str_starts_with($log->action, 'user.') ? 'var(--orange)' : (str_starts_with($log->action, 'report.') ? 'var(--info)' : 'var(--primary)'));
            @endphp
            <tr>
              <td class="text-nowrap font-mono-tech" style="font-size:.78rem;color:var(--text-secondary)">
                {{ $log->created_at->format('d/m/Y H:i:s') }}
              </td>
              <td>
                <span style="font-weight:700;font-size:.88rem">{{ $log->user->name ?? 'Hệ thống' }}</span>
              </td>
              <td>
                <code class="font-mono-tech" style="font-size:.74rem;font-weight:700;background:{{ $actBg }};color:{{ $actColor }};padding:.22rem .55rem;border-radius:6px">{{ $log->action }}</code>
              </td>
              <td style="font-size:.88rem">{{ $log->description }}</td>
              <td class="font-mono-tech" style="font-size:.76rem;color:var(--text-muted)">{{ $log->ip_address ?? '—' }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center py-4 text-muted">Chưa có bản ghi nhật ký hoạt động nào.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="mt-3 d-flex justify-content-end">
    {{ $logs->links('pagination::bootstrap-5') }}
  </div>
</div>
@endsection
