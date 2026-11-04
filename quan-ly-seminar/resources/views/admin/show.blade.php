@extends('layouts.app')
@section('title', 'Quản lý người tham dự: ' . $seminar->title)
@section('content')
<div class="container py-4">
  {{-- Breadcrumb --}}
  <nav class="mb-3">
    <a href="{{ route('admin.seminars.index') }}" class="text-decoration-none" style="font-size:.85rem;color:var(--text-secondary)">
      <i class="bi bi-arrow-left me-1"></i> Quay lại danh sách quản lý seminar
    </a>
  </nav>

  {{-- Seminar Header Card --}}
  <div class="panel mb-4" style="background:linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
      <div style="flex:1;min-width:280px">
        <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
          @if($seminar->category)
            <span class="seminar-category" style="background:rgba(99,102,241,.1);color:var(--primary);font-size:.72rem;font-weight:700;padding:.2rem .6rem;border-radius:6px">
              {{ $seminar->category->name }}
            </span>
          @endif
          @if($seminar->status === 'cancelled')
            <span class="badge-cancelled"><i class="bi bi-x-circle me-1"></i>Đã hủy</span>
          @elseif($seminar->isEnded())
            <span class="badge" style="background:#e2e8f0;color:#475569;font-size:.72rem;font-weight:700;padding:.25rem .6rem;border-radius:6px">
              <i class="bi bi-flag-fill me-1"></i>Đã kết thúc
            </span>
          @elseif($seminar->isFull())
            <span class="badge" style="background:var(--accent-soft);color:var(--accent);font-size:.72rem;font-weight:700;padding:.25rem .6rem;border-radius:6px">
              <i class="bi bi-exclamation-circle me-1"></i>Đã hết chỗ
            </span>
          @elseif($seminar->isOpen())
            <span class="badge-open"><i class="bi bi-check-circle me-1"></i>Đang mở</span>
          @else
            <span class="badge" style="background:rgba(14,165,233,.12);color:#0284c7;font-size:.72rem;font-weight:700;padding:.25rem .6rem;border-radius:6px">
              <i class="bi bi-lock-fill me-1"></i>Đã chốt đăng ký
            </span>
          @endif
        </div>
        <h3 style="font-weight:800;letter-spacing:-.02em;margin-bottom:.5rem;line-height:1.3">{{ $seminar->title }}</h3>
        <div class="d-flex flex-wrap gap-3" style="font-size:.85rem;color:var(--text-secondary)">
          <span><i class="bi bi-person me-1 text-primary"></i><strong>Diễn giả:</strong> {{ $seminar->speaker }}</span>
          <span><i class="bi bi-geo-alt me-1 text-danger"></i><strong>Địa điểm:</strong> {{ $seminar->location }}</span>
          <span><i class="bi bi-calendar-event me-1 text-success"></i><strong>Thời gian:</strong> {{ $seminar->starts_at->format('d/m/Y H:i') }} – {{ $seminar->ends_at->format('H:i') }}</span>
          <span><i class="bi bi-stopwatch me-1 text-warning"></i><strong>Hạn đăng ký:</strong> {{ $seminar->register_until->format('d/m/Y H:i') }}</span>
        </div>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('seminars.show', $seminar) }}" target="_blank" class="btn btn-sm btn-outline-secondary" style="border-radius:var(--radius-sm);font-weight:600;font-size:.8rem;padding:.45rem .85rem;background:#fff">
          <i class="bi bi-box-arrow-up-right me-1"></i>Xem trang web
        </a>
        <a href="{{ route('admin.seminars.export', $seminar) }}" class="btn btn-sm btn-outline-success" style="border-radius:var(--radius-sm);font-weight:600;font-size:.8rem;padding:.45rem .85rem;background:#fff">
          <i class="bi bi-file-earmark-spreadsheet me-1"></i>Xuất Excel / CSV
        </a>
        <a href="{{ route('admin.seminars.print', $seminar) }}" target="_blank" class="btn btn-sm btn-outline-secondary" style="border-radius:var(--radius-sm);font-weight:600;font-size:.8rem;padding:.45rem .85rem;background:#fff">
          <i class="bi bi-printer me-1"></i>In bảng điểm danh
        </a>
        <a href="{{ route('admin.seminars.edit', $seminar) }}" class="btn btn-sm btn-outline-primary" style="border-radius:var(--radius-sm);font-weight:600;font-size:.8rem;padding:.45rem .85rem;background:#fff">
          <i class="bi bi-pencil-square me-1"></i>Sửa seminar
        </a>
      </div>
    </div>

    {{-- Capacity & Attendance Metrics --}}
    @php
      $registeredCount = $seminar->registrations_count ?? $regs->count();
      $capacity = $seminar->capacity;
      $available = max(0, $capacity - $registeredCount);
      $regPercentage = $capacity > 0 ? min(100, round(($registeredCount / $capacity) * 100)) : 0;
      $attendPercentage = $registeredCount > 0 ? min(100, round(($checkedInCount / $registeredCount) * 100)) : 0;
    @endphp
    <div class="pt-3" style="border-top:1px solid var(--border)">
      <div class="row g-3">
        <div class="col-6 col-md-3">
          <div class="text-center p-2" style="background:var(--paper);border-radius:var(--radius-sm);border:1px solid var(--border)">
            <div style="font-size:1.4rem;font-weight:800;color:var(--primary)">{{ $registeredCount }} / {{ $capacity }}</div>
            <div style="font-size:.72rem;color:var(--text-muted);font-weight:700">ĐÃ ĐĂNG KÝ ({{ $regPercentage }}%)</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="text-center p-2" style="background:var(--paper);border-radius:var(--radius-sm);border:1px solid var(--border)">
            <div style="font-size:1.4rem;font-weight:800;color:{{ $available === 0 ? 'var(--danger)' : 'var(--success)' }}">{{ $available }}</div>
            <div style="font-size:.72rem;color:var(--text-muted);font-weight:700">CHỖ CÒN TRỐNG</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="text-center p-2" style="background:var(--paper);border-radius:var(--radius-sm);border:1px solid var(--border)">
            <div style="font-size:1.4rem;font-weight:800;color:#0ea5e9">{{ $checkedInCount }}</div>
            <div style="font-size:.72rem;color:var(--text-muted);font-weight:700">ĐÃ ĐIỂM DANH THỰC TẾ</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="text-center p-2" style="background:var(--paper);border-radius:var(--radius-sm);border:1px solid var(--border)">
            <div style="font-size:1.4rem;font-weight:800;color:{{ $attendPercentage >= 70 ? 'var(--success)' : ($attendPercentage >= 40 ? 'var(--accent)' : 'var(--text-secondary)') }}">
              {{ $attendPercentage }}%
            </div>
            <div style="font-size:.72rem;color:var(--text-muted);font-weight:700">TỶ LỆ THAM DỰ</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Quick Check-in Bar & Manual Add Attendee --}}
  <div class="panel p-3 mb-4" style="background:#fff">
    <div class="row g-3 align-items-center">
      {{-- Quick check-in by MSSV or Email --}}
      <div class="col-md-7">
        <label class="form-label mb-1" style="font-size:.8rem;font-weight:700">
          <i class="bi bi-qr-code-scan text-primary me-1"></i>Điểm danh nhanh bằng Mã số sinh viên hoặc Email
        </label>
        <form method="post" action="{{ route('admin.seminars.quick-checkin', $seminar) }}" class="d-flex gap-2">
          @csrf
          <div class="input-group">
            <span class="input-group-text" style="background:var(--paper);border-color:var(--border)"><i class="bi bi-person-check"></i></span>
            <input type="text" name="identifier" required placeholder="Nhập MSSV (ví dụ: 110124001) hoặc email..." class="form-control" style="border-color:var(--border)">
          </div>
          <button type="submit" class="btn btn-primary-custom text-nowrap" style="padding:.45rem 1.1rem;font-size:.85rem">
            <i class="bi bi-check2-circle me-1"></i>Điểm danh
          </button>
        </form>
      </div>

      {{-- Action button for manual addition --}}
      <div class="col-md-5 d-flex justify-content-md-end align-items-end pt-2 pt-md-0">
        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalAddAttendee" style="border-radius:var(--radius-sm);font-weight:600;font-size:.85rem;padding:.5rem 1rem">
          <i class="bi bi-person-plus-fill me-1"></i>Ghi danh người tham dự mới
        </button>
      </div>
    </div>
  </div>

  {{-- Attendees List Panel --}}
  <div class="panel p-0" style="overflow:hidden">
    {{-- Header inside table with search and filter --}}
    <div class="p-3" style="background:var(--paper);border-bottom:1px solid var(--border)">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-people-fill text-primary" style="font-size:1.15rem"></i>
          <h5 style="font-weight:700;font-size:1rem;margin:0">Danh sách người tham dự</h5>
          <span class="badge" style="background:var(--primary);color:#fff;border-radius:20px;font-size:.72rem;padding:.25rem .6rem">
            {{ $regs->count() }} người
          </span>
        </div>
      </div>

      {{-- Filter within attendees --}}
      <form method="get" action="{{ route('admin.seminars.show', $seminar) }}" class="row g-2 align-items-center">
        <div class="col-12 col-md-6">
          <div class="input-group input-group-sm">
            <span class="input-group-text" style="background:#fff;border-color:var(--border)"><i class="bi bi-search"></i></span>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Tìm theo tên, email, MSSV, SĐT..." class="form-control" style="border-color:var(--border)">
          </div>
        </div>
        <div class="col-6 col-md-4">
          <select name="attendance" class="form-select form-select-sm" style="border-color:var(--border)">
            <option value="">-- Tất cả trạng thái điểm danh --</option>
            <option value="checked_in" @selected(request('attendance') === 'checked_in')>Đã điểm danh ({{ $checkedInCount }})</option>
            <option value="not_checked_in" @selected(request('attendance') === 'not_checked_in')>Chưa điểm danh ({{ max(0, $registeredCount - $checkedInCount) }})</option>
          </select>
        </div>
        <div class="col-6 col-md-2 d-flex gap-1 justify-content-end">
          <button type="submit" class="btn btn-sm btn-primary-custom" style="padding:.3rem .75rem;font-size:.8rem">
            <i class="bi bi-funnel-fill me-1"></i>Lọc
          </button>
          @if(request()->hasAny(['q', 'attendance']))
            <a href="{{ route('admin.seminars.show', $seminar) }}" class="btn btn-sm btn-outline-secondary" style="border-radius:var(--radius-sm);padding:.3rem .6rem" title="Xóa bộ lọc">
              <i class="bi bi-arrow-counterclockwise"></i>
            </a>
          @endif
        </div>
      </form>
    </div>

    <div class="table-responsive">
      <table class="table table-custom mb-0">
        <thead>
          <tr>
            <th style="width:45px" class="text-center">STT</th>
            <th>Họ và tên</th>
            <th>Mã số SV / Cán bộ</th>
            <th>Liên hệ (Email / SĐT)</th>
            <th>Thời gian đăng ký</th>
            <th class="text-center">Điểm danh</th>
            <th class="text-end">Hủy đăng ký</th>
          </tr>
        </thead>
        <tbody>
        @forelse($regs as $index => $r)
          <tr>
            <td class="text-center text-muted fw-semibold" style="font-size:.8rem">{{ $index + 1 }}</td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <div style="width:34px;height:34px;background:linear-gradient(135deg,var(--primary),#818cf8);color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.75rem;flex-shrink:0">
                  {{ strtoupper(mb_substr($r->user->name ?? 'N', 0, 1)) }}
                </div>
                <div>
                  <div style="font-weight:600;color:var(--text)">{{ $r->user->name ?? 'Người dùng đã xóa' }}</div>
                  @if(optional($r->user)->isAdmin())
                    <span class="badge" style="background:rgba(99,102,241,.12);color:var(--primary);font-size:.65rem;padding:.15rem .45rem">Ban tổ chức</span>
                  @endif
                </div>
              </div>
            </td>
            <td>
              @if(optional($r->user)->student_code)
                <span class="badge" style="background:var(--paper);color:var(--ink-light);border:1px solid var(--border);font-family:monospace;font-size:.8rem;padding:.3rem .55rem">
                  {{ $r->user->student_code }}
                </span>
              @else
                <span style="color:var(--text-muted);font-size:.8rem">—</span>
              @endif
            </td>
            <td>
              <div>
                <a href="mailto:{{ optional($r->user)->email }}" style="color:var(--text-secondary);text-decoration:none;font-size:.82rem">
                  <i class="bi bi-envelope me-1 text-muted"></i>{{ optional($r->user)->email }}
                </a>
              </div>
              @if(optional($r->user)->phone)
                <div>
                  <a href="tel:{{ $r->user->phone }}" style="color:var(--text-secondary);text-decoration:none;font-size:.82rem">
                    <i class="bi bi-telephone me-1 text-muted"></i>{{ $r->user->phone }}
                  </a>
                </div>
              @endif
            </td>
            <td>
              <span style="font-size:.8rem;color:var(--text-secondary)">
                <i class="bi bi-clock me-1 text-muted"></i>{{ $r->created_at->format('d/m/Y H:i') }}
              </span>
            </td>
            <td class="text-center">
              @if($r->isCheckedIn())
                <div class="d-inline-flex flex-column align-items-center">
                  <span class="badge" style="background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;font-size:.75rem;padding:.3rem .6rem;border-radius:6px">
                    <i class="bi bi-check-circle-fill me-1 text-success"></i>Đã điểm danh
                  </span>
                  <div style="font-size:.7rem;color:var(--text-muted);margin-top:.15rem">
                    {{ $r->checked_in_at->format('H:i d/m') }}
                  </div>
                  <form method="post" action="{{ route('admin.seminars.registrations.undo-checkin', [$seminar, $r]) }}" class="mt-1">
                    @csrf
                    <button type="submit" class="btn btn-link p-0 text-muted" style="font-size:.7rem;text-decoration:underline" title="Hủy điểm danh nếu bấm nhầm">
                      Hủy điểm danh
                    </button>
                  </form>
                </div>
              @else
                <form method="post" action="{{ route('admin.seminars.registrations.checkin', [$seminar, $r]) }}">
                  @csrf
                  <button type="submit" class="btn btn-sm btn-outline-success" style="border-radius:8px;font-size:.78rem;font-weight:600;padding:.25rem .7rem">
                    <i class="bi bi-check-lg me-1"></i>Điểm danh
                  </button>
                </form>
              @endif
            </td>
            <td class="text-end">
              <form method="post" action="{{ route('admin.seminars.registrations.destroy', [$seminar, $r]) }}" onsubmit="return confirm('Hủy lượt đăng ký của người tham dự \'{{ addslashes(optional($r->user)->name ?? 'này') }}\'?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius:8px;font-size:.75rem;padding:.25rem .55rem" title="Hủy đăng ký">
                  <i class="bi bi-trash3"></i>
                </button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="text-center py-5">
              <div style="width:56px;height:56px;background:var(--paper);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto .75rem;color:var(--text-muted);font-size:1.6rem">
                <i class="bi bi-inbox"></i>
              </div>
              <h6 style="font-weight:700;color:var(--text);margin-bottom:.25rem">Không tìm thấy người tham dự nào</h6>
              <p style="color:var(--text-muted);font-size:.85rem;margin:0">
                Hãy thử thay đổi từ khóa tìm kiếm hoặc bấm nút "Ghi danh người tham dự mới".
              </p>
            </td>
          </tr>
        @endforelse
        </tbody>
      </table>
    </div>

    @if($regs->isNotEmpty())
      <div class="p-3 d-flex justify-content-between align-items-center flex-wrap gap-2" style="background:var(--paper);border-top:1px solid var(--border);font-size:.82rem;color:var(--text-secondary)">
        <span>Hiển thị <strong>{{ $regs->count() }}</strong> người tham dự (Đã điểm danh: <strong class="text-success">{{ $checkedInCount }}</strong>, Chưa điểm danh: <strong>{{ max(0, $registeredCount - $checkedInCount) }}</strong>)</span>
        <span>Cập nhật theo thời gian thực</span>
      </div>
    @endif
  </div>
</div>

{{-- Modal Add Attendee Manually --}}
<div class="modal fade" id="modalAddAttendee" tabindex="-1" aria-labelledby="modalAddAttendeeLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:var(--radius);border:1px solid var(--border)">
      <form method="post" action="{{ route('admin.seminars.registrations.store', $seminar) }}">
        @csrf
        <div class="modal-header" style="border-bottom:1px solid var(--border)">
          <h5 class="modal-title" id="modalAddAttendeeLabel" style="font-weight:800;font-size:1.05rem">
            <i class="bi bi-person-plus text-primary me-2"></i>Ghi danh người tham dự mới
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p style="font-size:.85rem;color:var(--text-secondary);margin-bottom:1rem">
            Thêm sinh viên hoặc khách tham dự trực tiếp tại buổi seminar. Nếu email chưa có tài khoản, hệ thống sẽ tự động tạo hồ sơ người dùng.
          </p>

          <div class="mb-3">
            <label class="form-label" style="font-size:.8rem;font-weight:600">Họ và tên <span class="text-danger">*</span></label>
            <input type="text" name="name" required placeholder="Ví dụ: Trần Minh Hoàng" class="form-control" style="border-color:var(--border)">
          </div>

          <div class="mb-3">
            <label class="form-label" style="font-size:.8rem;font-weight:600">Email <span class="text-danger">*</span></label>
            <input type="email" name="email" required placeholder="Ví dụ: hoang.tm@gmail.com" class="form-control" style="border-color:var(--border)">
          </div>

          <div class="row g-2 mb-3">
            <div class="col-md-6">
              <label class="form-label" style="font-size:.8rem;font-weight:600">Mã số SV / Cán bộ</label>
              <input type="text" name="student_code" placeholder="Ví dụ: 110124089" class="form-control" style="border-color:var(--border)">
            </div>
            <div class="col-md-6">
              <label class="form-label" style="font-size:.8rem;font-weight:600">Số điện thoại</label>
              <input type="text" name="phone" placeholder="Ví dụ: 0912345678" class="form-control" style="border-color:var(--border)">
            </div>
          </div>

          <div class="form-check p-2" style="background:var(--paper);border-radius:8px">
            <input class="form-check-input ms-1" type="checkbox" name="check_in_now" value="1" id="checkInNow" checked>
            <label class="form-check-label ms-2" for="checkInNow" style="font-size:.85rem;font-weight:600;color:var(--text)">
              Đồng thời điểm danh ngay cho người này
            </label>
          </div>
        </div>
        <div class="modal-footer" style="border-top:1px solid var(--border)">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" style="border-radius:var(--radius-sm);font-size:.85rem">Hủy</button>
          <button type="submit" class="btn-primary-custom" style="font-size:.85rem">
            <i class="bi bi-check2 me-1"></i>Lưu & Ghi danh
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
