const IS_VIEW_PAGE = /\/view\//.test(window.location.pathname);

function resolveAssetUrl(url) {
  if (!url || /^(?:[a-z]+:|\/\/|#)/i.test(url)) return url;
  if (IS_VIEW_PAGE) {
    if (/^(?:css\/|js\/|Icon\/|images\/)/.test(url)) return '../' + url;
  } else if (/^\.\.\/(?:css\/|js\/|Icon\/|images\/)/.test(url)) {
    return url.slice(3);
  }
  return url;
}

document.addEventListener('DOMContentLoaded', () => {
  if (!IS_VIEW_PAGE) return;

  const fixElementUrl = element => {
    ['href', 'src'].forEach(attribute => {
      if (!element.hasAttribute || !element.hasAttribute(attribute)) return;
      const value = element.getAttribute(attribute);
      const resolved = resolveAssetUrl(value);
      if (resolved && resolved !== value) {
        element.setAttribute(attribute, resolved);
      }
    });
  };

  const fixViewUrls = root => {
    if (root.nodeType === 1) fixElementUrl(root);
    root.querySelectorAll?.('link[href], script[src], img[src], a[href]').forEach(fixElementUrl);
  };

  fixViewUrls(document);

  const urlObserver = new MutationObserver(mutations => {
    mutations.forEach(mutation => {
      if (mutation.type === 'attributes') {
        fixElementUrl(mutation.target);
        return;
      }
      mutation.addedNodes.forEach(node => {
        if (node.nodeType !== 1) return;
        fixViewUrls(node);
      });
    });
  });
  urlObserver.observe(document.body, { childList: true, subtree: true, attributes: true, attributeFilter: ['src', 'href'] });
});

let PRODUCTS = [];

function getCurrentUser() {
  return JSON.parse(localStorage.getItem('ems_user') || 'null');
}

async function syncSessionUser() {
  try {
    const res = await fetch('/api/me', { headers: { Accept: 'application/json' } });
    const user = await res.json();
    if (user && user.email) {
      localStorage.setItem('ems_user', JSON.stringify(user));
      return user;
    }
    localStorage.removeItem('ems_user');
    return null;
  } catch (e) {
    return getCurrentUser();
  }
}

async function syncProductsFromDb() {
  try {
    const res = await fetch('/api/produk', { headers: { Accept: 'application/json' } });
    const list = await res.json();
    if (Array.isArray(list) && list.length > 0) {
      PRODUCTS = list.map(p => ({ ...p, image: resolveAssetUrl(p.image) }));
      if (typeof renderProducts === 'function') renderProducts();
      if (typeof renderFeaturedProducts === 'function') renderFeaturedProducts();
      if (typeof updateCartBadge === 'function') updateCartBadge();
    }
  } catch (e) {}
}

function requireAuth() {
  const user = getCurrentUser();
  if (!user) {
    window.location.href = IS_VIEW_PAGE ? '../index.html' : 'index.html';
    return null;
  }
  return user;
}

function logout() {
  if (confirm('Apakah Anda yakin ingin keluar?')) {
    localStorage.removeItem('ems_user');
    window.location.href = '/keluar';
  }
}

function getCartKey() {
  const u = getCurrentUser();
  return u && u.email ? 'ems_cart_' + u.email : 'ems_cart_guest';
}

let CART_ITEMS = [];

function getCart() {
  return CART_ITEMS;
}

function saveCart(cart) {
  CART_ITEMS = cart;
  updateCartBadge();
}

async function loadCart() {
  try {
    const res = await fetch('/api/keranjang', { headers: { Accept: 'application/json' } });
    if (!res.ok) {
      CART_ITEMS = [];
      updateCartBadge();
      return CART_ITEMS;
    }
    const data = await res.json();
    CART_ITEMS = data.map(k => ({ id: k.produk_id, qty: k.qty, keranjangId: k.id }));
    updateCartBadge();
  } catch (e) {
    CART_ITEMS = [];
  }
  return CART_ITEMS;
}

async function addToCart(productId, qty = 1) {
  const res = await fetch('/api/keranjang', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
    body: JSON.stringify({ produk_id: productId, qty: qty })
  });

  if (!res.ok) {
    showToast('Silakan masuk dulu untuk berbelanja.', 'error');
    return;
  }

  const product = PRODUCTS.find(p => p.id === productId);
  await loadCart();
  showToast(`${product ? product.name : 'Produk'} berhasil ditambahkan ke keranjang!`, 'success');
  if (typeof renderCart === 'function') renderCart();
}

function updateCartBadge() {
  const cart = getCart();
  const total = cart.reduce((sum, item) => sum + item.qty, 0);
  const badges = document.querySelectorAll('#cart-badge');
  badges.forEach(b => {
    b.textContent = total;
    b.style.display = total > 0 ? 'flex' : 'none';
  });
}

function getCartTotal() {
  const cart = getCart();
  return cart.reduce((sum, item) => {
    const p = PRODUCTS.find(pr => pr.id === item.id);
    return sum + (p ? p.price * item.qty : 0);
  }, 0);
}

function formatRupiah(amount) {
  return 'Rp ' + Number(amount || 0).toLocaleString('id-ID');
}

function formatDate(dateStr) {
  const d = new Date(dateStr);
  return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
}

function formatDateTime(dateStr) {
  const d = new Date(dateStr);
  return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }) +
    ' ' + d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
}

function showToast(message, type = 'default') {
  const toast = document.getElementById('toast');
  if (!toast) return;
  toast.textContent = message;
  toast.className = 'toast show';
  if (type !== 'default') toast.classList.add(type);
  setTimeout(() => { toast.className = 'toast'; }, 3000);
}

function initNavbar() {
  const user = getCurrentUser();
  if (!user) return;
  const navAvatar = document.getElementById('nav-avatar');
  const dropdownAvatar = document.getElementById('dropdown-avatar');
  const dropdownName = document.getElementById('dropdown-name');
  const dropdownEmail = document.getElementById('dropdown-email');
  const initial = (user.name || 'U')[0].toUpperCase();
  if (navAvatar) navAvatar.textContent = initial;
  if (dropdownAvatar) dropdownAvatar.textContent = initial;
  if (dropdownName) dropdownName.textContent = user.name || 'Pengguna';
  if (dropdownEmail) dropdownEmail.textContent = user.email || '';
  if (user.role === 'admin') {
    const badge = document.createElement('span');
    badge.style.cssText = 'background:#2d7a2d;color:white;font-size:0.7rem;padding:2px 8px;border-radius:999px;font-weight:700;margin-left:6px;';
    badge.textContent = 'ADMIN';
    if (navAvatar && navAvatar.parentElement) navAvatar.parentElement.appendChild(badge);
  }
  updateCartBadge();
  window.addEventListener('scroll', () => {
    const navbar = document.getElementById('navbar');
    if (navbar) navbar.classList.toggle('scrolled', window.scrollY > 20);
  });
}

function toggleUserMenu() {
  const dropdown = document.getElementById('user-dropdown');
  if (dropdown) dropdown.classList.toggle('open');
}

document.addEventListener('click', (e) => {
  const navUser = document.querySelector('.nav-user');
  if (navUser && !navUser.contains(e.target)) {
    const dropdown = document.getElementById('user-dropdown');
    if (dropdown) dropdown.classList.remove('open');
  }
});

function togglePassword(inputId, btn) {
  const input = document.getElementById(inputId);
  if (!input) return;
  const isCurrentlyPassword = (input.type === 'password');
  input.type = isCurrentlyPassword ? 'text' : 'password';
  const button = btn || (typeof event !== 'undefined' && event ? event.currentTarget : null) || (input.parentElement ? input.parentElement.querySelector('.password-toggle') : null);
  if (button) {
    const img = button.querySelector('img') || (button.tagName === 'IMG' ? button : null);
    if (img) {
      img.src = resolveAssetUrl(isCurrentlyPassword ? 'Icon/show.png' : 'Icon/invisible.png');
      img.alt = isCurrentlyPassword ? 'Sembunyikan password' : 'Lihat password';
    }
  }
}

function getOrders() {
  const defaultOrders = [
    {
      id: 'EMS-001',
      userId: 'demo@user.com',
      date: '2026-10-25T15:39:00.000Z',
      items: [{ id: 7, qty: 2 }],
      deliveryMethod: 'delivery',
      address: { recipient: 'Budi Santoso', phone: '081234567890', detail: 'Jl. Merdeka No. 5, Surabaya', city: 'Surabaya', zip: '60111' },
      paymentMethod: 'transfer',
      paymentDetail: 'BRI',
      status: 'processing',
      proofUrl: 'images/bukti_transfer_bri.svg',
      total: 54000
    },
    {
      id: 'EMS-002',
      userId: 'demo@user.com',
      date: '2026-10-18T15:39:00.000Z',
      items: [{ id: 3, qty: 1 }],
      deliveryMethod: 'pickup',
      pickup: { date: '2026-10-18', time: '15:39' },
      address: { recipient: 'Budi Santoso', phone: '081234567890', detail: 'Jl. Merdeka No. 5, Surabaya', city: 'Surabaya', zip: '60111' },
      paymentMethod: 'ewallet',
      paymentDetail: 'GoPay',
      status: 'done',
      proofUrl: 'images/bukti_transfer_gopay.svg',
      total: 22000
    },
    {
      id: 'EMS-003',
      userId: 'demo@user.com',
      date: '2026-10-10T09:15:00.000Z',
      items: [{ id: 4, qty: 2 }],
      deliveryMethod: 'delivery',
      address: { recipient: 'Budi Santoso', phone: '081234567890', detail: 'Jl. Merdeka No. 5, Surabaya', city: 'Surabaya', zip: '60111' },
      paymentMethod: 'transfer',
      paymentDetail: 'BRI',
      status: 'cancelled',
      proofUrl: null,
      total: 20000
    }
  ];
  let stored = JSON.parse(localStorage.getItem('ems_orders') || 'null');
  if (!stored || !Array.isArray(stored) || stored.length === 0) {
    localStorage.setItem('ems_orders', JSON.stringify(defaultOrders));
    return defaultOrders;
  }
  let needSave = false;
  stored.forEach(o => {
    if (o.id === 'EMS-001' && !o.proofUrl) {
      o.proofUrl = 'images/bukti_transfer_bri.svg';
      needSave = true;
    }
    if (o.id === 'EMS-002' && (!o.proofUrl || o.paymentMethod === 'ewallet' || o.paymentDetail === 'GoPay')) {
      o.proofUrl = 'images/bukti_transfer_gopay.svg';
      needSave = true;
    }
  });
  const hasCancelled = stored.some(o => o.status === 'cancelled' || o.status === 'dibatalkan');
  if (!hasCancelled) {
    stored.push(defaultOrders[2]);
    needSave = true;
  }
  if (needSave) {
    localStorage.setItem('ems_orders', JSON.stringify(stored));
  }
  return stored;
}

function saveOrders(orders) {
  localStorage.setItem('ems_orders', JSON.stringify(orders));
  try {
    window.dispatchEvent(new CustomEvent('ems_orders_updated', { detail: orders }));
  } catch (e) {}
}

function getStatusInfo(status) {
  const s = (status || 'pending').toLowerCase();
  const map = {
    pending: { label: 'Menunggu Pembayaran', icon: '⏳', class: 'status-pending' },
    processing: { label: 'Sedang Diproses', icon: '⚙️', class: 'status-processing' },
    diproses: { label: 'Sedang Diproses', icon: '⚙️', class: 'status-processing' },
    shipped: { label: 'Dikirim', icon: '🚚', class: 'status-shipped' },
    dikirim: { label: 'Dikirim', icon: '🚚', class: 'status-shipped' },
    ready: { label: 'Siap Diambil', icon: '🏪', class: 'status-ready' },
    done: { label: 'Selesai', icon: '✅', class: 'status-done' },
    selesai: { label: 'Selesai', icon: '✅', class: 'status-done' },
    cancelled: { label: 'Dibatalkan', icon: '❌', class: 'status-cancelled' },
    dibatalkan: { label: 'Dibatalkan', icon: '❌', class: 'status-cancelled' }
  };
  return map[s] || { label: status, icon: '📦', class: 'status-pending' };
}

document.addEventListener('DOMContentLoaded', async () => {
  await syncSessionUser();
  await syncProductsFromDb();
  await loadCart();
  initNavbar();
});