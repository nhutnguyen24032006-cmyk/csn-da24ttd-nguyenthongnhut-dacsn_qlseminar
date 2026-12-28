{{-- ─── Chân trang hiện đại chuyên nghiệp ─── --}}
@unless(View::hasSection('hide_footer'))
<footer class="footer-custom">
  <div class="container">
    <div class="row g-4">
      {{-- Cột 1: Thông tin thương hiệu & Khoa --}}
      <div class="col-lg-4 col-md-6">
        <div class="d-flex align-items-center gap-2 mb-3">
          <img class="brand-logo-image" style="width:34px;height:34px;background:var(--surface);border-color:var(--border)" src="{{ asset('images/logo_chinh_csn-transparent.png') }}" alt="SeminarHub TVU">
          <div class="lh-sm">
            <div style="font-weight:700;font-size:1.02rem;letter-spacing:-.025em;color:var(--text)">Seminar<span style="color:var(--primary)">Hub</span></div>
            <div style="font-size:.68rem;font-weight:600;color:var(--text-muted);letter-spacing:.02em">Đại học Trà Vinh · Trường KT&amp;CN · Khoa CNTT</div>
          </div>
        </div>
        <p style="color:var(--text-secondary);font-size:.82rem;line-height:1.65;margin-bottom:1rem">
          Cổng đăng ký, điểm danh QR và quản lý hội thảo học thuật của <strong style="color:var(--text)">Khoa Công nghệ thông tin — Trường Kỹ thuật và Công nghệ, Đại học Trà Vinh</strong>.
        </p>
        <div class="d-flex flex-wrap gap-2">
          <span class="badge" style="background:var(--glass-bg-inset);color:var(--text-secondary);font-size:.7rem;font-weight:600;padding:.3rem .7rem;border-radius:999px">
            ĐH Trà Vinh (TVU)
          </span>
          <span class="badge" style="background:var(--glass-bg-inset);color:var(--text-secondary);font-size:.7rem;font-weight:600;padding:.3rem .7rem;border-radius:999px">
            CET · Khoa CNTT
          </span>
        </div>
      </div>

      {{-- Cột 2: Điều hướng nhanh --}}
      <div class="col-lg-2 col-md-6 col-6">
        <h6 class="footer-heading">Khám phá</h6>
        <ul class="footer-links">
          <li><a href="{{ route('home') }}">Trang chủ</a></li>
          <li><a href="{{ route('seminars.index') }}">Lịch hội thảo</a></li>
          <li><a href="{{ route('seminars.index', ['status' => 'open']) }}">Đang mở đăng ký</a></li>
          <li><a href="{{ route('seminars.verify-certificate') }}">Tra cứu chứng nhận</a></li>
          @auth
            <li><a href="{{ route('seminars.my') }}">Seminar của tôi</a></li>
            <li><a href="{{ route('profile.edit') }}">Hồ sơ cá nhân</a></li>
          @else
            <li><a href="{{ route('login') }}">Đăng nhập</a></li>
            <li><a href="{{ route('register') }}">Tạo tài khoản</a></li>
          @endauth
        </ul>
      </div>

      {{-- Cột 3: Hỗ trợ & quyền lợi sinh viên --}}
      <div class="col-lg-3 col-md-6 col-6">
        <h6 class="footer-heading">Hỗ trợ &amp; Quyền lợi SV</h6>
        <ul class="footer-links">
          <li><a href="#" data-bs-toggle="modal" data-bs-target="#faqModal">Quy đổi điểm rèn luyện TVU</a></li>
          <li><a href="#" data-bs-toggle="modal" data-bs-target="#faqModal">Giấy chứng nhận tham dự</a></li>
          <li><a href="#" data-bs-toggle="modal" data-bs-target="#faqModal">Quy định điểm danh QR</a></li>
          <li><a href="#" data-bs-toggle="modal" data-bs-target="#faqModal">Câu hỏi thường gặp (FAQ)</a></li>
        </ul>
      </div>

      {{-- Cột 4: Thông tin liên hệ Khoa --}}
      <div class="col-lg-3 col-md-6">
        <h6 class="footer-heading">Thông tin liên hệ</h6>
        <div style="font-size:.8rem;color:var(--text-secondary);line-height:1.68">
          <div class="mb-2 d-flex align-items-start gap-2">
            <i class="bi bi-geo-alt mt-1 flex-shrink-0" style="color:var(--text-muted)"></i>
            <span>Khu I — Số 126 Nguyễn Thiện Thành, Khóm 4, Phường Hòa Thuận, tỉnh Vĩnh Long</span>
          </div>
          <div class="mb-2 d-flex align-items-center gap-2">
            <i class="bi bi-envelope flex-shrink-0" style="color:var(--text-muted)"></i>
            <a href="mailto:ktcn@tvu.edu.vn" style="color:inherit;text-decoration:none">ktcn@tvu.edu.vn</a>
          </div>
          <div class="mb-2 d-flex align-items-center gap-2">
            <i class="bi bi-telephone flex-shrink-0" style="color:var(--text-muted)"></i>
            <span>
              <a href="tel:+842943855246" style="color:inherit;text-decoration:none">(+84) 2943.855.246</a>
              <span style="color:var(--text-muted)">(Nội bộ: 168)</span>
            </span>
          </div>
          <div class="mb-2 d-flex align-items-center gap-2">
            <i class="bi bi-globe2 flex-shrink-0" style="color:var(--text-muted)"></i>
            <a href="https://cet.tvu.edu.vn" target="_blank" rel="noopener noreferrer" style="color:inherit;text-decoration:none">cet.tvu.edu.vn</a>
          </div>
          <div class="d-flex align-items-center gap-2">
            <i class="bi bi-clock flex-shrink-0" style="color:var(--text-muted)"></i>
            <span>Thứ 2 – Thứ 6: 07:00 – 11:00 | 13:00 – 17:00</span>
          </div>
        </div>
      </div>
    </div>

    {{-- Dòng bản quyền chân trang --}}
    <div class="footer-bottom">
      <div>
        © {{ date('Y') }} <strong>Đại học Trà Vinh · Trường Kỹ thuật và Công nghệ — Khoa Công nghệ thông tin</strong>.
      </div>
      <div class="d-flex align-items-center gap-3">
        <span style="font-size:.78rem;color:var(--text-muted)">Mang đến cơ hội học tập chất lượng cho cộng đồng</span>
      </div>
    </div>
  </div>
</footer>
@endunless

