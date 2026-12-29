@extends('layouts.app')
@section('title', $seminar->title . ' - Khoa CNTT')
@section('content')

{{-- ─── Phần đầu trang chi tiết phong cách Apple Editorial Stage ─── --}}
<section class="event-stage-hero">
  <div class="container position-relative" style="z-index:2">
    <nav class="mb-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
      <a href="{{ route('seminars.index') }}" class="text-decoration-none d-inline-flex align-items-center gap-1" style="font-size:.86rem;font-weight:500;color:var(--primary)">
        <i class="bi bi-chevron-left"></i>Danh sách seminar
      </a>
      <div class="d-flex align-items-center gap-2">
        <button class="btn btn-sm btn-ghost" onclick="navigator.clipboard.writeText(window.location.href).then(() => window.showToast('Đã sao chép liên kết seminar!'))">
          <i class="bi bi-share me-1"></i>Chia sẻ
        </button>
        @auth
          @if(auth()->user()->canCheckIn())
            <a href="{{ route('admin.seminars.show', $seminar) }}" class="btn btn-sm btn-primary-custom" style="padding:.42rem .95rem;font-size:.8rem">
              <i class="bi bi-gear-fill me-1"></i>Quản lý &amp; Điểm danh
            </a>
          @endif
        @endauth
      </div>
    </nav>

    <div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
      @if($seminar->category)
        <span class="badge" style="background:var(--blue-soft);color:var(--primary);font-size:.76rem;font-weight:600;padding:.35rem .85rem;border-radius:999px">
          {{ $seminar->category->name }}
        </span>
      @endif

      <span class="badge font-mono-tech" style="background:var(--glass-bg-inset);color:var(--text-secondary);border:1px solid var(--border);font-size:.75rem;font-weight:600;padding:.35rem .8rem;border-radius:999px">
        +{{ $seminar->training_points ?? 3 }} điểm rèn luyện
      </span>

      @if($seminar->status === 'cancelled')
        <span class="badge-cancelled"><i class="bi bi-x-circle-fill me-1"></i>Đã hủy</span>
      @elseif($seminar->isEnded())
        <span class="badge" style="background:var(--glass-bg-inset);color:var(--text-secondary);font-size:.75rem;font-weight:600;padding:.35rem .8rem;border-radius:999px">
          Đã kết thúc
        </span>
      @elseif($seminar->isFull())
        <span class="badge" style="background:var(--yellow-soft);color:var(--yellow);font-size:.75rem;font-weight:600;padding:.35rem .8rem;border-radius:999px">
          Đã hết chỗ ngồi
        </span>
      @elseif($seminar->isOpen())
        <span class="badge-open"><span class="live-dot"></span>Đang mở đăng ký</span>
      @else
        <span class="badge" style="background:var(--glass-bg-inset);color:var(--text-secondary);font-size:.75rem;font-weight:600;padding:.35rem .8rem;border-radius:999px">
          Đã chốt danh sách
        </span>
      @endif
    </div>

    <h1 style="font-weight:700;letter-spacing:-.035em;line-height:1.15;font-size:clamp(1.75rem,3.6vw,2.75rem);max-width:880px;margin-bottom:1.15rem;color:var(--text)">
      {{ $seminar->title }}
    </h1>

    <div class="d-flex flex-wrap align-items-center gap-3" style="font-size:.88rem;color:var(--text-secondary)">
      <span class="d-inline-flex align-items-center gap-2 px-3 py-1" style="background:var(--glass-bg-inset);border:1px solid var(--border);border-radius:999px;color:var(--text)">
        <i class="bi bi-person text-primary"></i><strong>{{ $seminar->speaker }}</strong>
      </span>
      <span><i class="bi bi-calendar3 text-primary me-1"></i>{{ $seminar->starts_at->format('H:i') }} – {{ $seminar->ends_at->format('H:i · d/m/Y') }}</span>
      <span><i class="bi bi-geo-alt text-primary me-1"></i>{{ $seminar->location }}</span>
    </div>
  </div>
</section>

<div class="container stage-overlap-body pb-4">
  <div class="row g-4">
    {{-- ─── Nội dung chính ─── --}}
    <div class="col-lg-8">
      <div class="panel mb-4">
        @if($seminar->banner_path)
          <div class="mb-4" style="border-radius:var(--radius-sm);overflow:hidden;border:1px solid var(--border);max-height:360px">
            <img src="{{ asset('storage/' . $seminar->banner_path) }}" alt="{{ $seminar->title }}" class="w-100" style="object-fit:cover;max-height:360px">
          </div>
        @endif

        @if($seminar->meeting_url || $seminar->attachment_path)
          <div class="d-flex flex-wrap gap-2 mb-4">
            @if($seminar->meeting_url)
              <a href="{{ $seminar->meeting_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-blue-custom" style="padding:.45rem .95rem;font-size:.82rem">
                <i class="bi bi-camera-video-fill me-1"></i>Tham gia phòng họp trực tuyến
              </a>
            @endif
            @if($seminar->attachment_path)
              <a href="{{ asset('storage/' . $seminar->attachment_path) }}" target="_blank" download class="btn btn-sm btn-outline-primary" style="border-radius:var(--radius-sm);font-weight:700;padding:.45rem .95rem;font-size:.82rem">
                <i class="bi bi-file-earmark-arrow-down-fill me-1"></i>Tải tài liệu / Slide ({{ $seminar->attachment_name ?? 'Tài liệu' }})
              </a>
            @endif
          </div>
        @endif

        {{-- Thẻ thông tin diễn giả dạng viên thuốc --}}
        <div class="d-flex align-items-center gap-3 p-3 mb-4 detail-glass-box">
          <div style="width:48px;height:48px;background:var(--primary-gradient);color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.3rem;font-weight:800;flex-shrink:0;box-shadow:0 4px 12px var(--orange-glow)">
            <i class="bi bi-person-fill"></i>
          </div>
          <div style="flex:1">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
              <div style="font-size:.75rem;color:var(--text-muted);font-weight:700;text-transform:uppercase;letter-spacing:.05em">Diễn giả / Báo cáo viên</div>
              <span class="badge" style="background:var(--yellow-soft);color:var(--yellow);font-size:.72rem;font-weight:700">
                <i class="bi bi-award-fill me-1"></i>+{{ $seminar->training_points ?? 3 }} điểm rèn luyện
              </span>
            </div>
            <div style="font-weight:800;font-size:1.05rem;color:var(--text)">{{ $seminar->speaker }}</div>
            @if($seminar->speaker_bio)
              <div style="font-size:.82rem;color:var(--text-secondary);margin-top:.15rem">{{ $seminar->speaker_bio }}</div>
            @endif
          </div>
        </div>

        @if($seminar->target_cohort || $seminar->requires_approval)
          <div class="d-flex flex-wrap gap-2 mb-3">
            @if($seminar->target_cohort)
              <span class="badge" style="background:var(--blue-soft);color:var(--primary);font-size:.78rem;padding:.35rem .7rem;border-radius:8px">
                <i class="bi bi-mortarboard-fill me-1"></i>Giới hạn đối tượng MSSV: {{ $seminar->target_cohort }}
              </span>
            @endif
            @if($seminar->requires_approval)
              <span class="badge" style="background:var(--orange-soft);color:var(--orange);font-size:.78rem;padding:.35rem .7rem;border-radius:8px">
                <i class="bi bi-shield-check me-1"></i>Đăng ký cần Ban tổ chức phê duyệt
              </span>
            @endif
          </div>
        @endif

        {{-- Mục 1: Mô tả chi tiết --}}
        <div class="mb-4">
          <h5 style="font-weight:800;font-size:1rem;margin-bottom:.85rem;color:var(--text);display:flex;align-items:center;gap:.5rem">
            <i class="bi bi-file-earmark-text-fill text-primary"></i>Nội dung & Mục tiêu buổi seminar
          </h5>
          <div style="white-space:pre-line;color:var(--text-secondary);line-height:1.8;font-size:.95rem">
            {{ $seminar->description }}
          </div>
        </div>

        @if($seminar->agenda)
          @php
            $agendaLines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $seminar->agenda))));
          @endphp
          <div class="mb-4 p-3 p-md-4 detail-glass-box">
            <h5 style="font-weight:800;font-size:.98rem;margin-bottom:1rem;color:var(--text);display:flex;align-items:center;gap:.5rem">
              <i class="bi bi-diagram-3-fill text-primary"></i>Lịch trình chi tiết (Agenda Timeline)
            </h5>
            <div class="agenda-timeline">
              @foreach($agendaLines as $line)
                @php
                  $hasTime = preg_match('/^(\d{1,2}:\d{2}(?:\s*[-–]\s*\d{1,2}:\d{2})?)\s*[:\-–]\s*(.+)$/u', $line, $m);
                @endphp
                <div class="agenda-node">
                  @if($hasTime)
                    <span class="agenda-time-badge"><i class="bi bi-clock me-1"></i>{{ $m[1] }}</span>
                    <div style="font-weight:600;font-size:.88rem;color:var(--text)">{{ $m[2] }}</div>
                  @else
                    <div style="font-size:.88rem;color:var(--text-secondary)">{{ $line }}</div>
                  @endif
                </div>
              @endforeach
            </div>
          </div>
        @endif

        {{-- Mục 2: Quyền lợi người tham dự --}}
        <div class="pt-4" style="border-top:1px solid var(--border)">
          <h5 style="font-weight:800;font-size:1rem;margin-bottom:1rem;color:var(--text);display:flex;align-items:center;gap:.5rem">
            <i class="bi bi-stars text-warning"></i>Quyền lợi khi tham gia
          </h5>
          <div class="row g-3">
            <div class="col-md-6">
              <div class="d-flex align-items-start gap-2 p-3 detail-benefit-card">
                <i class="bi bi-check-circle-fill text-success" style="font-size:1.1rem;margin-top:.1rem"></i>
                <div style="font-size:.85rem;color:var(--text-secondary)">
                  <strong style="color:var(--text)">Cộng điểm rèn luyện:</strong> Ghi nhận hoạt động học thuật chính khóa của Khoa CNTT.
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="d-flex align-items-start gap-2 p-3 detail-benefit-card">
                <i class="bi bi-check-circle-fill text-success" style="font-size:1.1rem;margin-top:.1rem"></i>
                <div style="font-size:.85rem;color:var(--text-secondary)">
                  <strong style="color:var(--text)">Hỏi đáp trực tiếp:</strong> Trao đổi thảo luận và giải đáp thắc mắc cùng chuyên gia.
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="d-flex align-items-start gap-2 p-3 detail-benefit-card">
                <i class="bi bi-check-circle-fill text-success" style="font-size:1.1rem;margin-top:.1rem"></i>
                <div style="font-size:.85rem;color:var(--text-secondary)">
                  <strong style="color:var(--text)">Tài liệu & Slide:</strong> Nhận toàn bộ tài liệu và slide trình bày sau sự kiện.
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="d-flex align-items-start gap-2 p-3 detail-benefit-card">
                <i class="bi bi-check-circle-fill text-success" style="font-size:1.1rem;margin-top:.1rem"></i>
                <div style="font-size:.85rem;color:var(--text-secondary)">
                  <strong style="color:var(--text)">Giấy chứng nhận:</strong> Cấp giấy chứng nhận tham dự đối với người đã điểm danh hợp lệ.
                </div>
              </div>
            </div>
          </div>
        </div>

        {{-- Mục 3: Lưu ý quan trọng --}}
        <div class="mt-4 p-3 glass-tint-blue" style="border-left:4px solid var(--primary);border-radius:16px">
          <div style="font-size:.85rem;font-weight:700;color:var(--primary);margin-bottom:.35rem">
            <i class="bi bi-info-circle-fill me-1"></i>Lưu ý quan trọng cho người tham dự:
          </div>
          <ul style="font-size:.82rem;color:var(--text-secondary);margin:0;padding-left:1.25rem">
            <li>Vui lòng có mặt trước giờ bắt đầu ít nhất 15 phút để làm thủ tục điểm danh.</li>
            <li>Mang theo thẻ sinh viên hoặc chuẩn bị sẵn email xác nhận đăng ký để nhân viên hỗ trợ quét mã.</li>
            <li>Nếu có việc đột xuất không thể tham dự, hãy bấm <strong>Hủy đăng ký</strong> trước thời gian bắt đầu để nhường cơ hội cho bạn khác.</li>
          </ul>
        </div>
      </div>


      @include('seminars.partials.show.feedback')
      @include('seminars.partials.show.qa')
    </div>

    @include('seminars.partials.show.sidebar')
  </div>

  {{-- Các seminar liên quan --}}
  @if(isset($relatedSeminars) && $relatedSeminars->isNotEmpty())
    <div class="mt-5 pt-4" style="border-top:1px solid var(--border)">
      <h5 style="font-weight:800;margin-bottom:1.25rem">
        <i class="bi bi-stars text-warning me-2"></i>Seminar liên quan khác
      </h5>
      <div class="row g-4">
        @foreach($relatedSeminars as $rel)
          @php
            $relCat = mb_strtolower($rel->category->name ?? '');
            $relTheme = (str_contains($relCat, 'trí tuệ') || str_contains($relCat, 'ai')) ? 'cover-theme-ai'
              : ((str_contains($relCat, 'an toàn') || str_contains($relCat, 'bảo mật')) ? 'cover-theme-sec'
              : ((str_contains($relCat, 'khởi nghiệp') || str_contains($relCat, 'startup')) ? 'cover-theme-biz'
              : ((str_contains($relCat, 'nghiên cứu') || str_contains($relCat, 'khoa học')) ? 'cover-theme-res' : 'cover-theme-it')));
            $relIcon = $relTheme === 'cover-theme-ai' ? 'bi-cpu' : ($relTheme === 'cover-theme-sec' ? 'bi-shield-lock' : ($relTheme === 'cover-theme-biz' ? 'bi-rocket-takeoff' : ($relTheme === 'cover-theme-res' ? 'bi-journal-richtext' : 'bi-code-square')));
          @endphp
          <div class="col-md-4">
            <div class="seminar-card">
              <a href="{{ route('seminars.show', $rel) }}" class="seminar-cover {{ $relTheme }} text-decoration-none" style="height:126px;padding:.8rem 1rem">
                @if($rel->banner_path)
                  <img src="{{ asset('storage/' . $rel->banner_path) }}" alt="{{ $rel->title }}" class="seminar-cover-img" loading="lazy">
                  <span class="seminar-cover-scrim"></span>
                @else
                  <i class="bi {{ $relIcon }} seminar-cover-watermark" style="font-size:3.8rem" aria-hidden="true"></i>
                @endif
                <div class="seminar-cover-top">
                  <span class="cover-glass-pill"><i class="bi bi-bookmark-fill text-warning"></i>{{ $rel->category->name ?? 'Chuyên đề' }}</span>
                  <span class="cover-drl-chip font-mono-tech">+{{ $rel->training_points ?? 3 }} ĐRL</span>
                </div>
                <div class="seminar-cover-bottom">
                  <span class="cover-date-chip"><i class="bi bi-calendar3 text-info"></i>{{ $rel->starts_at->format('H:i · d/m/Y') }}</span>
                </div>
              </a>
              <div class="seminar-card-body">
                <h5 style="margin-top:0"><a href="{{ route('seminars.show', $rel) }}">{{ $rel->title }}</a></h5>
                <div class="seminar-card-meta mb-2">
                  <div class="seminar-card-meta-row">
                    <span class="speaker-avatar-sm" style="width:24px;height:24px;font-size:.66rem">{{ mb_substr($rel->speaker, 0, 1) }}</span>
                    <span class="text-truncate fw-semibold">{{ $rel->speaker }}</span>
                  </div>
                </div>
                <div class="seminar-card-footer d-flex justify-content-between align-items-center">
                  <span class="capacity-text">Còn <strong>{{ $rel->seats_left }}</strong> chỗ</span>
                  <a href="{{ route('seminars.show', $rel) }}" class="btn-card-cta">
                    Chi tiết <i class="bi bi-arrow-right"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  @endif
</div>


@include('seminars.partials.show.qr-modal')
@endsection

@push('scripts')
<script>
document.body.classList.add('has-mobile-detail-bar');
const cdEl = document.getElementById('seminarCountdown');
if (cdEl) {
  const target = new Date(cdEl.dataset.target).getTime();
  const dEl = document.getElementById('cdDays');
  const hEl = document.getElementById('cdHours');
  const mEl = document.getElementById('cdMins');
  const sEl = document.getElementById('cdSecs');
  let cdTimer = null;
  const tick = () => {
    const diff = target - Date.now();
    if (diff <= 0) {
      if (cdTimer !== null) {
        clearInterval(cdTimer);
        cdTimer = null;
      }
      cdEl.innerHTML = '<div style="grid-column:1/-1;font-weight:800;font-size:.95rem;color:var(--orange);padding:.25rem 0"><i class="bi bi-broadcast me-1"></i>Đang diễn ra</div>';
      return;
    }
    const d = Math.floor(diff / 86400000);
    const h = Math.floor((diff % 86400000) / 3600000);
    const m = Math.floor((diff % 3600000) / 60000);
    const s = Math.floor((diff % 60000) / 1000);
    if (dEl) { dEl.textContent = String(d).padStart(2, '0'); }
    if (hEl) { hEl.textContent = String(h).padStart(2, '0'); }
    if (mEl) { mEl.textContent = String(m).padStart(2, '0'); }
    if (sEl) { sEl.textContent = String(s).padStart(2, '0'); }
  };
  tick();
  if (target - Date.now() > 0) {
    cdTimer = setInterval(tick, 1000);
  }
}
</script>
@if($joined && $registration)
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
const qrModal = document.getElementById('detailQrModal');
if (qrModal) {
  qrModal.addEventListener('shown.bs.modal', () => {
    const box = document.getElementById('detailQrBox');
    if (!box.hasChildNodes()) {
      new QRCode(box, {
        text: @json("SEMINAR:{$seminar->id}:REG:{$registration->id}"),
        width: 190,
        height: 190,
        colorDark: '#071328',
        colorLight: '#ffffff',
        correctLevel: QRCode.CorrectLevel.M
      });
    }
  });

  @php
    $detailTicketCode = 'REG-' . str_pad((string) $registration->id, 5, '0', STR_PAD_LEFT);
    $detailStudentCode = auth()->user()->student_code ?: 'Chưa cập nhật';
    $detailTimeText = $seminar->starts_at->format('H:i - d/m/Y');
  @endphp
  document.getElementById('downloadDetailQrBtn')?.addEventListener('click', () => {
    window.downloadSeminarTicketPng?.('#detailQrBox', {
      title: @json($seminar->title),
      code: @json($detailTicketCode),
      attendee: @json(auth()->user()->name),
      studentCode: @json($detailStudentCode),
      time: @json($detailTimeText),
      location: @json($seminar->location),
    });
  });
}
</script>
@endif
@endpush

