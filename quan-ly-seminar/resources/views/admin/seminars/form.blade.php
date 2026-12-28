@extends('layouts.app')
@section('title', $seminar->exists ? 'Sửa seminar: ' . $seminar->title : 'Đăng seminar mới')
@section('content')
<div class="container py-4" style="max-width: 900px;">
  {{-- Đường dẫn điều hướng (Breadcrumb) --}}
  <nav class="mb-3">
    <a href="{{ route('admin.seminars.index') }}" class="text-decoration-none" style="font-size:.85rem;color:var(--text-secondary)">
      <i class="bi bi-arrow-left me-1"></i> Quay lại danh sách quản lý
    </a>
  </nav>

  {{-- Tiêu đề trang --}}
  <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <div class="d-flex align-items-center gap-3">
      <div style="width:50px;height:50px;background:var(--primary-gradient);border-radius:14px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.4rem;box-shadow:0 6px 18px var(--primary-glow)">
        <i class="bi {{ $seminar->exists ? 'bi-pencil-square' : 'bi-calendar-plus' }}"></i>
      </div>
      <div>
        <h3 style="font-weight:800;letter-spacing:-.02em;margin-bottom:.15rem">
          {{ $seminar->exists ? 'Chỉnh sửa seminar' : 'Đăng seminar mới' }}
        </h3>
        <p style="color:var(--text-secondary);font-size:.85rem;margin:0">
          {{ $seminar->exists ? 'Cập nhật nội dung, lịch trình hoặc số lượng người tham dự' : 'Điền thông tin chi tiết để công bố buổi seminar tới sinh viên & giảng viên' }}
        </p>
      </div>
    </div>
    @if($seminar->exists)
      <a href="{{ route('admin.seminars.show', $seminar) }}" class="btn btn-sm btn-glass" style="padding:.5rem 1rem;font-weight:700;font-size:.82rem">
        <i class="bi bi-people me-1"></i> Xem {{ $seminar->registrations_count ?? $seminar->registrations()->count() }} người đăng ký
      </a>
    @endif
  </div>

  <form method="post" enctype="multipart/form-data" action="{{ $seminar->exists ? route('admin.seminars.update', $seminar) : route('admin.seminars.store') }}">
    @csrf
    @if($seminar->exists)
      @method('PUT')
    @endif

    {{-- Phần 1: Thông tin cơ bản --}}
    <div class="panel mb-4">
      <div class="d-flex align-items-center gap-2 mb-3 pb-2" style="border-bottom: 1px solid var(--border)">
        <span style="width:26px;height:26px;background:var(--blue-soft);color:var(--primary);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:.8rem;font-weight:700">1</span>
        <h5 style="font-weight:700;font-size:1rem;margin:0">Thông tin cơ bản</h5>
      </div>

      <div class="row g-3">
        <div class="col-12">
          <label class="form-label" style="font-size:.8rem;font-weight:600">Tên buổi seminar <span class="text-danger">*</span></label>
          <div class="input-group">
            <span class="input-group-text" style="background:var(--paper);border-color:var(--border);color:var(--text-muted)"><i class="bi bi-type-h1"></i></span>
            <input type="text" name="title" value="{{ old('title', $seminar->title) }}" placeholder="Ví dụ: Ứng dụng trí tuệ nhân tạo trong phát triển phần mềm" class="form-control @error('title') is-invalid @enderror" style="border-color:var(--border)">
            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>

        <div class="col-md-6">
          <label class="form-label" style="font-size:.8rem;font-weight:600">Diễn giả / Báo cáo viên <span class="text-danger">*</span></label>
          <div class="input-group">
            <span class="input-group-text" style="background:var(--paper);border-color:var(--border);color:var(--text-muted)"><i class="bi bi-person-badge"></i></span>
            <input type="text" name="speaker" value="{{ old('speaker', $seminar->speaker) }}" placeholder="Ví dụ: TS. Nguyễn Văn A" class="form-control @error('speaker') is-invalid @enderror" style="border-color:var(--border)">
            @error('speaker')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>

        <div class="col-12">
          <label class="form-label" style="font-size:.8rem;font-weight:600">Tiểu sử / Học vị & Đơn vị công tác của Diễn giả</label>
          <input type="text" name="speaker_bio" value="{{ old('speaker_bio', $seminar->speaker_bio) }}" placeholder="Ví dụ: Giảng viên Bộ môn Công nghệ Phần mềm · 10 năm kinh nghiệm kiến trúc hệ thống phân tán" class="form-control @error('speaker_bio') is-invalid @enderror" style="border-color:var(--border)">
          @error('speaker_bio')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
          <label class="form-label" style="font-size:.8rem;font-weight:600">Chủ đề chuyên môn</label>
          <div class="input-group">
            <span class="input-group-text" style="background:var(--paper);border-color:var(--border);color:var(--text-muted)"><i class="bi bi-tag"></i></span>
            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" style="border-color:var(--border)">
              <option value="">Chưa phân loại</option>
              @foreach($categories as $c)
                <option value="{{ $c->id }}" @selected(old('category_id', $seminar->category_id) == $c->id)>{{ $c->name }}</option>
              @endforeach
            </select>
            @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          @if(auth()->user()->isAdmin())
            <div class="form-text" style="font-size:.72rem">
              Cần thêm chủ đề mới? <a href="{{ route('admin.categories.index') }}" target="_blank">Quản lý danh sách chủ đề</a>
            </div>
          @endif
        </div>

        <div class="col-md-6">
          <label class="form-label" style="font-size:.8rem;font-weight:600">Địa điểm tổ chức <span class="text-danger">*</span></label>
          <div class="input-group">
            <span class="input-group-text" style="background:var(--paper);border-color:var(--border);color:var(--text-muted)"><i class="bi bi-geo-alt"></i></span>
            <input type="text" name="location" value="{{ old('location', $seminar->location) }}" placeholder="Ví dụ: Hội trường C7 hoặc Phòng B1.201" class="form-control @error('location') is-invalid @enderror" style="border-color:var(--border)">
            @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>

        <div class="col-md-6">
          <label class="form-label" style="font-size:.8rem;font-weight:600">Link tham dự trực tuyến (Zoom / Google Meet / Teams)</label>
          <div class="input-group">
            <span class="input-group-text" style="background:var(--paper);border-color:var(--border);color:var(--text-muted)"><i class="bi bi-camera-video"></i></span>
            <input type="url" name="meeting_url" value="{{ old('meeting_url', $seminar->meeting_url) }}" placeholder="https://meet.google.com/..." class="form-control @error('meeting_url') is-invalid @enderror" style="border-color:var(--border)">
            @error('meeting_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>

        <div class="col-md-6">
          <label class="form-label" style="font-size:.8rem;font-weight:600">Ảnh bìa / Banner sự kiện (JPG, PNG)</label>
          <input type="file" name="banner" id="bannerFileInput" accept="image/*" class="form-control @error('banner') is-invalid @enderror" style="border-color:var(--border)">
          @error('banner')<div class="invalid-feedback">{{ $message }}</div>@enderror
          <div id="bannerPreviewWrap" class="mt-2 {{ $seminar->banner_path ? '' : 'd-none' }}" style="border-radius:10px;overflow:hidden;border:1px solid var(--border);max-height:110px">
            <img id="bannerPreviewImg" src="{{ $seminar->banner_path ? asset('storage/' . $seminar->banner_path) : '' }}" alt="Banner preview" class="w-100" style="height:110px;object-fit:cover">
          </div>
          @if($seminar->exists && $seminar->banner_path)
            <div class="form-check mt-1">
              <input class="form-check-input" type="checkbox" name="remove_banner" value="1" id="removeBannerCheck">
              <label class="form-check-label text-danger" for="removeBannerCheck" style="font-size:.76rem">
                Gỡ ảnh bìa hiện tại
              </label>
            </div>
          @endif
        </div>

        <div class="col-md-6">
          <label class="form-label" style="font-size:.8rem;font-weight:600">Tài liệu / Slide đính kèm (PDF, PPTX, ZIP...)</label>
          <input type="file" name="attachment" class="form-control @error('attachment') is-invalid @enderror" style="border-color:var(--border)">
          @error('attachment')<div class="invalid-feedback">{{ $message }}</div>@enderror
          @if($seminar->attachment_path)
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-1">
              <div class="form-text text-primary m-0"><i class="bi bi-paperclip me-1"></i>Đang đính kèm: {{ $seminar->attachment_name ?? basename($seminar->attachment_path) }}</div>
              @if($seminar->exists)
                <div class="form-check m-0">
                  <input class="form-check-input" type="checkbox" name="remove_attachment" value="1" id="removeAttachmentCheck">
                  <label class="form-check-label text-danger" for="removeAttachmentCheck" style="font-size:.76rem">
                    Gỡ tài liệu này
                  </label>
                </div>
              @endif
            </div>
          @endif
        </div>
      </div>
    </div>

    {{-- Phần 2: Thời gian, số lượng & trạng thái --}}
    <div class="panel mb-4">
      <div class="d-flex align-items-center gap-2 mb-3 pb-2" style="border-bottom: 1px solid var(--border)">
        <span style="width:26px;height:26px;background:var(--blue-soft);color:var(--primary);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:.8rem;font-weight:700">2</span>
        <h5 style="font-weight:700;font-size:1rem;margin:0">Thời gian, Quy mô & Trạng thái</h5>
      </div>

      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label" style="font-size:.8rem;font-weight:600">Thời gian bắt đầu <span class="text-danger">*</span></label>
          <div class="input-group">
            <span class="input-group-text" style="background:var(--paper);border-color:var(--border);color:var(--text-muted)"><i class="bi bi-calendar-event"></i></span>
            <input type="datetime-local" name="starts_at" id="startsAtInput" value="{{ old('starts_at', optional($seminar->starts_at)->format('Y-m-d\TH:i')) }}" class="form-control @error('starts_at') is-invalid @enderror" style="border-color:var(--border)">
            @error('starts_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>

        <div class="col-md-4">
          <label class="form-label" style="font-size:.8rem;font-weight:600">Thời gian kết thúc <span class="text-danger">*</span></label>
          <div class="input-group">
            <span class="input-group-text" style="background:var(--paper);border-color:var(--border);color:var(--text-muted)"><i class="bi bi-calendar-check"></i></span>
            <input type="datetime-local" name="ends_at" id="endsAtInput" value="{{ old('ends_at', optional($seminar->ends_at)->format('Y-m-d\TH:i')) }}" class="form-control @error('ends_at') is-invalid @enderror" style="border-color:var(--border)">
            @error('ends_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="d-flex gap-1 mt-1 flex-wrap">
            <button type="button" class="btn btn-sm py-0 px-2 js-duration-chip" data-mins="90" style="font-size:.68rem;background:var(--paper);border:1px solid var(--border);color:var(--text-secondary);border-radius:6px">+90p</button>
            <button type="button" class="btn btn-sm py-0 px-2 js-duration-chip" data-mins="120" style="font-size:.68rem;background:var(--paper);border:1px solid var(--border);color:var(--text-secondary);border-radius:6px">+2 giờ</button>
            <button type="button" class="btn btn-sm py-0 px-2 js-duration-chip" data-mins="180" style="font-size:.68rem;background:var(--paper);border:1px solid var(--border);color:var(--text-secondary);border-radius:6px">+3 giờ</button>
          </div>
        </div>

        <div class="col-md-4">
          <label class="form-label" style="font-size:.8rem;font-weight:600">Hạn chót đăng ký <span class="text-danger">*</span></label>
          <div class="input-group">
            <span class="input-group-text" style="background:var(--paper);border-color:var(--border);color:var(--text-muted)"><i class="bi bi-stopwatch"></i></span>
            <input type="datetime-local" name="register_until" id="registerUntilInput" value="{{ old('register_until', optional($seminar->register_until)->format('Y-m-d\TH:i')) }}" class="form-control @error('register_until') is-invalid @enderror" style="border-color:var(--border)">
            @error('register_until')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="d-flex gap-1 mt-1 flex-wrap">
            <button type="button" class="btn btn-sm py-0 px-2 js-deadline-chip" data-hours="2" style="font-size:.68rem;background:var(--paper);border:1px solid var(--border);color:var(--text-secondary);border-radius:6px">Trước giờ mở 2h</button>
            <button type="button" class="btn btn-sm py-0 px-2 js-deadline-chip" data-hours="24" style="font-size:.68rem;background:var(--paper);border:1px solid var(--border);color:var(--text-secondary);border-radius:6px">Trước 1 ngày</button>
          </div>
        </div>

        @php
          $activeRegistrationsCount = $seminar->exists
            ? ($seminar->active_registrations_count ?? $seminar->activeRegistrations()->count())
            : 0;
        @endphp
        <div class="col-md-6">
          <label class="form-label" style="font-size:.8rem;font-weight:600">Số lượng chỗ tối đa <span class="text-danger">*</span></label>
          <div class="input-group">
            <span class="input-group-text" style="background:var(--paper);border-color:var(--border);color:var(--text-muted)"><i class="bi bi-people"></i></span>
            <input type="number" name="capacity" min="{{ $seminar->exists ? max(1, $activeRegistrationsCount) : 1 }}" max="5000" value="{{ old('capacity', $seminar->capacity ?? 50) }}" class="form-control @error('capacity') is-invalid @enderror" style="border-color:var(--border)">
            @error('capacity')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          @if($seminar->exists)
            <div class="form-text" style="font-size:.72rem;color:var(--text-muted)">Hiện đã có {{ $activeRegistrationsCount }} người đăng ký chính thức, không thể giảm nhỏ hơn số này.</div>
          @endif
        </div>

        <div class="col-md-6">
          <label class="form-label" style="font-size:.8rem;font-weight:600">Trạng thái đăng ký <span class="text-danger">*</span></label>
          <div class="input-group">
            <span class="input-group-text" style="background:var(--paper);border-color:var(--border);color:var(--text-muted)"><i class="bi bi-toggle-on"></i></span>
            <select name="status" class="form-select @error('status') is-invalid @enderror" style="border-color:var(--border)">
              <option value="open" @selected(old('status', $seminar->status) === 'open')>Đã công bố (Đang mở cho đăng ký)</option>
              <option value="draft" @selected(old('status', $seminar->status) === 'draft')>Bản nháp (Chưa công bố)</option>
              <option value="cancelled" @selected(old('status', $seminar->status) === 'cancelled')>Đã hủy buổi seminar này</option>
            </select>
            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>

        <div class="col-md-4">
          <label class="form-label" style="font-size:.8rem;font-weight:600">Điểm rèn luyện cộng thêm</label>
          <input type="number" name="training_points" min="0" max="100" value="{{ old('training_points', $seminar->training_points ?? 3) }}" class="form-control @error('training_points') is-invalid @enderror" style="border-color:var(--border)">
          @error('training_points')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
          <label class="form-label" style="font-size:.8rem;font-weight:600">Giới hạn khóa / mã SV (cách nhau dấu phẩy)</label>
          <input type="text" name="target_cohort" value="{{ old('target_cohort', $seminar->target_cohort) }}" placeholder="Để trống = Tất cả (VD: 110124, B20)" class="form-control @error('target_cohort') is-invalid @enderror" style="border-color:var(--border)">
          @error('target_cohort')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4 d-flex align-items-end">
          <div class="form-check p-2 w-100" style="background:var(--paper);border-radius:8px;border:1px solid var(--border)">
            <input class="form-check-input ms-1" type="checkbox" name="requires_approval" value="1" id="requiresApproval" @checked(old('requires_approval', $seminar->requires_approval))>
            <label class="form-check-label ms-2" for="requiresApproval" style="font-size:.82rem;font-weight:600">
              Đăng ký cần Ban tổ chức duyệt
            </label>
          </div>
        </div>
      </div>
    </div>

    {{-- Phần 3: Mô tả chi tiết --}}
    <div class="panel mb-4">
      <div class="d-flex align-items-center gap-2 mb-3 pb-2" style="border-bottom: 1px solid var(--border)">
        <span style="width:26px;height:26px;background:var(--blue-soft);color:var(--primary);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:.8rem;font-weight:700">3</span>
        <h5 style="font-weight:700;font-size:1rem;margin:0">Nội dung chi tiết</h5>
      </div>

      <div class="mb-3">
        <label class="form-label" style="font-size:.8rem;font-weight:600">Giới thiệu về nội dung và mục tiêu <span class="text-danger">*</span></label>
        <textarea name="description" rows="6" placeholder="Mô tả chi tiết nội dung seminar, đối tượng phù hợp, kiến thức cần chuẩn bị..." class="form-control @error('description') is-invalid @enderror" style="border-color:var(--border);line-height:1.6">{{ old('description', $seminar->description) }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="mb-2">
        <label class="form-label" style="font-size:.8rem;font-weight:600">Lịch trình chi tiết (mỗi mốc thời gian 1 dòng)</label>
        <textarea name="agenda" rows="4" placeholder="14:00 - 14:15: Đón tiếp đại biểu & Check-in QR&#10;14:15 - 15:30: Trình bày chuyên đề chính&#10;15:30 - 16:30: Thảo luận & Hỏi đáp (Q&A)" class="form-control @error('agenda') is-invalid @enderror" style="border-color:var(--border);line-height:1.6">{{ old('agenda', $seminar->agenda) }}</textarea>
        @error('agenda')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
    </div>

    {{-- Các nút thao tác biểu mẫu --}}
    <div class="d-flex align-items-center justify-content-between pt-2">
      <a class="btn btn-glass" href="{{ route('admin.seminars.index') }}" style="font-weight:600;font-size:.875rem;padding:.55rem 1.35rem">
        <i class="bi bi-x me-1"></i> Hủy & Quay lại
      </a>
      <button type="submit" class="btn-primary-custom" style="padding:.65rem 1.75rem;font-size:.9rem">
        <i class="bi {{ $seminar->exists ? 'bi-check2' : 'bi-send' }} me-1"></i>
        {{ $seminar->exists ? 'Lưu thay đổi' : 'Đăng seminar' }}
      </button>
    </div>
  </form>
</div>
@endsection

@push('scripts')
<script>
// Xem trước ảnh bìa trực tiếp khi chọn tệp hoặc nhập URL
document.getElementById('bannerFileInput')?.addEventListener('change', (e) => {
  const file = e.target.files?.[0];
  const wrap = document.getElementById('bannerPreviewWrap');
  const img = document.getElementById('bannerPreviewImg');
  if (file && wrap && img) {
    img.src = URL.createObjectURL(file);
    wrap.classList.remove('d-none');
  }
});

// Nút chọn nhanh thời lượng (+90p, +2h, +3h từ giờ bắt đầu) & hạn đăng ký (-2h, -24h)
const formatLocalDateTime = (d) => {
  const pad = (n) => String(n).padStart(2, '0');
  return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`;
};

document.querySelectorAll('.js-duration-chip').forEach(btn => {
  btn.addEventListener('click', () => {
    const startInput = document.getElementById('startsAtInput');
    const endInput = document.getElementById('endsAtInput');
    if (!startInput?.value || !endInput) return;
    const d = new Date(startInput.value);
    if (isNaN(d.getTime())) return;
    d.setMinutes(d.getMinutes() + parseInt(btn.dataset.mins, 10));
    endInput.value = formatLocalDateTime(d);
  });
});

document.querySelectorAll('.js-deadline-chip').forEach(btn => {
  btn.addEventListener('click', () => {
    const startInput = document.getElementById('startsAtInput');
    const deadlineInput = document.getElementById('registerUntilInput');
    if (!startInput?.value || !deadlineInput) return;
    const d = new Date(startInput.value);
    if (isNaN(d.getTime())) return;
    d.setHours(d.getHours() - parseInt(btn.dataset.hours, 10));
    deadlineInput.value = formatLocalDateTime(d);
  });
});
</script>
@endpush
