      @php
        $pct = min(100, round(($s->registrations_count / max(1, $s->capacity)) * 100));
        $barClass = $pct >= 90 ? 'full' : ($pct >= 70 ? 'nearly-full' : '');
        $weekday = $weekdays[$s->starts_at->dayOfWeek] ?? '';
        $catNameLower = mb_strtolower($s->category->name ?? '');
        if (str_contains($catNameLower, 'trí tuệ') || str_contains($catNameLower, 'ai')) {
          $coverTheme = 'cover-theme-ai';
          $coverIcon = 'bi-cpu';
        } elseif (str_contains($catNameLower, 'an toàn') || str_contains($catNameLower, 'bảo mật')) {
          $coverTheme = 'cover-theme-sec';
          $coverIcon = 'bi-shield-lock';
        } elseif (str_contains($catNameLower, 'khởi nghiệp') || str_contains($catNameLower, 'startup')) {
          $coverTheme = 'cover-theme-biz';
          $coverIcon = 'bi-rocket-takeoff';
        } elseif (str_contains($catNameLower, 'nghiên cứu') || str_contains($catNameLower, 'khoa học')) {
          $coverTheme = 'cover-theme-res';
          $coverIcon = 'bi-journal-richtext';
        } else {
          $coverTheme = 'cover-theme-it';
          $coverIcon = 'bi-code-square';
        }
      @endphp
      <div class="col-md-6 col-xl-4 seminar-card-col reveal-stagger" style="--stagger-d:{{ ($loop->index % 3) * 85 }}ms">
        <div class="seminar-card js-tilt-glass">
          {{-- Ảnh bìa / Nền trực quan theo chủ đề --}}
          <a href="{{ route('seminars.show', $s) }}" class="seminar-cover {{ $coverTheme }} text-decoration-none">
            @if($s->banner_path)
              <img src="{{ asset('storage/' . $s->banner_path) }}" alt="{{ $s->title }}" class="seminar-cover-img" loading="lazy">
              <span class="seminar-cover-scrim"></span>
            @else
              <i class="bi {{ $coverIcon }} seminar-cover-watermark" aria-hidden="true"></i>
            @endif

            <div class="seminar-cover-top">
              <span class="cover-glass-pill">
                <i class="bi bi-bookmark-fill text-warning"></i>{{ $s->category->name ?? 'Chuyên đề' }}
              </span>

              @if($s->status === 'cancelled')
                <span class="cover-status-pill is-cancelled"><i class="bi bi-x-circle-fill"></i>Đã hủy</span>
              @elseif($s->isHappening())
                <span class="cover-status-pill is-live"><span class="live-dot"></span>Đang diễn ra</span>
              @elseif($s->isEnded())
                <span class="cover-status-pill is-muted">Đã kết thúc</span>
              @elseif($s->isFull())
                <span class="cover-status-pill is-full"><i class="bi bi-hourglass-split"></i>Hết chỗ</span>
              @elseif($s->isOpen())
                <span class="cover-status-pill is-open"><span class="live-dot"></span>Đang mở</span>
              @else
                <span class="cover-status-pill is-muted"><i class="bi bi-lock-fill"></i>Đã chốt</span>
              @endif
            </div>

            <div class="seminar-cover-bottom">
              <span class="cover-date-chip">
                <i class="bi bi-calendar3 text-info"></i>
                <span>{{ $weekday }}, {{ $s->starts_at->format('d/m/Y · H:i') }}</span>
              </span>
              <span class="cover-drl-chip font-mono-tech" title="Điểm rèn luyện cộng thêm">
                <i class="bi bi-award-fill"></i>+{{ $s->training_points ?? 3 }} ĐRL
              </span>
            </div>
          </a>

          {{-- Phần thân thẻ thông thoáng toàn chiều rộng --}}
          @php
            $cardReg = $myRegsMap->get($s->id);
          @endphp
          <div class="seminar-card-body">
            <div class="seminar-card-main-info">
              @if($cardReg)
                <div class="mb-2">
                  @if($cardReg->isCheckedIn())
                    <span class="user-reg-pill is-attended"><i class="bi bi-patch-check-fill"></i>Bạn đã điểm danh</span>
                  @elseif($cardReg->isPendingApproval())
                    <span class="user-reg-pill is-pending"><i class="bi bi-hourglass-top"></i>Đang chờ duyệt</span>
                  @elseif($cardReg->isWaitlisted())
                    <span class="user-reg-pill is-waitlist"><i class="bi bi-hourglass-split"></i>Trong hàng chờ</span>
                  @else
                    <span class="user-reg-pill is-registered"><i class="bi bi-check-circle-fill"></i>Bạn đã đăng ký</span>
                  @endif
                </div>
              @endif
              <h5 style="margin-top:.1rem">
                <a href="{{ route('seminars.show', $s) }}" title="{{ $s->title }}">
                  {{ $s->title }}
                </a>
              </h5>

              <div class="seminar-card-meta">
                <div class="seminar-card-meta-row">
                  <span class="speaker-avatar-sm">{{ mb_substr($s->speaker, 0, 1) }}</span>
                  <div class="text-truncate">
                    <span class="fw-bold" style="color:var(--text)">{{ $s->speaker }}</span>
                  </div>
                </div>
                <div class="seminar-card-meta-row">
                  <span class="seminar-card-meta-icon" style="background:var(--orange-soft);color:var(--orange);width:28px;height:28px;border-radius:50%"><i class="bi bi-geo-alt-fill"></i></span>
                  <span class="text-truncate">{{ $s->location }}</span>
                  @if($s->meeting_url)
                    <span class="badge ms-auto" style="background:var(--info-soft);color:var(--info);font-size:.66rem;font-weight:700;border-radius:6px"><i class="bi bi-camera-video-fill me-1"></i>Trực tuyến</span>
                  @endif
                </div>
              </div>
            </div>

            <div class="seminar-card-footer">
              @if($s->status === 'cancelled')
                <span class="status-cancelled"><i class="bi bi-x-circle-fill me-1"></i>Buổi seminar đã bị hủy</span>
              @else
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <span class="capacity-text tabular-nums">
                    Chỗ trống: <strong>{{ $s->seats_left }}</strong> / {{ $s->capacity }}
                  </span>
                  <span class="tabular-nums" style="font-size:.73rem;font-weight:700;color:var(--text-muted)">{{ $pct }}% đã đặt</span>
                </div>
                <div class="capacity-bar">
                  <div class="capacity-bar-fill {{ $barClass }}" style="width:{{ $pct }}%"></div>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-2 pt-1 gap-2">
                  <span style="font-size:.74rem;color:var(--text-muted)">
                    <i class="bi bi-stopwatch me-1"></i>Hạn ĐK: {{ $s->register_until->format('d/m H:i') }}
                  </span>
                  <div class="d-inline-flex align-items-center gap-1">
                    <a href="{{ route('seminars.calendar', $s) }}" class="btn-card-ics" title="Tải lịch sự kiện (.ics)" aria-label="Tải lịch sự kiện {{ $s->title }}">
                      <i class="bi bi-calendar-plus"></i>
                    </a>
                    <a href="{{ route('seminars.show', $s) }}" class="btn-card-cta">
                      Xem chi tiết <i class="bi bi-arrow-right"></i>
                    </a>
                  </div>
                </div>
              @endif
            </div>
          </div>
        </div>
      </div>

