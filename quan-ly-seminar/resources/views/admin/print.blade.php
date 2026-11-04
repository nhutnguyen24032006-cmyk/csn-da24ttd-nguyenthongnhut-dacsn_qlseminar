<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Bảng điểm danh: {{ $seminar->title }}</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
  body {
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
    color: #0f172a;
    background: #f8fafc;
    padding: 20px;
    font-size: 13px;
  }
  .print-page {
    background: #fff;
    max-width: 900px;
    margin: 0 auto;
    padding: 35px 45px;
    box-shadow: 0 4px 20px rgba(0,0,0,.08);
    border-radius: 8px;
  }
  .table-print {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
  }
  .table-print th, .table-print td {
    border: 1px solid #334155;
    padding: 7px 10px;
    vertical-align: middle;
  }
  .table-print th {
    background: #f1f5f9;
    font-weight: 700;
    text-align: center;
    font-size: 12px;
    text-transform: uppercase;
  }
  @media print {
    body {
      background: #fff;
      padding: 0;
    }
    .print-page {
      box-shadow: none;
      padding: 15px 20px;
      max-width: 100%;
    }
    .no-print {
      display: none !important;
    }
  }
</style>
</head>
<body>

<div class="print-page">
  {{-- Action toolbar for screen --}}
  <div class="no-print d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
    <a href="{{ route('admin.seminars.show', $seminar) }}" class="btn btn-sm btn-outline-secondary">
      <i class="bi bi-arrow-left me-1"></i>Quay lại trang quản lý
    </a>
    <div class="d-flex gap-2">
      <button onclick="window.print()" class="btn btn-sm btn-primary">
        <i class="bi bi-printer me-1"></i>In danh sách ngay (Ctrl + P)
      </button>
    </div>
  </div>

  {{-- Official Header --}}
  <div class="row align-items-center mb-4 text-center">
    <div class="col-12">
      <div style="font-weight:700;text-transform:uppercase;font-size:13px;letter-spacing:.05em">
        KHOA CÔNG NGHỆ THÔNG TIN · BAN TỔ CHỨC SEMINAR HỌC THUẬT
      </div>
      <div style="font-size:11px;color:#64748b;margin-bottom:12px">
        HỆ THỐNG QUẢN LÝ VÀ ĐIỂM DANH NGƯỜI THAM DỰ
      </div>
      <h3 style="font-weight:800;text-transform:uppercase;margin-bottom:4px;letter-spacing:-.01em">
        DANH SÁCH ĐIỂM DANH THAM DỰ SEMINAR
      </h3>
      <div style="font-style:italic;font-size:12px;color:#475569">
        Ngày in danh sách: {{ now()->format('d/m/Y H:i') }}
      </div>
    </div>
  </div>

  {{-- Seminar Details Box --}}
  <div style="background:#f8fafc;border:1px solid #cbd5e1;border-radius:6px;padding:12px 18px;margin-bottom:20px;font-size:13px">
    <div class="row g-2">
      <div class="col-12">
        <strong>Tên buổi seminar:</strong> <span style="font-weight:700;color:#1e293b">{{ $seminar->title }}</span>
      </div>
      <div class="col-md-6">
        <strong>Diễn giả:</strong> {{ $seminar->speaker }}
      </div>
      <div class="col-md-6">
        <strong>Chủ đề:</strong> {{ $seminar->category->name ?? 'Chưa phân loại' }}
      </div>
      <div class="col-md-6">
        <strong>Thời gian:</strong> {{ $seminar->starts_at->format('H:i') }} – {{ $seminar->ends_at->format('H:i') }}, ngày {{ $seminar->starts_at->format('d/m/Y') }}
      </div>
      <div class="col-md-6">
        <strong>Địa điểm:</strong> {{ $seminar->location }}
      </div>
      <div class="col-12">
        <strong>Tổng số người đăng ký:</strong> {{ $regs->count() }} / {{ $seminar->capacity }} chỗ
        (Đã điểm danh trước qua web: {{ $regs->whereNotNull('checked_in_at')->count() }} người)
      </div>
    </div>
  </div>

  {{-- Attendees Table --}}
  <table class="table-print">
    <thead>
      <tr>
        <th style="width:40px">STT</th>
        <th>Họ và tên</th>
        <th style="width:110px">Mã số SV/CB</th>
        <th>Email / Số điện thoại</th>
        <th style="width:90px">Đã điểm danh</th>
        <th style="width:120px">Ký tên xác nhận</th>
        <th style="width:100px">Ghi chú</th>
      </tr>
    </thead>
    <tbody>
      @forelse($regs as $index => $r)
        <tr>
          <td class="text-center font-monospace">{{ $index + 1 }}</td>
          <td>
            <strong>{{ $r->user->name ?? '—' }}</strong>
          </td>
          <td class="text-center font-monospace">
            {{ $r->user->student_code ?? '—' }}
          </td>
          <td>
            <div>{{ $r->user->email ?? '—' }}</div>
            @if($r->user->phone)
              <div style="font-size:11px;color:#64748b">{{ $r->user->phone }}</div>
            @endif
          </td>
          <td class="text-center" style="font-size:11px">
            @if($r->isCheckedIn())
              <span style="font-weight:700;color:#047857">✓ {{ $r->checked_in_at->format('H:i') }}</span>
            @else
              <span style="color:#94a3b8">—</span>
            @endif
          </td>
          <td></td>
          <td></td>
        </tr>
      @empty
        <tr>
          <td colspan="7" class="text-center py-4 text-muted">
            Chưa có người nào đăng ký buổi seminar này.
          </td>
        </tr>
      @endforelse

      {{-- Blank rows for on-site walk-in attendees --}}
      @for($i = 1; $i <= 5; $i++)
        <tr style="height:32px">
          <td class="text-center font-monospace text-muted">{{ $regs->count() + $i }}</td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
        </tr>
      @endfor
    </tbody>
  </table>
  <div style="font-size:11px;font-style:italic;color:#64748b;margin-top:6px">
    * Các hàng trống phía cuối dùng để ghi danh bổ sung các sinh viên/khách tham dự trực tiếp tại hội trường.
  </div>

  {{-- Signatures --}}
  <div class="row mt-5 pt-3">
    <div class="col-6 text-center">
      <div style="font-weight:700;text-transform:uppercase;font-size:12px">ĐẠI DIỆN ĐIỂM DANH</div>
      <div style="font-size:11px;color:#64748b;margin-bottom:60px">(Ký và ghi rõ họ tên)</div>
    </div>
    <div class="col-6 text-center">
      <div style="font-size:12px;font-style:italic;margin-bottom:4px">Ngày ..... tháng ..... năm 20...</div>
      <div style="font-weight:700;text-transform:uppercase;font-size:12px">TRƯỞNG BAN TỔ CHỨC SEMINAR</div>
      <div style="font-size:11px;color:#64748b;margin-bottom:60px">(Ký và ghi rõ họ tên)</div>
    </div>
  </div>
</div>

</body>
</html>
