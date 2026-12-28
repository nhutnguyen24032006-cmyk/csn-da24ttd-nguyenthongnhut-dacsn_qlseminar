<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Danh sách điểm danh - {{ $seminar->title }}</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
  @page {
    size: A4 portrait;
    margin: 14mm 14mm 15mm 18mm;
  }

  * {
    box-sizing: border-box;
  }

  body {
    margin: 0;
    padding: 20px 16px 36px;
    background: #e5e7eb;
    color: #000;
    font-family: 'Times New Roman', Times, serif;
    font-size: 12pt;
    line-height: 1.4;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
  }

  /* Thanh điều khiển xem trước (tách ngoài tờ giấy A4, ẩn khi in) */
  .print-toolbar {
    max-width: 210mm;
    margin: 0 auto 14px;
    padding: 10px 16px;
    background: #ffffff;
    border: 1px solid #d1d5db;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    font-family: system-ui, -apple-system, 'Segoe UI', sans-serif;
    font-size: 13px;
    box-shadow: 0 1px 4px rgba(0, 0, 0, .06);
  }

  .toolbar-meta {
    color: #4b5563;
    font-size: 13px;
  }

  .toolbar-actions {
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .btn-tool {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 14px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    border: 1px solid #d1d5db;
    background: #fff;
    color: #1f2937;
    transition: background .15s ease, border-color .15s ease;
  }

  .btn-tool:hover {
    background: #f3f4f6;
    border-color: #9ca3af;
  }

  .btn-tool-print {
    background: #E86A17;
    border-color: #E86A17;
    color: #fff;
  }

  .btn-tool-print:hover {
    background: #cf5a0f;
    border-color: #cf5a0f;
  }

  /* Tờ giấy A4 chuẩn biểu mẫu hành chính */
  .print-page {
    width: 210mm;
    min-height: 297mm;
    margin: 0 auto;
    padding: 16mm 15mm 18mm 20mm;
    background: #ffffff;
    border: 1px solid #d1d5db;
    box-shadow: 0 3px 16px rgba(0, 0, 0, .10);
  }

  /* Quốc hiệu & Cơ quan ban hành (chuẩn Nghị định 30/2020/NĐ-CP) */
  .doc-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 18px;
  }

  .header-left {
    width: 46%;
    text-align: center;
  }

  .header-right {
    width: 54%;
    text-align: center;
  }

  .org-parent {
    font-size: 11pt;
    text-transform: uppercase;
    letter-spacing: 0.1px;
  }

  .org-unit {
    font-size: 11pt;
    font-weight: 700;
    text-transform: uppercase;
  }

  .org-rule {
    width: 85px;
    border: 0;
    border-top: 1px solid #000;
    margin: 3px auto 0;
  }

  .national-title {
    font-size: 11pt;
    font-weight: 700;
    text-transform: uppercase;
  }

  .national-motto {
    display: inline-block;
    font-size: 12pt;
    font-weight: 700;
    padding-bottom: 2px;
    border-bottom: 1px solid #000;
  }

  /* Tiêu đề danh sách */
  .doc-title-block {
    text-align: center;
    margin: 14px 0 14px;
  }

  .doc-title {
    margin: 0 0 4px;
    font-size: 14.5pt;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.2px;
  }

  .doc-subtitle {
    margin: 0;
    font-size: 12.5pt;
    font-weight: 700;
  }

  /* Thông tin buổi seminar dạng văn bản hành chính sạch (không hộp xám bo góc) */
  .meta-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 12px;
    font-size: 11.5pt;
  }

  .meta-table td {
    padding: 2.5px 6px 2.5px 0;
    vertical-align: top;
  }

  .meta-label {
    font-weight: 700;
    white-space: nowrap;
  }

  /* Bảng điểm danh chính thức */
  .table-print {
    width: 100%;
    border-collapse: collapse;
    font-size: 11pt;
    table-layout: fixed;
  }

  .table-print thead {
    display: table-header-group;
  }

  .table-print tr {
    page-break-inside: avoid;
    break-inside: avoid;
  }

  .table-print th,
  .table-print td {
    border: 1px solid #000;
    padding: 6px 7px;
    vertical-align: middle;
    word-wrap: break-word;
    overflow-wrap: break-word;
  }

  .table-print th {
    background: #f2f2f2;
    font-weight: 700;
    text-align: center;
    font-size: 10.5pt;
    line-height: 1.3;
  }

  .table-print tbody tr {
    height: 34px;
  }

  .col-center {
    text-align: center;
  }

  .contact-email {
    font-size: 10pt;
    line-height: 1.3;
    word-break: break-word;
  }

  .contact-phone {
    font-size: 10pt;
    color: #222;
    line-height: 1.3;
  }

  .checkin-time {
    font-weight: 700;
    font-size: 10.5pt;
  }

  .table-summary {
    margin-top: 10px;
    font-size: 11.5pt;
  }

  .table-note {
    margin-top: 4px;
    font-size: 10.5pt;
    font-style: italic;
  }

  /* Khối ký xác nhận */
  .signature-row {
    display: flex;
    justify-content: space-between;
    margin-top: 22px;
    page-break-inside: avoid;
    break-inside: avoid;
  }

  .sig-col {
    width: 46%;
    text-align: center;
  }

  .sig-date {
    font-size: 11.5pt;
    font-style: italic;
    margin-bottom: 4px;
    min-height: 20px;
  }

  .sig-role {
    font-size: 11.5pt;
    font-weight: 700;
    text-transform: uppercase;
  }

  .sig-hint {
    font-size: 10.5pt;
    font-style: italic;
    margin-top: 2px;
    margin-bottom: 68px;
  }

  @media screen and (max-width: 820px) {
    .print-page {
      width: 100%;
      min-height: auto;
      padding: 20px 16px;
    }
  }

  @media print {
    body {
      background: #fff;
      padding: 0;
    }
    .no-print {
      display: none !important;
    }
    .print-page {
      width: 100%;
      min-height: auto;
      margin: 0;
      padding: 0;
      border: 0;
      box-shadow: none;
    }
  }
</style>
</head>
<body>

{{-- Thanh thao tác xem trước (ẩn khi in) --}}
<div class="print-toolbar no-print">
  <a href="{{ route('admin.seminars.show', $seminar) }}" class="btn-tool">
    <i class="bi bi-arrow-left"></i>
    <span>Quay lại trang quản lý</span>
  </a>
  <div class="toolbar-actions">
    <span class="toolbar-meta">Khổ giấy A4 dọc &bull; {{ $regs->count() }} người đăng ký</span>
    <button type="button" onclick="window.print()" class="btn-tool btn-tool-print">
      <i class="bi bi-printer"></i>
      <span>In bảng điểm danh (Ctrl + P)</span>
    </button>
  </div>
</div>

{{-- Nội dung trang in A4 --}}
<div class="print-page">
  {{-- Quốc hiệu & Cơ quan ban hành --}}
  <div class="doc-header">
    <div class="header-left">
      <div class="org-parent">ĐẠI HỌC TRÀ VINH</div>
      <div class="org-parent">TRƯỜNG KỸ THUẬT VÀ CÔNG NGHỆ</div>
      <div class="org-unit">KHOA CÔNG NGHỆ THÔNG TIN</div>
      <hr class="org-rule">
    </div>
    <div class="header-right">
      <div class="national-title">CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</div>
      <div class="national-motto">Độc lập - Tự do - Hạnh phúc</div>
    </div>
  </div>

  {{-- Tiêu đề danh sách --}}
  <div class="doc-title-block">
    <h1 class="doc-title">DANH SÁCH ĐIỂM DANH THAM DỰ SEMINAR</h1>
    <p class="doc-subtitle">{{ $seminar->title }}</p>
  </div>

  {{-- Thông tin buổi seminar --}}
  <table class="meta-table">
    <tr>
      <td style="width:55%"><span class="meta-label">Diễn giả:</span> {{ $seminar->speaker }}</td>
      <td style="width:45%"><span class="meta-label">Chủ đề:</span> {{ $seminar->category->name ?? 'Chung' }}</td>
    </tr>
    <tr>
      <td><span class="meta-label">Thời gian:</span> {{ $seminar->starts_at->format('H:i') }} - {{ $seminar->ends_at->format('H:i') }}, ngày {{ $seminar->starts_at->format('d/m/Y') }}</td>
      <td><span class="meta-label">Địa điểm:</span> {{ $seminar->location }}</td>
    </tr>
    <tr>
      <td><span class="meta-label">Số lượng đăng ký:</span> {{ $regs->count() }} / {{ $seminar->capacity }} (đã điểm danh qua hệ thống: {{ $regs->whereNotNull('checked_in_at')->count() }})</td>
      <td><span class="meta-label">Điểm rèn luyện:</span> {{ ($seminar->training_points ?? 0) > 0 ? '+' . $seminar->training_points . ' điểm' : 'Không áp dụng' }}</td>
    </tr>
  </table>

  {{-- Bảng danh sách người tham dự --}}
  <table class="table-print">
    <thead>
      <tr>
        <th style="width:7%;white-space:nowrap">STT</th>
        <th style="width:20%">Họ và tên</th>
        <th style="width:13%">MSSV / Mã CB</th>
        <th style="width:28%">Email / SĐT</th>
        <th style="width:10%">Điểm danh</th>
        <th style="width:12%">Ký tên</th>
        <th style="width:10%">Ghi chú</th>
      </tr>
    </thead>
    <tbody>
      @forelse($regs as $index => $r)
        <tr>
          <td class="col-center">{{ $index + 1 }}</td>
          <td>{{ $r->user->name ?? '' }}</td>
          <td class="col-center">{{ $r->user->student_code ?? '' }}</td>
          <td>
            <div class="contact-email">{{ $r->user->email ?? '' }}</div>
            @if($r->user?->phone)
              <div class="contact-phone">{{ $r->user->phone }}</div>
            @endif
          </td>
          <td class="col-center">
            @if($r->isCheckedIn())
              <span class="checkin-time">{{ $r->checked_in_at->format('H:i') }}</span>
            @endif
          </td>
          <td></td>
          <td></td>
        </tr>
      @empty
        <tr>
          <td colspan="7" class="col-center" style="font-style:italic;padding:14px">
            Chưa có người đăng ký tham dự buổi seminar này.
          </td>
        </tr>
      @endforelse

      {{-- 5 dòng trống để ghi danh bổ sung trực tiếp tại hội trường --}}
      @for($i = 1; $i <= 5; $i++)
        <tr>
          <td class="col-center">{{ $regs->count() + $i }}</td>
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

  <div class="table-summary">
    Tổng số đăng ký: <strong>{{ $regs->count() }}</strong> người. &nbsp;&nbsp;
    Số người có mặt thực tế: <strong>...........</strong> người.
  </div>
  <div class="table-note">
    * Các dòng trống cuối danh sách dùng để ghi bổ sung sinh viên hoặc khách tham dự trực tiếp tại hội trường.
  </div>

  {{-- Khối chữ ký xác nhận --}}
  <div class="signature-row">
    <div class="sig-col">
      <div class="sig-date">&nbsp;</div>
      <div class="sig-role">NGƯỜI ĐIỂM DANH</div>
      <div class="sig-hint">(Ký và ghi rõ họ tên)</div>
    </div>
    <div class="sig-col">
      <div class="sig-date">Vĩnh Long, ngày ..... tháng ..... năm {{ $seminar->starts_at->format('Y') }}</div>
      <div class="sig-role">ĐẠI DIỆN BAN TỔ CHỨC</div>
      <div class="sig-hint">(Ký và ghi rõ họ tên)</div>
    </div>
  </div>
</div>

</body>
</html>
