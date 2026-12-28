  <form class="search-bar hero-fade" style="--d:.46s" method="get" action="{{ route('seminars.index') }}">
    @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
    @if(request('sort'))<input type="hidden" name="sort" value="{{ request('sort') }}">@endif

    <div class="search-bar-grid">
      {{-- Ô nhập từ khóa tìm kiếm --}}
      <div class="search-field">
        <span class="search-field-icon"><i class="bi bi-search"></i></span>
        <input class="form-control" type="text" name="q" value="{{ request('q') }}" placeholder="Tìm theo tên seminar, từ khóa hoặc diễn giả...">
        @if(request('q'))
          <a href="{{ route('seminars.index', array_filter(['category' => request('category'), 'status' => request('status'), 'sort' => request('sort')])) }}"
             class="search-clear-btn" title="Xóa từ khóa">
            <i class="bi bi-x-lg"></i>
          </a>
        @endif
      </div>

      {{-- Ô chọn chủ đề chuyên môn (Dropdown tùy chỉnh mượt mà) --}}
      @php
        $selectedCategory = $categories->firstWhere('id', request('category'));
      @endphp
      <div class="search-field dropdown">
        <span class="search-field-icon"><i class="bi bi-tag-fill"></i></span>
        <input type="hidden" name="category" id="searchCategoryInput" value="{{ request('category') }}">
        <div class="custom-select-wrap">
          <button class="custom-select-trigger" type="button" id="categoryDropdownBtn" data-bs-toggle="dropdown" data-bs-offset="0,10" aria-expanded="false">
            <span class="custom-select-trigger-label" id="categoryDropdownLabel">
              {{ $selectedCategory ? $selectedCategory->name : 'Tất cả chủ đề chuyên môn' }}
            </span>
            <i class="bi bi-chevron-down custom-select-chevron"></i>
          </button>
          <ul class="dropdown-menu custom-select-menu" aria-labelledby="categoryDropdownBtn">
            <li>
              <button type="button"
                      class="custom-select-option js-category-option {{ !request()->filled('category') ? 'active' : '' }}"
                      data-value=""
                      data-label="Tất cả chủ đề chuyên môn">
                <span>Tất cả chủ đề chuyên môn</span>
                <i class="bi bi-check-lg js-check-icon {{ request()->filled('category') ? 'd-none' : '' }}"></i>
              </button>
            </li>
            @foreach($categories as $c)
              <li>
                <button type="button"
                        class="custom-select-option js-category-option {{ request('category') == $c->id ? 'active' : '' }}"
                        data-value="{{ $c->id }}"
                        data-label="{{ $c->name }}">
                  <span>{{ $c->name }}</span>
                  <span class="d-inline-flex align-items-center gap-2">
                    @if(($c->seminars_count ?? 0) > 0)
                      <span class="badge rounded-pill" style="background:var(--paper);color:var(--text-secondary);font-size:.7rem">{{ $c->seminars_count }}</span>
                    @endif
                    <i class="bi bi-check-lg js-check-icon {{ request('category') != $c->id ? 'd-none' : '' }}"></i>
                  </span>
                </button>
              </li>
            @endforeach
          </ul>
        </div>
      </div>

      {{-- Nút gửi bộ lọc tìm kiếm --}}
      <div class="search-submit-wrap">
        <button class="btn-primary-custom search-submit-btn" type="submit">
          <i class="bi bi-funnel-fill"></i>
          <span>Tìm seminar</span>
        </button>
      </div>
    </div>
  </form>

  {{-- Tiêu đề khu vực danh sách seminar --}}
  <div id="seminar-list" class="section-heading reveal">
    <div>
      <span class="section-eyebrow"><i class="bi bi-stars"></i>Lịch hội thảo</span>
      <h2 class="section-title">Seminar <span class="text-gradient-brand">nổi bật</span> dành cho bạn</h2>
    </div>
    <p class="section-sub">Lọc theo chủ đề quan tâm, đăng ký tham dự trực tuyến và nhận mã vé QR để điểm danh.</p>
  </div>

  {{-- Các chip lọc nhanh theo chủ đề --}}
  <div class="d-flex align-items-center gap-2 mt-3 flex-wrap">
    <span style="font-size:.76rem;font-weight:800;color:var(--text-muted);text-transform:uppercase;letter-spacing:.06em;margin-right:.25rem">
      Chủ đề:
    </span>
    <a href="{{ route('seminars.index', array_filter(['q' => request('q'), 'status' => request('status'), 'sort' => request('sort')])) }}"
       class="filter-chip {{ !request()->filled('category') ? 'active' : '' }}">
      <span>Tất cả</span>
    </a>
    @foreach($categories as $c)
      <a href="{{ route('seminars.index', array_filter(['category' => $c->id, 'q' => request('q'), 'status' => request('status'), 'sort' => request('sort')])) }}"
         class="filter-chip {{ request('category') == $c->id ? 'active' : '' }}">
        <span>{{ $c->name }}</span>
        @if(($c->seminars_count ?? 0) > 0)
          <span class="chip-count">{{ $c->seminars_count }}</span>
        @endif
      </a>
    @endforeach
    @if(request()->hasAny(['q', 'category', 'status', 'sort']))
      <a href="{{ route('seminars.index') }}" class="btn btn-sm btn-link text-decoration-none text-danger ms-auto" style="font-size:.8rem;font-weight:700">
        <i class="bi bi-arrow-counterclockwise me-1"></i>Đặt lại bộ lọc
      </a>
    @endif
  </div>

  {{-- Thanh tab trạng thái & sắp xếp --}}
  <div class="status-toolbar mt-3">
    <div class="d-flex align-items-center gap-1 flex-wrap">
      @php
        $statusTabs = [
          '' => ['label' => 'Sắp & đang diễn ra', 'icon' => 'bi-grid-fill'],
          'open' => ['label' => 'Đang mở đăng ký', 'icon' => 'bi-check-circle-fill'],
          'upcoming' => ['label' => 'Sắp diễn ra', 'icon' => 'bi-clock-fill'],
          'ended' => ['label' => 'Đã kết thúc', 'icon' => 'bi-flag-fill'],
        ];
      @endphp
      @foreach($statusTabs as $key => $tabInfo)
        <a href="{{ route('seminars.index', array_filter(['status' => $key ?: null, 'category' => request('category'), 'q' => request('q'), 'sort' => request('sort')])) }}"
           class="status-pill-tab {{ request('status', '') === $key ? 'active' : '' }}">
          <i class="bi {{ $tabInfo['icon'] }}" style="font-size:.74rem"></i>
          <span>{{ $tabInfo['label'] }}</span>
        </a>
      @endforeach
    </div>

    <div class="d-flex align-items-center gap-2 ms-auto flex-wrap">
      <span style="font-size:.8rem;color:var(--text-secondary);font-weight:600">
        <strong>{{ $seminars->total() }}</strong> buổi seminar
      </span>
      <div class="view-toggle-group d-none d-md-inline-flex" role="group" aria-label="Chế độ hiển thị">
        <button type="button" class="view-toggle-btn active js-view-toggle" data-mode="grid" title="Chế độ lưới thẻ">
          <i class="bi bi-grid-fill"></i>
        </button>
        <button type="button" class="view-toggle-btn js-view-toggle" data-mode="list" title="Chế độ danh sách ngang">
          <i class="bi bi-view-stacked"></i>
        </button>
      </div>
      @php
        $sortOptions = [
          'starts_at' => 'Diễn ra sớm nhất',
          'popular' => 'Nhiều đăng ký',
          'newest' => 'Mới đăng gần đây',
        ];
        $currentSort = request('sort', 'starts_at');
        $currentSortLabel = $sortOptions[$currentSort] ?? $sortOptions['starts_at'];
      @endphp
      <div class="dropdown">
        <button class="sort-dropdown-btn" type="button" data-bs-toggle="dropdown" data-bs-offset="0,8" aria-expanded="false">
          <i class="bi bi-sort-down text-primary"></i>
          <span>Sắp xếp: <strong>{{ $currentSortLabel }}</strong></span>
          <i class="bi bi-chevron-down custom-select-chevron ms-1"></i>
        </button>
        <ul class="dropdown-menu dropdown-menu-end custom-select-menu" style="min-width:210px">
          @foreach($sortOptions as $sortKey => $sortLabel)
            <li>
              <a class="custom-select-option text-decoration-none {{ $currentSort === $sortKey ? 'active' : '' }}"
                 href="{{ route('seminars.index', array_filter(['sort' => $sortKey === 'starts_at' ? null : $sortKey, 'q' => request('q'), 'category' => request('category'), 'status' => request('status')])) }}">
                <span>{{ $sortLabel }}</span>
                @if($currentSort === $sortKey)
                  <i class="bi bi-check-lg"></i>
                @endif
              </a>
            </li>
          @endforeach
        </ul>
      </div>
    </div>
  </div>

