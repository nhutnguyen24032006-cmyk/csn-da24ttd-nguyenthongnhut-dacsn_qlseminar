    {{-- ─── Thanh thao tác bên phải ─── --}}
    <div class="col-lg-4">
      <div class="panel" style="position:sticky;top:5.5rem">
        <h6 style="font-weight:800;font-size:.85rem;text-transform:uppercase;letter-spacing:.05em;color:var(--text-muted);margin-bottom:1.25rem">
          <i class="bi bi-calendar4-week me-1"></i>Thông tin thời gian & địa điểm
        </h6>

        {{-- Ngày & giờ diễn ra --}}
        <div class="detail-info-row">
          <div class="detail-info-icon calendar"><i class="bi bi-calendar-event-fill"></i></div>
          <div style="flex:1">
            <div style="font-size:.75rem;color:var(--text-muted);font-weight:600">Thời gian diễn ra</div>
            <div style="font-weight:700;font-size:.9rem;color:var(--text)">
              {{ $seminar->starts_at->format('d/m/Y') }}
            </div>
            <div style="color:var(--text-secondary);font-size:.82rem">
              {{ $seminar->starts_at->format('H:i') }} – {{ $seminar->ends_at->format('H:i') }}
            </div>
            @php
              $calTitle = urlencode($seminar->title);
              $calDetails = urlencode($seminar->description);
              $calLocation = urlencode($seminar->location);
              $calStart = $seminar->starts_at->format('Ymd\THis');
              $calEnd = $seminar->ends_at->format('Ymd\THis');
              $googleCalUrl = "https://calendar.google.com/calendar/render?action=TEMPLATE&text={$calTitle}&dates={$calStart}/{$calEnd}&details={$calDetails}&location={$calLocation}&ctz=Asia/Ho_Chi_Minh";
            @endphp
            <div class="d-flex flex-wrap gap-3 mt-1">
              <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none d-inline-block" style="font-size:.75rem;font-weight:600;color:var(--primary)">
                <i class="bi bi-calendar-plus me-1"></i>Google Calendar
              </a>
              <a href="{{ route('seminars.calendar', $seminar) }}" class="text-decoration-none d-inline-block" style="font-size:.75rem;font-weight:600;color:var(--orange)">
                <i class="bi bi-download me-1"></i>Tải lịch (.ics)
              </a>
            </div>
          </div>
        </div>

        {{-- Địa điểm tổ chức --}}
        <div class="detail-info-row">
          <div class="detail-info-icon location"><i class="bi bi-geo-alt-fill"></i></div>
          <div>
            <div style="font-size:.75rem;color:var(--text-muted);font-weight:600">Địa điểm tổ chức</div>
            <div style="font-weight:700;font-size:.9rem;color:var(--text)">{{ $seminar->location }}</div>
            <div style="font-size:.78rem;color:var(--text-secondary)">Khu I — Đại học Trà Vinh</div>
          </div>
        </div>

        {{-- Hạn chót đăng ký --}}
        <div class="detail-info-row">
          <div class="detail-info-icon deadline"><i class="bi bi-hourglass-split"></i></div>
          <div>
            <div style="font-size:.75rem;color:var(--text-muted);font-weight:600">Hạn chót đăng ký</div>
            <div style="font-weight:700;font-size:.9rem;color:var(--text)">
              {{ $seminar->register_until->format('H:i') }} ngày {{ $seminar->register_until->format('d/m/Y') }}
            </div>
          </div>
        </div>

        {{-- Số chỗ trống & sức chứa --}}
        <div class="detail-info-row" style="border-bottom:none !important">
          <div class="detail-info-icon people"><i class="bi bi-people-fill"></i></div>
          <div style="flex:1">
            <div style="font-size:.75rem;color:var(--text-muted);font-weight:600">Tình trạng chỗ ngồi</div>
            @php
              $used = $seminar->capacity - $seminar->seats_left;
              $pct = min(100, round(($used / max(1, $seminar->capacity)) * 100));
            @endphp
            <div class="capacity-bar mt-1" style="height:7px">
              <div class="capacity-bar-fill {{ $pct >= 90 ? 'full' : ($pct >= 70 ? 'nearly-full' : '') }}" style="width:{{ $pct }}%"></div>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-1" style="font-size:.82rem">
              <span style="font-weight:700;color:var(--text)">Còn {{ $seminar->seats_left }} chỗ trống</span>
              <span style="font-size:.75rem;color:var(--text-muted)">Đã nhận {{ $used }}/{{ $seminar->capacity }}</span>
            </div>
          </div>
        </div>

        {{-- Đồng hồ đếm ngược trực tiếp --}}
        @if($seminar->isUpcoming() && $seminar->status !== 'cancelled')
          <div class="p-3 mb-3" style="background:var(--blue-soft);border-radius:var(--radius-sm);border:1px solid var(--border)">
            <div class="text-center mb-2" style="font-size:.7rem;font-weight:800;color:var(--text-muted);text-transform:uppercase;letter-spacing:.06em">
              <i class="bi bi-hourglass-split me-1" style="color:var(--orange)"></i>Bắt đầu sau
            </div>
            <div id="seminarCountdown" class="countdown-grid" data-target="{{ $seminar->starts_at->toIso8601String() }}">
              <div class="countdown-box">
                <div class="countdown-num" id="cdDays">00</div>
                <div class="countdown-unit">Ngày</div>
              </div>
              <div class="countdown-box">
                <div class="countdown-num" id="cdHours">00</div>
                <div class="countdown-unit">Giờ</div>
              </div>
              <div class="countdown-box">
                <div class="countdown-num" id="cdMins">00</div>
                <div class="countdown-unit">Phút</div>
              </div>
              <div class="countdown-box">
                <div class="countdown-num" id="cdSecs" style="color:var(--orange)">00</div>
                <div class="countdown-unit">Giây</div>
              </div>
            </div>
          </div>
        @endif

        {{-- ─── Khối nút thao tác đăng ký ─── --}}
        <div style="margin-top:1.25rem;padding-top:1.25rem;border-top:1px solid var(--border)">
          @auth
            @if($joined && $registration)
              @if($registration->isPendingApproval())
                <div class="p-3 mb-2 text-center" style="background:var(--info-soft);color:var(--info);border:1px solid rgba(2,132,199,.35);border-radius:var(--radius-sm)">
                  <i class="bi bi-hourglass-top me-1" style="font-size:1.2rem"></i>
                  <div style="font-weight:800;font-size:.9rem">
                    Đang chờ Ban tổ chức phê duyệt!
                  </div>
                </div>
              @elseif($registration->isWaitlisted())
                <div class="p-3 mb-2 text-center" style="background:var(--yellow-soft);color:var(--yellow);border:1px solid rgba(245,158,11,.35);border-radius:var(--radius-sm)">
                  <i class="bi bi-hourglass-split me-1" style="font-size:1.2rem"></i>
                  <div style="font-weight:800;font-size:.9rem">
                    Bạn đang trong danh sách chờ!
                  </div>
                  <div style="font-size:.78rem;opacity:.85;margin-top:.2rem">
                    Hệ thống sẽ tự động chuyển bạn lên chính thức khi có chỗ trống.
                  </div>
                </div>
              @else
                <div class="p-3 mb-2 text-center" style="background:var(--success-soft);color:var(--success);border:1px solid rgba(16,185,129,.3);border-radius:var(--radius-sm)">
                  <i class="bi bi-check-circle-fill me-1" style="font-size:1.2rem"></i>
                  <div style="font-weight:800;font-size:.9rem">
                    {{ $registration->isCheckedIn() ? 'Bạn đã điểm danh tham dự!' : 'Bạn đã đăng ký tham dự!' }}
                  </div>
                  <div style="font-size:.78rem;opacity:.85;margin-top:.2rem">
                    Mã vé: <strong>REG-{{ str_pad((string) $registration->id, 5, '0', STR_PAD_LEFT) }}</strong>
                  </div>
                </div>
                <button type="button" class="btn-blue-custom w-100 mb-2" data-bs-toggle="modal" data-bs-target="#detailQrModal">
                  <i class="bi bi-qr-code me-1"></i>Xem vé QR điểm danh
                </button>
                @if($registration->isCheckedIn())
                  <a href="{{ route('seminars.certificate', $seminar) }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-success w-100 mb-2" style="border-radius:var(--radius-sm);font-weight:700;font-size:.85rem;padding:.6rem">
                    <i class="bi bi-award-fill me-1"></i>Tải Giấy chứng nhận (PDF)
                  </a>
                @endif
              @endif
              @if(now()->lt($seminar->starts_at) && !$registration->isCheckedIn())
                <form method="post" action="{{ route('seminars.cancel', $seminar) }}" onsubmit="return confirm('Bạn chắc chắn muốn hủy đăng ký tham gia buổi seminar này?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-outline-danger w-100" style="border-radius:var(--radius-sm);font-weight:700;font-size:.85rem;padding:.65rem">
                    <i class="bi bi-x-circle me-1"></i>{{ $registration->isWaitlisted() ? 'Rời danh sách chờ' : 'Hủy đăng ký chỗ này' }}
                  </button>
                </form>
              @endif
            @elseif($seminar->canAcceptRegistrationOrWaitlist())
              @if(isset($conflictingSeminar) && $conflictingSeminar)
                <div class="p-2 px-3 mb-2" style="background:var(--yellow-soft);color:var(--yellow);border:1px solid rgba(245,158,11,.35);border-radius:var(--radius-sm);font-size:.78rem;line-height:1.5">
                  <i class="bi bi-exclamation-triangle-fill me-1"></i><strong>Lưu ý trùng lịch:</strong> Bạn đã đăng ký chuyên đề <em>“{{ $conflictingSeminar->title }}”</em> ({{ $conflictingSeminar->starts_at->format('H:i') }} – {{ $conflictingSeminar->ends_at->format('H:i d/m') }}).
                </div>
              @endif
              @if($seminar->requires_approval)
                @if($seminar->isFull())
                  <div class="p-2 mb-2 text-center" style="background:var(--accent-soft);color:var(--accent);border-radius:var(--radius-sm);font-weight:700;font-size:.82rem">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>Đã đủ chỗ chính thức — khi được duyệt bạn có thể vào danh sách chờ
                  </div>
                @endif
                <form method="post" action="{{ route('seminars.register', $seminar) }}">
                  @csrf
                  <button type="submit" class="btn-primary-custom w-100" style="padding:.8rem;font-size:.95rem">
                    <i class="bi bi-shield-check me-1"></i>Gửi yêu cầu đăng ký (Chờ duyệt)
                  </button>
                </form>
                <div class="text-center mt-2" style="font-size:.75rem;color:var(--text-muted)">
                  <i class="bi bi-info-circle text-primary me-1"></i>Ban tổ chức sẽ xem xét và phản hồi qua email
                </div>
              @elseif($seminar->isFull())
                <div class="p-2 mb-2 text-center" style="background:var(--accent-soft);color:var(--accent);border-radius:var(--radius-sm);font-weight:700;font-size:.82rem">
                  <i class="bi bi-exclamation-triangle-fill me-1"></i>Đã đủ chỗ chính thức ({{ $seminar->waitlist_count ?? 0 }} người đang chờ)
                </div>
                <form method="post" action="{{ route('seminars.register', $seminar) }}">
                  @csrf
                  <button type="submit" class="btn btn-blue-custom w-100" style="padding:.8rem;font-size:.92rem">
                    <i class="bi bi-hourglass-split me-1"></i>Đăng ký vào danh sách chờ
                  </button>
                </form>
              @else
                <form method="post" action="{{ route('seminars.register', $seminar) }}">
                  @csrf
                  <button type="submit" class="btn-primary-custom w-100" style="padding:.8rem;font-size:.95rem">
                    <i class="bi bi-ticket-perforated me-1"></i>Đăng ký tham dự ngay
                  </button>
                </form>
                <div class="text-center mt-2" style="font-size:.75rem;color:var(--text-muted)">
                  <i class="bi bi-shield-check text-success me-1"></i>Miễn phí · Xác nhận trực tuyến
                </div>
              @endif
            @else
              <div class="p-3 text-center" style="background:var(--paper);color:var(--text-secondary);border:1px solid var(--border);border-radius:var(--radius-sm);font-weight:600;font-size:.85rem">
                <i class="bi bi-lock-fill me-1"></i>Buổi seminar này hiện đã đóng đăng ký.
              </div>
            @endif
          @else
            <a href="{{ route('login') }}" class="btn-primary-custom w-100 d-block text-center text-decoration-none" style="padding:.8rem;font-size:.95rem">
              <i class="bi bi-box-arrow-in-right me-1"></i>Đăng nhập để giữ chỗ
            </a>
            <div class="text-center mt-2" style="font-size:.78rem;color:var(--text-muted)">
              Chưa có tài khoản? <a href="{{ route('register') }}" style="color:var(--primary);font-weight:700;text-decoration:none">Tạo tài khoản ngay</a>
            </div>
          @endauth
        </div>
      </div>
    </div>

