      {{-- ─── Khu vực hỏi đáp Q&A trực tiếp ─── --}}
      <div class="panel mb-4">
        <h5 style="font-weight:800;font-size:1rem;margin-bottom:1rem;display:flex;align-items:center;gap:.5rem">
          <i class="bi bi-question-circle-fill text-primary"></i>Hỏi đáp trực tiếp cùng Diễn giả ({{ $seminar->questions_count ?? $seminar->questions->count() }})
        </h5>

        @auth
          <form method="post" action="{{ route('seminars.questions.store', $seminar) }}" class="d-flex gap-2 mb-3">
            @csrf
            <input type="text" name="question" required placeholder="Đặt câu hỏi cho diễn giả tại đây..." class="form-control form-control-sm" style="border-color:var(--border)">
            <button type="submit" class="btn btn-sm btn-primary-custom text-nowrap">
              <i class="bi bi-send me-1"></i>Đặt câu hỏi
            </button>
          </form>
        @endauth

        @forelse($seminar->questions as $q)
          <div class="p-3 mb-2" style="background:var(--paper);border-radius:10px;border:1px solid var(--border)">
            <div class="d-flex justify-content-between align-items-start gap-2">
              <div>
                <div style="font-size:.78rem;color:var(--text-muted)">
                  <strong>{{ $q->user->name ?? 'Sinh viên' }}</strong> · {{ $q->created_at->format('H:i d/m/Y') }}
                </div>
                <div style="font-weight:700;font-size:.9rem;margin-top:.2rem">{{ $q->question }}</div>
              </div>
              @auth
                @php
                  $hasUpvoted = \Illuminate\Support\Facades\Cache::has("seminar_question_upvote:{$q->id}:".auth()->id());
                  $canDeleteQuestion = auth()->user()->canCheckIn() || $q->user_id === auth()->id();
                @endphp
                <div class="d-inline-flex align-items-center gap-1">
                  <form method="post" action="{{ route('seminars.questions.upvote', [$seminar, $q]) }}">
                    @csrf
                    <button type="submit" class="btn btn-sm {{ $hasUpvoted ? 'btn-primary' : 'btn-outline-secondary' }} py-0 px-2" style="border-radius:99px;font-size:.75rem" @disabled($hasUpvoted) title="{{ $hasUpvoted ? 'Bạn đã bình chọn câu hỏi này' : 'Bình chọn câu hỏi' }}">
                      <i class="bi bi-hand-thumbs-up-fill {{ $hasUpvoted ? 'text-white' : 'text-primary' }} me-1"></i>{{ $q->upvotes }}
                    </button>
                  </form>
                  @if($canDeleteQuestion)
                    <form method="post" action="{{ route('seminars.questions.destroy', [$seminar, $q]) }}" onsubmit="return confirm('Xóa câu hỏi này?')">
                      @csrf @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2" style="border-radius:99px;font-size:.74rem" title="Xóa câu hỏi">
                        <i class="bi bi-trash3"></i>
                      </button>
                    </form>
                  @endif
                </div>
              @endauth
            </div>

            @if($q->answer)
              <div class="mt-2 p-2 ps-3" style="background:var(--surface);border-left:3px solid var(--success);border-radius:6px;font-size:.85rem">
                <strong class="text-success"><i class="bi bi-check2-circle me-1"></i>Phản hồi từ Diễn giả / BTC:</strong>
                <div class="mt-1">{{ $q->answer }}</div>
              </div>
            @elseif(auth()->user()?->canCheckIn())
              <form method="post" action="{{ route('seminars.questions.answer', [$seminar, $q]) }}" class="d-flex gap-2 mt-2">
                @csrf
                <input type="text" name="answer" required placeholder="Nhập câu trả lời của diễn giả/BTC..." class="form-control form-control-sm" style="border-color:var(--border)">
                <button type="submit" class="btn btn-sm btn-outline-success text-nowrap">Trả lời</button>
              </form>
            @endif
          </div>
        @empty
          <p class="small text-muted mb-0">Chưa có câu hỏi nào. Hãy là người đầu tiên đặt câu hỏi cho diễn giả!</p>
        @endforelse
      </div>

