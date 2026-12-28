/**
 * Script giao diện dùng chung toàn trang (Layout App UI):
 * 1. Thanh tiến trình cuộn trang, nút lên đầu trang & Bảng điều hướng nhanh (Ctrl + K)
 * 2. Di chuyển các Modal ra trực tiếp dưới <body> tránh lỗi tầng z-index
 * 3. Nút chuyển đổi giao diện Sáng / Tối kèm hiệu ứng lan tỏa hình tròn
 * 4. Hàm hiển thị Toast thông báo nổi & tự động ẩn Flash message
 * 5. Hàm vẽ thẻ vé QR điện tử bằng Canvas để tải ảnh PNG về máy
 * 6. Hiệu ứng nghiêng thẻ 3D, gợn sóng khi bấm nút & hiệu ứng hiện dần khi cuộn
 */

// ─── 1. Nút lên đầu trang, thanh tiến trình cuộn & Bảng điều hướng nhanh (Ctrl + K) ───
(function() {
  const backTopBtn = document.getElementById('backToTopBtn');
  const topNavbar = document.getElementById('topNavbar');
  const scrollBar = document.getElementById('scrollProgressBar');

  // Cập nhật trạng thái thanh Navbar, nút Back-to-top và % thanh tiến trình khi người dùng cuộn
  const onScroll = () => {
    const scrollTop = window.scrollY || document.documentElement.scrollTop;
    if (backTopBtn) {
      backTopBtn.classList.toggle('is-visible', scrollTop > 360);
    }
    if (topNavbar) {
      topNavbar.classList.toggle('is-scrolled', scrollTop > 24);
    }
    if (scrollBar) {
      const docHeight = document.documentElement.scrollHeight - window.innerHeight;
      const pct = docHeight > 0 ? Math.min(100, (scrollTop / docHeight) * 100) : 0;
      scrollBar.style.width = `${pct}%`;
    }
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  if (backTopBtn) {
    backTopBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  }

  // Bật/tắt Command Palette bằng tổ hợp phím Ctrl + K (hoặc Cmd + K trên macOS)
  const cmdModalEl = document.getElementById('cmdPaletteModal');
  const cmdInput = document.getElementById('cmdSearchInput');
  if (cmdModalEl && window.bootstrap) {
    const cmdModal = new bootstrap.Modal(cmdModalEl);
    document.addEventListener('keydown', (e) => {
      if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
        e.preventDefault();
        cmdModal.toggle();
      }
    });
    // Tự động focus vào ô nhập khi modal vừa mở
    cmdModalEl.addEventListener('shown.bs.modal', () => cmdInput?.focus());
    // Lọc nhanh danh sách lối tắt điều hướng theo từ khóa đang gõ
    cmdInput?.addEventListener('input', () => {
      const q = cmdInput.value.trim().toLowerCase();
      document.querySelectorAll('#cmdQuickList .cmd-item').forEach(item => {
        const hay = (item.textContent + ' ' + (item.dataset.keywords || '')).toLowerCase();
        item.style.display = !q || hay.includes(q) ? '' : 'none';
      });
    });
  }
})();

// ─── 2. Đưa tất cả Bootstrap Modal ra trực tiếp dưới <body> để tránh bị kẹt backdrop ───
document.querySelectorAll('main .modal').forEach(modal => {
  document.body.appendChild(modal);
});

// ─── 3. Nút chuyển chế độ Sáng / Tối kèm hiệu ứng View Transition ───
const themeToggleBtn = document.getElementById('themeToggleBtn');
if (themeToggleBtn) {
  // Áp dụng thuộc tính theme cho cả CSS tùy chỉnh (`data-theme`) và Bootstrap (`data-bs-theme`)
  const applyTheme = (nextTheme) => {
    document.documentElement.setAttribute('data-theme', nextTheme);
    document.documentElement.setAttribute('data-bs-theme', nextTheme);
    localStorage.setItem('seminar_theme', nextTheme);
  };

  themeToggleBtn.addEventListener('click', (event) => {
    const currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
    const nextTheme = currentTheme === 'dark' ? 'light' : 'dark';
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Fallback cho trình duyệt chưa hỗ trợ startViewTransition hoặc người dùng giảm chuyển động
    if (!document.startViewTransition || reduceMotion) {
      document.documentElement.classList.add('theme-animating');
      applyTheme(nextTheme);
      setTimeout(() => document.documentElement.classList.remove('theme-animating'), 500);
      return;
    }

    // Tính tâm và bán kính đường tròn từ vị trí bấm nút để mở rộng vùng chuyển theme
    const x = event.clientX;
    const y = event.clientY;
    const endRadius = Math.hypot(Math.max(x, window.innerWidth - x), Math.max(y, window.innerHeight - y));
    const transition = document.startViewTransition(() => applyTheme(nextTheme));
    transition.ready.then(() => {
      document.documentElement.animate(
        { clipPath: [`circle(0px at ${x}px ${y}px)`, `circle(${endRadius}px at ${x}px ${y}px)`] },
        { duration: 650, easing: 'cubic-bezier(.65,0,.35,1)', pseudoElement: '::view-transition-new(root)' }
      );
    });
  });
}

// ─── 4. Hàm hiển thị Toast thông báo nổi dùng chung toàn ứng dụng ───
window.showToast = function(message, type = 'success') {
  const existing = document.querySelector('.alert-float-dynamic');
  if (existing) existing.remove();
  const el = document.createElement('div');
  el.className = `alert alert-float alert-float-dynamic ${type === 'danger' ? 'alert-danger' : 'alert-success'}`;
  const icon = type === 'danger' ? 'bi-exclamation-triangle-fill' : 'bi-check-circle-fill';
  el.innerHTML = `<i class="bi ${icon} me-1" style="font-size:1.1rem"></i><span></span>`;
  el.querySelector('span').textContent = message;
  document.body.appendChild(el);

  // Tự động mờ dần và xóa Toast sau 4 giây
  setTimeout(() => {
    el.style.transition = 'opacity .35s, transform .35s';
    el.style.opacity = '0';
    el.style.transform = 'translateX(40px)';
    setTimeout(() => el.remove(), 350);
  }, 4000);
};

// Tự động ẩn các thông báo Flash từ session Laravel sau 4.5 giây
document.querySelectorAll('.alert-float').forEach(el => {
  setTimeout(() => {
    el.style.transition = 'opacity .35s, transform .35s';
    el.style.opacity = '0';
    el.style.transform = 'translateX(40px)';
    setTimeout(() => el.remove(), 350);
  }, 4500);
});

// ─── 5. Vẽ thẻ vé QR điện tử bằng HTML5 Canvas để tải ảnh PNG offline ───
window.downloadSeminarTicketPng = function(qrContainerSelector, info) {
  const srcCanvas = document.querySelector(qrContainerSelector + ' canvas');
  const srcImg = document.querySelector(qrContainerSelector + ' img');
  if (!srcCanvas && !srcImg) return;

  const drawPass = (qrSource) => {
    const W = 760, H = 1020;
    const c = document.createElement('canvas');
    c.width = W;
    c.height = H;
    const ctx = c.getContext('2d');

    // Nền thẻ vé trắng bo tròn 4 góc
    ctx.fillStyle = '#ffffff';
    ctx.beginPath();
    ctx.roundRect(0, 0, W, H, 36);
    ctx.fill();

    // Phần đầu thẻ tô gradient cam thương hiệu SeminarHub
    const grad = ctx.createLinearGradient(0, 0, W, 250);
    grad.addColorStop(0, '#DF6112');
    grad.addColorStop(1, '#F28524');
    ctx.fillStyle = grad;
    ctx.beginPath();
    ctx.roundRect(0, 0, W, 250, [36, 36, 0, 0]);
    ctx.fill();

    // Đường viền nhấn mảnh 4px phía dưới phần đầu vé
    ctx.fillStyle = '#FFF3E6';
    ctx.fillRect(0, 246, W, 4);

    // Nhãn đơn vị trên đầu thẻ
    ctx.fillStyle = '#FFF3E6';
    ctx.font = '700 20px "Be Vietnam Pro", Arial, sans-serif';
    ctx.fillText('SEMINARHUB · ĐH TRÀ VINH · VÉ THAM DỰ ĐIỆN TỬ', 48, 58);

    // Tự động ngắt dòng tên buổi seminar tối đa 3 dòng
    ctx.fillStyle = '#ffffff';
    ctx.font = '800 30px "Be Vietnam Pro", Arial, sans-serif';
    const words = String(info.title || 'Seminar học thuật').split(/\s+/);
    let line = '', y = 116, linesDrawn = 0;
    for (let i = 0; i < words.length; i++) {
      const test = line ? line + ' ' + words[i] : words[i];
      if (ctx.measureText(test).width > W - 96 && line) {
        ctx.fillText(line, 48, y);
        line = words[i];
        y += 40;
        linesDrawn++;
        if (linesDrawn >= 2) {
          line += '...';
          break;
        }
      } else {
        line = test;
      }
    }
    if (line && linesDrawn < 3) ctx.fillText(line, 48, y);

    // Khung chứa hình ảnh mã QR ở giữa vé
    const qrSize = 330, qrX = (W - qrSize) / 2, qrY = 296;
    ctx.strokeStyle = '#cbd5e1';
    ctx.lineWidth = 2;
    ctx.beginPath();
    ctx.roundRect(qrX - 24, qrY - 24, qrSize + 48, qrSize + 48, 24);
    ctx.stroke();
    ctx.drawImage(qrSource, qrX, qrY, qrSize, qrSize);

    // Nhãn mã vé (REG-xxxxx)
    const codeText = info.code || 'REG-TICKET';
    ctx.fillStyle = '#FFF4EB';
    ctx.beginPath();
    ctx.roundRect(W / 2 - 140, 692, 280, 48, 24);
    ctx.fill();
    ctx.fillStyle = '#C8500B';
    ctx.font = '700 24px monospace';
    ctx.textAlign = 'center';
    ctx.fillText(codeText, W / 2, 724);
    ctx.textAlign = 'left';

    // Đường nét đứt phân cách cuống vé
    ctx.strokeStyle = '#cbd5e1';
    ctx.setLineDash([10, 8]);
    ctx.beginPath();
    ctx.moveTo(40, 774);
    ctx.lineTo(W - 40, 774);
    ctx.stroke();
    ctx.setLineDash([]);

    // In 4 thông tin chi tiết ở phần chân vé
    const rows = [
      ['NGƯỜI THAM DỰ', info.attendee || 'Sinh viên TVU'],
      ['MSSV / MÃ CB', info.studentCode || 'Chưa cập nhật'],
      ['THỜI GIAN', info.time || ''],
      ['ĐỊA ĐIỂM', info.location || ''],
    ];
    rows.forEach((r, idx) => {
      const colX = idx % 2 === 0 ? 48 : W / 2 + 12;
      const rowY = idx < 2 ? 824 : 914;
      ctx.fillStyle = '#64748b';
      ctx.font = '700 16px "Be Vietnam Pro", Arial, sans-serif';
      ctx.fillText(r[0], colX, rowY);
      ctx.fillStyle = '#0f172a';
      ctx.font = '700 22px "Be Vietnam Pro", Arial, sans-serif';
      const val = String(r[1]);
      ctx.fillText(val.length > 26 ? val.slice(0, 25) + '…' : val, colX, rowY + 32);
    });

    // Kích hoạt tải file PNG xuống máy người dùng
    const a = document.createElement('a');
    a.href = c.toDataURL('image/png');
    a.download = `ve-qr-${codeText}.png`;
    a.click();
    window.showToast?.('Đã tải ảnh thẻ vé QR về máy!');
  };

  if (srcCanvas) {
    drawPass(srcCanvas);
  } else if (srcImg) {
    if (srcImg.complete) drawPass(srcImg);
    else srcImg.onload = () => drawPass(srcImg);
  }
};

// ─── 6. Hiệu ứng nghiêng thẻ 3D, gợn sóng khi nhấn nút & hiện dần khi cuộn ───
if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
  // Nghiêng thẻ nhẹ theo vị trí con trỏ chuột trên Seminar Card & Bento Card
  document.querySelectorAll('.js-tilt-glass').forEach(card => {
    const maxTilt = card.classList.contains('seminar-card') ? 3.8 : 6.0;
    card.addEventListener('mousemove', (e) => {
      const rect = card.getBoundingClientRect();
      const nx = (e.clientX - rect.left) / rect.width - 0.5;
      const ny = (e.clientY - rect.top) / rect.height - 0.5;
      card.style.transform = `perspective(1100px) rotateY(${nx * maxTilt}deg) rotateX(${-ny * maxTilt}deg) translateY(-5px)`;
    }, { passive: true });
    card.addEventListener('mouseleave', () => {
      card.style.transform = '';
    });
  });

  // Tạo hiệu ứng gợn sóng chất lỏng (Liquid Ripple) tại đúng điểm click trên nút
  document.querySelectorAll('.js-ripple, .btn-primary-custom, .apple-btn-primary, .apple-btn-secondary, .filter-chip').forEach(btn => {
    btn.style.position = btn.style.position || 'relative';
    btn.style.overflow = 'hidden';
    btn.addEventListener('click', (e) => {
      const rect = btn.getBoundingClientRect();
      const size = Math.max(rect.width, rect.height) * 0.85;
      const ripple = document.createElement('span');
      ripple.className = 'liquid-ripple';
      ripple.style.width = ripple.style.height = `${size}px`;
      ripple.style.left = `${e.clientX - rect.left - size / 2}px`;
      ripple.style.top = `${e.clientY - rect.top - size / 2}px`;
      btn.appendChild(ripple);
      setTimeout(() => ripple.remove(), 650);
    });
  });

  // Hiệu ứng hút nhẹ nút Hero về phía con trỏ chuột (Magnetic spring)
  document.querySelectorAll('.js-magnetic').forEach(btn => {
    btn.addEventListener('mousemove', (e) => {
      const rect = btn.getBoundingClientRect();
      const dx = (e.clientX - rect.left - rect.width / 2) * 0.18;
      const dy = (e.clientY - rect.top - rect.height / 2) * 0.24;
      btn.style.transform = `translate3d(${dx}px, ${dy - 2}px, 0) scale(1.02)`;
    }, { passive: true });
    btn.addEventListener('mouseleave', () => {
      btn.style.transform = '';
    });
  });

  // Dịch chuyển parallax nhẹ cho các khối trang trí có thuộc tính `data-parallax`
  const parallaxEls = document.querySelectorAll('[data-parallax]');
  if (parallaxEls.length) {
    window.addEventListener('mousemove', (e) => {
      const rx = (e.clientX / window.innerWidth) - 0.5;
      const ry = (e.clientY / window.innerHeight) - 0.5;
      parallaxEls.forEach(el => {
        const depth = parseFloat(el.dataset.parallax) || 12;
        el.style.marginLeft = `${rx * depth}px`;
        el.style.marginTop = `${ry * depth}px`;
      });
    }, { passive: true });
  }
}

// Quan sát các phần tử có class `.reveal` / `.reveal-stagger` để hiện mượt khi cuộn tới
if ('IntersectionObserver' in window) {
  document.documentElement.classList.add('js-reveal');
  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        revealObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });
  document.querySelectorAll('.reveal, .reveal-stagger').forEach(el => revealObserver.observe(el));
}
