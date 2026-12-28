  {{-- ─── Tổng quan đánh giá sau seminar & Hỏi đáp dành cho Ban tổ chức ─── --}}
  <div class="row g-4 mt-1">
    <div class="col-lg-6">
      <div class="panel h-100">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 style="font-weight:800;font-size:.98rem;margin:0">
            <i class="bi bi-star-fill text-warning me-2"></i>Đánh giá từ người tham dự ({{ $seminar->feedbacks_count ?? $seminar->feedbacks->count() }})
          </h5>
          @if(($seminar->feedbacks_count ?? $seminar->feedbacks->count()) > 0)
            <span class="badge font-mono-tech" style="background:var(--yellow-soft);color:var(--orange);font-size:.8rem;font-weight:800">
              ★ {{ $seminar->averageRating() }} / 5.0
            </span>
          @endif
        </div>
        @forelse($seminar->feedbacks as $fb)
          <div class="p-2 px-3 mb-2" style="background:var(--paper);border-radius:10px;border:1px solid var(--border);font-size:.84rem">
            <div class="d-flex justify-content-between align-items-center">
              <strong>{{ $fb->user->name ?? 'Người tham dự' }}</strong>
              <span style="color:#f59e0b;font-size:.8rem">{{ str_repeat('★', $fb->rating) }}</span>
            </div>
            @if($fb->comment)
              <div class="mt-1" style="color:var(--text-secondary)">{{ $fb->comment }}</div>
            @endif
          </div>
        @empty
          <p class="small text-muted mb-0">Chưa có đánh giá nào được gửi sau buổi seminar.</p>
        @endforelse
      </div>
    </div>

    <div class="col-lg-6">
      <div class="panel h-100">
        <h5 style="font-weight:800;font-size:.98rem;margin-bottom:1rem">
          <i class="bi bi-chat-dots-fill text-primary me-2"></i>Câu hỏi Q&amp;A cho Diễn giả ({{ $seminar->questions_count ?? $seminar->questions->count() }})
        </h5>
        @forelse($seminar->questions as $q)
          <div class="p-2 px-3 mb-2" style="background:var(--paper);border-radius:10px;border:1px solid var(--border);font-size:.84rem">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <span class="text-muted" style="font-size:.75rem"><strong>{{ $q->user->name ?? 'Sinh viên' }}</strong> · {{ $q->created_at->format('H:i d/m') }}</span>
              <div class="d-inline-flex align-items-center gap-1">
                <span class="badge font-mono-tech" style="background:var(--blue-soft);color:var(--primary);font-size:.7rem">▲ {{ $q->upvotes }}</span>
                <form method="post" action="{{ route('seminars.questions.destroy', [$seminar, $q]) }}" onsubmit="return confirm('Xóa câu hỏi này?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-link text-danger p-0 ms-1" style="font-size:.76rem" title="Xóa câu hỏi">
                    <i class="bi bi-trash3"></i>
                  </button>
                </form>
              </div>
            </div>
            <div class="fw-bold">{{ $q->question }}</div>
            @if($q->answer)
              <div class="mt-2 p-2" style="background:var(--surface);border-left:3px solid var(--success);border-radius:6px;font-size:.8rem">
                <strong class="text-success">Phản hồi:</strong> {{ $q->answer }}
              </div>
            @else
              <form method="post" action="{{ route('seminars.questions.answer', [$seminar, $q]) }}" class="d-flex gap-2 mt-2">
                @csrf
                <input type="text" name="answer" required placeholder="Nhập phản hồi cho sinh viên..." class="form-control form-control-sm">
                <button type="submit" class="btn btn-sm btn-outline-success text-nowrap">Trả lời</button>
              </form>
            @endif
          </div>
        @empty
          <p class="small text-muted mb-0">Chưa có câu hỏi Q&amp;A nào cho buổi seminar này.</p>
        @endforelse
      </div>
    </div>
  </div>

