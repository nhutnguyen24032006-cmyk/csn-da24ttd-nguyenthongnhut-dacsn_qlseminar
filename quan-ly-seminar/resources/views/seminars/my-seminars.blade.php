@extends('layouts.app')
@section('title', 'Seminar của tôi - SeminarHub Khoa CNTT')
@section('content')

@php
  $pts = (int) ($stats['training_points'] ?? 0);
  $rankLabel = $pts >= 15 ? 'Hoàn thành mục tiêu ĐRL' : ($pts >= 8 ? 'Tham gia tích cực' : 'Sinh viên tham dự');
@endphp
<section class="event-stage-hero">
  <div class="container position-relative" style="z-index:2">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div class="d-flex align-items-center gap-3">
        <div style="width:58px;height:58px;border-radius:50%;background:var(--text);display:flex;align-items:center;justify-content:center;font-size:1.45rem;font-weight:700;color:var(--surface)">
          {{ mb_substr(auth()->user()->name, 0, 1) }}
        </div>
        <div>
          <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
            <span class="badge" style="background:var(--blue-soft);color:var(--primary);font-size:.72rem;font-weight:600;border-radius:999px;padding:.28rem .75rem">
              {{ $rankLabel }}
            </span>
            @if(auth()->user()->student_code)
              <span class="badge font-mono-tech" style="background:var(--glass-bg-inset);color:var(--text-secondary);border:1px solid var(--border);font-size:.72rem;border-radius:999px">
                MSSV: {{ auth()->user()->student_code }}
              </span>
            @endif
          </div>
          <h2 style="font-weight:700;letter-spacing:-.03em;margin-bottom:.15rem;font-size:clamp(1.5rem,2.8vw,2.1rem);color:var(--text)">
            Seminar của tôi
          </h2>
          <p style="color:var(--text-secondary);font-size:.88rem;margin:0">
            Danh sách vé QR, điểm rèn luyện tích lũy và giấy chứng nhận tham dự của <strong style="color:var(--text)">{{ auth()->user()->name }}</strong>
          </p>
        </div>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('seminars.transcript') }}" target="_blank" class="btn-ghost" style="padding:.56rem 1.15rem">
          <i class="bi bi-printer me-1"></i>In minh chứng ĐRL
        </a>
        <a href="{{ route('seminars.index') }}" class="btn-primary-custom" style="padding:.56rem 1.25rem">
          <span>Xem lịch hội thảo</span>
        </a>
      </div>
    </div>
  </div>
</section>

<div class="container stage-overlap-body pb-4">

  {{-- Hàng thẻ thống kê cá nhân --}}
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
      <div class="kpi-card d-flex align-items-center justify-content-between gap-2" style="--kpi-accent:var(--blue-gradient)">
        <div>
          <div class="kpi-value tabular-nums" style="color:var(--primary)">{{ $stats['total'] }}</div>
          <div class="kpi-label">Tổng đã đăng ký</div>
        </div>
        <div class="kpi-icon" style="background:var(--blue-soft);color:var(--primary)">
          <i class="bi bi-collection-fill"></i>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="kpi-card d-flex align-items-center justify-content-between gap-2" style="--kpi-accent:var(--warm-gradient)">
        <div>
          <div class="kpi-value tabular-nums" style="color:var(--orange)">{{ $stats['upcoming'] }}</div>
          <div class="kpi-label">Sắp diễn ra</div>
        </div>
        <div class="kpi-icon" style="background:var(--orange-soft);color:var(--orange)">
          <i class="bi bi-calendar2-week-fill"></i>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="kpi-card d-flex align-items-center justify-content-between gap-2" style="--kpi-accent:linear-gradient(135deg, #10b981, #059669)">
        <div>
          <div class="kpi-value tabular-nums" style="color:var(--success)">{{ $stats['attended'] }}</div>
          <div class="kpi-label">Đã điểm danh</div>
        </div>
        <div class="kpi-icon" style="background:var(--success-soft);color:var(--success)">
          <i class="bi bi-patch-check-fill"></i>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="kpi-card d-flex align-items-center justify-content-between gap-2" style="--kpi-accent:linear-gradient(135deg, #f59e0b, #eab308)">
        <div>
          <div class="kpi-value tabular-nums" style="color:var(--yellow)">+{{ $stats['training_points'] ?? 0 }}</div>
          <div class="kpi-label">Điểm rèn luyện tích lũy</div>
        </div>
        <div class="kpi-icon" style="background:var(--yellow-soft);color:var(--yellow)">
          <i class="bi bi-award-fill"></i>
        </div>
      </div>
    </div>
  </div>

  {{-- Tiến độ cột mốc điểm rèn luyện trong học kỳ --}}
  @php
    $goalPts = 15;
    $goalPct = min(100, round(($pts / $goalPts) * 100));
  @endphp
  <div class="drl-milestone-card mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
      <div class="d-flex align-items-center gap-2">
        <span style="width:32px;height:32px;border-radius:10px;background:var(--yellow-soft);color:var(--orange);display:inline-flex;align-items:center;justify-content:center;font-size:1rem">
          <i class="bi bi-trophy-fill"></i>
        </span>
        <div>
          <div style="font-weight:800;font-size:.92rem;color:var(--text)">Tiến độ tích lũy Điểm rèn luyện học thuật</div>
          <div style="font-size:.76rem;color:var(--text-secondary)">
            @if($pts >= 15)
              Bạn đã đạt mốc 15 điểm rèn luyện hoạt động học thuật trong học kỳ.
            @elseif($pts >= 8)
              Còn <strong>{{ 15 - $pts }} điểm</strong> nữa để đạt mốc mục tiêu 15 ĐRL trong kỳ.
            @else
              Tham dự và điểm danh đầy đủ các buổi seminar để tích lũy đủ điểm rèn luyện học kỳ.
            @endif
          </div>
        </div>
      </div>
      <span class="badge font-mono-tech" style="background:var(--blue-soft);color:var(--primary);font-size:.82rem;font-weight:800;padding:.38rem .75rem;border-radius:999px">
        {{ $pts }} / {{ $goalPts }} ĐRL ({{ $goalPct }}%)
      </span>
    </div>
    <div class="drl-progress-track mb-2">
      <div class="drl-progress-fill" style="width:{{ $goalPct }}%"></div>
    </div>
    <div class="d-flex justify-content-between flex-wrap gap-2" style="font-size:.73rem;font-weight:700">
      <span style="color:{{ $pts >= 3 ? 'var(--success)' : 'var(--text-muted)' }}">
        <i class="bi {{ $pts >= 3 ? 'bi-check-circle-fill' : 'bi-circle' }} me-1"></i>Mốc 1 (3 ĐRL)
      </span>
      <span style="color:{{ $pts >= 8 ? 'var(--primary)' : 'var(--text-muted)' }}">
        <i class="bi {{ $pts >= 8 ? 'bi-check-circle-fill' : 'bi-circle' }} me-1"></i>Tham gia tích cực (8 ĐRL)
      </span>
      <span style="color:{{ $pts >= 15 ? 'var(--orange)' : 'var(--text-muted)' }}">
        <i class="bi {{ $pts >= 15 ? 'bi-stars' : 'bi-circle' }} me-1"></i>Mục tiêu học kỳ (15 ĐRL)
      </span>
    </div>
  </div>

  {{-- Các tab chuyển đổi danh sách --}}
  <div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('seminars.my', ['tab' => 'upcoming']) }}"
       class="btn btn-sm {{ $tab !== 'past' ? 'btn-primary-custom' : 'btn-glass' }}"
       style="padding:.42rem 1.15rem;font-weight:700">
      <i class="bi bi-calendar-event me-1"></i>Sắp diễn ra ({{ $stats['upcoming'] }})
    </a>
    <a href="{{ route('seminars.my', ['tab' => 'past']) }}"
       class="btn btn-sm {{ $tab === 'past' ? 'btn-primary-custom' : 'btn-glass' }}"
       style="padding:.42rem 1.15rem;font-weight:700">
      <i class="bi bi-clock-history me-1"></i>Lịch sử đã qua ({{ max(0, $stats['total'] - $stats['upcoming']) }})
    </a>
  </div>

  {{-- Danh sách đăng ký tham dự --}}
  <div class="row g-4">
    @forelse($registrations as $reg)
      @php
        $s = $reg->seminar;
        $qrPayload = "SEMINAR:{$s->id}:REG:{$reg->id}";
      @endphp
      <div class="col-md-6 seminar-card-col">
        <div class="seminar-card">
          <div class="d-flex h-100 flex-column flex-sm-row">
            <div class="seminar-card-date d-flex flex-column justify-content-center align-items-center">
              <div class="month">Tháng {{ $s->starts_at->format('n') }}</div>
              <div class="day">{{ $s->starts_at->format('d') }}</div>
              <div class="time">{{ $s->starts_at->format('H:i') }}</div>
            </div>
            <div class="seminar-card-body">
              <div class="d-flex justify-content-between align-items-center gap-2 mb-2 flex-wrap">
                @if($s->category)
                  <span class="category-tag mb-0"><i class="bi bi-bookmark-fill"></i>{{ $s->category->name }}</span>
                @else
                  <span class="category-tag mb-0" style="background:var(--border-subtle);color:var(--text-muted)">Chuyên đề</span>
                @endif

                @if($reg->isCheckedIn())
                  <span class="badge-open" style="font-size:.7rem;padding:.2rem .55rem">
                    <i class="bi bi-patch-check-fill"></i>Đã điểm danh ({{ $reg->checked_in_at->format('H:i') }})
                  </span>
                @elseif($s->status === 'cancelled')
                  <span class="badge-cancelled" style="font-size:.7rem;padding:.2rem .55rem">Đã hủy</span>
                @elseif($reg->isPendingApproval())
                  <span class="badge" style="background:var(--info-soft);color:var(--info);font-size:.7rem;padding:.25rem .55rem;border-radius:7px;font-weight:700">
                    <i class="bi bi-hourglass-top me-1"></i>Chờ phê duyệt
                  </span>
                @elseif($reg->isWaitlisted())
                  <span class="badge" style="background:var(--orange-soft);color:var(--orange);font-size:.7rem;padding:.25rem .55rem;border-radius:7px;font-weight:700">
                    <i class="bi bi-hourglass-split me-1"></i>Danh sách chờ
                  </span>
                @else
                  <span class="badge" style="background:var(--yellow-soft);color:var(--yellow);font-size:.7rem;padding:.25rem .55rem;border-radius:7px;font-weight:700">
                    <i class="bi bi-hourglass-split me-1"></i>Chờ điểm danh
                  </span>
                @endif
              </div>

              <h5>
                <a href="{{ route('seminars.show', $s) }}">{{ $s->title }}</a>
              </h5>

              <div class="seminar-card-meta">
                <div class="seminar-card-meta-row">
                  <span class="seminar-card-meta-icon" style="background:var(--blue-soft);color:var(--primary)"><i class="bi bi-person-fill"></i></span>
                  <span>{{ $s->speaker }}</span>
                </div>
                <div class="seminar-card-meta-row">
                  <span class="seminar-card-meta-icon" style="background:var(--orange-soft);color:var(--orange)"><i class="bi bi-geo-alt-fill"></i></span>
                  <span>{{ $s->location }}</span>
                </div>
                <div class="seminar-card-meta-row">
                  <span class="seminar-card-meta-icon" style="background:var(--accent-soft);color:var(--accent)"><i class="bi bi-clock-fill"></i></span>
                  <span class="tabular-nums">{{ $s->starts_at->format('H:i') }} – {{ $s->ends_at->format('H:i, d/m/Y') }}</span>
                </div>
              </div>

              <div class="seminar-card-footer d-flex align-items-center justify-content-between gap-2 flex-wrap">
                @if($reg->isPendingApproval())
                  <span style="font-size:.78rem;font-weight:700;color:var(--info)">
                    <i class="bi bi-hourglass-top me-1"></i>Chờ BTC phê duyệt
                  </span>
                @elseif($reg->isWaitlisted())
                  <span style="font-size:.78rem;font-weight:700;color:var(--orange)">
                    <i class="bi bi-info-circle me-1"></i>Chờ chỗ trống
                  </span>
                @else
                  <button type="button"
                          class="btn btn-sm btn-blue-custom js-open-ticket"
                          style="padding:.4rem .85rem;font-size:.8rem"
                          data-bs-toggle="modal"
                          data-bs-target="#qrTicketModal"
                          data-qr="{{ $qrPayload }}"
                          data-title="{{ $s->title }}"
                          data-time="{{ $s->starts_at->format('H:i - d/m/Y') }}"
                          data-location="{{ $s->location }}"
                          data-code="REG-{{ str_pad((string) $reg->id, 5, '0', STR_PAD_LEFT) }}"
                          data-checked="{{ $reg->isCheckedIn() ? '1' : '0' }}">
                    <i class="bi bi-qr-code me-1"></i>Xem vé QR
                  </button>
                  @if($reg->isCheckedIn())
                    <a href="{{ route('seminars.certificate', $s) }}" target="_blank" class="btn btn-sm btn-outline-success" style="border-radius:8px;font-size:.78rem;font-weight:700">
                      <i class="bi bi-award-fill me-1"></i>Chứng nhận PDF
                    </a>
                  @endif
                @endif

                @if(now()->lt($s->starts_at) && !$reg->isCheckedIn())
                  <form method="post" action="{{ route('seminars.cancel', $s) }}" onsubmit="return confirm('Bạn chắc chắn muốn hủy đăng ký buổi seminar này?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius:8px;font-size:.78rem;font-weight:600">
                      <i class="bi bi-x-circle me-1"></i>{{ $reg->isWaitlisted() ? 'Rời hàng chờ' : 'Hủy chỗ' }}
                    </button>
                  </form>
                @endif
              </div>
            </div>
          </div>
        </div>
      </div>
    @empty
      <div class="col-12">
        <div class="panel text-center py-5">
          <div style="width:64px;height:64px;background:var(--paper);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size:1.8rem;color:var(--text-muted)">
            <i class="bi bi-ticket-detailed"></i>
          </div>
          <h5 style="font-weight:800;margin-bottom:.4rem">
            {{ $tab === 'past' ? 'Chưa có lịch sử seminar đã qua' : 'Bạn chưa đăng ký seminar nào sắp tới' }}
          </h5>
          <p style="color:var(--text-secondary);font-size:.9rem;max-width:42ch;margin:0 auto 1.25rem">
            Hãy khám phá các buổi hội thảo và workshop đang mở để giữ chỗ ngay nhé!
          </p>
          <a href="{{ route('seminars.index') }}" class="btn-primary-custom">
            <i class="bi bi-search me-1"></i>Xem danh sách seminar
          </a>
        </div>
      </div>
    @endforelse
  </div>
</div>

{{-- Hộp thoại vé QR điện tử --}}
<div class="modal fade" id="qrTicketModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width:410px">
    <div class="modal-content">
      <div class="detail-hero-strip"></div>
      <div class="p-4 pb-3 text-white text-center holo-ticket-header">
        <div class="d-flex justify-content-between align-items-center mb-1">
          <span class="badge fw-bold" style="background:rgba(255,255,255,0.16);color:#e0f2fe;border:1px solid rgba(255,255,255,0.32);font-size:.68rem;letter-spacing:.06em;padding:.32rem .65rem;border-radius:999px">
            <i class="bi bi-stars me-1" style="color:#FEF3C7"></i>VÉ THAM DỰ ĐIỆN TỬ
          </span>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Đóng"></button>
        </div>
        <h6 class="fw-bold mb-0 mt-2" id="ticketTitle" style="line-height:1.45"></h6>
      </div>
      <div class="modal-body p-4 text-center">
        <div class="p-3 d-inline-block mb-3" style="background:#fff;border-radius:18px;border:1px solid rgba(15,23,42,0.12);box-shadow:0 12px 28px -8px rgba(10,26,56,0.16)">
          <div id="ticketQrBox"></div>
        </div>
        <div class="mb-1">
          <span class="badge tabular-nums font-mono-tech" id="ticketCodeBadge" style="background:var(--blue-soft);color:var(--primary);border:1px solid var(--border);font-size:.86rem;padding:.38rem .9rem;letter-spacing:.04em"></span>
        </div>
        <div class="eticket-divider"></div>
        <div class="text-start p-3" style="background:var(--paper);border-radius:var(--radius-sm);border:1px solid var(--border);font-size:.82rem">
          <div class="mb-1"><strong>Người tham dự:</strong> {{ auth()->user()->name }}</div>
          @if(auth()->user()->student_code)
            <div class="mb-1"><strong>MSSV / Mã CB:</strong> <span class="tabular-nums font-mono-tech">{{ auth()->user()->student_code }}</span></div>
          @endif
          <div class="mb-1"><strong>Thời gian:</strong> <span id="ticketTime"></span></div>
          <div><strong>Địa điểm:</strong> <span id="ticketLocation"></span></div>
        </div>
        <div id="ticketCheckedNote" class="mt-3 small fw-bold text-success d-none">
          <i class="bi bi-check-circle-fill me-1"></i>Vé này đã được điểm danh hợp lệ!
        </div>
        <button type="button" class="btn btn-sm btn-outline-primary mt-3" id="downloadMyQrBtn" style="border-radius:10px;font-weight:700;font-size:.78rem">
          <i class="bi bi-download me-1"></i>Tải ảnh vé QR (.png)
        </button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
document.querySelectorAll('.js-open-ticket').forEach(btn => {
  btn.addEventListener('click', () => {
    const qrBox = document.getElementById('ticketQrBox');
    qrBox.innerHTML = '';
    new QRCode(qrBox, {
      text: btn.dataset.qr,
      width: 190,
      height: 190,
      colorDark: '#071328',
      colorLight: '#ffffff',
      correctLevel: QRCode.CorrectLevel.M
    });
    document.getElementById('ticketTitle').textContent = btn.dataset.title;
    document.getElementById('ticketTime').textContent = btn.dataset.time;
    document.getElementById('ticketLocation').textContent = btn.dataset.location;
    document.getElementById('ticketCodeBadge').textContent = btn.dataset.code;
    document.getElementById('ticketCheckedNote').classList.toggle('d-none', btn.dataset.checked !== '1');
  });
});

document.getElementById('downloadMyQrBtn')?.addEventListener('click', () => {
  window.downloadSeminarTicketPng?.('#ticketQrBox', {
    title: document.getElementById('ticketTitle')?.textContent?.trim() || '',
    code: document.getElementById('ticketCodeBadge')?.textContent?.trim() || 'ticket',
    attendee: @json(auth()->user()->name),
    studentCode: @json(auth()->user()->student_code ?: 'Chưa cập nhật'),
    time: document.getElementById('ticketTime')?.textContent?.trim() || '',
    location: document.getElementById('ticketLocation')?.textContent?.trim() || '',
  });
});
</script>
@endpush
