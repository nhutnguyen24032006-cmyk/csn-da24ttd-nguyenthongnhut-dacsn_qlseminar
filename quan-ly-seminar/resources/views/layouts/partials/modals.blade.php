{{-- ─── Hộp thoại câu hỏi thường gặp & quyền lợi sinh viên ─── --}}
<div class="modal fade" id="faqModal" tabindex="-1" aria-labelledby="faqModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" id="faqModalLabel">
          <i class="bi bi-info-circle-fill text-primary me-2"></i>Hướng dẫn & Quyền lợi tham gia Seminar
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>
      <div class="modal-body p-4">
        <div class="row g-3">
          <div class="col-md-6">
            <div class="p-3 h-100 faq-glass-card">
              <div class="fw-bold mb-1 text-primary"><i class="bi bi-award-fill me-1"></i>Quy đổi điểm rèn luyện</div>
              <p class="mb-0 small" style="color:var(--text-secondary)">
                Sinh viên tham dự và điểm danh hợp lệ được ghi nhận vào hệ thống điểm rèn luyện học kỳ theo quy định của Khoa CNTT.
              </p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="p-3 h-100 faq-glass-card">
              <div class="fw-bold mb-1 text-success"><i class="bi bi-qr-code-scan me-1"></i>Điểm danh bằng Vé QR</div>
              <p class="mb-0 small" style="color:var(--text-secondary)">
                Sau khi đăng ký, vào mục <strong>Seminar của tôi</strong> để lấy mã vé QR. Xuất trình mã QR hoặc MSSV tại bàn check-in trước giờ bắt đầu 15 phút.
              </p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="p-3 h-100 faq-glass-card">
              <div class="fw-bold mb-1 text-warning"><i class="bi bi-patch-check-fill me-1"></i>Giấy chứng nhận</div>
              <p class="mb-0 small" style="color:var(--text-secondary)">
                Các buổi chuyên đề lớn có cấp giấy chứng nhận tham gia cho sinh viên có trạng thái "Đã điểm danh" trên hệ thống.
              </p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="p-3 h-100 faq-glass-card">
              <div class="fw-bold mb-1 text-danger"><i class="bi bi-x-circle-fill me-1"></i>Hủy đăng ký đúng hạn</div>
              <p class="mb-0 small" style="color:var(--text-secondary)">
                Nếu không thể tham dự, vui lòng hủy đăng ký trước thời gian bắt đầu để nhường chỗ cho các bạn khác.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<button type="button" class="back-top-orb" id="backToTopBtn" aria-label="Lên đầu trang" title="Cuộn lên đầu trang">
  <i class="bi bi-arrow-up"></i>
</button>

{{-- ─── Bảng lệnh tìm kiếm nhanh toàn hệ thống (Ctrl + K) ─── --}}
<div class="modal fade" id="cmdPaletteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width:540px">
    <div class="modal-content">
      <div class="p-3 cmd-header-bar">
        <form method="get" action="{{ route('seminars.index') }}" class="d-flex align-items-center gap-2">
          <i class="bi bi-search text-primary ms-1"></i>
          <input type="text" name="q" id="cmdSearchInput" autocomplete="off" class="form-control border-0 bg-transparent shadow-none" placeholder="Nhập từ khóa seminar rồi nhấn Enter, hoặc chọn lối tắt bên dưới..." style="font-size:.92rem;font-weight:600">
          <span class="badge glass-pill" style="color:var(--text-muted);font-size:.68rem">ESC</span>
        </form>
      </div>
      <div class="p-2" id="cmdQuickList" style="max-height:340px;overflow-y:auto">
        <div class="px-2 py-1" style="font-size:.7rem;font-weight:800;color:var(--text-muted);text-transform:uppercase;letter-spacing:.08em">Lối tắt điều hướng</div>
        <a href="{{ route('seminars.index') }}" class="cmd-item" data-keywords="trang chu lich hoi thao tat ca seminar">
          <span class="d-flex align-items-center gap-2"><span class="cmd-item-icon"><i class="bi bi-compass-fill"></i></span>Lịch hội thảo công khai</span>
          <i class="bi bi-arrow-return-left text-muted small"></i>
        </a>
        <a href="{{ route('seminars.index', ['status' => 'open']) }}" class="cmd-item" data-keywords="dang mo dang ky con cho">
          <span class="d-flex align-items-center gap-2"><span class="cmd-item-icon" style="color:var(--success)"><i class="bi bi-lightning-charge-fill"></i></span>Seminar đang mở đăng ký</span>
          <i class="bi bi-arrow-return-left text-muted small"></i>
        </a>
        <a href="{{ route('seminars.verify-certificate') }}" class="cmd-item" data-keywords="tra cuu xac thuc giay chung nhan cert">
          <span class="d-flex align-items-center gap-2"><span class="cmd-item-icon" style="color:var(--yellow)"><i class="bi bi-patch-check-fill"></i></span>Tra cứu &amp; Xác thực Giấy chứng nhận</span>
          <i class="bi bi-arrow-return-left text-muted small"></i>
        </a>
        @auth
          <a href="{{ route('seminars.my') }}" class="cmd-item" data-keywords="ve qr cua toi seminar cua toi diem ren luyen chung nhan">
            <span class="d-flex align-items-center gap-2"><span class="cmd-item-icon" style="color:var(--orange)"><i class="bi bi-qr-code"></i></span>Seminar của tôi & Vé QR điện tử</span>
            <i class="bi bi-arrow-return-left text-muted small"></i>
          </a>
          <a href="{{ route('profile.edit') }}" class="cmd-item" data-keywords="ho so ca nhan mssv doi mat khau">
            <span class="d-flex align-items-center gap-2"><span class="cmd-item-icon" style="color:var(--info)"><i class="bi bi-person-gear"></i></span>Hồ sơ cá nhân & Đổi mật khẩu</span>
            <i class="bi bi-arrow-return-left text-muted small"></i>
          </a>
          @if(auth()->user()->canCheckIn())
            <div class="px-2 pt-2 pb-1" style="font-size:.7rem;font-weight:800;color:var(--text-muted);text-transform:uppercase;letter-spacing:.08em">Quản trị & Điểm danh</div>
            <a href="{{ route('admin.seminars.index') }}" class="cmd-item" data-keywords="quan ly seminar diem danh qr ban to chuc">
              <span class="d-flex align-items-center gap-2"><span class="cmd-item-icon"><i class="bi bi-grid-1x2-fill"></i></span>Quản lý Seminar & Điểm danh QR</span>
              <i class="bi bi-arrow-return-left text-muted small"></i>
            </a>
          @endif
          @if(auth()->user()->canManageSeminars())
            <a href="{{ route('admin.seminars.create') }}" class="cmd-item" data-keywords="tao moi dang seminar moi">
              <span class="d-flex align-items-center gap-2"><span class="cmd-item-icon" style="color:var(--orange)"><i class="bi bi-plus-circle-fill"></i></span>Đăng buổi Seminar mới</span>
              <i class="bi bi-arrow-return-left text-muted small"></i>
            </a>
            <a href="{{ route('admin.dashboard') }}" class="cmd-item" data-keywords="dashboard thong ke bieu do xuat bao cao csv">
              <span class="d-flex align-items-center gap-2"><span class="cmd-item-icon" style="color:var(--success)"><i class="bi bi-bar-chart-line-fill"></i></span>Thống kê &amp; Xuất báo cáo CSV</span>
              <i class="bi bi-arrow-return-left text-muted small"></i>
            </a>
          @endif
          @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.users.index') }}" class="cmd-item" data-keywords="nguoi dung sinh vien phan quyen khoa tai khoan">
              <span class="d-flex align-items-center gap-2"><span class="cmd-item-icon"><i class="bi bi-people-fill"></i></span>Quản lý Người dùng & Phân quyền</span>
              <i class="bi bi-arrow-return-left text-muted small"></i>
            </a>
          @endif
        @else
          <a href="{{ route('login') }}" class="cmd-item" data-keywords="dang nhap tai khoan">
            <span class="d-flex align-items-center gap-2"><span class="cmd-item-icon"><i class="bi bi-box-arrow-in-right"></i></span>Đăng nhập hệ thống</span>
            <i class="bi bi-arrow-return-left text-muted small"></i>
          </a>
          <a href="{{ route('register') }}" class="cmd-item" data-keywords="dang ky tao tai khoan moi">
            <span class="d-flex align-items-center gap-2"><span class="cmd-item-icon" style="color:var(--orange)"><i class="bi bi-person-plus-fill"></i></span>Tạo tài khoản miễn phí</span>
            <i class="bi bi-arrow-return-left text-muted small"></i>
          </a>
        @endauth
      </div>
    </div>
  </div>
</div>

