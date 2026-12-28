<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Giấy chứng nhận tham dự - {{ $seminar->title }}</title>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;600;700;800;900&family=Playfair+Display:ital,wght@0,700;1,600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
  @page {
    size: A4 landscape;
    margin: 0;
  }
  body {
    font-family: 'Be Vietnam Pro', sans-serif;
    background: #0f172a;
    margin: 0;
    padding: 30px;
    color: #0f172a;
  }
  .cert-wrapper {
    width: 100%;
    max-width: 1050px;
    margin: 0 auto;
    background: #ffffff;
    padding: 24px;
    border-radius: 12px;
    box-shadow: 0 25px 60px rgba(0,0,0,.45);
  }
  .cert-border {
    border: 4px double #1d4ed8;
    padding: 48px 60px;
    position: relative;
    background:
      radial-gradient(circle at 10% 15%, rgba(29, 78, 216, 0.05), transparent 40%),
      radial-gradient(circle at 90% 85%, rgba(234, 88, 12, 0.06), transparent 40%),
      #fffdf9;
  }
  .cert-title {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 40px;
    font-weight: 700;
    color: #1e3a8a;
    letter-spacing: .04em;
    text-transform: uppercase;
  }
  .cert-recipient {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 36px;
    font-weight: 700;
    color: #ea580c;
    border-bottom: 2px solid #cbd5e1;
    display: inline-block;
    padding: 0 36px 6px;
    margin: 12px 0 18px;
  }
  @media print {
    body {
      background: #ffffff;
      padding: 0;
    }
    .cert-wrapper {
      box-shadow: none;
      max-width: 100%;
      padding: 12px;
    }
    .no-print {
      display: none !important;
    }
  }
</style>
</head>
<body>

<div class="no-print container mb-3 d-flex justify-content-between align-items-center" style="max-width:1050px">
  <a href="{{ route('seminars.my') }}" class="btn btn-sm btn-outline-light">
    <i class="bi bi-arrow-left me-1"></i>Quay lại Seminar của tôi
  </a>
  <button onclick="window.print()" class="btn btn-sm btn-warning fw-bold">
    <i class="bi bi-file-earmark-pdf-fill me-1"></i>Tải PDF / In Giấy chứng nhận (Ctrl + P)
  </button>
</div>

<div class="cert-wrapper">
  <div class="cert-border text-center">
    <div style="font-weight:900;font-size:14px;letter-spacing:.14em;color:#0f296b;text-transform:uppercase">
      ĐẠI HỌC TRÀ VINH
    </div>
    <div style="font-weight:800;font-size:12.5px;letter-spacing:.08em;color:#1d4ed8;text-transform:uppercase;margin-top:3px">
      TRƯỜNG KỸ THUẬT VÀ CÔNG NGHỆ · KHOA CÔNG NGHỆ THÔNG TIN
    </div>
    <div style="width:90px;height:2px;background:linear-gradient(90deg,transparent,#d97706,transparent);margin:10px auto 18px"></div>

    <div class="cert-title">GIẤY CHỨNG NHẬN</div>
    <div style="font-size:13px;font-weight:700;letter-spacing:.2em;color:#d97706;text-transform:uppercase;margin-bottom:18px">
      CERTIFICATE OF PARTICIPATION
    </div>

    <div style="font-size:15px;color:#475569">Ban Tổ chức trân trọng chứng nhận:</div>

    <div class="cert-recipient">{{ $registration->user->name }}</div>

    @if($registration->user->student_code)
      <div style="font-size:14px;font-weight:600;color:#334155;margin-bottom:14px">
        Mã số Sinh viên / Cán bộ: <strong>{{ $registration->user->student_code }}</strong>
      </div>
    @endif

    <div style="font-size:15px;color:#475569;max-width:720px;margin:0 auto">
      Đã tham dự và hoàn thành điểm danh đầy đủ tại buổi hội thảo chuyên đề học thuật:
    </div>

    <h3 style="font-weight:800;color:#0f172a;margin:14px auto 10px;max-width:760px;line-height:1.35">
      “{{ $seminar->title }}”
    </h3>

    <div style="font-size:14px;color:#475569;margin-bottom:24px">
      <strong>Diễn giả:</strong> {{ $seminar->speaker }} &nbsp;·&nbsp;
      <strong>Ngày tổ chức:</strong> {{ $seminar->starts_at->format('d/m/Y') }} &nbsp;·&nbsp;
      <strong>Địa điểm:</strong> {{ $seminar->location }} &nbsp;·&nbsp;
      <strong>Điểm rèn luyện:</strong> +{{ $seminar->training_points ?? 3 }} điểm
    </div>

    @php
      $certCode = 'CERT-' . $seminar->id . '-' . str_pad((string) $registration->id, 5, '0', STR_PAD_LEFT);
      $verifyUrl = route('seminars.verify-certificate', ['code' => $certCode]);
    @endphp
    <div class="row align-items-end mt-3 pt-3">
      <div class="col-5 text-start d-flex align-items-center gap-3" style="font-size:12px;color:#64748b">
        <div id="certQrSeal" style="padding:6px;background:#fff;border:1px solid #cbd5e1;border-radius:8px;flex-shrink:0"></div>
        <div>
          <div>Mã chứng nhận: <strong>{{ $certCode }}</strong></div>
          <div>Thời gian điểm danh: {{ $registration->checked_in_at->format('H:i d/m/Y') }}</div>
          <div><a href="{{ $verifyUrl }}" target="_blank" style="color:#1d4ed8;text-decoration:none">Tra cứu xác thực điện tử tại cổng Khoa CNTT</a></div>
        </div>
      </div>
      <div class="col-2 text-center">
        <div style="width:74px;height:74px;margin:0 auto;border-radius:50%;background:radial-gradient(circle,#fef08a 0%,#f59e0b 65%,#b45309 100%);border:3px double #fff;box-shadow:0 4px 14px rgba(180,83,9,.35);display:flex;flex-direction:column;align-items:center;justify-content:center;color:#78350f;font-weight:900;font-size:10px;letter-spacing:.04em">
          <i class="bi bi-patch-check-fill" style="font-size:20px;line-height:1"></i>
          <span>VERIFIED</span>
        </div>
      </div>
      <div class="col-5 text-center">
        <div style="font-size:12px;font-style:italic;color:#64748b">
          Vĩnh Long, ngày {{ $registration->checked_in_at->format('d') }} tháng {{ $registration->checked_in_at->format('m') }} năm {{ $registration->checked_in_at->format('Y') }}
        </div>
        <div style="font-weight:800;font-size:13px;color:#1e3a8a;margin-top:4px">TRƯỞNG BAN TỔ CHỨC SEMINAR</div>
        <div style="margin-top:36px;font-weight:700;color:#0f172a">Ban Chủ nhiệm Khoa Công nghệ thông tin — ĐH Trà Vinh</div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
(function() {
  const box = document.getElementById('certQrSeal');
  if (box && window.QRCode) {
    new QRCode(box, {
      text: @json($verifyUrl),
      width: 66,
      height: 66,
      colorDark: '#1e3a8a',
      colorLight: '#ffffff',
      correctLevel: QRCode.CorrectLevel.M
    });
  }
})();
</script>
</body>
</html>
