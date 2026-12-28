  {{-- ─── Băng rôn kêu gọi tham gia cộng đồng học thuật ─── --}}
  <section class="pt-4 pb-2 reveal">
    <div class="cta-campus-banner">
      <div class="row align-items-center g-4 position-relative" style="z-index:2">
        <div class="col-lg-8">
          <div class="d-inline-flex align-items-center gap-2 px-3 py-1 mb-3 cta-campus-pill">
            CỘNG ĐỒNG HỌC THUẬT KHOA CNTT · ĐH TRÀ VINH
          </div>
          <h4 class="cta-campus-title">
            Theo dõi lịch hội thảo &amp; tích lũy điểm rèn luyện học kỳ
          </h4>
          <p class="mb-0 cta-campus-desc">
            Tham dự các buổi báo cáo chuyên đề cùng giảng viên và diễn giả khách mời, điểm danh bằng mã QR và in bảng kê minh chứng điểm rèn luyện ngay trên hệ thống.
          </p>
        </div>
        <div class="col-lg-4 d-flex flex-wrap justify-content-lg-end gap-2">
          @auth
            <a href="{{ route('seminars.my') }}" class="apple-btn-primary">
              <span>Xem Seminar của tôi</span>
            </a>
          @else
            <a href="{{ route('register') }}" class="apple-btn-primary">
              <span>Tạo tài khoản SV</span>
            </a>
          @endauth
          <a href="{{ route('seminars.verify-certificate') }}" class="btn-ghost cta-campus-btn-secondary">
            <span>Tra cứu chứng nhận</span>
            <i class="bi bi-chevron-right" style="font-size:.76rem"></i>
          </a>
        </div>
      </div>
    </div>
  </section>

