<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Bảng kê minh chứng tham dự Seminar - {{ $user->name }}</title>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
  body {
    font-family: 'Be Vietnam Pro', system-ui, -apple-system, sans-serif;
    color: #0f172a;
    background: #f1f5f9;
    padding: 24px;
    font-size: 13px;
  }
  .sheet-page {
    background: #ffffff;
    max-width: 920px;
    margin: 0 auto;
    padding: 36px 46px;
    border-radius: 8px;
    border: 1px solid #cbd5e1;
  }
  .table-transcript {
    width: 100%;
    border-collapse: collapse;
    margin-top: 14px;
  }
  .table-transcript th,
  .table-transcript td {
    border: 1px solid #334155;
    padding: 8px 10px;
    vertical-align: middle;
  }
  .table-transcript th {
    background: #f8fafc;
    font-weight: 700;
    text-align: center;
    font-size: 12px;
    text-transform: uppercase;
  }
  @media print {
    body {
      background: #ffffff;
      padding: 0;
    }
    .sheet-page {
      border: none;
      padding: 12px 18px;
      max-width: 100%;
    }
    .no-print {
      display: none !important;
    }
  }
</style>
</head>
<body>

<div class="sheet-page">
  <div class="no-print d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
    <a href="{{ route('seminars.my') }}" class="btn btn-sm btn-outline-secondary">
      <i class="bi bi-arrow-left me-1"></i>Quay lại Seminar của tôi
    </a>
    <button onclick="window.print()" class="btn btn-sm btn-primary fw-semibold">
      <i class="bi bi-printer me-1"></i>In / Lưu PDF minh chứng ĐRL (Ctrl + P)
    </button>
  </div>

  {{-- Quốc hiệu & tiêu đề hành chính chuẩn trường đại học Việt Nam --}}
  <div class="row align-items-start mb-3 text-center">
    <div class="col-6">
      <div style="font-size:12px;font-weight:600;text-transform:uppercase">ĐẠI HỌC TRÀ VINH</div>
      <div style="font-size:12px;font-weight:800;text-transform:uppercase">TRƯỜNG KỸ THUẬT VÀ CÔNG NGHỆ</div>
      <div style="font-size:12px;font-weight:700">Khoa Công nghệ thông tin</div>
      <div style="width:95px;height:1px;background:#334155;margin:4px auto 0"></div>
    </div>
    <div class="col-6">
      <div style="font-size:12px;font-weight:800;text-transform:uppercase">CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</div>
      <div style="font-size:12px;font-weight:700">Độc lập - Tự do - Hạnh phúc</div>
      <div style="width:135px;height:1px;background:#334155;margin:4px auto 0"></div>
    </div>
  </div>

  <div class="text-center mb-4 mt-3">
    <h3 style="font-weight:800;text-transform:uppercase;margin-bottom:4px;font-size:18px">
      BẢNG KÊ MINH CHỨNG THAM DỰ SEMINAR HỌC THUẬT
    </h3>
    <div style="font-size:12px;color:#475569;font-style:italic">
      (Phục vụ đối chiếu đánh giá Điểm rèn luyện sinh viên — Trích xuất lúc {{ now()->format('H:i d/m/Y') }})
    </div>
  </div>

  <div style="background:#f8fafc;border:1px solid #cbd5e1;border-radius:6px;padding:12px 18px;margin-bottom:18px">
    <div class="row g-2">
      <div class="col-md-6">
        <strong>Họ và tên:</strong> {{ $user->name }}
      </div>
      <div class="col-md-6">
        <strong>Mã số SV / Cán bộ:</strong> <span class="font-monospace">{{ $user->student_code ?: 'Chưa cập nhật' }}</span>
      </div>
      <div class="col-md-6">
        <strong>Email tài khoản:</strong> {{ $user->email }}
      </div>
      <div class="col-md-6">
        <strong>Tổng số buổi đã điểm danh:</strong> {{ $attendedRegistrations->count() }} buổi &nbsp;·&nbsp;
        <strong>Tổng ĐRL tích lũy:</strong> +{{ $totalPoints }} điểm
      </div>
    </div>
  </div>

  <table class="table-transcript">
    <thead>
      <tr>
        <th style="width:42px">STT</th>
        <th>Tên chuyên đề Seminar &amp; Báo cáo viên</th>
        <th style="width:105px">Ngày tổ chức</th>
        <th style="width:120px">Giờ điểm danh</th>
        <th style="width:135px">Mã chứng nhận</th>
        <th style="width:75px">ĐRL</th>
      </tr>
    </thead>
    <tbody>
      @forelse($attendedRegistrations as $idx => $reg)
        @php
          $sem = $reg->seminar;
          $code = 'CERT-' . $sem->id . '-' . str_pad((string) $reg->id, 5, '0', STR_PAD_LEFT);
        @endphp
        <tr>
          <td class="text-center font-monospace">{{ $idx + 1 }}</td>
          <td>
            <div style="font-weight:700">{{ $sem->title }}</div>
            <div style="font-size:11.5px;color:#475569">Báo cáo viên: {{ $sem->speaker }} · Địa điểm: {{ $sem->location }}</div>
          </td>
          <td class="text-center font-monospace">{{ $sem->starts_at->format('d/m/Y') }}</td>
          <td class="text-center font-monospace">{{ $reg->checked_in_at->format('H:i d/m/Y') }}</td>
          <td class="text-center font-monospace" style="font-size:11.5px">{{ $code }}</td>
          <td class="text-center fw-bold">+{{ $sem->training_points ?? 0 }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="6" class="text-center py-4 text-muted">
            Chưa có buổi seminar nào được ghi nhận điểm danh hợp lệ.
          </td>
        </tr>
      @endforelse
      @if($attendedRegistrations->isNotEmpty())
        <tr>
          <td colspan="5" class="text-end fw-bold">TỔNG ĐIỂM RÈN LUYỆN TÍCH LŨY:</td>
          <td class="text-center fw-bold">+{{ $totalPoints }}</td>
        </tr>
      @endif
    </tbody>
  </table>

  <div style="font-size:11.5px;color:#475569;margin-top:8px">
    * Cố vấn học tập có thể đối chiếu trực tuyến từng mã chứng nhận tại địa chỉ: <strong>{{ route('seminars.verify-certificate') }}</strong>
  </div>

  <div class="row mt-5 pt-2">
    <div class="col-6 text-center">
      <div style="font-weight:700;text-transform:uppercase;font-size:12px">NGƯỜI LẬP BẢNG KÊ</div>
      <div style="font-size:11px;color:#64748b;margin-bottom:58px">(Ký và ghi rõ họ tên)</div>
      <div style="font-weight:600">{{ $user->name }}</div>
    </div>
    <div class="col-6 text-center">
      <div style="font-size:12px;font-style:italic;margin-bottom:4px">Vĩnh Long, ngày ..... tháng ..... năm 20...</div>
      <div style="font-weight:700;text-transform:uppercase;font-size:12px">XÁC NHẬN CỦA CỐ VẤN HỌC TẬP / LỚP TRƯỞNG</div>
      <div style="font-size:11px;color:#64748b;margin-bottom:58px">(Ký và ghi rõ họ tên)</div>
    </div>
  </div>
</div>

</body>
</html>
