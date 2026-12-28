      {{-- ─── Khu vực đánh giá & khảo sát sau seminar ─── --}}
      <div class="panel mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
          <h5 style="font-weight:800;font-size:1rem;margin:0;display:flex;align-items:center;gap:.5rem">
            <i class="bi bi-chat-square-heart-fill text-warning"></i>Đánh giá & Khảo sát từ người tham dự ({{ $seminar->feedbacks_count ?? $seminar->feedbacks->count() }})
          </h5>
          @if(($seminar->feedbacks_count ?? $seminar->feedbacks->count()) > 0)
            <span class="badge" style="background:var(--yellow-soft);color:var(--yellow);font-size:.82rem;font-weight:800;padding:.35rem .75rem;border-radius:8px">
              ★ {{ $seminar->averageRating() }} / 5.0
            </span>
          @endif
        </div>

        @php
          $fbCollection = $seminar->feedbacks;
          $fbTotal = $fbCollection->count();
        @endphp
        @if($fbTotal > 0)
          <div class="rating-summary-box mb-3">
            <div class="row align-items-center g-3">
              <div class="col-sm-4 text-center border-sm-end" style="border-color:var(--border)">
                <div class="font-mono-tech" style="font-size:2.1rem;font-weight:900;line-height:1;color:var(--text)">{{ number_format($seminar->averageRating(), 1) }}</div>
                <div style="color:#f59e0b;font-size:.95rem;margin:.25rem 0">{{ str_repeat('★', (int) round($seminar->averageRating())) }}</div>
                <div style="font-size:.74rem;color:var(--text-muted);font-weight:600">{{ $fbTotal }} lượt phản hồi</div>
              </div>
              <div class="col-sm-8">
                @for($starLvl = 5; $starLvl >= 1; $starLvl--)
                  @php
                    $starCount = $fbCollection->where('rating', $starLvl)->count();
                    $starPct = round(($starCount / max(1, $fbTotal)) * 100);
                  @endphp
                  <div class="rating-bar-row">
                    <span class="font-mono-tech fw-bold" style="width:28px;color:var(--text-secondary)">{{ $starLvl }} ★</span>
                    <div class="rating-bar-track">
                      <div class="rating-bar-fill" style="width:{{ $starPct }}%"></div>
                    </div>
                    <span class="font-mono-tech text-end" style="width:32px;color:var(--text-muted)">{{ $starCount }}</span>
                  </div>
                @endfor
              </div>
            </div>
          </div>
        @endif

        @auth
          @if($joined && $registration && $registration->isCheckedIn())
            @php
              $selectedRating = (int) old('rating', $myFeedback->rating ?? 5);
            @endphp
            <form method="post" action="{{ route('seminars.feedback.store', $seminar) }}" class="p-3 mb-3" style="background:var(--paper);border-radius:var(--radius-sm);border:1px solid var(--border)">
              @csrf
              <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <div class="fw-bold" style="font-size:.88rem">
                  {{ isset($myFeedback) && $myFeedback ? 'Cập nhật đánh giá của bạn' : 'Gửi đánh giá & góp ý sau buổi seminar' }}
                </div>
                <div class="star-picker" aria-label="Chọn số sao đánh giá">
                  @for($star = 5; $star >= 1; $star--)
                    <input type="radio" id="starRate{{ $star }}" name="rating" value="{{ $star }}" @checked($selectedRating === $star) required>
                    <label for="starRate{{ $star }}" title="{{ $star }} sao"><i class="bi bi-star-fill"></i></label>
                  @endfor
                </div>
              </div>
              <div class="d-flex gap-2 flex-wrap flex-sm-nowrap">
                <input type="text" name="comment" value="{{ old('comment', $myFeedback->comment ?? '') }}" placeholder="Chia sẻ cảm nhận hoặc góp ý cho diễn giả & ban tổ chức..." class="form-control form-control-sm" style="border-color:var(--border)">
                <button type="submit" class="btn btn-sm btn-primary-custom text-nowrap">
                  <i class="bi bi-send-fill me-1"></i>Gửi đánh giá
                </button>
              </div>
            </form>
          @endif
        @endauth

        @forelse($seminar->feedbacks as $fb)
          <div class="p-3 mb-2" style="background:var(--paper);border-radius:10px;border:1px solid var(--border)">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <strong style="font-size:.85rem">{{ $fb->user->name ?? 'Người tham dự' }}</strong>
              <span style="color:var(--yellow);font-size:.82rem;font-weight:700">{{ str_repeat('★', $fb->rating) }}</span>
            </div>
            @if($fb->comment)
              <div style="font-size:.85rem;color:var(--text-secondary)">{{ $fb->comment }}</div>
            @endif
          </div>
        @empty
          <p class="small text-muted mb-0">Chưa có đánh giá nào cho buổi seminar này.</p>
        @endforelse
      </div>

