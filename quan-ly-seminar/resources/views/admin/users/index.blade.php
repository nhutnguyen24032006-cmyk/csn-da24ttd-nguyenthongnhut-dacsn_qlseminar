@extends('layouts.app')
@section('title', 'Quản lý người dùng - Quản trị viên')
@section('content')
<div class="container py-4">
  {{-- Tiêu đề trang --}}
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
      <h3 style="font-weight:800;letter-spacing:-.02em;margin-bottom:.2rem">
        <i class="bi bi-people-fill text-primary me-2"></i>Quản lý Người dùng &amp; Phân quyền
      </h3>
      <p style="color:var(--text-secondary);font-size:.875rem;margin:0">Quản lý tài khoản sinh viên, giảng viên, CTV điểm danh và tra cứu lịch sử tham dự ĐH Trà Vinh</p>
    </div>
  </div>

  {{-- Hàng thống kê nhanh tài khoản --}}
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg">
      <div class="kpi-card d-flex align-items-center justify-content-between gap-2" style="--kpi-accent:var(--blue-gradient)">
        <div>
          <div class="kpi-value tabular-nums" style="color:var(--primary)">{{ $stats['total'] }}</div>
          <div class="kpi-label">Tổng tài khoản</div>
        </div>
        <div class="kpi-icon" style="background:var(--blue-soft);color:var(--primary)">
          <i class="bi bi-people-fill"></i>
        </div>
      </div>
    </div>
    <div class="col-6 col-lg">
      <div class="kpi-card d-flex align-items-center justify-content-between gap-2" style="--kpi-accent:linear-gradient(135deg, #dc2626, #f97316)">
        <div>
          <div class="kpi-value tabular-nums" style="color:var(--danger)">{{ $stats['admins'] }}</div>
          <div class="kpi-label">Quản trị viên</div>
        </div>
        <div class="kpi-icon" style="background:var(--danger-soft);color:var(--danger)">
          <i class="bi bi-shield-lock-fill"></i>
        </div>
      </div>
    </div>
    <div class="col-6 col-lg">
      <div class="kpi-card d-flex align-items-center justify-content-between gap-2" style="--kpi-accent:var(--warm-gradient)">
        <div>
          <div class="kpi-value tabular-nums" style="color:var(--orange)">{{ $stats['organizers'] ?? 0 }}</div>
          <div class="kpi-label">Ban tổ chức</div>
        </div>
        <div class="kpi-icon" style="background:var(--orange-soft);color:var(--orange)">
          <i class="bi bi-shield-check"></i>
        </div>
      </div>
    </div>
    <div class="col-6 col-lg">
      <div class="kpi-card d-flex align-items-center justify-content-between gap-2" style="--kpi-accent:linear-gradient(135deg, #0284c7, #38bdf8)">
        <div>
          <div class="kpi-value tabular-nums" style="color:var(--info)">{{ $stats['staff'] ?? 0 }}</div>
          <div class="kpi-label">CTV Điểm danh</div>
        </div>
        <div class="kpi-icon" style="background:var(--info-soft);color:var(--info)">
          <i class="bi bi-qr-code-scan"></i>
        </div>
      </div>
    </div>
    <div class="col-6 col-lg">
      <div class="kpi-card d-flex align-items-center justify-content-between gap-2" style="--kpi-accent:linear-gradient(135deg, #10b981, #059669)">
        <div>
          <div class="kpi-value tabular-nums" style="color:var(--success)">{{ $stats['students'] }}</div>
          <div class="kpi-label">Sinh viên / Khách</div>
        </div>
        <div class="kpi-icon" style="background:var(--success-soft);color:var(--success)">
          <i class="bi bi-mortarboard-fill"></i>
        </div>
      </div>
    </div>
    <div class="col-12 col-lg">
      <div class="kpi-card d-flex align-items-center justify-content-between gap-2" style="--kpi-accent:linear-gradient(135deg, #ef4444, #f97316)">
        <div>
          <div class="kpi-value tabular-nums" style="color:var(--danger)">{{ $stats['locked'] }}</div>
          <div class="kpi-label">Đang bị khóa</div>
        </div>
        <div class="kpi-icon" style="background:var(--danger-soft);color:var(--danger)">
          <i class="bi bi-lock-fill"></i>
        </div>
      </div>
    </div>
  </div>

  {{-- Thanh lọc và tìm kiếm người dùng --}}
  <div class="panel p-3 mb-4">
    <form method="get" action="{{ route('admin.users.index') }}" class="row g-2 align-items-center">
      <div class="col-12 col-md-5">
        <div class="input-group input-group-sm">
          <span class="input-group-text" style="background:var(--paper);border-color:var(--border);color:var(--text-muted)"><i class="bi bi-search"></i></span>
          <input type="text" name="q" value="{{ request('q') }}" placeholder="Tìm theo họ tên, email, MSSV, số điện thoại..." class="form-control" style="border-color:var(--border)">
        </div>
      </div>

      <div class="col-6 col-md-3">
        <select name="role" class="form-select form-select-sm" style="border-color:var(--border)">
          <option value="">-- Tất cả vai trò --</option>
          <option value="admin" @selected(request('role') === 'admin')>Quản trị viên (Admin)</option>
          <option value="organizer" @selected(request('role') === 'organizer')>Ban tổ chức (Organizer)</option>
          <option value="staff" @selected(request('role') === 'staff')>CTV Điểm danh (Staff)</option>
          <option value="user" @selected(request('role') === 'user')>Sinh viên / Người tham dự</option>
        </select>
      </div>

      <div class="col-6 col-md-2">
        <select name="status" class="form-select form-select-sm" style="border-color:var(--border)">
          <option value="">-- Trạng thái --</option>
          <option value="active" @selected(request('status') === 'active')>Đang hoạt động</option>
          <option value="locked" @selected(request('status') === 'locked')>Đang khóa</option>
        </select>
      </div>

      <div class="col-12 col-md-2 d-flex gap-1 justify-content-end">
        <button type="submit" class="btn btn-sm btn-primary-custom" style="padding:.35rem .85rem">
          <i class="bi bi-funnel-fill me-1"></i>Lọc
        </button>
        @if(request()->hasAny(['q', 'role', 'status']))
          <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary" style="border-radius:var(--radius-sm);padding:.35rem .75rem" title="Xóa bộ lọc">
            <i class="bi bi-arrow-counterclockwise"></i>
          </a>
        @endif
      </div>
    </form>
  </div>

  {{-- Bảng danh sách tài khoản người dùng --}}
  <div class="panel p-0" style="overflow:hidden">
    <div class="table-responsive">
      <table class="table table-custom mb-0">
        <thead>
          <tr>
            <th>Người dùng</th>
            <th>MSSV / Mã CB</th>
            <th>Vai trò</th>
            <th class="text-center">Tham dự Seminar</th>
            <th>Trạng thái</th>
            <th class="text-end">Thao tác</th>
          </tr>
        </thead>
        <tbody>
          @forelse($users as $u)
            <tr>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <div style="width:36px;height:36px;background:linear-gradient(135deg,var(--primary),#0284c7);color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.8rem;flex-shrink:0">
                    {{ strtoupper(mb_substr($u->name, 0, 1)) }}
                  </div>
                  <div>
                    <div style="font-weight:700;font-size:.92rem">
                      <a href="{{ route('admin.users.show', $u) }}" class="text-decoration-none" style="color:var(--text)">
                        {{ $u->name }}
                      </a>
                    </div>
                    <div style="font-size:.78rem;color:var(--text-secondary)">{{ $u->email }}</div>
                  </div>
                </div>
              </td>
              <td>
                @if($u->student_code)
                  <span class="badge" style="background:var(--paper);color:var(--text);border:1px solid var(--border);font-family:monospace;font-size:.8rem;padding:.3rem .55rem">
                    {{ $u->student_code }}
                  </span>
                @else
                  <span style="color:var(--text-muted);font-size:.8rem">—</span>
                @endif
                @if($u->phone)
                  <div style="font-size:.75rem;color:var(--text-muted);margin-top:.15rem">{{ $u->phone }}</div>
                @endif
              </td>
              <td>
                @if($u->isAdmin())
                  <span class="badge" style="background:var(--danger-soft);color:var(--danger);font-size:.75rem;padding:.3rem .65rem;border-radius:6px;font-weight:700">
                    <i class="bi bi-shield-lock-fill me-1"></i>Quản trị viên
                  </span>
                @elseif($u->isOrganizer())
                  <span class="badge" style="background:var(--orange-soft);color:var(--orange);font-size:.75rem;padding:.3rem .65rem;border-radius:6px;font-weight:700">
                    <i class="bi bi-shield-fill-check me-1"></i>Ban tổ chức
                  </span>
                @elseif($u->isStaff())
                  <span class="badge" style="background:var(--info-soft);color:var(--info);font-size:.75rem;padding:.3rem .65rem;border-radius:6px;font-weight:700">
                    <i class="bi bi-qr-code-scan me-1"></i>CTV Điểm danh
                  </span>
                @else
                  <span class="badge" style="background:var(--blue-soft);color:var(--primary);font-size:.75rem;padding:.3rem .65rem;border-radius:6px;font-weight:600">
                    Sinh viên
                  </span>
                @endif
              </td>
              <td class="text-center">
                <span style="font-size:.85rem;font-weight:700">{{ $u->attended_count }}</span>
                <span style="font-size:.8rem;color:var(--text-muted)">/ {{ $u->registrations_count }} đã đăng ký</span>
              </td>
              <td>
                @if($u->is_active)
                  <span class="badge-open"><i class="bi bi-check-circle-fill me-1"></i>Hoạt động</span>
                @else
                  <span class="badge-cancelled"><i class="bi bi-lock-fill me-1"></i>Đã khóa</span>
                @endif
              </td>
              <td class="text-end text-nowrap">
                <div class="d-inline-flex align-items-center gap-1">
                  <a href="{{ route('admin.users.show', $u) }}" class="btn btn-sm btn-outline-secondary" style="border-radius:8px;font-size:.78rem;font-weight:600;border-color:var(--border)">
                    <i class="bi bi-clock-history me-1 text-primary"></i>Lịch sử
                  </a>
                  @if($u->id !== auth()->id())
                    <form method="post" action="{{ route('admin.users.toggle-role', $u) }}" class="d-inline">
                      @csrf @method('PATCH')
                      <select name="role" onchange="this.form.submit()" class="form-select form-select-sm d-inline-block w-auto" style="font-size:.76rem;border-radius:8px;border-color:var(--border)" title="Đổi vai trò">
                        <option value="user" @selected($u->role === 'user')>Sinh viên</option>
                        <option value="staff" @selected($u->role === 'staff')>CTV Điểm danh</option>
                        <option value="organizer" @selected($u->role === 'organizer')>Ban tổ chức</option>
                        <option value="admin" @selected($u->role === 'admin')>Quản trị viên</option>
                      </select>
                    </form>
                    <form method="post" action="{{ route('admin.users.toggle-status', $u) }}" class="d-inline">
                      @csrf @method('PATCH')
                      <button type="submit" class="btn btn-sm {{ $u->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}" style="border-radius:8px;font-size:.78rem" title="{{ $u->is_active ? 'Khóa tài khoản' : 'Mở khóa tài khoản' }}">
                        <i class="bi {{ $u->is_active ? 'bi-lock' : 'bi-unlock' }}"></i>
                      </button>
                    </form>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center py-5" style="color:var(--text-muted)">
                Không tìm thấy người dùng nào phù hợp.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div style="font-size:.85rem;color:var(--text-secondary)">
      Hiển thị <strong>{{ $users->firstItem() ?? 0 }}</strong> – <strong>{{ $users->lastItem() ?? 0 }}</strong> trong tổng số <strong>{{ $users->total() }}</strong> người dùng
    </div>
    <div>{{ $users->links('pagination::bootstrap-5') }}</div>
  </div>
</div>
@endsection
