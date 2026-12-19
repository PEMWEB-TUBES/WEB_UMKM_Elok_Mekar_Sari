

function initProfile() {
  const user = requireAuth();
  if (!user) return;
  renderUserInfo(user);
  renderAddressForm(user);
  renderPasswordSection();
  renderOrderHistory(user);
}

function renderUserInfo(user) {
  const nameDisplay = document.getElementById('profile-name-display');
  const emailDisplay = document.getElementById('profile-email-display');
  const avatar = document.getElementById('profile-avatar-display');
  const nameInput = document.getElementById('pf-name');
  const emailInput = document.getElementById('pf-email');
  const phoneInput = document.getElementById('pf-phone');

  const nama = user.name || 'Nama Pengguna';
  const email = user.email || 'email@contoh.com';

  if (nameDisplay) nameDisplay.textContent = nama;
  if (emailDisplay) emailDisplay.textContent = email;
  if (avatar) avatar.textContent = nama.charAt(0).toUpperCase();
  if (nameInput) nameInput.value = user.name || '';
  if (emailInput) emailInput.value = user.email || '';
  if (phoneInput) phoneInput.value = user.phone || '';

  const genderInput = document.getElementById('pf-gender');
  const dobInput = document.getElementById('pf-dob');
  if (genderInput) genderInput.value = user.gender || '';
  if (dobInput) dobInput.value = (user.dob || '').slice(0, 10);
}

async function saveProfile(event) {
  if (event) event.preventDefault();
  const name = document.getElementById('pf-name').value.trim();
  const phone = document.getElementById('pf-phone').value.trim();
  const gender = document.getElementById('pf-gender')?.value || '';
  const dob = document.getElementById('pf-dob')?.value || '';
  if (!name) {
    showToast('Nama wajib diisi.', 'error');
    return;
  }

  const res = await fetch('/api/profile', {
    method: 'PUT',
    headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
    body: JSON.stringify({ name, phone, gender, dob })
  });

  if (!res.ok) {
    showToast('Gagal menyimpan profil.', 'error');
    return;
  }

  const data = await res.json();
  localStorage.setItem('ems_user', JSON.stringify(data.user));
  renderUserInfo({ ...data.user, gender, dob });
  showToast('Data profil berhasil disimpan.', 'success');
}

function showSection(name, btn) {
  document.querySelectorAll('.profile-section').forEach(el => {
    el.classList.add('hidden');
    el.classList.remove('active');
  });
  const target = document.getElementById('section-' + name);
  if (target) {
    target.classList.remove('hidden');
    target.classList.add('active');
  }
  document.querySelectorAll('.profile-nav-item').forEach(b => b.classList.remove('active'));
  if (btn) btn.classList.add('active');
}

function toggleAddAddress() {
  const form = document.getElementById('add-address-form');
  if (form) form.classList.toggle('hidden');
}

function renderAddressForm(user) {
  const fields = {
    label: document.getElementById('addr-label'),
    detail: document.getElementById('addr-detail'),
    city: document.getElementById('addr-city'),
    zip: document.getElementById('addr-zip')
  };
  const addr = {
    label: user.address_label || '',
    detail: user.address_detail || '',
    city: user.address_city || '',
    zip: user.address_zip || ''
  };
  Object.entries(fields).forEach(([key, el]) => {
    if (el) el.value = addr[key] || '';
  });
}

async function saveAddress() {
  const label = document.getElementById('addr-label').value.trim();
  const detail = document.getElementById('addr-detail').value.trim();
  const city = document.getElementById('addr-city').value.trim();
  const zip = document.getElementById('addr-zip').value.trim();
  if (!label || !detail || !city || !zip) {
    showToast('Semua kolom alamat wajib diisi.', 'error');
    return;
  }

  const res = await fetch('/api/profile/address', {
    method: 'PUT',
    headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
    body: JSON.stringify({ label, detail, city, zip })
  });

  if (!res.ok) {
    showToast('Gagal menyimpan alamat.', 'error');
    return;
  }

  const user = { ...getCurrentUser(), address_label: label, address_detail: detail, address_city: city, address_zip: zip };
  localStorage.setItem('ems_user', JSON.stringify(user));
  showToast('Alamat berhasil disimpan.', 'success');
}

function renderPasswordSection() {
  const toggleBtn = document.getElementById('toggle-password-btn');
  if (toggleBtn) toggleBtn.addEventListener('click', () => togglePassword('new-password'));
}

async function changePassword(event) {
  if (event) event.preventDefault();
  const oldPwd = document.getElementById('old-password').value;
  const pwd = document.getElementById('new-password').value;
  const confirmPwd = document.getElementById('confirm-password').value;

  if (!oldPwd || !pwd || pwd.length < 8) {
    showToast('Isi password lama dan password baru (min. 8 karakter).', 'error');
    return;
  }
  if (pwd !== confirmPwd) {
    showToast('Konfirmasi password tidak cocok.', 'error');
    return;
  }

  const res = await fetch('/api/profile/password', {
    method: 'PUT',
    headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
    body: JSON.stringify({ current_password: oldPwd, password: pwd, password_confirmation: confirmPwd })
  });

  if (!res.ok) {
    const data = await res.json().catch(() => ({}));
    showToast(data.message || 'Gagal mengubah password.', 'error');
    return;
  }

  showToast('Password berhasil diubah.', 'success');
  document.getElementById('old-password').value = '';
  document.getElementById('new-password').value = '';
  document.getElementById('confirm-password').value = '';
}

async function renderOrderHistory(user) {
  const container = document.getElementById('order-history') || document.getElementById('recent-orders-list');
  if (!container) return;

  let orders = [];
  try {
    const res = await fetch('/api/pesanan', { headers: { Accept: 'application/json' } });
    if (res.ok) orders = await res.json();
  } catch (e) {}

  if (!orders.length) {
    container.innerHTML = '<p class="empty-state">Belum ada pesanan.</p>';
    return;
  }

  container.innerHTML = '';
  orders.forEach(order => {
    const card = document.createElement('div');
    card.className = 'order-history-card';
    const statusInfo = getStatusInfo(order.status === 'menunggu' ? 'pending' : order.status);
    const date = formatDateTime(order.tanggal);
    const items = order.items.map(i => `${i.nama_produk} x${i.qty}`).join(', ');
    card.innerHTML = `
      <div class="order-history-header">
        <span class="order-id">${order.kode}</span>
        <span class="order-date">${date}</span>
        <span class="status-badge ${statusInfo.class}">${statusInfo.icon} ${statusInfo.label}</span>
      </div>
      <div class="order-items">${items}</div>
      <div class="order-total"><strong>Total: ${formatRupiah(order.total)}</strong></div>
    `;
    container.appendChild(card);
  });
}

document.addEventListener('DOMContentLoaded', async () => {
  await syncSessionUser();
  initProfile();
  const saveProfileBtn = document.getElementById('save-profile-btn');
  if (saveProfileBtn) saveProfileBtn.addEventListener('click', saveProfile);
  const saveAddrBtn = document.getElementById('save-address-btn');
  if (saveAddrBtn) saveAddrBtn.addEventListener('click', saveAddress);
  const changePwdBtn = document.getElementById('change-pwd-btn');
  if (changePwdBtn) changePwdBtn.addEventListener('click', changePassword);
});
