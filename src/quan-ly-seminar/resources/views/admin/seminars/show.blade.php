@extends('layouts.app')
@section('title', 'Quản lý người tham dự: ' . $seminar->title)
@section('content')
<div class="container py-4">
  {{-- Đường dẫn điều hướng (Breadcrumb) --}}
  <nav class="mb-3">
    <a href="{{ route('admin.seminars.index') }}" class="text-decoration-none" style="font-size:.85rem;color:var(--text-secondary)">
      <i class="bi bi-arrow-left me-1"></i> Quay lại danh sách quản lý seminar
    </a>
  </nav>

  {{-- Thẻ tiêu đề thông tin seminar --}}
  <div class="panel mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
      <div style="flex:1;min-width:280px">
        <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
          @if($seminar->category)
            <span class="seminar-category" style="background:var(--blue-soft);color:var(--primary);font-size:.72rem;font-weight:700;padding:.2rem .6rem;border-radius:6px">
              {{ $seminar->category->name }}
            </span>
          @endif
          @if($seminar->status === 'cancelled')
            <span class="badge-cancelled"><i class="bi bi-x-circle me-1"></i>Đã hủy</span>
          @elseif($seminar->status === 'draft')
            <span class="badge" style="background:var(--yellow-soft);color:var(--yellow);font-size:.72rem;font-weight:700;padding:.25rem .6rem;border-radius:6px">
              <i class="bi bi-file-earmark-text-fill me-1"></i>Bản nháp
            </span>
          @elseif($seminar->isEnded())
            <span class="badge" style="background:var(--border);color:var(--text-secondary);font-size:.72rem;font-weight:700;padding:.25rem .6rem;border-radius:6px">
              <i class="bi bi-flag-fill me-1"></i>Đã kết thúc
            </span>
          @elseif($seminar->isFull())
            <span class="badge" style="background:var(--accent-soft);color:var(--accent);font-size:.72rem;font-weight:700;padding:.25rem .6rem;border-radius:6px">
              <i class="bi bi-exclamation-circle me-1"></i>Đã hết chỗ
            </span>
          @elseif($seminar->isOpen())
            <span class="badge-open"><i class="bi bi-check-circle me-1"></i>Đang mở</span>
          @else
            <span class="badge" style="background:rgba(14,165,233,.12);color:var(--info);font-size:.72rem;font-weight:700;padding:.25rem .6rem;border-radius:6px">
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
        <a href="{{ route('seminars.show', $seminar) }}" target="_blank" class="btn btn-sm btn-outline-secondary" style="border-radius:var(--radius-sm);font-weight:600;font-size:.8rem;padding:.45rem .85rem;background:var(--surface);border-color:var(--border);color:var(--text)">
          <i class="bi bi-box-arrow-up-right me-1"></i>Xem trang web
        </a>
        <a href="{{ route('admin.seminars.export', $seminar) }}" class="btn btn-sm btn-outline-success" style="border-radius:var(--radius-sm);font-weight:600;font-size:.8rem;padding:.45rem .85rem;background:var(--surface)">
          <i class="bi bi-file-earmark-spreadsheet me-1"></i>Xuất Excel / CSV
        </a>
        <a href="{{ route('admin.seminars.print', $seminar) }}" target="_blank" class="btn btn-sm btn-outline-secondary" style="border-radius:var(--radius-sm);font-weight:600;font-size:.8rem;padding:.45rem .85rem;background:var(--surface);border-color:var(--border);color:var(--text)">
          <i class="bi bi-printer me-1"></i>In bảng điểm danh
        </a>
        @if(auth()->user()->canManageSeminars())
          <a href="{{ route('admin.seminars.edit', $seminar) }}" class="btn btn-sm btn-outline-primary" style="border-radius:var(--radius-sm);font-weight:600;font-size:.8rem;padding:.45rem .85rem;background:var(--surface)">
            <i class="bi bi-pencil-square me-1"></i>Sửa seminar
          </a>
        @endif
      </div>
    </div>

    {{-- Chỉ số sức chứa & tỷ lệ điểm danh --}}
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
          <div class="kpi-card d-flex align-items-center justify-content-between gap-2" style="--kpi-accent:var(--blue-gradient)">
            <div>
              <div class="kpi-value tabular-nums" style="font-size:1.45rem;color:var(--primary)">{{ $registeredCount }} / {{ $capacity }}</div>
              <div class="kpi-label">ĐÃ ĐĂNG KÝ ({{ $regPercentage }}%)</div>
            </div>
            <div class="kpi-icon" style="background:var(--blue-soft);color:var(--primary)">
              <i class="bi bi-people-fill"></i>
            </div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="kpi-card d-flex align-items-center justify-content-between gap-2" style="--kpi-accent:linear-gradient(135deg, #10b981, #059669)">
            <div>
              <div class="kpi-value tabular-nums" style="font-size:1.45rem;color:{{ $available === 0 ? 'var(--danger)' : 'var(--success)' }}">{{ $available }}</div>
              <div class="kpi-label">CHỖ CÒN TRỐNG</div>
            </div>
            <div class="kpi-icon" style="background:{{ $available === 0 ? 'var(--danger-soft)' : 'var(--success-soft)' }};color:{{ $available === 0 ? 'var(--danger)' : 'var(--success)' }}">
              <i class="bi bi-door-open-fill"></i>
            </div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="kpi-card d-flex align-items-center justify-content-between gap-2" style="--kpi-accent:linear-gradient(135deg, #0284c7, #38bdf8)">
            <div>
              <div class="kpi-value tabular-nums" style="font-size:1.45rem;color:#0284c7">{{ $checkedInCount }}</div>
              <div class="kpi-label">ĐÃ ĐIỂM DANH THỰC TẾ</div>
            </div>
            <div class="kpi-icon" style="background:var(--info-soft);color:var(--info)">
              <i class="bi bi-qr-code-scan"></i>
            </div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="kpi-card d-flex align-items-center justify-content-between gap-2" style="--kpi-accent:var(--warm-gradient)">
            <div>
              <div class="kpi-value tabular-nums" style="font-size:1.45rem;color:{{ $attendPercentage >= 70 ? 'var(--success)' : ($attendPercentage >= 40 ? 'var(--orange)' : 'var(--text-secondary)') }}">
                {{ $attendPercentage }}%
              </div>
              <div class="kpi-label">TỶ LỆ THAM DỰ</div>
            </div>
            <div class="kpi-icon" style="background:var(--orange-soft);color:var(--orange)">
              <i class="bi bi-graph-up-arrow"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Thanh điểm danh nhanh & thêm sinh viên thủ công --}}
  <div class="panel p-3 mb-4">
    <div class="row g-3 align-items-end">
      {{-- Điểm danh nhanh bằng mã QR, MSSV hoặc Email --}}
      <div class="col-lg-7 col-xl-8">
        <label for="quickCheckinInput" class="form-label mb-1" style="font-size:.8rem;font-weight:700">
          <i class="bi bi-qr-code-scan text-primary me-1"></i>Điểm danh nhanh bằng Vé QR, MSSV hoặc Email
        </label>
        <form method="post" action="{{ route('admin.seminars.quick-checkin', $seminar) }}" id="quickCheckinForm" class="d-flex align-items-center gap-2 flex-wrap flex-sm-nowrap">
          @csrf
          <div class="input-group flex-grow-1" style="width:auto;min-width:0">
            <span class="input-group-text" style="background:var(--paper);border-color:var(--border);height:40px"><i class="bi bi-person-check"></i></span>
            <input type="text" name="identifier" id="quickCheckinInput" autocomplete="off" required placeholder="Nhập MSSV, email hoặc quét mã QR..." class="form-control" style="border-color:var(--border);height:40px">
          </div>
          <button type="submit" class="btn btn-primary-custom text-nowrap flex-shrink-0" style="height:40px;padding:0 1.15rem;font-size:.85rem;line-height:1">
            <i class="bi bi-check2-circle"></i><span>Điểm danh</span>
          </button>
          <button type="button" class="btn btn-blue-custom text-nowrap flex-shrink-0" data-bs-toggle="modal" data-bs-target="#qrScannerModal" style="height:40px;padding:0 1.15rem;font-size:.85rem;line-height:1">
            <i class="bi bi-camera-fill"></i><span>Quét QR</span>
          </button>
        </form>
      </div>

      {{-- Các nút thêm thủ công, nhập CSV và gửi email hàng loạt --}}
      <div class="col-lg-5 col-xl-4 d-flex justify-content-lg-end align-items-center gap-2 flex-wrap">
        @if(auth()->user()->canManageSeminars())
          <button type="button" class="btn btn-outline-secondary d-inline-flex align-items-center justify-content-center gap-1 text-nowrap" data-bs-toggle="modal" data-bs-target="#modalImportCsv" style="height:40px;border-radius:var(--radius-pill);font-weight:600;font-size:.8rem;padding:0 .9rem;line-height:1">
            <i class="bi bi-file-earmark-arrow-up"></i><span>Nhập CSV</span>
          </button>
          <button type="button" class="btn btn-outline-secondary d-inline-flex align-items-center justify-content-center gap-1 text-nowrap" data-bs-toggle="modal" data-bs-target="#modalBulkEmail" style="height:40px;border-radius:var(--radius-pill);font-weight:600;font-size:.8rem;padding:0 .9rem;line-height:1">
            <i class="bi bi-envelope-paper"></i><span>Gửi Email</span>
          </button>
          <button type="button" class="btn btn-outline-primary d-inline-flex align-items-center justify-content-center gap-1 text-nowrap" data-bs-toggle="modal" data-bs-target="#modalAddAttendee" style="height:40px;border-radius:var(--radius-pill);font-weight:600;font-size:.8rem;padding:0 .95rem;line-height:1">
            <i class="bi bi-person-plus-fill"></i><span>Ghi danh mới</span>
          </button>
        @endif
      </div>
    </div>
  </div>

  {{-- Khung danh sách người tham dự --}}
  <div class="panel p-0" style="overflow:hidden">
    {{-- Thanh tiêu đề bảng kèm tìm kiếm và lọc --}}
    <div class="p-3" style="background:var(--paper);border-bottom:1px solid var(--border)">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-people-fill text-primary" style="font-size:1.15rem"></i>
          <h5 style="font-weight:700;font-size:1rem;margin:0">Danh sách người tham dự</h5>
          <span class="badge" style="background:var(--primary);color:#fff;border-radius:20px;font-size:.72rem;padding:.25rem .6rem">
            {{ $regs->total() }} người
          </span>
        </div>
        @if(auth()->user()->canManageSeminars() && ($seminar->pending_count ?? 0) > 0)
          <form method="post" action="{{ route('admin.seminars.registrations.approve-all', $seminar) }}" onsubmit="return confirm('Phê duyệt tất cả {{ $seminar->pending_count }} lượt đăng ký đang chờ?')">
            @csrf
            <button type="submit" class="btn btn-sm btn-primary-custom" style="padding:.32rem .85rem;font-size:.78rem">
              <i class="bi bi-check2-all me-1"></i>Duyệt tất cả ({{ $seminar->pending_count }} chờ duyệt)
            </button>
          </form>
        @endif
      </div>

      {{-- Lọc trạng thái trong danh sách người tham dự --}}
      <form method="get" action="{{ route('admin.seminars.show', $seminar) }}" class="row g-2 align-items-center">
        <div class="col-12 col-md-6">
          <div class="input-group input-group-sm">
            <span class="input-group-text" style="background:var(--paper);border-color:var(--border)"><i class="bi bi-search"></i></span>
            <input type="text" name="q" id="attendeeSearchInput" data-live-filter="{{ $regs->hasPages() ? '0' : '1' }}" aria-label="Tìm người tham dự" value="{{ request('q') }}" placeholder="Tìm theo tên, email, MSSV, SĐT..." class="form-control" style="border-color:var(--border)">
          </div>
        </div>
        <div class="col-6 col-md-4">
          <select name="attendance" id="attendanceFilterSelect" aria-label="Lọc trạng thái điểm danh" class="form-select form-select-sm" style="border-color:var(--border)">
            <option value="">-- Tất cả trạng thái điểm danh --</option>
            <option value="checked_in" @selected(request('attendance') === 'checked_in')>Đã điểm danh ({{ $checkedInCount }})</option>
            <option value="not_checked_in" @selected(request('attendance') === 'not_checked_in')>Chưa điểm danh ({{ max(0, $registeredCount - $checkedInCount) }})</option>
            <option value="waitlist" @selected(request('attendance') === 'waitlist')>Danh sách chờ ({{ $seminar->waitlist_count ?? 0 }})</option>
            <option value="pending" @selected(request('attendance') === 'pending')>Chờ phê duyệt ({{ $seminar->pending_count ?? 0 }})</option>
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
            <td class="text-center text-muted fw-semibold" style="font-size:.8rem">{{ $regs->firstItem() + $index }}</td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <div style="width:34px;height:34px;background:var(--primary-gradient);color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.75rem;flex-shrink:0">
                  {{ strtoupper(mb_substr($r->user->name ?? 'N', 0, 1)) }}
                </div>
                <div>
                  <div style="font-weight:600;color:var(--text)">{{ $r->user->name ?? 'Người dùng đã xóa' }}</div>
                  @if(optional($r->user)->isAdmin())
                    <span class="badge" style="background:var(--danger-soft);color:var(--danger);font-size:.65rem;padding:.15rem .45rem">Quản trị viên</span>
                  @elseif(optional($r->user)->isOrganizer())
                    <span class="badge" style="background:var(--orange-soft);color:var(--orange);font-size:.65rem;padding:.15rem .45rem">Ban tổ chức</span>
                  @elseif(optional($r->user)->isStaff())
                    <span class="badge" style="background:var(--info-soft);color:var(--info);font-size:.65rem;padding:.15rem .45rem">CTV Điểm danh</span>
                  @endif
                </div>
              </div>
            </td>
            <td>
              @if(optional($r->user)->student_code)
                <span class="badge" style="background:var(--paper);color:var(--text);border:1px solid var(--border);font-family:monospace;font-size:.8rem;padding:.3rem .55rem">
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
                  <span class="badge" style="background:var(--success-soft);color:var(--success);border:1px solid rgba(16,185,129,.3);font-size:.75rem;padding:.3rem .6rem;border-radius:6px">
                    <i class="bi bi-check-circle-fill me-1"></i>Đã điểm danh
                  </span>
                  <div style="font-size:.7rem;color:var(--text-muted);margin-top:.15rem">
                    Vào: {{ $r->checked_in_at->format('H:i d/m') }}
                    @if($r->isCheckedOut())
                      · Ra: {{ $r->checked_out_at->format('H:i') }}
                    @endif
                  </div>
                  @if(!$r->isCheckedOut())
                    <form method="post" action="{{ route('admin.seminars.registrations.checkout', [$seminar, $r]) }}" class="mt-1">
                      @csrf
                      <button type="submit" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size:.7rem;border-radius:6px">
                        Check-out
                      </button>
                    </form>
                  @endif
                  <form method="post" action="{{ route('admin.seminars.registrations.undo-checkin', [$seminar, $r]) }}" class="mt-1">
                    @csrf
                    <button type="submit" class="btn btn-link p-0 text-muted" style="font-size:.7rem;text-decoration:underline" title="Hủy điểm danh nếu bấm nhầm">
                      Hủy điểm danh
                    </button>
                  </form>
                </div>
              @elseif($r->isPendingApproval())
                <div class="d-inline-flex flex-column align-items-center gap-1">
                  <span class="badge" style="background:var(--info-soft);color:var(--info);font-size:.72rem;padding:.25rem .55rem;border-radius:6px;font-weight:700">
                    Chờ phê duyệt
                  </span>
                  @if(auth()->user()->canManageSeminars())
                    <form method="post" action="{{ route('admin.seminars.registrations.approve', [$seminar, $r]) }}">
                      @csrf
                      <button type="submit" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size:.72rem;border-radius:6px">
                        <i class="bi bi-check2 me-1"></i>Duyệt
                      </button>
                    </form>
                  @endif
                </div>
              @elseif($r->isWaitlisted())
                <span class="badge" style="background:var(--yellow-soft);color:var(--yellow);font-size:.75rem;padding:.3rem .6rem;border-radius:6px;font-weight:700">
                  <i class="bi bi-hourglass-split me-1"></i>Danh sách chờ
                </span>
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
              @if(auth()->user()->canManageSeminars())
                <form method="post" action="{{ route('admin.seminars.registrations.destroy', [$seminar, $r]) }}" onsubmit="return confirm('Hủy lượt đăng ký của người tham dự \'{{ addslashes(optional($r->user)->name ?? 'này') }}\'?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius:8px;font-size:.75rem;padding:.25rem .55rem" title="Hủy đăng ký">
                    <i class="bi bi-trash3"></i>
                  </button>
                </form>
              @else
                <span class="text-muted small">—</span>
              @endif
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
                @if(auth()->user()->canManageSeminars())
                  Hãy thử thay đổi từ khóa tìm kiếm hoặc bấm nút "Ghi danh mới".
                @else
                  Hãy thử thay đổi từ khóa tìm kiếm hoặc bộ lọc trạng thái điểm danh.
                @endif
              </p>
            </td>
          </tr>
        @endforelse
        </tbody>
      </table>
    </div>

    @if($regs->isNotEmpty())
      <div class="p-3 d-flex justify-content-between align-items-center flex-wrap gap-2" style="background:var(--paper);border-top:1px solid var(--border);font-size:.82rem;color:var(--text-secondary)">
        <span>Hiển thị <strong id="visibleRegsCount">{{ $regs->count() }}</strong> / <strong>{{ $regs->total() }}</strong> người tham dự (Đã điểm danh: <strong class="text-success">{{ $checkedInCount }}</strong>, Chưa điểm danh: <strong>{{ max(0, $registeredCount - $checkedInCount) }}</strong>)</span>
        <span class="font-mono-tech" style="font-size:.74rem"><kbd style="background:var(--surface);color:var(--primary);border:1px solid var(--border);padding:.1rem .4rem;border-radius:5px">F2</kbd> Nhập nhanh mã điểm danh</span>
      </div>
    @endif
    @if($regs->hasPages())
      <div class="p-3 border-top" style="border-color:var(--border) !important">
        {{ $regs->links('pagination::bootstrap-5') }}
      </div>
    @endif
  </div>

  @include('admin.seminars.partials.feedback-qa')
</div>

@include('admin.seminars.partials.modals')
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script src="{{ asset('js/admin-checkin.js') }}?v={{ filemtime(public_path('js/admin-checkin.js')) }}"></script>
@endpush

