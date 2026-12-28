{{-- ─── Thanh điều hướng phụ thống nhất cho không gian quản trị ─── --}}
@auth
  @if(request()->is('admin*') && auth()->user()->canCheckIn())
    <div class="admin-subnav">
      <div class="container">
        <div class="admin-subnav-inner">
          <a href="{{ route('admin.seminars.index') }}" class="admin-tab-link {{ request()->routeIs('admin.seminars.*') && !request()->routeIs('admin.seminars.create') ? 'active' : '' }}">
            <i class="bi bi-calendar2-range-fill"></i>Quản lý Seminar
          </a>
          @if(auth()->user()->canManageSeminars())
            <a href="{{ route('admin.dashboard') }}" class="admin-tab-link {{ request()->routeIs('admin.dashboard*') ? 'active' : '' }}">
              <i class="bi bi-bar-chart-line-fill"></i>Thống kê &amp; ĐRL
            </a>
          @endif
          @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.categories.index') }}" class="admin-tab-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
              <i class="bi bi-tags-fill"></i>Chủ đề
            </a>
            <a href="{{ route('admin.users.index') }}" class="admin-tab-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
              <i class="bi bi-people-fill"></i>Người dùng
            </a>
            <a href="{{ route('admin.logs.index') }}" class="admin-tab-link {{ request()->routeIs('admin.logs.*') ? 'active' : '' }}">
              <i class="bi bi-journal-text"></i>Nhật ký
            </a>
          @endif
          @if(auth()->user()->canManageSeminars())
            <a href="{{ route('admin.seminars.create') }}" class="btn-primary-custom ms-auto" style="padding:.38rem .9rem;font-size:.78rem;border-radius:10px;white-space:nowrap">
              <i class="bi bi-plus-lg"></i>Đăng Seminar mới
            </a>
          @endif
        </div>
      </div>
    </div>
  @endif
@endauth

