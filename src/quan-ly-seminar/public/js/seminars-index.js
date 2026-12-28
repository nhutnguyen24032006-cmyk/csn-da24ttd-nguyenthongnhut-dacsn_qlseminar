/**
 * Script riêng cho trang danh sách Seminar (`seminars/index.blade.php`):
 * 1. Vẽ nền chòm sao tương tác (nếu có canvas `#heroCanvas`)
 * 2. Đồng hồ đếm ngược trực tiếp (4 ô Ngày/Giờ/Phút/Giây) ở thẻ Spotlight nổi bật
 * 3. Chuyển đổi chế độ hiển thị Lưới (Grid) / Danh sách ngang (List) và lưu vào localStorage
 * 4. Đồng bộ lựa chọn Chủ đề chuyên môn trong Dropdown thanh tìm kiếm
 * 5. Hiệu ứng đếm số tăng dần (Count-up) & nghiêng thẻ 3D
 */

// ─── 1. Nền mạng lưới điểm kết nối tương tác trên Canvas (nếu có) ───
(function() {
  const canvas = document.getElementById('heroCanvas');
  if (!canvas || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const ctx = canvas.getContext('2d');
  let w = 0, h = 0, nodes = [];
  const mouse = { x: -9999, y: -9999 };

  // Tính lại kích thước canvas và khởi tạo các điểm hạt khi thay đổi cỡ màn hình
  const resize = () => {
    w = canvas.width = canvas.offsetWidth;
    h = canvas.height = canvas.offsetHeight;
    const count = Math.min(48, Math.max(22, Math.floor((w * h) / 18000)));
    nodes = Array.from({ length: count }, () => ({
      x: Math.random() * w,
      y: Math.random() * h,
      vx: (Math.random() - 0.5) * 0.45,
      vy: (Math.random() - 0.5) * 0.45,
      r: Math.random() * 1.6 + 1,
      warm: Math.random() > 0.65
    }));
  };
  resize();
  window.addEventListener('resize', resize, { passive: true });

  const heroSection = canvas.closest('.hero');
  heroSection?.addEventListener('mousemove', (e) => {
    const rect = canvas.getBoundingClientRect();
    mouse.x = e.clientX - rect.left;
    mouse.y = e.clientY - rect.top;
  }, { passive: true });
  heroSection?.addEventListener('mouseleave', () => { mouse.x = -9999; mouse.y = -9999; });

  // Vòng lặp vẽ lại từng khung hình và nối dây giữa các điểm gần nhau
  const draw = () => {
    ctx.clearRect(0, 0, w, h);
    for (let i = 0; i < nodes.length; i++) {
      const a = nodes[i];
      a.x += a.vx; a.y += a.vy;
      if (a.x < 0 || a.x > w) a.vx *= -1;
      if (a.y < 0 || a.y > h) a.vy *= -1;

      ctx.beginPath();
      ctx.arc(a.x, a.y, a.r, 0, Math.PI * 2);
      ctx.fillStyle = a.warm ? 'rgba(199, 210, 254, 0.70)' : 'rgba(186, 230, 253, 0.68)';
      ctx.fill();

      for (let j = i + 1; j < nodes.length; j++) {
        const b = nodes[j];
        const dx = a.x - b.x, dy = a.y - b.y;
        const dist = Math.hypot(dx, dy);
        if (dist < 115) {
          ctx.beginPath();
          ctx.moveTo(a.x, a.y);
          ctx.lineTo(b.x, b.y);
          ctx.strokeStyle = `rgba(186, 230, 253, ${(1 - dist / 115) * 0.16})`;
          ctx.lineWidth = 1;
          ctx.stroke();
        }
      }

      const md = Math.hypot(a.x - mouse.x, a.y - mouse.y);
      if (md < 145) {
        ctx.beginPath();
        ctx.moveTo(a.x, a.y);
        ctx.lineTo(mouse.x, mouse.y);
        ctx.strokeStyle = `rgba(199, 210, 254, ${(1 - md / 145) * 0.40})`;
        ctx.lineWidth = 1.15;
        ctx.stroke();
      }
    }
    requestAnimationFrame(draw);
  };
  requestAnimationFrame(draw);
})();

// ─── 2. Đồng hồ đếm ngược 4 ô (Ngày / Giờ / Phút / Giây) tại thẻ Spotlight ───
(function() {
  const spotEl = document.getElementById('heroSpotCountdown');
  if (!spotEl) return;
  const dEl = document.getElementById('spotDays');
  const hEl = document.getElementById('spotHours');
  const mEl = document.getElementById('spotMins');
  const sEl = document.getElementById('spotSecs');
  const target = new Date(spotEl.dataset.target).getTime();
  const endedLabel = spotEl.dataset.endedLabel || 'LIVE';
  let spotTimer = null;

  // Tính khoảng thời gian còn lại tới mốc `data-target` và cập nhật lên 4 ô số
  const updateSpot = () => {
    const diff = target - Date.now();
    if (diff <= 0) {
      if (dEl) dEl.textContent = '00';
      if (hEl) hEl.textContent = '00';
      if (mEl) mEl.textContent = '00';
      if (sEl) sEl.textContent = endedLabel;
      if (spotTimer) {
        clearInterval(spotTimer);
        spotTimer = null;
      }
      return;
    }
    const d = String(Math.floor(diff / 86400000)).padStart(2, '0');
    const h = String(Math.floor((diff % 86400000) / 3600000)).padStart(2, '0');
    const m = String(Math.floor((diff % 3600000) / 60000)).padStart(2, '0');
    const s = String(Math.floor((diff % 60000) / 1000)).padStart(2, '0');
    if (dEl) dEl.textContent = d;
    if (hEl) hEl.textContent = h;
    if (mEl) mEl.textContent = m;
    if (sEl) sEl.textContent = s;
  };
  updateSpot();
  if (target > Date.now()) {
    spotTimer = setInterval(updateSpot, 1000);
  }
})();

// ─── 3. Chuyển đổi giao diện danh sách dạng Lưới (Grid) hoặc Hàng ngang (List) ───
(function() {
  const container = document.getElementById('seminarsContainer');
  const btns = document.querySelectorAll('.js-view-toggle');
  if (!container || !btns.length) return;

  const applyMode = (mode) => {
    container.classList.toggle('seminars-list-mode', mode === 'list');
    btns.forEach(b => b.classList.toggle('active', b.dataset.mode === mode));
    localStorage.setItem('seminar_view_mode', mode);
  };

  // Khôi phục chế độ hiển thị người dùng đã chọn trước đó
  const savedMode = localStorage.getItem('seminar_view_mode');
  if (savedMode === 'list') applyMode('list');
  btns.forEach(btn => btn.addEventListener('click', () => applyMode(btn.dataset.mode)));
})();

// ─── 4. Cập nhật input ẩn & nhãn hiển thị khi chọn Chủ đề ở thanh tìm kiếm ───
document.querySelectorAll('.js-category-option').forEach(option => {
  option.addEventListener('click', () => {
    const input = document.getElementById('searchCategoryInput');
    const label = document.getElementById('categoryDropdownLabel');
    if (input && label) {
      input.value = option.dataset.value;
      label.textContent = option.dataset.label;
      document.querySelectorAll('.js-category-option').forEach(o => {
        o.classList.remove('active');
        o.querySelector('.js-check-icon')?.classList.add('d-none');
      });
      option.classList.add('active');
      option.querySelector('.js-check-icon')?.classList.remove('d-none');
    }
  });
});

// ─── 5. Hiệu ứng đếm số tăng dần (Count-up) cho các thẻ thống kê Hero ───
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
document.querySelectorAll('.hero-stat-num[data-count]').forEach(el => {
  const target = parseInt(el.dataset.count, 10) || 0;
  if (target <= 0 || prefersReducedMotion) {
    return;
  }
  const duration = 1400;
  const start = performance.now();
  const step = (now) => {
    const progress = Math.min(1, (now - start) / duration);
    const eased = 1 - Math.pow(1 - progress, 3);
    el.textContent = Math.round(target * eased).toLocaleString('vi-VN');
    if (progress < 1) {
      requestAnimationFrame(step);
    }
  };
  el.textContent = '0';
  requestAnimationFrame(step);
});

// Hiệu ứng nghiêng thẻ 3D nhẹ cho khối `.js-tilt`
document.querySelectorAll('.js-tilt').forEach(card => {
  if (prefersReducedMotion) {
    return;
  }
  card.addEventListener('mousemove', (e) => {
    const rect = card.getBoundingClientRect();
    const x = (e.clientX - rect.left) / rect.width - 0.5;
    const y = (e.clientY - rect.top) / rect.height - 0.5;
    card.style.transform = `perspective(900px) rotateY(${x * 10}deg) rotateX(${-y * 10}deg) translateY(-4px)`;
  });
  card.addEventListener('mouseleave', () => {
    card.style.transform = '';
  });
});
