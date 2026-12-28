@if(auth()->user()->canManageSeminars())
{{-- Hộp thoại thêm người tham dự thủ công --}}
<div class="modal fade" id="modalAddAttendee" tabindex="-1" aria-labelledby="modalAddAttendeeLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form method="post" action="{{ route('admin.seminars.registrations.store', $seminar) }}">
        @csrf
        <div class="modal-header" style="border-bottom:1px solid var(--border)">
          <h5 class="modal-title" id="modalAddAttendeeLabel" style="font-weight:800;font-size:1.05rem">
            <i class="bi bi-person-plus text-primary me-2"></i>Ghi danh người tham dự mới
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p style="font-size:.85rem;color:var(--text-secondary);margin-bottom:1rem">
            Thêm sinh viên hoặc khách tham dự trực tiếp tại buổi seminar. Nếu email chưa có tài khoản, hệ thống sẽ tự động tạo hồ sơ người dùng.
          </p>

          <div class="mb-3">
            <label for="addAttendeeName" class="form-label" style="font-size:.8rem;font-weight:600">Họ và tên <span class="text-danger">*</span></label>
            <input type="text" id="addAttendeeName" name="name" autocomplete="name" required placeholder="Ví dụ: Trần Minh Hoàng" class="form-control" style="border-color:var(--border)">
          </div>

          <div class="mb-3">
            <label for="addAttendeeEmail" class="form-label" style="font-size:.8rem;font-weight:600">Email <span class="text-danger">*</span></label>
            <input type="email" id="addAttendeeEmail" name="email" autocomplete="email" required placeholder="Ví dụ: hoang.tm@gmail.com" class="form-control" style="border-color:var(--border)">
          </div>

          <div class="row g-2 mb-3">
            <div class="col-md-6">
              <label for="addAttendeeCode" class="form-label" style="font-size:.8rem;font-weight:600">Mã số SV / Cán bộ</label>
              <input type="text" id="addAttendeeCode" name="student_code" autocomplete="off" placeholder="Ví dụ: 110124089" class="form-control" style="border-color:var(--border)">
            </div>
            <div class="col-md-6">
              <label for="addAttendeePhone" class="form-label" style="font-size:.8rem;font-weight:600">Số điện thoại</label>
              <input type="text" id="addAttendeePhone" name="phone" autocomplete="tel" placeholder="Ví dụ: 0912345678" class="form-control" style="border-color:var(--border)">
            </div>
          </div>

          <div class="form-check p-2" style="background:var(--paper);border-radius:8px">
            <input class="form-check-input ms-1" type="checkbox" name="check_in_now" value="1" id="checkInNow" checked>
            <label class="form-check-label ms-2" for="checkInNow" style="font-size:.85rem;font-weight:600;color:var(--text)">
              Đồng thời điểm danh ngay cho người này
            </label>
          </div>
        </div>
        <div class="modal-footer" style="border-top:1px solid var(--border)">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" style="border-radius:var(--radius-sm);font-size:.85rem">Hủy</button>
          <button type="submit" class="btn-primary-custom" style="font-size:.85rem">
            <i class="bi bi-check2 me-1"></i>Lưu & Ghi danh
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endif

{{-- Hộp thoại quét QR bằng camera --}}
<div class="modal fade" id="qrScannerModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header" style="border-bottom:1px solid var(--border)">
        <h5 class="modal-title fw-bold" style="font-size:1.05rem">
          <i class="bi bi-qr-code-scan text-primary me-2"></i>Quét mã QR vé tham dự
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>
      <div class="modal-body text-center p-3">
        <div id="qrReader" style="width:100%;border-radius:12px;overflow:hidden"></div>
        <p class="small mt-2 mb-0" style="color:var(--text-secondary)">
          Đưa mã QR trên vé điện tử của sinh viên vào khung hình để điểm danh tự động.
        </p>
      </div>
    </div>
  </div>
</div>

@if(auth()->user()->canManageSeminars())
{{-- Hộp thoại nhập danh sách từ tệp CSV --}}
<div class="modal fade" id="modalImportCsv" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form method="post" enctype="multipart/form-data" action="{{ route('admin.seminars.registrations.import', $seminar) }}">
        @csrf
        <div class="modal-header" style="border-bottom:1px solid var(--border)">
          <h5 class="modal-title fw-bold" style="font-size:1.05rem">
            <i class="bi bi-file-earmark-spreadsheet text-success me-2"></i>Nhập danh sách tham dự từ CSV / Excel
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
        </div>
        <div class="modal-body">
          <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
            <p class="mb-0" style="font-size:.82rem;color:var(--text-secondary)">
              Tải lên file <code>.csv</code> có các cột theo thứ tự: <strong>Họ và tên, Email, MSSV (tùy chọn), Số điện thoại (tùy chọn)</strong>.
            </p>
            <a href="{{ route('admin.seminars.sample-csv') }}" class="btn btn-sm btn-outline-primary text-nowrap" style="border-radius:8px;font-size:.75rem;font-weight:700">
              <i class="bi bi-download me-1"></i>Tải file mẫu
            </a>
          </div>
          <div class="mb-3">
            <label for="importCsvFile" class="form-label" style="font-size:.8rem;font-weight:600">Chọn file CSV <span class="text-danger">*</span></label>
            <input type="file" id="importCsvFile" name="csv_file" accept=".csv,.txt" required class="form-control" style="border-color:var(--border)">
          </div>
          <div class="form-check p-2" style="background:var(--paper);border-radius:8px">
            <input class="form-check-input ms-1" type="checkbox" name="check_in_imported" value="1" id="checkInImported">
            <label class="form-check-label ms-2" for="checkInImported" style="font-size:.85rem;font-weight:600">
              Đánh dấu đã điểm danh ngay cho toàn bộ danh sách nhập
            </label>
          </div>
        </div>
        <div class="modal-footer" style="border-top:1px solid var(--border)">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" style="border-radius:var(--radius-sm);font-size:.85rem">Hủy</button>
          <button type="submit" class="btn-primary-custom" style="font-size:.85rem">
            <i class="bi bi-upload me-1"></i>Tải lên & Nhập dữ liệu
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- Hộp thoại gửi email thông báo hàng loạt --}}
<div class="modal fade" id="modalBulkEmail" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form method="post" action="{{ route('admin.seminars.bulk-email', $seminar) }}">
        @csrf
        <div class="modal-header" style="border-bottom:1px solid var(--border)">
          <h5 class="modal-title fw-bold" style="font-size:1.05rem">
            <i class="bi bi-envelope-paper-fill text-primary me-2"></i>Gửi Email thông báo hàng loạt
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="bulkRecipientGroup" class="form-label" style="font-size:.8rem;font-weight:600">Đối tượng nhận <span class="text-danger">*</span></label>
            <select id="bulkRecipientGroup" name="recipient_group" class="form-select" style="border-color:var(--border)">
              <option value="official">Người tham dự chính thức</option>
              <option value="all">Tất cả (gồm danh sách chờ &amp; chờ duyệt)</option>
              <option value="checked_in">Chỉ người đã điểm danh</option>
              <option value="waitlist">Chỉ người trong danh sách chờ</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="bulkSubject" class="form-label" style="font-size:.8rem;font-weight:600">Tiêu đề thông báo <span class="text-danger">*</span></label>
            <input type="text" id="bulkSubject" name="subject" autocomplete="off" required placeholder="Ví dụ: Cập nhật phòng hội thảo & tài liệu chuẩn bị" class="form-control" style="border-color:var(--border)">
          </div>
          <div class="mb-2">
            <label for="bulkMessage" class="form-label" style="font-size:.8rem;font-weight:600">Nội dung email <span class="text-danger">*</span></label>
            <textarea id="bulkMessage" name="message" rows="5" required placeholder="Nhập nội dung thông báo gửi đến sinh viên..." class="form-control" style="border-color:var(--border)"></textarea>
          </div>
        </div>
        <div class="modal-footer" style="border-top:1px solid var(--border)">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" style="border-radius:var(--radius-sm);font-size:.85rem">Hủy</button>
          <button type="submit" class="btn-primary-custom" style="font-size:.85rem">
            <i class="bi bi-send-fill me-1"></i>Gửi thông báo ngay
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endif

