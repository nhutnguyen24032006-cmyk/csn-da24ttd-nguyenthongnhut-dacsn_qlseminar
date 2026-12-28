@extends('layouts.app')
@section('title', 'Quản lý seminar - Ban tổ chức')
@section('content')
<div class="container py-4">
  {{-- Tiêu đề trang --}}
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
      <h3 style="font-weight:800;letter-spacing:-.02em;margin-bottom:.2rem">
        <i class="bi bi-calendar2-range-fill text-primary me-2"></i>Quản lý Seminar Học thuật
      </h3>
      <p style="color:var(--text-secondary);font-size:.875rem;margin:0">Điều phối lịch hội thảo, điểm danh QR và quản lý người tham dự Khoa CNTT — ĐH Trà Vinh</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
      @if(auth()->user()->canManageSeminars())
        <a class="btn-primary-custom" href="{{ route('admin.seminars.create') }}">
          <i class="bi bi-plus-lg me-1"></i>Đăng seminar mới
        </a>
      @endif
    </div>
  </div>

  {{-- Thanh thống kê nhanh --}}
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-2" style="flex:1">
      <div class="kpi-card d-flex align-items-center justify-content-between gap-2" style="--kpi-accent:var(--blue-gradient)">
        <div>
          <div class="kpi-value tabular-nums" style="color:var(--primary)">{{ $stats['total'] }}</div>
          <div class="kpi-label">Tổng seminar</div>
        </div>
        <div class="kpi-icon" style="background:var(--blue-soft);color:var(--primary)">
          <i class="bi bi-layers-fill"></i>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-2" style="flex:1">
      <div class="kpi-card d-flex align-items-center justify-content-between gap-2" style="--kpi-accent:linear-gradient(135deg, #10b981, #059669)">
        <div>
          <div class="kpi-value tabular-nums" style="color:var(--success)">{{ $stats['open'] }}</div>
          <div class="kpi-label">Đang mở @if(($stats['draft'] ?? 0) > 0)<span class="text-warning">({{ $stats['draft'] }} nháp)</span>@endif</div>
        </div>
        <div class="kpi-icon" style="background:var(--success-soft);color:var(--success)">
          <i class="bi bi-broadcast"></i>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-2" style="flex:1">
      <div class="kpi-card d-flex align-items-center justify-content-between gap-2" style="--kpi-accent:var(--warm-gradient)">
        <div>
          <div class="kpi-value tabular-nums" style="color:var(--orange)">{{ $stats['registrations'] }}</div>
          <div class="kpi-label">Lượt đăng ký</div>
        </div>
        <div class="kpi-icon" style="background:var(--orange-soft);color:var(--orange)">
          <i class="bi bi-ticket-detailed-fill"></i>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-2" style="flex:1">
      <div class="kpi-card d-flex align-items-center justify-content-between gap-2" style="--kpi-accent:linear-gradient(135deg, #0284c7, #38bdf8)">
        <div>
          <div class="kpi-value tabular-nums" style="color:#0284c7">{{ $stats['checked_in'] }}</div>
          <div class="kpi-label">Đã điểm danh</div>
        </div>
        <div class="kpi-icon" style="background:var(--info-soft);color:var(--info)">
          <i class="bi bi-qr-code-scan"></i>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-2" style="flex:1">
      <div class="kpi-card d-flex align-items-center justify-content-between gap-2" style="--kpi-accent:linear-gradient(135deg, #ef4444, #f97316)">
        <div>
          <div class="kpi-value tabular-nums" style="color:var(--danger)">{{ $stats['cancelled'] }}</div>
          <div class="kpi-label">Đã hủy</div>
        </div>
        <div class="kpi-icon" style="background:var(--danger-soft);color:var(--danger)">
          <i class="bi bi-x-octagon-fill"></i>
        </div>
      </div>
    </div>
  </div>

  {{-- Khung lọc & tìm kiếm --}}
  <div class="panel p-3 mb-4">
    <form method="get" action="{{ route('admin.seminars.index') }}" class="row g-2 align-items-center">
      <div class="col-12 col-md-4">
        <div class="input-group input-group-sm">
          <span class="input-group-text" style="background:var(--paper);border-color:var(--border);color:var(--text-muted)"><i class="bi bi-search"></i></span>
          <input type="text" name="q" value="{{ request('q') }}" placeholder="Tìm theo tiêu đề, diễn giả, địa điểm..." class="form-control" style="border-color:var(--border)">
        </div>
      </div>

      <div class="col-6 col-md-2">
        <select name="category_id" class="form-select form-select-sm" style="border-color:var(--border)">
          <option value="">-- Tất cả chủ đề --</option>
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-6 col-md-2">
        <select name="status" class="form-select form-select-sm" style="border-color:var(--border)">
          <option value="">-- Trạng thái --</option>
          <option value="open" @selected(request('status') === 'open')>Đang mở</option>
          <option value="draft" @selected(request('status') === 'draft')>Bản nháp</option>
          <option value="upcoming" @selected(request('status') === 'upcoming')>Sắp diễn ra</option>
          <option value="full" @selected(request('status') === 'full')>Đã hết chỗ</option>
          <option value="past" @selected(request('status') === 'past')>Đã kết thúc</option>
          <option value="cancelled" @selected(request('status') === 'cancelled')>Đã hủy</option>
        </select>
      </div>

      <div class="col-6 col-md-2">
        <select name="sort" class="form-select form-select-sm" style="border-color:var(--border)">
          <option value="starts_at_desc" @selected(request('sort', 'starts_at_desc') === 'starts_at_desc')>Thời gian (Mới nhất)</option>
          <option value="starts_at_asc" @selected(request('sort') === 'starts_at_asc')>Thời gian (Sắp tới trước)</option>
          <option value="registrations_desc" @selected(request('sort') === 'registrations_desc')>Đăng ký nhiều nhất</option>
          <option value="title_asc" @selected(request('sort') === 'title_asc')>Tên seminar (A-Z)</option>
        </select>
      </div>

      <div class="col-6 col-md-2 d-flex gap-1 justify-content-end">
        <button type="submit" class="btn btn-sm btn-primary-custom" style="padding:.35rem .85rem">
          <i class="bi bi-funnel-fill me-1"></i>Lọc
        </button>
        @if(request()->hasAny(['q', 'category_id', 'status', 'sort']))
          <a href="{{ route('admin.seminars.index') }}" class="btn btn-sm btn-outline-secondary" style="border-radius:var(--radius-sm);padding:.35rem .75rem" title="Xóa bộ lọc">
            <i class="bi bi-arrow-counterclockwise"></i>
          </a>
        @endif
      </div>
    </form>
  </div>

  {{-- Bảng danh sách seminar --}}
  <div class="panel p-0" style="overflow:hidden">
    <div class="table-responsive">
      <table class="table table-custom mb-0">
        <thead>
          <tr>
            <th>Seminar & Diễn giả</th>
            <th>Thời gian & Địa điểm</th>
            <th>Tiến độ đăng ký</th>
            <th>Trạng thái</th>
            <th class="text-end">Thao tác</th>
          </tr>
        </thead>
        <tbody>
          @forelse($seminars as $s)
            <tr>
              <td>
                <div class="d-flex align-items-center gap-2 mb-1">
                  @if($s->category)
                    <span class="badge" style="background:var(--blue-soft);color:var(--primary);font-size:.68rem;padding:.2rem .5rem">
                      {{ $s->category->name }}
                    </span>
                  @endif
                </div>
                <div style="font-weight:700;font-size:.95rem">
                  <a href="{{ route('admin.seminars.show', $s) }}" class="text-decoration-none" style="color:var(--text)">
                    {{ $s->title }}
                  </a>
                </div>
                <div style="font-size:.8rem;color:var(--text-secondary)">
                  <i class="bi bi-person me-1 text-primary"></i>{{ $s->speaker }}
                </div>
              </td>
              <td>
                <div style="font-weight:600;font-size:.88rem">
                  <i class="bi bi-calendar3 me-1 text-muted"></i>{{ $s->starts_at->format('d/m/Y') }}
                </div>
                <div style="font-size:.78rem;color:var(--text-secondary)">
                  {{ $s->starts_at->format('H:i') }} – {{ $s->ends_at->format('H:i') }}
                </div>
                <div style="font-size:.78rem;color:var(--text-muted);margin-top:.15rem">
                  <i class="bi bi-geo-alt me-1 text-danger"></i>{{ Str::limit($s->location, 28) }}
                </div>
              </td>
              <td style="min-width:140px">
                @php
                  $pct = min(100, round(($s->registrations_count / max(1, $s->capacity)) * 100));
                  $checkedCount = $s->checked_in_count ?? 0;
                @endphp
                <div class="d-flex justify-content-between align-items-center" style="font-size:.82rem">
                  <span style="font-weight:700">{{ $s->registrations_count }}/{{ $s->capacity }}</span>
                  <span style="font-size:.75rem;color:var(--text-muted)">{{ $pct }}%</span>
                </div>
                <div class="capacity-bar mt-1" style="height:5px">
                  <div class="capacity-bar-fill {{ $pct >= 100 ? 'full' : ($pct >= 80 ? 'nearly-full' : '') }}" style="width:{{ $pct }}%"></div>
                </div>
                <div style="font-size:.72rem;color:var(--text-muted);margin-top:.25rem">
                  <i class="bi bi-check2-circle text-info me-1"></i>Điểm danh: <strong>{{ $checkedCount }}</strong>
                </div>
              </td>
              <td>
                @if($s->status === 'cancelled')
                  <span class="badge-cancelled"><i class="bi bi-x-circle-fill me-1"></i>Đã hủy</span>
                @elseif($s->status === 'draft')
                  <span class="badge" style="background:var(--yellow-soft);color:var(--yellow);font-size:.75rem;padding:.3rem .65rem;border-radius:6px;font-weight:700">
                    <i class="bi bi-file-earmark-text-fill me-1"></i>Bản nháp
                  </span>
                @elseif($s->isEnded())
                  <span class="badge" style="background:var(--surface-alt);color:var(--text-secondary);border:1px solid var(--border);font-size:.75rem;padding:.3rem .65rem;border-radius:6px">
                    <i class="bi bi-flag-fill me-1"></i>Đã kết thúc
                  </span>
                @elseif($s->isFull())
                  <span class="badge" style="background:var(--accent-soft);color:var(--accent);font-size:.75rem;padding:.3rem .65rem;border-radius:6px">
                    <i class="bi bi-exclamation-circle-fill me-1"></i>Hết chỗ
                  </span>
                @elseif($s->isOpen())
                  <span class="badge-open"><i class="bi bi-check-circle-fill me-1"></i>Đang mở</span>
                @else
                  <span class="badge" style="background:rgba(14,165,233,.12);color:#0284c7;font-size:.75rem;padding:.3rem .65rem;border-radius:6px">
                    <i class="bi bi-lock-fill me-1"></i>Đóng đăng ký
                  </span>
                @endif
              </td>
              <td class="text-end text-nowrap">
                <div class="d-inline-flex align-items-center gap-1">
                  {{-- Nút xem chi tiết & điểm danh chính --}}
                  <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.seminars.show', $s) }}" style="border-radius:8px;font-size:.8rem;font-weight:600;border-color:var(--border)">
                    <i class="bi bi-people-fill me-1 text-primary"></i>Điểm danh
                  </a>

                  @if(auth()->user()->canManageSeminars())
                    {{-- Nút chỉnh sửa seminar --}}
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.seminars.edit', $s) }}" style="border-radius:8px;font-size:.8rem" title="Chỉnh sửa seminar">
                      <i class="bi bi-pencil"></i>
                    </a>
                  @endif

                  {{-- Menu thả xuống cho các tùy chọn khác --}}
                  <div class="dropdown d-inline">
                    <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" style="border-radius:8px;font-size:.8rem;border-color:var(--border)" title="Thao tác khác">
                      <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="border-radius:var(--radius-sm);border-color:var(--border);font-size:.85rem">
                      <li>
                        <a class="dropdown-item" href="{{ route('admin.seminars.export', $s) }}">
                          <i class="bi bi-file-earmark-spreadsheet me-2 text-success"></i>Xuất Excel / CSV
                        </a>
                      </li>
                      <li>
                        <a class="dropdown-item" href="{{ route('admin.seminars.print', $s) }}" target="_blank">
                          <i class="bi bi-printer me-2 text-secondary"></i>In danh sách điểm danh
                        </a>
                      </li>
                      @if(auth()->user()->canManageSeminars())
                        <li>
                          <form method="post" action="{{ route('admin.seminars.duplicate', $s) }}">
                            @csrf
                            <button class="dropdown-item" type="submit">
                              <i class="bi bi-copy me-2 text-info"></i>Nhân bản seminar
                            </button>
                          </form>
                        </li>
                        <li>
                          <form method="post" action="{{ route('admin.seminars.toggle-status', $s) }}">
                            @csrf @method('PATCH')
                            <button class="dropdown-item" type="submit">
                              @if($s->status === 'open')
                                <i class="bi bi-pause-circle me-2 text-warning"></i>Hủy / Đóng seminar
                              @else
                                <i class="bi bi-play-circle me-2 text-success"></i>Mở lại seminar
                              @endif
                            </button>
                          </form>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                          <form method="post" action="{{ route('admin.seminars.destroy', $s) }}" onsubmit="return confirm('Bạn có chắc chắn muốn xóa vĩnh viễn seminar \'{{ addslashes($s->title) }}\' cùng toàn bộ dữ liệu đăng ký?')">
                            @csrf @method('DELETE')
                            <button class="dropdown-item text-danger" type="submit">
                              <i class="bi bi-trash3 me-2"></i>Xóa seminar
                            </button>
                          </form>
                        </li>
                      @endif
                    </ul>
                  </div>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center py-5" style="color:var(--text-muted)">
                <i class="bi bi-calendar-x" style="font-size:2.5rem;display:block;margin-bottom:.5rem;opacity:.5"></i>
                Không tìm thấy seminar nào phù hợp với bộ lọc.
                <div class="mt-2">
                  <a href="{{ route('admin.seminars.index') }}" class="btn btn-sm btn-outline-secondary" style="border-radius:var(--radius-sm)">
                    Đặt lại bộ lọc
                  </a>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div style="font-size:.85rem;color:var(--text-secondary)">
      Hiển thị <strong>{{ $seminars->firstItem() ?? 0 }}</strong> – <strong>{{ $seminars->lastItem() ?? 0 }}</strong> trong tổng số <strong>{{ $seminars->total() }}</strong> seminar
    </div>
    <div>{{ $seminars->links('pagination::bootstrap-5') }}</div>
  </div>
</div>
@endsection
