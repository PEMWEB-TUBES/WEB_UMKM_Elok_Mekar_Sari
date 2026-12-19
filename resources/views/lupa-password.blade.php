<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lupa Password - Elok Mekar Sari</title>
  <meta name="description" content="Reset password akun Elok Mekar Sari Anda dengan mudah dan aman.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="../css/auth.css">
  <style>
    .fp-step { display: none; animation: fadeIn 0.3s ease; }
    .fp-step.active { display: block; }
    .fp-progress { display: flex; align-items: center; justify-content: center; margin-bottom: 30px; }
    .fp-progress-step { display: flex; flex-direction: column; align-items: center; gap: 6px; }
    .fp-progress-circle {
      width: 34px; height: 34px; border-radius: 50%; background: #edf2ed; border: 2px solid #dce4dc;
      display: flex; align-items: center; justify-content: center; font-size: 0.8rem; font-weight: 700;
      color: #888; transition: all 0.3s ease; position: relative; z-index: 1;
    }
    .fp-progress-circle.active { background: #2d7a2d; border-color: #2d7a2d; color: #fff; box-shadow: 0 0 0 4px rgba(45,122,45,0.15); }
    .fp-progress-circle.done { background: #2d7a2d; border-color: #2d7a2d; color: #fff; }
    .fp-progress-circle.done::after { content: '✓'; }
    .fp-progress-label { font-size: 0.74rem; color: #888; font-weight: 500; white-space: nowrap; }
    .fp-progress-label.active { color: #2d7a2d; font-weight: 700; }
    .fp-progress-line { flex: 1; height: 2px; background: #dce4dc; min-width: 30px; max-width: 60px; margin: 0 4px 22px; transition: background 0.3s ease; }
    .fp-progress-line.done { background: #2d7a2d; }
    .otp-group { display: flex; gap: 10px; justify-content: center; margin: 20px 0; }
    .otp-input {
      width: 48px; height: 56px; text-align: center; font-size: 1.4rem; font-weight: 700;
      font-family: 'Outfit', sans-serif; border: 1.5px solid #dce4dc; border-radius: 11px;
      background: #fafcfa; color: #1a1a2e; outline: none; transition: all 0.2s ease;
    }
    .otp-input:focus { border-color: #2d7a2d; box-shadow: 0 0 0 3px rgba(45, 122, 45, 0.12); background: #fff; }
    .otp-input.filled { border-color: #2d7a2d; background: #f0faf0; }
    .email-pill {
      display: inline-flex; align-items: center; gap: 8px; background: #edf7ee; border: 1.5px solid #c8e6c9;
      border-radius: 50px; padding: 6px 16px; font-size: 0.88rem; font-weight: 600; color: #2d7a2d; margin: 10px 0 18px;
    }
    .email-pill img { width: 15px; height: 15px; opacity: 0.8; }
    .resend-row { text-align: center; font-size: 0.87rem; color: #666; margin-top: 14px; }
    .resend-link {
      color: #2d7a2d; font-weight: 600; cursor: pointer; text-decoration: none; background: none;
      border: none; font-family: 'Outfit', sans-serif; font-size: 0.87rem;
    }
    .resend-link:hover { text-decoration: underline; }
    #resend-timer { font-weight: 700; }
    .success-icon {
      width: 72px; height: 72px; background: linear-gradient(135deg, #43a047, #2d7a2d); border-radius: 50%;
      display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 2rem;
      box-shadow: 0 8px 24px rgba(45, 122, 45, 0.25); animation: popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    @keyframes popIn { from { transform: scale(0); opacity: 0; } to { transform: scale(1); opacity: 1; } }
    .password-strength { margin-top: 6px; height: 4px; border-radius: 3px; background: #eee; overflow: hidden; }
    .password-strength-bar { height: 100%; border-radius: 3px; transition: all 0.4s ease; width: 0%; }
    .strength-text { font-size: 0.78rem; margin-top: 5px; font-weight: 600; }
    .back-link {
      display: inline-flex; align-items: center; gap: 6px; color: #556b55; font-size: 0.88rem;
      font-weight: 600; text-decoration: none; margin-bottom: 22px; transition: color 0.2s;
    }
    .back-link:hover { color: #2d7a2d; }
    .back-link-arrow { font-size: 1rem; }
    .input-wrapper input.no-icon { padding-left: 16px; }
    .help-text { font-size: 0.84rem; color: #778; margin-top: 5px; line-height: 1.4; }
  </style>
</head>
<body class="auth-body">
  <div class="auth-wrapper">
    <div class="auth-card">
      <div class="auth-brand-header">
        <h1 class="brand-title">ELOK MEKAR SARI</h1>
        <p class="brand-subtitle">Reset Password Akun Anda</p>
      </div>
      <div class="fp-progress" id="fp-progress">
        <div class="fp-progress-step">
          <div class="fp-progress-circle active" id="circle-1">1</div>
          <div class="fp-progress-label active" id="label-1">Email</div>
        </div>
        <div class="fp-progress-line" id="line-1"></div>
        <div class="fp-progress-step">
          <div class="fp-progress-circle" id="circle-2">2</div>
          <div class="fp-progress-label" id="label-2">Kode OTP</div>
        </div>
        <div class="fp-progress-line" id="line-2"></div>
        <div class="fp-progress-step">
          <div class="fp-progress-circle" id="circle-3">3</div>
          <div class="fp-progress-label" id="label-3">Password Baru</div>
        </div>
      </div>
      <div class="fp-step active" id="step-1">
        <a href="../index.html" class="back-link"><span class="back-link-arrow">←</span> Kembali ke halaman masuk</a>
        <div class="form-header-text">
          <h2 class="auth-form-title">Lupa Password?</h2>
          <p class="auth-form-sub">Masukkan alamat email Anda dan kami akan mengirimkan kode verifikasi.</p>
        </div>
        <form id="fp-form-email" novalidate onsubmit="sendOTP(event)">
          <div class="form-group">
            <label for="fp-email">Alamat Email</label>
            <div class="input-wrapper">
              <span class="input-icon"><img src="../Icon/email.png" alt="Email" class="form-icon-img"></span>
              <input type="email" id="fp-email" placeholder="nama@email.com" required autocomplete="email">
            </div>
            <p class="help-text">Masukkan email yang terdaftar pada akun Anda.</p>
          </div>
          <button type="submit" class="btn-auth" id="send-otp-btn"><span>Kirim Kode Verifikasi</span></button>
        </form>
      </div>
      <div class="fp-step" id="step-2">
        <div class="form-header-text">
          <h2 class="auth-form-title">Masukkan Kode OTP</h2>
          <p class="auth-form-sub">Kode 6 digit telah dikirim ke:</p>
          <div style="text-align:center;"><span class="email-pill"><img src="../Icon/email.png" alt=""><span id="display-email">email@contoh.com</span></span></div>
          <p class="auth-form-sub" style="text-align:center;">Periksa kotak masuk / spam Anda.</p>
        </div>
        <div class="otp-group" id="otp-group">
          <input class="otp-input" id="otp-0" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" autocomplete="one-time-code">
          <input class="otp-input" id="otp-1" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]">
          <input class="otp-input" id="otp-2" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]">
          <input class="otp-input" id="otp-3" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]">
          <input class="otp-input" id="otp-4" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]">
          <input class="otp-input" id="otp-5" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]">
        </div>
        <div class="resend-row">Tidak menerima kode? <button class="resend-link" id="resend-btn" onclick="resendOTP()" disabled>Kirim ulang (<span id="resend-timer">60</span>d)</button></div>
        <div style="margin-top:20px;"><button type="button" class="btn-auth" onclick="verifyOTP()"><span>Verifikasi Kode</span></button></div>
        <div style="text-align:center; margin-top:16px;"><button type="button" class="resend-link" onclick="goToStep(1)">← Ubah Email</button></div>
      </div>
      <div class="fp-step" id="step-3">
        <div class="form-header-text">
          <h2 class="auth-form-title">Buat Password Baru</h2>
          <p class="auth-form-sub">Pastikan password baru Anda kuat dan mudah diingat.</p>
        </div>
        <form id="fp-form-password" novalidate onsubmit="resetPassword(event)">
          <div class="form-group">
            <label for="fp-new-password">Password Baru</label>
            <div class="input-wrapper">
              <span class="input-icon"><img src="../Icon/password.png" alt="Password" class="form-icon-img"></span>
              <input type="password" id="fp-new-password" placeholder="Minimal 8 karakter" required autocomplete="new-password" oninput="checkPasswordStrength(this.value)">
              <button type="button" class="password-toggle" onclick="togglePassword('fp-new-password', this)" title="Lihat password"><img src="../Icon/invisible.png" alt="Lihat password" class="password-toggle-img"></button>
            </div>
            <div class="password-strength"><div class="password-strength-bar" id="strength-bar"></div></div>
            <div class="strength-text" id="strength-text"></div>
          </div>
          <div class="form-group">
            <label for="fp-confirm-password">Konfirmasi Password</label>
            <div class="input-wrapper">
              <span class="input-icon"><img src="../Icon/password.png" alt="Password" class="form-icon-img"></span>
              <input type="password" id="fp-confirm-password" placeholder="Ulangi password baru" required autocomplete="new-password">
              <button type="button" class="password-toggle" onclick="togglePassword('fp-confirm-password', this)" title="Lihat password"><img src="../Icon/invisible.png" alt="Lihat password" class="password-toggle-img"></button>
            </div>
          </div>
          <button type="submit" class="btn-auth"><span>Simpan Password Baru</span></button>
        </form>
      </div>
      <div class="fp-step" id="step-4" style="text-align:center; padding: 10px 0;">
        <div class="success-icon">✓</div>
        <h2 class="auth-form-title" style="margin-bottom:10px;">Password Berhasil Diubah!</h2>
        <p class="auth-form-sub" style="margin-bottom:24px;">Password akun Anda telah berhasil diperbarui. Silakan masuk kembali menggunakan password baru Anda.</p>
        <a href="../index.html" class="btn-auth" style="text-decoration:none; display:flex; align-items:center; justify-content:center; gap:8px;"><span>Masuk Sekarang</span></a>
      </div>
    </div>
  </div>
  <div class="toast" id="toast"></div>
  <script src="../js/auth.js"></script>
  <script>
    let currentStep = 1;
    let resendCountdown = null;
    function goToStep(step) {
      document.querySelectorAll('.fp-step').forEach(el => el.classList.remove('active'));
      document.getElementById('step-' + step).classList.add('active');
      currentStep = step;
      updateProgress(step);
    }
    function updateProgress(step) {
      for (let i = 1; i <= 3; i++) {
        const circle = document.getElementById('circle-' + i);
        const label = document.getElementById('label-' + i);
        const line = document.getElementById('line-' + i);
        circle.classList.remove('active', 'done');
        label.classList.remove('active');
        if (i < step) {
          circle.classList.add('done');
          circle.textContent = '';
        } else if (i === step) {
          circle.classList.add('active');
          label.classList.add('active');
          circle.textContent = i;
        } else {
          circle.textContent = i;
        }
        if (line) line.classList.toggle('done', i < step);
      }
    }
    async function sendOTP(event) {
      if (event) event.preventDefault();
      const emailInput = document.getElementById('fp-email');
      const email = emailInput ? emailInput.value.trim() : '';
      if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        showToast('Masukkan alamat email yang valid.', 'error');
        return;
      }
      const res = await fetch('/api/forgot-password', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({ email })
      });
      const data = await res.json();
      if (!res.ok) {
        showToast(data.message || 'Gagal mengirim kode OTP.', 'error');
        return;
      }
      showToast('Kode OTP telah dikirim ke email Anda.', 'success');
      document.getElementById('display-email').textContent = maskEmail(email);
      for (let i = 0; i < 6; i++) {
        const inp = document.getElementById('otp-' + i);
        inp.value = '';
        inp.classList.remove('filled');
      }
      goToStep(2);
      setupOTPInputs();
      startResendTimer();
    }
    function maskEmail(email) {
      const [local, domain] = email.split('@');
      const visible = local.length > 2 ? local.slice(0, 2) : local.slice(0, 1);
      return visible + '***@' + domain;
    }
    function setupOTPInputs() {
      const inputs = document.querySelectorAll('.otp-input');
      inputs.forEach((input, idx) => {
        input.addEventListener('input', () => {
          input.value = input.value.replace(/\D/g, '').slice(0, 1);
          if (input.value) {
            input.classList.add('filled');
            if (idx < inputs.length - 1) inputs[idx + 1].focus();
          } else {
            input.classList.remove('filled');
          }
        });
        input.addEventListener('keydown', (e) => {
          if (e.key === 'Backspace' && !input.value && idx > 0) {
            inputs[idx - 1].focus();
            inputs[idx - 1].value = '';
            inputs[idx - 1].classList.remove('filled');
          }
        });
        input.addEventListener('paste', (e) => {
          e.preventDefault();
          const pasteData = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '');
          for (let i = 0; i < 6 && i < pasteData.length; i++) {
            const target = inputs[i];
            target.value = pasteData[i];
            target.classList.add('filled');
          }
          const nextEmpty = [...inputs].findIndex(inp => !inp.value);
          if (nextEmpty !== -1) inputs[nextEmpty].focus();
          else inputs[5].focus();
        });
      });
      setTimeout(() => inputs[0].focus(), 200);
    }
    function startResendTimer() {
      const btn = document.getElementById('resend-btn');
      const timerEl = document.getElementById('resend-timer');
      btn.disabled = true;
      let seconds = 60;
      timerEl.textContent = seconds;
      if (resendCountdown) clearInterval(resendCountdown);
      resendCountdown = setInterval(() => {
        seconds--;
        timerEl.textContent = seconds;
        if (seconds <= 0) {
          clearInterval(resendCountdown);
          btn.disabled = false;
          btn.textContent = 'Kirim ulang kode';
        }
      }, 1000);
    }
    async function resendOTP() {
      const email = document.getElementById('fp-email').value.trim();
      const res = await fetch('/api/forgot-password', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({ email })
      });
      const data = await res.json();
      if (!res.ok) {
        showToast(data.message || 'Gagal mengirim ulang kode.', 'error');
        return;
      }
      showToast('Kode OTP baru telah dikirim.', 'success');
      const btn = document.getElementById('resend-btn');
      btn.innerHTML = 'Kirim ulang (<span id="resend-timer">60</span>d)';
      startResendTimer();
    }
    async function verifyOTP() {
      let enteredOTP = '';
      for (let i = 0; i < 6; i++) {
        enteredOTP += document.getElementById('otp-' + i).value;
      }
      if (enteredOTP.length < 6) {
        showToast('Masukkan semua 6 digit kode OTP.', 'error');
        return;
      }
      const email = document.getElementById('fp-email').value.trim();
      const res = await fetch('/api/verify-otp', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({ email, otp: enteredOTP })
      });
      const data = await res.json();
      if (!res.ok) {
        showToast(data.message || 'Kode OTP salah. Periksa kembali kode Anda.', 'error');
        document.getElementById('otp-group').style.animation = 'none';
        setTimeout(() => { document.getElementById('otp-group').style.animation = ''; }, 10);
        return;
      }
      showToast('Kode terverifikasi!', 'success');
      setTimeout(() => goToStep(3), 700);
    }
    function checkPasswordStrength(value) {
      const bar = document.getElementById('strength-bar');
      const text = document.getElementById('strength-text');
      let score = 0;
      if (value.length >= 8) score++;
      if (value.length >= 12) score++;
      if (/[A-Z]/.test(value)) score++;
      if (/[0-9]/.test(value)) score++;
      if (/[^A-Za-z0-9]/.test(value)) score++;
      const levels = [
        { label: '', color: '', width: '0%' },
        { label: 'Sangat Lemah', color: '#e53935', width: '20%' },
        { label: 'Lemah', color: '#fb8c00', width: '40%' },
        { label: 'Cukup', color: '#fdd835', width: '60%' },
        { label: 'Kuat', color: '#43a047', width: '80%' },
        { label: 'Sangat Kuat', color: '#2d7a2d', width: '100%' },
      ];
      const lvl = levels[score] || levels[0];
      bar.style.width = lvl.width;
      bar.style.background = lvl.color;
      text.textContent = value ? lvl.label : '';
      text.style.color = lvl.color;
    }
    async function resetPassword(event) {
      if (event) event.preventDefault();
      const newPass = document.getElementById('fp-new-password').value;
      const confirmPass = document.getElementById('fp-confirm-password').value;
      if (!newPass || newPass.length < 8) {
        showToast('Password minimal 8 karakter.', 'error');
        return;
      }
      if (newPass !== confirmPass) {
        showToast('Konfirmasi password tidak cocok.', 'error');
        return;
      }
      let otp = '';
      for (let i = 0; i < 6; i++) {
        otp += document.getElementById('otp-' + i).value;
      }
      const email = document.getElementById('fp-email').value.trim();
      const res = await fetch('/api/reset-password', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({ email, otp, password: newPass, password_confirmation: confirmPass })
      });
      const data = await res.json();
      if (!res.ok) {
        showToast(data.message || 'Gagal mereset password.', 'error');
        return;
      }
      showToast('Password berhasil direset. Silakan masuk.', 'success');
      document.getElementById('fp-progress').style.display = 'none';
      goToStep(4);
    }
  </script>
</body>
</html>
