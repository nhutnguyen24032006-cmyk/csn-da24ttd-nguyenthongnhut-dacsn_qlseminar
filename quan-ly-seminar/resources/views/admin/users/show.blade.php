@extends('layouts.app')
@section('title', 'Hồ sơ người dùng: ' . $user->name)
@section('content')
<div class="container py-4">
  <nav class="mb-3">
    <a href="{{ route('admin.users.index') }}" class="text-decoration-none" style="font-size:.85rem;color:var(--text-secondary)">
      <i class="bi bi-arrow-left me-1"></i> Quay lại danh sách người dùng
    </a>
  </nav>

  <div class="panel mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div class="d-flex align-items-center gap-3">
        <div style="width:56px;height:56px;background:var(--primary-gradient);color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:1.35rem">
          {{ strtoupper(mb_substr($user->name, 0, 1)) }}
        </div>
        <div>
          <div class="d-flex align-items-center gap-2 flex-wrap">
            <h4 style="font-weight:800;margin:0">{{ $user->name }}</h4>
            @if($user->isAdmin())
              <span class="badge" style="background:var(--danger-soft);color:var(--danger);font-size:.72rem">Quản trị viên</span>
            @elseif($user->isOrganizer())
              <span class="badge" style="background:var(--orange-soft);color:var(--orange);font-size:.72rem">Ban tổ chức</span>
            @elseif($user->isStaff())
              <span class="badge" style="background:var(--info-soft);color:var(--info);font-size:.72rem">CTV Điểm danh</span>
            @else
              <span class="badge" style="background:var(--blue-soft);color:var(--primary);font-size:.72rem">Sinh viên / Người tham dự</span>
            @endif
            @if(!$user->is_active)
              <span class="badge-cancelled">Đang bị khóa</span>
            @endif
          </div>
          <div class="d-flex flex-wrap gap-3 mt-1" style="font-size:.85rem;color:var(--text-secondary)">
            <span><i class="bi bi-envelope me-1"></i>{{ $user->email }}</span>
            @if($user->student_code)
              <span><i class="bi bi-person-vcard me-1"></i>MSSV/CB: <strong>{{ $user->student_code }}</strong></span>
            @endif
            @if($user->phone)
              <span><i class="bi bi-telephone me-1"></i>{{ $user->phone }}</span>
            @endif
          </div>
        </div>
      </div>

      @if($user->id !== auth()->id())
        <div class="d-flex gap-2 align-items-center">
          <form method="post" action="{{ route('admin.users.toggle-role', $user) }}">
            @csrf @method('PATCH')
            <select name="role" onchange="this.form.submit()" class="form-select form-select-sm" style="border-radius:var(--radius-sm);font-weight:600;border-color:var(--border)">
              <option value="user" @selected($user->role === 'user')>Vai trò: Sinh viên / Người tham dự</option>
              <option value="staff" @selected($user->role === 'staff')>Vai trò: CTV Điểm danh</option>
              <option value="organizer" @selected($user->role === 'organizer')>Vai trò: Ban tổ chức</option>
              <option value="admin" @selected($user->role === 'admin')>Vai trò: Quản trị viên (Admin)</option>
            </select>
          </form>
          <form method="post" action="{{ route('admin.users.toggle-status', $user) }}">
            @csrf @method('PATCH')
            <button type="submit" class="btn btn-sm {{ $user->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}" style="border-radius:var(--radius-sm);font-weight:600">
              <i class="bi {{ $user->is_active ? 'bi-lock' : 'bi-unlock' }} me-1"></i>{{ $user->is_active ? 'Khóa tài khoản' : 'Mở khóa tài khoản' }}
            </button>
          </form>
        </div>
      @endif
    </div>
  </div>

  {{-- Hàng chỉ số mức độ tham gia học thuật của sinh viên --}}
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
      <div class="kpi-card d-flex align-items-center justify-content-between gap-2" style="--kpi-accent:var(--blue-gradient)">
        <div>
          <div class="kpi-value tabular-nums" style="color:var(--primary)">{{ $user->registrations_count }}</div>
          <div class="kpi-label">Đã đăng ký</div>
        </div>
        <div class="kpi-icon" style="background:var(--blue-soft);color:var(--primary)"><i class="bi bi-collection-fill"></i></div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="kpi-card d-flex align-items-center justify-content-between gap-2" style="--kpi-accent:linear-gradient(135deg,#10b981,#059669)">
        <div>
          <div class="kpi-value tabular-nums" style="color:var(--success)">{{ $user->attended_count }}</div>
          <div class="kpi-label">Đã điểm danh</div>
        </div>
        <div class="kpi-icon" style="background:var(--success-soft);color:var(--success)"><i class="bi bi-patch-check-fill"></i></div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="kpi-card d-flex align-items-center justify-content-between gap-2" style="--kpi-accent:linear-gradient(135deg,#0284c7,#38bdf8)">
        <div>
          <div class="kpi-value tabular-nums" style="color:var(--info)">{{ $attendanceRate ?? 0 }}%</div>
          <div class="kpi-label">Tỷ lệ chuyên cần</div>
        </div>
        <div class="kpi-icon" style="background:var(--info-soft);color:var(--info)"><i class="bi bi-bullseye"></i></div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="kpi-card d-flex align-items-center justify-content-between gap-2" style="--kpi-accent:var(--warm-gradient)">
        <div>
          <div class="kpi-value tabular-nums" style="color:var(--orange)">+{{ $totalPoints ?? 0 }}</div>
          <div class="kpi-label">Điểm rèn luyện</div>
        </div>
        <div class="kpi-icon" style="background:var(--orange-soft);color:var(--orange)"><i class="bi bi-award-fill"></i></div>
      </div>
    </div>
  </div>

  <div class="panel p-0" style="overflow:hidden">
    <div class="p-3" style="background:var(--paper);border-bottom:1px solid var(--border)">
      <h5 style="font-weight:700;font-size:1rem;margin:0">
        <i class="bi bi-clock-history text-primary me-1"></i>Lịch sử đăng ký & tham dự Seminar ({{ $registrations->count() }})
      </h5>
    </div>

    <div class="table-responsive">
      <table class="table table-custom mb-0">
        <thead>
          <tr>
            <th>Buổi Seminar</th>
            <th>Thời gian diễn ra</th>
            <th>Thời điểm đăng ký</th>
            <th>Trạng thái</th>
          </tr>
        </thead>
        <tbody>
          @forelse($registrations as $r)
            <tr>
              <td>
                @if($r->seminar)
                  <a href="{{ route('admin.seminars.show', $r->seminar) }}" style="font-weight:700;color:var(--text);text-decoration:none">
                    {{ $r->seminar->title }}
                  </a>
                  <div style="font-size:.78rem;color:var(--text-secondary)">Diễn giả: {{ $r->seminar->speaker }}</div>
                @else
                  <span class="text-muted">Seminar đã xóa</span>
                @endif
              </td>
              <td>
                @if($r->seminar)
                  <span style="font-size:.85rem">{{ $r->seminar->starts_at->format('d/m/Y H:i') }}</span>
                @endif
              </td>
              <td>
                <span style="font-size:.82rem;color:var(--text-secondary)">{{ $r->created_at->format('d/m/Y H:i') }}</span>
              </td>
              <td>
                @if($r->isCheckedIn())
                  <span class="badge-open"><i class="bi bi-check-circle-fill me-1"></i>Đã điểm danh ({{ $r->checked_in_at->format('H:i d/m') }})</span>
                @elseif($r->isPendingApproval())
                  <span class="badge" style="background:var(--info-soft);color:var(--info);font-size:.75rem;padding:.3rem .6rem;border-radius:6px">Chờ phê duyệt</span>
                @elseif($r->isWaitlisted())
                  <span class="badge" style="background:var(--yellow-soft);color:var(--yellow);font-size:.75rem;padding:.3rem .6rem;border-radius:6px">Danh sách chờ</span>
                @else
                  <span class="badge" style="background:var(--blue-soft);color:var(--primary);font-size:.75rem;padding:.3rem .6rem;border-radius:6px">Đã đăng ký</span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="text-center py-4 text-muted">Người dùng này chưa đăng ký buổi seminar nào.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
