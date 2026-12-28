{{-- ─── Không gian chính khi đã đăng nhập: Thẻ sự kiện sắp diễn ra nổi bật ─── --}}
@if($showHeroSpotlight ?? false)
<section class="auth-home-spotlight">
  <div class="container position-relative" style="z-index:2">
      @if($nextSeminar && $featuredMeta)
        @php
          $spotUsed = $nextSeminar->registrations_count ?? 0;
          $spotPct = min(100, (int) round(($spotUsed / max(1, $nextSeminar->capacity)) * 100));
          $spotBarClass = $spotPct >= 90 ? 'full' : ($spotPct >= 70 ? 'nearly-full' : '');
          $spotExcerpt = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $nextSeminar->description))), 145);
        @endphp
        <div class="apple-featured-card hero-fade" style="--d:.48s">
          <div class="apple-featured-topbar">
            <span class="apple-featured-kicker">
              <span class="apple-featured-kicker-icon"><i class="bi bi-calendar2-event-fill"></i></span>
              <span>{{ $featuredMeta['mode'] === 'ongoing' ? 'Sự kiện đang diễn ra' : 'Sự kiện sắp diễn ra' }}</span>
            </span>
            <a href="#seminar-list" class="apple-featured-more-link">
              <span>Xem tất cả {{ $heroStats['upcoming'] }} sự kiện</span>
              <i class="bi bi-arrow-down-short" style="font-size:1rem"></i>
            </a>
          </div>
          <div class="row g-4 align-items-center">
            <div class="col-lg-7">
              <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <span class="apple-featured-pill">
                  <span class="apple-eyebrow-dot" style="width:6px;height:6px" aria-hidden="true"></span>
                  <span>{{ $featuredMeta['badge'] }}</span>
                </span>
                <span class="apple-featured-pill apple-featured-pill-muted">
                  <i class="bi bi-bookmark-fill"></i>
                  <span>{{ $nextSeminar->category->name ?? 'Chuyên đề' }}</span>
                </span>
                <span class="apple-featured-pill apple-featured-pill-drl font-mono-tech">
                  <i class="bi bi-award-fill"></i>+{{ $nextSeminar->training_points ?? 3 }} ĐRL
                </span>
                @if($nextSeminar->meeting_url)
                  <span class="apple-featured-pill apple-featured-pill-hybrid">
                    <i class="bi bi-camera-video-fill"></i>Trực tuyến
                  </span>
                @endif
              </div>

              <h2 class="apple-featured-title">
                <a href="{{ route('seminars.show', $nextSeminar) }}">{{ $nextSeminar->title }}</a>
              </h2>

              @if($spotExcerpt !== '')
                <p class="apple-featured-desc">{{ $spotExcerpt }}</p>
              @endif

              <div class="apple-featured-meta-grid">
                <div class="apple-featured-meta-item">
                  <span class="apple-featured-meta-icon"><i class="bi bi-person-badge-fill"></i></span>
                  <div class="min-w-0">
                    <div class="apple-featured-meta-lbl">Diễn giả</div>
                    <div class="apple-featured-meta-val text-truncate">{{ $nextSeminar->speaker }}</div>
                  </div>
                </div>
                <div class="apple-featured-meta-item">
                  <span class="apple-featured-meta-icon is-indigo"><i class="bi bi-calendar-event-fill"></i></span>
                  <div class="min-w-0">
                    <div class="apple-featured-meta-lbl">{{ $featuredMeta['mode'] === 'registering' ? 'Hạn đăng ký' : 'Thời gian' }}</div>
                    <div class="apple-featured-meta-val text-truncate">
                      {{ $featuredMeta['mode'] === 'registering' ? $nextSeminar->register_until->format('H:i · d/m/Y') : $nextSeminar->starts_at->format('H:i · d/m/Y') }}
                    </div>
                  </div>
                </div>
                <div class="apple-featured-meta-item">
                  <span class="apple-featured-meta-icon is-teal"><i class="bi bi-geo-alt-fill"></i></span>
                  <div class="min-w-0">
                    <div class="apple-featured-meta-lbl">Địa điểm</div>
                    <div class="apple-featured-meta-val text-truncate">{{ $nextSeminar->location }}</div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-lg-5">
              <div class="apple-featured-side">
                <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                  <span class="apple-featured-cd-title">
                    <i class="bi bi-hourglass-split text-primary me-1"></i>{{ $featuredMeta['countdown_label'] }}
                  </span>
                  <span class="apple-featured-cd-date font-mono-tech">{{ $featuredMeta['target']->format('H:i · d/m') }}</span>
                </div>

                <div class="apple-cd-grid" id="heroSpotCountdown" data-target="{{ $featuredMeta['target']->toIso8601String() }}" data-ended-label="{{ $featuredMeta['ended_label'] }}">
                  <div class="apple-cd-cell">
                    <div class="apple-cd-val" id="spotDays">--</div>
                    <div class="apple-cd-lbl">Ngày</div>
                  </div>
                  <div class="apple-cd-cell">
                    <div class="apple-cd-val" id="spotHours">--</div>
                    <div class="apple-cd-lbl">Giờ</div>
                  </div>
                  <div class="apple-cd-cell">
                    <div class="apple-cd-val" id="spotMins">--</div>
                    <div class="apple-cd-lbl">Phút</div>
                  </div>
                  <div class="apple-cd-cell">
                    <div class="apple-cd-val" id="spotSecs">--</div>
                    <div class="apple-cd-lbl">Giây</div>
                  </div>
                </div>

                <div class="mt-3">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="capacity-text tabular-nums">
                      Còn <strong>{{ $nextSeminar->seats_left }}</strong> / {{ $nextSeminar->capacity }} chỗ trống
                    </span>
                    <span class="tabular-nums" style="font-size:.73rem;font-weight:700;color:var(--text-muted)">{{ $spotPct }}% đã đặt</span>
                  </div>
                  <div class="capacity-bar">
                    <div class="capacity-bar-fill {{ $spotBarClass }}" style="width:{{ $spotPct }}%"></div>
                  </div>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2 mt-3 pt-1">
                  @php
                    $featuredUserReg = $myRegsMap->get($nextSeminar->id);
                  @endphp
                  <a href="{{ route('seminars.show', $nextSeminar) }}" class="apple-btn-primary flex-grow-1 js-ripple" style="padding:.68rem 1.2rem;font-size:.88rem">
                    @if($featuredUserReg?->isCheckedIn())
                      <i class="bi bi-patch-check-fill"></i>
                      <span>Đã điểm danh · Xem chi tiết</span>
                    @elseif($featuredUserReg)
                      <i class="bi bi-qr-code"></i>
                      <span>Đã đăng ký · Xem vé QR</span>
                    @else
                      <span>{{ $nextSeminar->isFull() ? 'Đăng ký danh sách chờ' : 'Xem chi tiết & Giữ chỗ' }}</span>
                      <i class="bi bi-arrow-right"></i>
                    @endif
                  </a>
                  <a href="{{ route('seminars.calendar', $nextSeminar) }}" class="apple-btn-secondary js-ripple" style="padding:.66rem 1rem;font-size:.84rem" title="Tải tệp lịch .ics về điện thoại / máy tính">
                    <i class="bi bi-calendar-plus"></i>
                    <span>Lưu lịch</span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      @else
        {{-- Thẻ dự phòng Tầng 3: Luôn giữ phần đầu trang giàu thông tin khi chưa có seminar đang mở --}}
        <div class="apple-featured-card hero-fade" style="--d:.48s">
          <div class="apple-featured-topbar">
            <span class="apple-featured-kicker">
              <span class="apple-featured-kicker-icon"><i class="bi bi-calendar2-event-fill"></i></span>
              <span>Sự kiện sắp diễn ra</span>
            </span>
            <a href="{{ route('seminars.index', ['status' => 'ended']) }}" class="apple-featured-more-link">
              <span>Xem lịch sử sự kiện</span>
              <i class="bi bi-chevron-right" style="font-size:.72rem"></i>
            </a>
          </div>
          <div class="row g-4 align-items-center">
            <div class="col-lg-7">
              <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <span class="apple-featured-pill">
                  <i class="bi bi-mortarboard-fill"></i>
                  <span>Cổng Hội thảo Học thuật · Khoa CNTT</span>
                </span>
                <span class="apple-featured-pill apple-featured-pill-muted">
                  <i class="bi bi-calendar-check"></i>
                  <span>Đang cập nhật lịch mới</span>
                </span>
              </div>
              <h2 class="apple-featured-title">Lịch chuyên đề đợt tiếp theo đang được Khoa CNTT chuẩn bị</h2>
              <p class="apple-featured-desc mb-0">
                Trong thời gian chờ mở đăng ký các buổi seminar mới, sinh viên có thể xem lại tài liệu các chuyên đề đã tổ chức, kiểm tra điểm rèn luyện tích lũy hoặc xác thực Giấy chứng nhận điện tử.
              </p>
            </div>
            <div class="col-lg-5">
              <div class="apple-featured-side">
                <div class="d-flex flex-column gap-2 mb-3">
                  <div class="apple-featured-fallback-item">
                    <i class="bi bi-qr-code-scan text-primary"></i>
                    <span>Đăng ký tham dự trực tuyến &amp; điểm danh bằng mã QR</span>
                  </div>
                  <div class="apple-featured-fallback-item">
                    <i class="bi bi-award-fill" style="color:var(--accent)"></i>
                    <span>Tự động cộng Điểm rèn luyện TVU vào hồ sơ</span>
                  </div>
                  <div class="apple-featured-fallback-item">
                    <i class="bi bi-patch-check-fill" style="color:var(--success)"></i>
                    <span>Xuất Giấy chứng nhận PDF kèm mã tra cứu CERT</span>
                  </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                  <a href="{{ route('seminars.index', ['status' => 'ended']) }}" class="apple-btn-primary flex-grow-1 js-ripple" style="padding:.64rem 1.1rem;font-size:.86rem">
                    <span>Xem seminar đã tổ chức</span>
                    <i class="bi bi-arrow-right"></i>
                  </a>
                  <a href="{{ route('seminars.verify-certificate') }}" class="apple-btn-secondary js-ripple" style="padding:.62rem 1rem;font-size:.84rem">
                    <i class="bi bi-patch-check"></i>
                    <span>Tra cứu CERT</span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      @endif
  </div>
</section>
@endif

