/**
 * Script điều hành điểm danh cho Ban tổ chức & CTV (`admin/seminars/show.blade.php`):
 * 1. Bật/tắt camera quét mã QR trên modal `#qrScannerModal` và tự submit form điểm danh nhanh
 * 2. Phím tắt `F2` giúp đưa con trỏ ngay vào ô nhập MSSV/mã QR điểm danh nhanh
 * 3. Lọc nhanh trực tiếp danh sách người tham dự trên bảng mà không cần tải lại trang
 */

// ─── 1. Camera quét mã QR điểm danh tự động ───
const scannerModal = document.getElementById('qrScannerModal');
let html5QrCode = null;

if (scannerModal && typeof Html5Qrcode !== 'undefined') {
  // Khi modal quét QR vừa mở -> khởi động camera sau để nhận diện mã vé
  scannerModal.addEventListener('shown.bs.modal', () => {
    html5QrCode = new Html5Qrcode('qrReader');
    html5QrCode.start(
      { facingMode: 'environment' },
      { fps: 10, qrbox: { width: 240, height: 240 } },
      (decodedText) => {
        // Quét được mã hợp lệ -> tắt camera, điền mã vào form và tự động submit
        if (html5QrCode) {
          html5QrCode.stop().catch(() => {});
        }
        const input = document.getElementById('quickCheckinInput');
        const form = document.getElementById('quickCheckinForm');
        if (input && form) {
          input.value = decodedText;
          form.submit();
        }
      },
      () => {}
    ).catch(() => {
      window.showToast?.('Không thể truy cập camera. Hãy cấp quyền hoặc nhập mã thủ công.', 'danger');
    });
  });

  // Khi đóng modal -> giải phóng camera để tránh khóa thiết bị
  scannerModal.addEventListener('hidden.bs.modal', () => {
    if (html5QrCode) {
      html5QrCode.stop().then(() => html5QrCode.clear()).catch(() => {});
      html5QrCode = null;
    }
  });
}

// ─── 2. Nhấn phím tắt F2 để focus nhanh vào ô điểm danh MSSV/QR ───
document.addEventListener('keydown', (e) => {
  if (e.key === 'F2') {
    e.preventDefault();
    const input = document.getElementById('quickCheckinInput');
    input?.focus();
    input?.select();
  }
});

// ─── 3. Tìm kiếm trực tiếp từng dòng trong bảng danh sách người tham dự ───
const liveSearch = document.getElementById('attendeeSearchInput');
if (liveSearch && liveSearch.dataset.liveFilter !== '0') {
  liveSearch.addEventListener('input', () => {
    const kw = liveSearch.value.trim().toLowerCase();
    let visible = 0;
    document.querySelectorAll('table.table-custom tbody tr').forEach(row => {
      if (row.cells.length < 3) return;
      const match = !kw || row.textContent.toLowerCase().includes(kw);
      row.style.display = match ? '' : 'none';
      if (match) visible++;
    });
    // Cập nhật bộ đếm số dòng đang hiển thị
    const countEl = document.getElementById('visibleRegsCount');
    if (countEl) countEl.textContent = String(visible);
  });
}
