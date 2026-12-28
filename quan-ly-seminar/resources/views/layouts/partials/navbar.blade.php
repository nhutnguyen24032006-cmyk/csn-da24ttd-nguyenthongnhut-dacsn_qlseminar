{{-- ─── Thanh điều hướng trên cùng (Apple Liquid Glass) ─── --}}
<nav class="navbar-custom" id="topNavbar">
  <div class="container d-flex align-items-center">
    {{-- Logo thương hiệu --}}
    <a class="navbar-brand" href="{{ route('home') }}">
      <img class="brand-logo-image" src="{{ asset('images/logo_chinh_csn-transparent.png') }}" alt="SeminarHub TVU">
      <div class="d-flex flex-column lh-1">
        <div class="d-flex align-items-center">
          <span class="brand-title">Seminar<span class="highlight">Hub</span></span>
          <span class="brand-sub d-none d-sm-inline">TVU · CNTT</span>
        </div>
        <span class="d-none d-sm-inline brand-uni-sub">Đại học Trà Vinh</span>
      </div>
    </a>

    {{-- Các nút thao tác bên phải thanh điều hướng --}}
    <div class="ms-auto d-flex align-items-center flex-nowrap" style="gap:.4rem">
      {{-- Nút mở bảng lệnh tìm kiếm nhanh (Ctrl+K) --}}
      <button type="button" class="cmd-trigger-btn d-none d-lg-inline-flex" data-bs-toggle="modal" data-bs-target="#cmdPaletteModal" title="Mở bảng điều hướng nhanh (Ctrl + K)">
        <i class="bi bi-search"></i>
        <span class="d-none d-xxl-inline">Tìm nhanh</span>
        <span class="cmd-kbd">Ctrl K</span>
      </button>

      {{-- Nút chuyển giao diện Sáng/Tối --}}
      <button id="themeToggleBtn" class="theme-toggle-btn" type="button" aria-label="Đổi chủ đề sáng / tối" title="Chuyển chế độ sáng / tối">
        <i class="bi bi-sun-fill theme-icon-sun"></i>
        <i class="bi bi-moon-stars-fill theme-icon-moon"></i>
      </button>

      <a class="nav-link d-none d-lg-inline-flex {{ request()->routeIs('seminars.index') || (auth()->check() && request()->routeIs('home')) ? 'active' : '' }}" href="{{ route('seminars.index') }}">
        <i class="bi bi-compass-fill"></i><span>Lịch hội thảo</span>
      </a>

      <a class="nav-link d-none d-lg-inline-flex {{ request()->routeIs('seminars.verify-certificate') ? 'active' : '' }}" href="{{ route('seminars.verify-certificate') }}" title="Tra cứu & xác thực giấy chứng nhận">
        <i class="bi bi-patch-check-fill"></i><span>Chứng nhận</span>
      </a>

      {{-- Menu điều hướng gọn cho thiết bị di động (< 992px) --}}
      <div class="dropdown d-lg-none">
        <button class="theme-toggle-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Mở danh mục điều hướng" title="Menu điều hướng">
          <i class="bi bi-list" style="font-size:1.15rem"></i>
        </button>
        <ul class="dropdown-menu dropdown-menu-end mt-2" style="min-width:220px">
          <li>
            <a class="dropdown-item py-2 {{ request()->routeIs('seminars.index') || (auth()->check() && request()->routeIs('home')) ? 'active' : '' }}" href="{{ route('seminars.index') }}" style="font-size:.86rem">
              <i class="bi bi-compass-fill me-2 text-primary"></i>Lịch hội thảo
            </a>
          </li>
          <li>
            <a class="dropdown-item py-2 {{ request()->routeIs('seminars.verify-certificate') ? 'active' : '' }}" href="{{ route('seminars.verify-certificate') }}" style="font-size:.86rem">
              <i class="bi bi-patch-check-fill me-2 text-success"></i>Tra cứu chứng nhận
            </a>
          </li>
          <li>
            <button type="button" class="dropdown-item py-2" data-bs-toggle="modal" data-bs-target="#cmdPaletteModal" style="font-size:.86rem">
              <i class="bi bi-search me-2 text-info"></i>Tìm kiếm nhanh
            </button>
          </li>
        </ul>
      </div>

      @auth
        <a class="nav-link {{ request()->routeIs('seminars.my') ? 'active' : '' }}" href="{{ route('seminars.my') }}">
          <i class="bi bi-ticket-perforated-fill"></i><span class="d-none d-md-inline">Seminar của tôi</span>
        </a>
        @if(auth()->user()->canCheckIn())
          <div class="dropdown">
            <a class="nav-link dropdown-toggle {{ request()->is('admin*') ? 'active' : '' }}" href="{{ route('admin.seminars.index') }}" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-shield-check"></i><span class="d-none d-md-inline">{{ auth()->user()->isAdmin() ? 'Quản trị' : (auth()->user()->isOrganizer() ? 'Ban tổ chức' : 'Điểm danh') }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end mt-2" style="min-width:235px">
              <li>
                <a class="dropdown-item py-2 fw-semibold" href="{{ route('admin.seminars.index') }}" style="font-size:.84rem">
                  <i class="bi bi-grid-1x2-fill me-2 text-primary"></i>Quản lý Seminar &amp; Điểm danh
                </a>
              </li>
              @if(auth()->user()->canManageSeminars())
                <li>
                  <a class="dropdown-item py-2 fw-semibold" href="{{ route('admin.dashboard') }}" style="font-size:.84rem">
                    <i class="bi bi-bar-chart-line-fill me-2 text-success"></i>Thống kê &amp; Điểm rèn luyện
                  </a>
                </li>
                <li>
                  <a class="dropdown-item py-2" href="{{ route('admin.seminars.create') }}" style="font-size:.84rem">
                    <i class="bi bi-plus-circle-fill me-2 text-warning"></i>Đăng Seminar mới
                  </a>
                </li>
              @endif
              @if(auth()->user()->isAdmin())
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                  <a class="dropdown-item py-2" href="{{ route('admin.categories.index') }}" style="font-size:.84rem">
                    <i class="bi bi-tags-fill me-2 text-info"></i>Chủ đề chuyên môn
                  </a>
                </li>
                <li>
                  <a class="dropdown-item py-2" href="{{ route('admin.users.index') }}" style="font-size:.84rem">
                    <i class="bi bi-people-fill me-2 text-primary"></i>Người dùng &amp; Phân quyền
                  </a>
                </li>
                <li>
                  <a class="dropdown-item py-2" href="{{ route('admin.logs.index') }}" style="font-size:.84rem">
                    <i class="bi bi-journal-text me-2 text-secondary"></i>Nhật ký hoạt động
                  </a>
                </li>
              @endif
            </ul>
          </div>
        @endif
        <div class="dropdown">
          <button class="nav-user border-0" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="cursor:pointer">
            <span class="nav-user-name d-none d-sm-inline">{{ Str::limit(auth()->user()->name, 18) }}</span>
            <div class="nav-user-avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</div>
          </button>
          <ul class="dropdown-menu dropdown-menu-end mt-2" style="min-width:235px">
            <li class="px-3 py-2 border-bottom" style="border-color:var(--border) !important">
              <div style="font-weight:700;font-size:.85rem;color:var(--text)">{{ auth()->user()->name }}</div>
              <div style="font-size:.75rem;color:var(--text-muted)">{{ auth()->user()->email }}</div>
              @if(auth()->user()->student_code)
                <div class="font-mono-tech mt-1" style="font-size:.7rem;color:var(--primary);font-weight:700">MSSV/CB: {{ auth()->user()->student_code }}</div>
              @endif
            </li>
            <li>
              <a class="dropdown-item py-2" href="{{ route('seminars.my') }}" style="font-size:.85rem">
                <i class="bi bi-ticket-perforated me-2 text-primary"></i>Seminar của tôi
              </a>
            </li>
            <li>
              <a class="dropdown-item py-2" href="{{ route('seminars.transcript') }}" target="_blank" style="font-size:.85rem">
                <i class="bi bi-printer me-2 text-success"></i>In bảng kê minh chứng ĐRL
              </a>
            </li>
            <li>
              <a class="dropdown-item py-2" href="{{ route('profile.edit') }}" style="font-size:.85rem">
                <i class="bi bi-person-gear me-2 text-info"></i>Hồ sơ cá nhân
              </a>
            </li>
            <li><hr class="dropdown-divider my-1"></li>
            <li>
              <form method="post" action="{{ route('logout') }}">@csrf
                <button class="dropdown-item py-2 text-danger" type="submit" style="font-size:.85rem">
                  <i class="bi bi-box-arrow-right me-2"></i>Đăng xuất
                </button>
              </form>
            </li>
          </ul>
        </div>
      @else
        <a class="nav-link" href="{{ route('login') }}">Đăng nhập</a>
        <a class="btn-primary-custom" href="{{ route('register') }}">
          <i class="bi bi-person-plus-fill"></i><span class="d-none d-sm-inline">Tạo tài khoản</span>
        </a>
      @endauth
    </div>
  </div>
</nav>

