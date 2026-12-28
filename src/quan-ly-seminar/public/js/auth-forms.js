/**
 * Script dùng chung cho các trang xác thực (`login`, `register`, `reset-password`):
 * 1. Nút bật/tắt ẩn hiện mật khẩu
 * 2. Nút điền nhanh tài khoản dùng thử trên trang Đăng nhập
 * 3. Thanh đo độ mạnh mật khẩu trực quan trên trang Đăng ký
 */

// ─── 1. Hàm chuyển đổi trạng thái ẩn / hiện cho ô nhập mật khẩu ───
const togglePasswordVisibility = (input, icon) => {
  if (!input) return;
  const show = input.type === 'password';
  input.type = show ? 'text' : 'password';
  icon?.classList.toggle('bi-eye', !show);
  icon?.classList.toggle('bi-eye-slash', show);
};

// Nút ẩn/hiện mật khẩu tại màn hình Đăng nhập
document.getElementById('toggleLoginPassBtn')?.addEventListener('click', () => {
  togglePasswordVisibility(
    document.getElementById('loginPassword'),
    document.getElementById('toggleLoginPassIcon')
  );
});

// Các nút ẩn/hiện mật khẩu tại màn hình Đăng ký và Đặt lại mật khẩu
document.querySelectorAll('.js-toggle-pw, .js-toggle-reset-pw').forEach(btn => {
  btn.addEventListener('click', () => {
    togglePasswordVisibility(
      document.getElementById(btn.dataset.target),
      btn.querySelector('i')
    );
  });
});

// ─── 2. Tự động điền thông tin tài khoản dùng thử khi nhấn nút chọn nhanh ───
document.querySelectorAll('.js-demo-login').forEach(btn => {
  btn.addEventListener('click', () => {
    const emailInput = document.getElementById('loginEmail');
    const passInput = document.getElementById('loginPassword');
    if (emailInput && passInput) {
      emailInput.value = btn.dataset.email;
      passInput.value = btn.dataset.pass;
      window.showToast?.(`Đã điền nhanh tài khoản ${btn.dataset.role} — bấm Đăng nhập ngay!`);
    }
  });
});

// ─── 3. Đánh giá độ mạnh mật khẩu theo độ dài và độ đa dạng ký tự ───
const pwInput = document.getElementById('regPassword');
const pwBar = document.getElementById('regPwBar');
const pwLabel = document.getElementById('regPwLabel');
pwInput?.addEventListener('input', () => {
  const val = pwInput.value;
  if (!val) {
    pwBar.style.width = '0%';
    pwLabel.textContent = 'Chưa nhập';
    pwLabel.style.color = 'var(--text-muted)';
    return;
  }

  // Cộng điểm độ mạnh dựa trên độ dài, chữ hoa/thường, chữ số và ký tự đặc biệt
  let score = 0;
  if (val.length >= 6) score++;
  if (val.length >= 10) score++;
  if (/[A-Z]/.test(val) && /[a-z]/.test(val)) score++;
  if (/\d/.test(val)) score++;
  if (/[^A-Za-z0-9]/.test(val)) score++;

  if (val.length < 6 || score <= 2) {
    pwBar.style.width = '34%';
    pwBar.style.backgroundColor = '#e11d48';
    pwLabel.textContent = 'Yếu';
    pwLabel.style.color = '#e11d48';
  } else if (score <= 3) {
    pwBar.style.width = '68%';
    pwBar.style.backgroundColor = '#f59e0b';
    pwLabel.textContent = 'Trung bình';
    pwLabel.style.color = '#d97706';
  } else {
    pwBar.style.width = '100%';
    pwBar.style.backgroundColor = '#0d9488';
    pwLabel.textContent = 'Mạnh';
    pwLabel.style.color = '#0d9488';
  }
});
