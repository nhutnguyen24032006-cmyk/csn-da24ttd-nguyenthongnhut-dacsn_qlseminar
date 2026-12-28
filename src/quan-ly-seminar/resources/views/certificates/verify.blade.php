@extends('layouts.app')
@section('title', 'Tra cứu xác thực Giấy chứng nhận - Khoa CNTT · ĐH Trà Vinh')
@section('content')

<section class="event-stage-hero">
  <div class="container position-relative" style="z-index:2;max-width:880px">
    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
      <span class="badge" style="background:var(--blue-soft);color:var(--primary);font-size:.72rem;font-weight:600;border-radius:999px;padding:.3rem .8rem">
        Xác thực chứng nhận số · ĐH Trà Vinh
      </span>
    </div>
    <h2 style="font-weight:700;letter-spacing:-.035em;margin-bottom:.4rem;font-size:clamp(1.6rem,3vw,2.25rem);color:var(--text)">
      Tra cứu &amp; Xác thực Giấy chứng nhận Seminar
    </h2>
    <p style="color:var(--text-secondary);font-size:.92rem;margin:0;max-width:650px">
      Dành cho Cố vấn học tập, Phòng Công tác Sinh viên và các đơn vị kiểm tra tính hợp lệ của giấy chứng nhận tham dự báo cáo chuyên đề học thuật.
    </p>
  </div>
</section>

<div class="container stage-overlap-body pb-4" style="max-width:880px">
  <div class="panel mb-4">
    <form method="get" action="{{ route('seminars.verify-certificate') }}" class="row g-2 align-items-end">
      <div class="col-12 col-md-8">
        <label for="certCodeInput" class="form-label mb-1" style="font-size:.82rem;font-weight:700">
          Mã số giấy chứng nhận (in ở góc trái dưới chứng nhận PDF)
        </label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-upc-scan"></i></span>
          <input type="text"
                 id="certCodeInput"
                 name="code"
                 value="{{ $code }}"
                 placeholder="Ví dụ: CERT-1-00001"
                 class="form-control font-mono-tech"
                 style="text-transform:uppercase"
                 required>
        </div>
      </div>
      <div class="col-12 col-md-4 d-flex gap-2">
        <button type="submit" class="btn-primary-custom flex-grow-1">
          <i class="bi bi-search me-1"></i>Kiểm tra mã
        </button>
        @if($lookupPerformed)
          <a href="{{ route('seminars.verify-certificate') }}" class="btn btn-outline-secondary" style="border-radius:var(--radius-sm);padding:.6rem .85rem" title="Xóa kết quả">
            <i class="bi bi-arrow-counterclockwise"></i>
          </a>
        @endif
      </div>
    </form>
    <div class="mt-2" style="font-size:.78rem;color:var(--text-muted)">
      Định dạng chuẩn: <code class="font-mono-tech">CERT-[Mã Seminar]-[Số thứ tự đăng ký]</code> (hoặc quét trực tiếp mã QR trên chứng nhận).
    </div>
  </div>

  @if($lookupPerformed)
    @if($verifiedRegistration)
      @php
        $reg = $verifiedRegistration;
        $sem = $reg->seminar;
        $stu = $reg->user;
        $canonicalCode = 'CERT-' . $sem->id . '-' . str_pad((string) $reg->id, 5, '0', STR_PAD_LEFT);
      @endphp
      <div class="panel" style="border-left:5px solid var(--success)">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3" style="border-bottom:1px solid var(--border)">
          <span class="badge-open" style="font-size:.82rem;padding:.4rem .85rem">
            <i class="bi bi-check-circle-fill"></i>Chứng nhận hợp lệ — Đã xác thực trên hệ thống
          </span>
          <span class="badge font-mono-tech" style="background:var(--blue-soft);color:var(--primary);border:1px solid var(--border);font-size:.84rem;padding:.4rem .8rem">
            {{ $canonicalCode }}
          </span>
        </div>

        <div class="row g-3" style="font-size:.9rem">
          <div class="col-md-6">
            <div style="font-size:.75rem;color:var(--text-muted);font-weight:700;text-transform:uppercase">Họ và tên người tham dự</div>
            <div style="font-weight:800;font-size:1.06rem;color:var(--text);margin-top:.15rem">{{ $stu->name }}</div>
          </div>
          <div class="col-md-6">
            <div style="font-size:.75rem;color:var(--text-muted);font-weight:700;text-transform:uppercase">Mã số Sinh viên / Cán bộ</div>
            <div class="font-mono-tech" style="font-weight:800;font-size:.98rem;color:var(--text);margin-top:.15rem">
              {{ $stu->student_code ?: 'Không khai báo' }}
            </div>
          </div>
          <div class="col-12">
            <div style="font-size:.75rem;color:var(--text-muted);font-weight:700;text-transform:uppercase">Chuyên đề Seminar học thuật</div>
            <div style="font-weight:800;font-size:1.02rem;margin-top:.15rem">
              <a href="{{ route('seminars.show', $sem) }}" class="text-decoration-none" style="color:var(--primary)">
                {{ $sem->title }}
              </a>
            </div>
          </div>
          <div class="col-md-4">
            <div style="font-size:.75rem;color:var(--text-muted);font-weight:700;text-transform:uppercase">Báo cáo viên</div>
            <div style="font-weight:700;margin-top:.15rem">{{ $sem->speaker }}</div>
          </div>
          <div class="col-md-4">
            <div style="font-size:.75rem;color:var(--text-muted);font-weight:700;text-transform:uppercase">Ngày tổ chức &amp; Địa điểm</div>
            <div style="font-weight:700;margin-top:.15rem">{{ $sem->starts_at->format('d/m/Y') }} · {{ $sem->location }}</div>
          </div>
          <div class="col-md-4">
            <div style="font-size:.75rem;color:var(--text-muted);font-weight:700;text-transform:uppercase">Điểm danh &amp; Điểm rèn luyện</div>
            <div style="font-weight:800;color:var(--success);margin-top:.15rem">
              {{ $reg->checked_in_at->format('H:i d/m/Y') }} (+{{ $sem->training_points ?? 3 }} ĐRL)
            </div>
          </div>
        </div>

        <div class="mt-3 pt-3" style="border-top:1px solid var(--border);font-size:.8rem;color:var(--text-secondary)">
          Đơn vị xác nhận: <strong>Khoa Công nghệ thông tin — Trường Kỹ thuật và Công nghệ (Đại học Trà Vinh)</strong>.
        </div>
      </div>
    @else
      <div class="panel" style="border-left:5px solid var(--danger)">
        <div class="d-flex align-items-start gap-3">
          <div style="width:42px;height:42px;border-radius:12px;background:var(--danger-soft);color:var(--danger);display:flex;align-items:center;justify-content:center;font-size:1.25rem;flex-shrink:0">
            <i class="bi bi-x-octagon-fill"></i>
          </div>
          <div>
            <h6 style="font-weight:800;color:var(--danger);margin-bottom:.25rem">
              Không tìm thấy giấy chứng nhận hợp lệ cho mã "{{ $code }}"
            </h6>
            <p class="mb-0" style="font-size:.86rem;color:var(--text-secondary);line-height:1.6">
              Mã chứng nhận không tồn tại trên hệ thống hoặc người đăng ký chưa hoàn thành điểm danh trực tiếp tại hội trường. Vui lòng kiểm tra lại ký tự nhập vào (ví dụ: <code class="font-mono-tech">CERT-1-00001</code>).
            </p>
          </div>
        </div>
      </div>
    @endif
  @endif
</div>
@endsection
