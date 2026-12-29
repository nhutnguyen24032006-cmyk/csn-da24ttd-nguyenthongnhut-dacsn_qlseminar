@if($joined && $registration)
  {{-- Hộp thoại hiển thị vé mã QR --}}
  <div class="modal fade" id="detailQrModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:390px">
      <div class="modal-content">
        <div class="detail-hero-strip"></div>
        <div class="p-4 pb-3 text-white text-center holo-ticket-header">
          <div class="d-flex justify-content-between align-items-center">
            <span class="badge fw-bold" style="background:rgba(255,255,255,0.16);color:#e0f2fe;border:1px solid rgba(255,255,255,0.32);font-size:.68rem;letter-spacing:.06em;padding:.32rem .65rem;border-radius:999px">
              <i class="bi bi-stars me-1" style="color:#FEF3C7"></i>VÉ QR ĐIỂM DANH
            </span>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Đóng"></button>
          </div>
          <h6 class="fw-bold mb-0 mt-2" style="line-height:1.45">{{ $seminar->title }}</h6>
        </div>
        <div class="modal-body p-4 text-center">
          <div class="p-3 d-inline-block mb-3" style="background:#fff;border-radius:18px;border:1px solid rgba(15,23,42,0.12);box-shadow:0 12px 28px -8px rgba(10,26,56,0.16)">
            <div id="detailQrBox"></div>
          </div>
          <div>
            <span class="badge tabular-nums font-mono-tech" style="background:var(--blue-soft);color:var(--primary);border:1px solid var(--border);font-size:.86rem;padding:.38rem .9rem;letter-spacing:.04em">
              REG-{{ str_pad((string) $registration->id, 5, '0', STR_PAD_LEFT) }}
            </span>
          </div>
          <div class="eticket-divider"></div>
          <p class="small mb-2" style="color:var(--text-secondary)">
            <i class="bi bi-qr-code-scan me-1" style="color:var(--orange)"></i>Xuất trình mã QR này tại bàn check-in của Ban tổ chức.
          </p>
          <button type="button" class="btn btn-sm btn-outline-primary" id="downloadDetailQrBtn" style="border-radius:10px;font-weight:700;font-size:.78rem">
            <i class="bi bi-download me-1"></i>Tải thẻ vé QR (.png)
          </button>
        </div>
      </div>
    </div>
  </div>
@endif

{{-- Thanh thao tác cố định ở đáy màn hình trên di động --}}
<div class="mobile-detail-action-bar d-lg-none">
  <div class="d-flex align-items-center justify-content-between gap-3">
    <div class="min-w-0">
      <div style="font-size:.72rem;font-weight:700;color:var(--text-muted)">
        @if($seminar->status === 'cancelled')
          Đã hủy
        @elseif($seminar->isEnded())
          Đã kết thúc
        @else
          Còn <strong style="color:var(--text)">{{ $seminar->seats_left }}</strong> / {{ $seminar->capacity }} chỗ
        @endif
      </div>
      <div class="font-mono-tech" style="font-size:.8rem;font-weight:800;color:var(--primary)">
        +{{ $seminar->training_points ?? 3 }} ĐRL · {{ $seminar->starts_at->format('H:i d/m') }}
      </div>
    </div>
    <div class="flex-shrink-0">
      @auth
        @if($joined && $registration)
          @if(!$registration->isPendingApproval() && !$registration->isWaitlisted())
            <button type="button" class="btn btn-sm btn-blue-custom px-3 py-2" data-bs-toggle="modal" data-bs-target="#detailQrModal">
              <i class="bi bi-qr-code me-1"></i>Xem vé QR
            </button>
          @else
            <span class="badge bg-secondary-subtle text-secondary px-3 py-2" style="border-radius:999px">
              {{ $registration->isWaitlisted() ? 'Trong hàng chờ' : 'Chờ phê duyệt' }}
            </span>
          @endif
        @elseif($seminar->canAcceptRegistrationOrWaitlist())
          <form method="post" action="{{ route('seminars.register', $seminar) }}" class="m-0">
            @csrf
            @if($seminar->requires_approval)
              <button type="submit" class="btn-primary-custom px-3 py-2" style="font-size:.84rem">
                <i class="bi bi-shield-check me-1"></i>Gửi yêu cầu duyệt
              </button>
            @elseif($seminar->isFull())
              <button type="submit" class="btn btn-sm btn-blue-custom px-3 py-2">
                <i class="bi bi-hourglass-split me-1"></i>Vào hàng chờ
              </button>
            @else
              <button type="submit" class="btn-primary-custom px-3 py-2" style="font-size:.84rem">
                <i class="bi bi-ticket-perforated me-1"></i>Đăng ký ngay
              </button>
            @endif
          </form>
        @else
          <span class="badge bg-secondary-subtle text-secondary px-3 py-2" style="border-radius:999px">Đã đóng</span>
        @endif
      @else
        <a href="{{ route('login') }}" class="btn-primary-custom px-3 py-2 text-decoration-none" style="font-size:.84rem">
          <i class="bi bi-box-arrow-in-right me-1"></i>Đăng nhập giữ chỗ
        </a>
      @endauth
    </div>
  </div>
</div>

