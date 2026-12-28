@extends('layouts.app')
@section('title', 'Thống kê & Biểu đồ - Ban tổ chức')
@section('content')
<div class="container py-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
      <h3 style="font-weight:800;letter-spacing:-.02em;margin-bottom:.2rem">
        <i class="bi bi-bar-chart-line-fill text-primary me-2"></i>Thống kê &amp; Báo cáo
      </h3>
      <p style="color:var(--text-secondary);font-size:.875rem;margin:0">
        Phân tích lượt đăng ký, xu hướng theo tháng, tỷ lệ tham dự và tổng hợp điểm rèn luyện sinh viên
      </p>
    </div>
    <div class="d-flex flex-wrap gap-2 no-print">
      <button type="button" onclick="window.print()" class="btn btn-glass" style="font-weight:700;font-size:.84rem;padding:.45rem 1.05rem">
        <i class="bi bi-printer-fill me-1 text-primary"></i>In báo cáo thống kê
      </button>
    </div>
  </div>

  {{-- Bộ lọc khoảng ngày & thanh công cụ xuất báo cáo tổng hợp --}}
  @php
    $exportParams = array_filter(['from' => $fromInput, 'to' => $toInput], fn ($v) => $v !== '');
    $thisMonthStart = now()->startOfMonth()->format('Y-m-d');
    $thisMonthEnd = now()->endOfMonth()->format('Y-m-d');
    $last3MonthsStart = now()->subMonths(2)->startOfMonth()->format('Y-m-d');
    $thisYearStart = now()->startOfYear()->format('Y-m-d');
    $thisYearEnd = now()->endOfYear()->format('Y-m-d');
  @endphp
  <div class="panel mb-4">
    <form method="GET" action="{{ route('admin.dashboard') }}" class="row g-3 align-items-end">
      <div class="col-6 col-md-3 col-lg-2">
        <label for="dashboardFrom" class="form-label mb-1" style="font-size:.78rem;font-weight:700;color:var(--text-secondary)">Từ ngày</label>
        <input id="dashboardFrom" type="date" name="from" value="{{ $fromInput }}" class="form-control form-control-sm">
      </div>
      <div class="col-6 col-md-3 col-lg-2">
        <label for="dashboardTo" class="form-label mb-1" style="font-size:.78rem;font-weight:700;color:var(--text-secondary)">Đến ngày</label>
        <input id="dashboardTo" type="date" name="to" value="{{ $toInput }}" class="form-control form-control-sm">
      </div>
      <div class="col-12 col-md-6 col-lg-3 d-flex flex-wrap gap-2">
        <button type="submit" class="btn-primary-custom" style="padding:.42rem .9rem;font-size:.82rem">
          <i class="bi bi-funnel-fill me-1"></i>Lọc thống kê
        </button>
        @if($fromInput !== '' || $toInput !== '')
          <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-secondary" style="border-radius:var(--radius-sm);border-color:var(--border);color:var(--text)">
            <i class="bi bi-arrow-counterclockwise me-1"></i>Toàn bộ
          </a>
        @endif
      </div>
      <div class="col-12 col-lg-5 d-flex flex-wrap justify-content-lg-end gap-2">
        <a href="{{ route('admin.dashboard.export-seminars', $exportParams) }}" class="btn btn-sm btn-outline-primary" style="border-radius:var(--radius-sm);font-weight:700;font-size:.82rem">
          <i class="bi bi-file-earmark-spreadsheet-fill me-1"></i>Xuất CSV Seminar
        </a>
        <a href="{{ route('admin.dashboard.export-students', $exportParams) }}" class="btn btn-sm btn-success" style="border-radius:var(--radius-sm);font-weight:700;font-size:.82rem">
          <i class="bi bi-people-fill me-1"></i>Xuất CSV Tổng hợp SV &amp; ĐRL
        </a>
      </div>
    </form>

    <div class="d-flex flex-wrap align-items-center gap-2 mt-3 pt-3" style="border-top:1px solid var(--border);font-size:.78rem">
      <span style="color:var(--text-muted);font-weight:600">Lọc nhanh:</span>
      <a href="{{ route('admin.dashboard') }}" class="badge text-decoration-none {{ $fromInput === '' && $toInput === '' ? 'bg-primary text-white' : '' }}" style="padding:.35rem .65rem;border-radius:99px;{{ $fromInput === '' && $toInput === '' ? '' : 'background:var(--paper);color:var(--text);border:1px solid var(--border)' }}">
        Tất cả thời gian
      </a>
      <a href="{{ route('admin.dashboard', ['from' => $thisMonthStart, 'to' => $thisMonthEnd]) }}" class="badge text-decoration-none {{ $fromInput === $thisMonthStart && $toInput === $thisMonthEnd ? 'bg-primary text-white' : '' }}" style="padding:.35rem .65rem;border-radius:99px;{{ $fromInput === $thisMonthStart && $toInput === $thisMonthEnd ? '' : 'background:var(--paper);color:var(--text);border:1px solid var(--border)' }}">
        Tháng này
      </a>
      <a href="{{ route('admin.dashboard', ['from' => $last3MonthsStart, 'to' => $thisMonthEnd]) }}" class="badge text-decoration-none {{ $fromInput === $last3MonthsStart && $toInput === $thisMonthEnd ? 'bg-primary text-white' : '' }}" style="padding:.35rem .65rem;border-radius:99px;{{ $fromInput === $last3MonthsStart && $toInput === $thisMonthEnd ? '' : 'background:var(--paper);color:var(--text);border:1px solid var(--border)' }}">
        3 tháng gần đây
      </a>
      <a href="{{ route('admin.dashboard', ['from' => $thisYearStart, 'to' => $thisYearEnd]) }}" class="badge text-decoration-none {{ $fromInput === $thisYearStart && $toInput === $thisYearEnd ? 'bg-primary text-white' : '' }}" style="padding:.35rem .65rem;border-radius:99px;{{ $fromInput === $thisYearStart && $toInput === $thisYearEnd ? '' : 'background:var(--paper);color:var(--text);border:1px solid var(--border)' }}">
        Năm {{ now()->year }}
      </a>
      @if($fromInput !== '' || $toInput !== '')
        <span class="ms-auto" style="color:var(--primary);font-weight:700">
          <i class="bi bi-calendar-range me-1"></i>Đang lọc: {{ $fromInput ?: '...' }} → {{ $toInput ?: '...' }}
        </span>
      @endif
    </div>
  </div>

  {{-- Các thẻ chỉ số KPI tổng quan --}}
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
      <div class="kpi-card d-flex align-items-center justify-content-between gap-2" style="--kpi-accent:var(--blue-gradient)">
        <div>
          <div class="kpi-value tabular-nums" style="color:var(--primary)">{{ $totalSeminars }}</div>
          <div class="kpi-label">Tổng số Seminar</div>
        </div>
        <div class="kpi-icon" style="background:var(--blue-soft);color:var(--primary)"><i class="bi bi-layers-fill"></i></div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="kpi-card d-flex align-items-center justify-content-between gap-2" style="--kpi-accent:var(--warm-gradient)">
        <div>
          <div class="kpi-value tabular-nums" style="color:var(--orange)">{{ $totalRegistrations }}</div>
          <div class="kpi-label">Lượt đăng ký (+{{ $totalWaitlist }} chờ)</div>
        </div>
        <div class="kpi-icon" style="background:var(--orange-soft);color:var(--orange)"><i class="bi bi-ticket-detailed-fill"></i></div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="kpi-card d-flex align-items-center justify-content-between gap-2" style="--kpi-accent:linear-gradient(135deg, #10b981, #059669)">
        <div>
          <div class="kpi-value tabular-nums" style="color:var(--success)">{{ $attendanceRate }}%</div>
          <div class="kpi-label">Điểm danh ({{ $totalCheckedIn }}) · +{{ $totalTrainingPoints }} ĐRL</div>
        </div>
        <div class="kpi-icon" style="background:var(--success-soft);color:var(--success)"><i class="bi bi-qr-code-scan"></i></div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="kpi-card d-flex align-items-center justify-content-between gap-2" style="--kpi-accent:linear-gradient(135deg, #f59e0b, #eab308)">
        <div>
          <div class="kpi-value tabular-nums" style="color:var(--yellow)">{{ $avgRating }} <span style="font-size:1rem">★</span></div>
          <div class="kpi-label">Đánh giá TB ({{ $feedbackCount }} lượt)</div>
        </div>
        <div class="kpi-icon" style="background:var(--yellow-soft);color:var(--yellow)"><i class="bi bi-star-fill"></i></div>
      </div>
    </div>
  </div>

  {{-- Biểu đồ xu hướng theo tháng & biểu đồ tròn tỷ lệ tham dự --}}
  <div class="row g-4 mb-4">
    <div class="col-lg-8">
      <div class="panel h-100">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <h5 style="font-weight:800;font-size:1rem;margin:0">
            <i class="bi bi-calendar3 text-primary me-2"></i>Xu hướng Seminar, Đăng ký &amp; Điểm danh theo Tháng
          </h5>
          <div class="d-flex align-items-center gap-3" style="font-size:.78rem;color:var(--text-secondary)">
            <span><span style="display:inline-block;width:10px;height:10px;border-radius:3px;background:#E86A17;margin-right:4px"></span>Đăng ký</span>
            <span><span style="display:inline-block;width:10px;height:10px;border-radius:3px;background:#0D9488;margin-right:4px"></span>Đã điểm danh</span>
            <span><span style="display:inline-block;width:12px;height:2px;background:var(--accent);vertical-align:middle;margin-right:4px"></span>Tỷ lệ (%)</span>
          </div>
        </div>
        @if($byMonth->isNotEmpty())
          <div class="dashboard-chart-wrap">
            <canvas id="monthlyTrendChart" aria-label="Biểu đồ xu hướng theo tháng"></canvas>
          </div>
        @else
          <p class="text-muted small mb-0">Không có buổi seminar nào trong khoảng thời gian đã chọn.</p>
        @endif
      </div>
    </div>

    <div class="col-lg-4">
      @php
        $circumference = 2 * 3.14159 * 54;
        $dashOffset = $circumference * (1 - min(100, max(0, (float) $attendanceRate)) / 100);
      @endphp
      <div class="panel h-100 d-flex flex-column justify-content-between text-center">
        <h5 style="font-weight:800;font-size:1rem;margin:0">
          <i class="bi bi-bullseye text-success me-1"></i>Tỷ lệ Thực tế Tham dự
        </h5>
        <div class="my-3 position-relative d-inline-flex align-items-center justify-content-center mx-auto">
          <svg width="146" height="146" viewBox="0 0 130 130" style="transform:rotate(-90deg)">
            <circle cx="65" cy="65" r="54" fill="none" stroke="var(--border)" stroke-width="12"></circle>
            <circle cx="65" cy="65" r="54" fill="none" stroke="url(#attGrad)" stroke-width="12" stroke-linecap="round"
                    stroke-dasharray="{{ round($circumference, 2) }}"
                    stroke-dashoffset="{{ round($dashOffset, 2) }}"
                    style="transition:stroke-dashoffset 1s ease"></circle>
            <defs>
              <linearGradient id="attGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#E86A17"/>
                <stop offset="100%" stop-color="#0D9488"/>
              </linearGradient>
            </defs>
          </svg>
          <div class="position-absolute text-center">
            <div class="font-mono-tech" style="font-weight:900;font-size:1.45rem;color:var(--text)">{{ $attendanceRate }}%</div>
            <div style="font-size:.68rem;font-weight:700;color:var(--text-muted);text-transform:uppercase">Check-in</div>
          </div>
        </div>
        <div class="d-flex justify-content-around p-2" style="background:var(--paper);border-radius:12px;border:1px solid var(--border);font-size:.78rem">
          <div>
            <div class="fw-bold text-success tabular-nums">{{ $totalCheckedIn }}</div>
            <div class="text-muted">Đã dự</div>
          </div>
          <div style="border-left:1px solid var(--border)"></div>
          <div>
            <div class="fw-bold tabular-nums" style="color:var(--primary)">{{ max(0, $totalRegistrations - $totalCheckedIn) }}</div>
            <div class="text-muted">Chưa check-in</div>
          </div>
          <div style="border-left:1px solid var(--border)"></div>
          <div>
            <div class="fw-bold tabular-nums" style="color:var(--orange)">+{{ $totalTrainingPoints }}</div>
            <div class="text-muted">Tổng ĐRL</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4 mb-4">
    {{-- Biểu đồ phân bố theo chủ đề --}}
    <div class="col-lg-6">
      <div class="panel h-100">
        <h5 style="font-weight:800;font-size:1rem;margin-bottom:1.25rem">
          <i class="bi bi-pie-chart-fill text-primary me-2"></i>Biểu đồ Đăng ký &amp; Điểm danh theo Chủ đề
        </h5>
        @php
          $maxCatReg = max(1, $byCategory->max('registrations_count') ?? 1);
        @endphp
        @forelse($byCategory as $cat)
          @php
            $regPct = min(100, round(($cat['registrations_count'] / $maxCatReg) * 100));
            $attPct = $cat['registrations_count'] > 0 ? min(100, round(($cat['checked_in_count'] / $cat['registrations_count']) * 100)) : 0;
          @endphp
          <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1" style="font-size:.85rem">
              <span style="font-weight:700">{{ $cat['name'] }} <span class="text-muted fw-normal">({{ $cat['seminars_count'] }} seminar)</span></span>
              <span class="tabular-nums" style="font-size:.8rem;color:var(--text-secondary)">
                <strong>{{ $cat['registrations_count'] }}</strong> đăng ký · <strong class="text-success">{{ $cat['checked_in_count'] }}</strong> tham dự ({{ $attPct }}%)
              </span>
            </div>
            <div style="height:10px;background:var(--paper);border-radius:99px;overflow:hidden;border:1px solid var(--border)">
              <div style="height:100%;width:{{ $regPct }}%;background:var(--blue-gradient);border-radius:99px"></div>
            </div>
          </div>
        @empty
          <p class="text-muted small mb-0">Chưa có dữ liệu chủ đề.</p>
        @endforelse
      </div>
    </div>

    {{-- Biểu đồ cột các seminar nổi bật nhất --}}
    <div class="col-lg-6">
      <div class="panel h-100">
        <h5 style="font-weight:800;font-size:1rem;margin-bottom:1.25rem">
          <i class="bi bi-trophy-fill text-warning me-2"></i>Top Seminar thu hút đăng ký nhất
        </h5>
        @forelse($topSeminars as $ts)
          @php
            $fillPct = min(100, round(($ts->registrations_count / max(1, $ts->capacity)) * 100));
          @endphp
          <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1" style="font-size:.85rem">
              <a href="{{ route('admin.seminars.show', $ts) }}" class="text-decoration-none text-truncate" style="font-weight:700;color:var(--text);max-width:68%">
                {{ $ts->title }}
              </a>
              <span class="tabular-nums" style="font-size:.78rem;color:var(--text-secondary)">
                <strong>{{ $ts->registrations_count }}/{{ $ts->capacity }}</strong> ({{ $fillPct }}%)
              </span>
            </div>
            <div class="capacity-bar" style="height:8px">
              <div class="capacity-bar-fill {{ $fillPct >= 90 ? 'full' : ($fillPct >= 70 ? 'nearly-full' : '') }}" style="width:{{ $fillPct }}%"></div>
            </div>
          </div>
        @empty
          <p class="text-muted small mb-0">Chưa có seminar nào trong khoảng thời gian đã chọn.</p>
        @endforelse
      </div>
    </div>
  </div>

  {{-- Bảng tổng hợp chuyên cần & điểm rèn luyện sinh viên --}}
  <div class="panel" style="padding:0;overflow:hidden">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-3 p-md-4" style="border-bottom:1px solid var(--border)">
      <div>
        <h5 style="font-weight:800;font-size:1rem;margin-bottom:.15rem">
          <i class="bi bi-award-fill text-warning me-2"></i>Tổng hợp Sinh viên tham dự &amp; Điểm rèn luyện
        </h5>
        <div style="font-size:.8rem;color:var(--text-secondary)">
          Hiển thị top {{ $topStudents->count() }} / {{ $totalActiveStudents }} người tham dự có thành tích cao nhất
        </div>
      </div>
      <a href="{{ route('admin.dashboard.export-students', $exportParams) }}" class="btn btn-sm btn-outline-success" style="border-radius:var(--radius-sm);font-weight:700;font-size:.8rem">
        <i class="bi bi-download me-1"></i>Tải toàn bộ danh sách ({{ $totalActiveStudents }})
      </a>
    </div>
    <div class="table-responsive">
      <table class="table table-custom align-middle mb-0">
        <thead>
          <tr>
            <th style="width:52px;text-align:center">#</th>
            <th>Họ và tên</th>
            <th>MSSV / Mã CB</th>
            <th class="text-center">Đã đăng ký</th>
            <th class="text-center">Đã điểm danh</th>
            <th class="text-center">Tỷ lệ</th>
            <th class="text-end">Tổng ĐRL</th>
          </tr>
        </thead>
        <tbody>
          @forelse($topStudents as $idx => $row)
            <tr>
              <td class="text-center tabular-nums" style="font-weight:800">
                @if($idx === 0)
                  <span title="Hạng 1" style="font-size:1.1rem">🥇</span>
                @elseif($idx === 1)
                  <span title="Hạng 2" style="font-size:1.1rem">🥈</span>
                @elseif($idx === 2)
                  <span title="Hạng 3" style="font-size:1.1rem">🥉</span>
                @else
                  <span style="color:var(--text-muted)">{{ $idx + 1 }}</span>
                @endif
              </td>
              <td>
                @if(auth()->user()->isAdmin())
                  <a href="{{ route('admin.users.show', $row['user']) }}" class="text-decoration-none" style="font-weight:700;color:var(--text)">
                    {{ $row['user']->name }}
                  </a>
                @else
                  <span style="font-weight:700;color:var(--text)">{{ $row['user']->name }}</span>
                @endif
                <div style="font-size:.76rem;color:var(--text-muted)">{{ $row['user']->email }}</div>
              </td>
              <td>
                @if($row['user']->student_code)
                  <span class="badge" style="background:var(--paper);color:var(--text);border:1px solid var(--border);font-family:monospace;font-size:.78rem">
                    {{ $row['user']->student_code }}
                  </span>
                @else
                  <span style="color:var(--text-muted)">—</span>
                @endif
              </td>
              <td class="text-center tabular-nums">{{ $row['registered_count'] }}</td>
              <td class="text-center tabular-nums">
                <span class="fw-bold text-success">{{ $row['attended_count'] }}</span>
              </td>
              <td class="text-center tabular-nums">{{ $row['attendance_rate'] }}%</td>
              <td class="text-end tabular-nums">
                <span class="badge" style="background:var(--orange-soft);color:var(--orange);font-weight:800;font-size:.8rem;padding:.35rem .65rem">
                  +{{ $row['training_points'] }} điểm
                </span>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center py-4" style="color:var(--text-muted)">
                Chưa có dữ liệu sinh viên tham dự trong khoảng thời gian này.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection

@push('scripts')
@if($byMonth->isNotEmpty())
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
(function() {
  const canvas = document.getElementById('monthlyTrendChart');
  if (!canvas || typeof Chart === 'undefined') return;

  const monthlyData = @json($byMonth->values());
  const labels = monthlyData.map(m => m.label);
  const registrations = monthlyData.map(m => m.registrations_count);
  const checkedIn = monthlyData.map(m => m.checked_in_count);
  const rates = monthlyData.map(m => m.attendance_rate);
  const seminarsCount = monthlyData.map(m => m.seminars_count);

  const getThemeColors = () => {
    const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    return {
      text: isDark ? '#CBD5E1' : '#475569',
      grid: isDark ? 'rgba(255, 255, 255, 0.08)' : 'rgba(15, 23, 42, 0.08)',
      tooltipBg: isDark ? '#1E293B' : '#ffffff',
      tooltipBorder: isDark ? 'rgba(255,255,255,0.14)' : 'rgba(15,23,42,0.12)',
      rateLine: isDark ? '#60A5FA' : '#1D64D8',
    };
  };

  let tc = getThemeColors();
  const chart = new Chart(canvas, {
    data: {
      labels,
      datasets: [
        {
          type: 'bar',
          label: 'Đăng ký',
          data: registrations,
          backgroundColor: 'rgba(232, 106, 23, 0.88)',
          borderRadius: 8,
          maxBarThickness: 28,
          yAxisID: 'y',
        },
        {
          type: 'bar',
          label: 'Đã điểm danh',
          data: checkedIn,
          backgroundColor: 'rgba(13, 148, 136, 0.86)',
          borderRadius: 8,
          maxBarThickness: 28,
          yAxisID: 'y',
        },
        {
          type: 'line',
          label: 'Tỷ lệ tham dự (%)',
          data: rates,
          borderColor: tc.rateLine,
          backgroundColor: tc.rateLine,
          borderWidth: 2.5,
          tension: 0.35,
          pointRadius: 4,
          pointHoverRadius: 6,
          yAxisID: 'y1',
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      interaction: { mode: 'index', intersect: false },
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: tc.tooltipBg,
          titleColor: tc.text,
          bodyColor: tc.text,
          borderColor: tc.tooltipBorder,
          borderWidth: 1,
          padding: 10,
          cornerRadius: 12,
          callbacks: {
            afterTitle: (items) => {
              const i = items[0]?.dataIndex ?? 0;
              return `Số buổi: ${seminarsCount[i]} seminar`;
            },
            label: (ctx) => {
              if (ctx.dataset.yAxisID === 'y1') return ` ${ctx.dataset.label}: ${ctx.parsed.y}%`;
              return ` ${ctx.dataset.label}: ${ctx.parsed.y} lượt`;
            },
          },
        },
      },
      scales: {
        x: {
          grid: { display: false },
          ticks: { color: tc.text, font: { weight: '600', size: 11 } },
        },
        y: {
          beginAtZero: true,
          ticks: { precision: 0, color: tc.text, font: { size: 11 } },
          grid: { color: tc.grid },
        },
        y1: {
          position: 'right',
          min: 0,
          max: 100,
          grid: { drawOnChartArea: false },
          ticks: { color: tc.text, font: { size: 11 }, callback: v => v + '%' },
        },
      },
    },
  });

  const observer = new MutationObserver(() => {
    const next = getThemeColors();
    chart.options.scales.x.ticks.color = next.text;
    chart.options.scales.y.ticks.color = next.text;
    chart.options.scales.y.grid.color = next.grid;
    chart.options.scales.y1.ticks.color = next.text;
    chart.options.plugins.tooltip.backgroundColor = next.tooltipBg;
    chart.options.plugins.tooltip.titleColor = next.text;
    chart.options.plugins.tooltip.bodyColor = next.text;
    chart.data.datasets[2].borderColor = next.rateLine;
    chart.data.datasets[2].backgroundColor = next.rateLine;
    chart.options.plugins.tooltip.borderColor = next.tooltipBorder;
    chart.update('none');
  });
  observer.observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme'] });
})();
</script>
@endif
@endpush
