function renderCart() {
  const cart = getCart();
  const itemsContainer = document.getElementById('cart-items');
  const emptyState = document.getElementById('empty-cart');
  const cartCountEl = document.getElementById('cart-count');
  const subtotalEl = document.getElementById('subtotal');
  const totalPriceEl = document.getElementById('total-price');
  const checkoutBtn = document.getElementById('checkout-btn');

  if (!itemsContainer) return;

  let totalQty = 0;
  let totalAmount = 0;

  if (!cart || cart.length === 0) {
    itemsContainer.innerHTML = '';
    if (emptyState) emptyState.classList.remove('hidden');
    if (cartCountEl) cartCountEl.textContent = '0';
    if (subtotalEl) subtotalEl.textContent = formatRupiah(0);
    if (totalPriceEl) totalPriceEl.textContent = formatRupiah(0);
    if (checkoutBtn) {
      checkoutBtn.disabled = true;
      checkoutBtn.style.opacity = '0.5';
      checkoutBtn.style.cursor = 'not-allowed';
    }
    return;
  }

  if (emptyState) emptyState.classList.add('hidden');
  if (checkoutBtn) {
    checkoutBtn.disabled = false;
    checkoutBtn.style.opacity = '1';
    checkoutBtn.style.cursor = 'pointer';
  }

  itemsContainer.innerHTML = '';

  cart.forEach(item => {
    const product = PRODUCTS.find(p => p.id === item.id);
    if (!product) return;

    const itemSubtotal = product.price * item.qty;
    totalAmount += itemSubtotal;
    totalQty += item.qty;

    const row = document.createElement('div');
    row.className = 'cart-item';
    row.innerHTML = `
      <img src="${product.image}" alt="${product.name}" class="cart-item-img" loading="lazy" />
      <div class="cart-item-info">
        <div class="cart-item-cat">${product.categoryLabel}</div>
        <div class="cart-item-name">${product.name}</div>
        <div class="cart-item-price">${formatRupiah(product.price)}</div>
      </div>
      <div class="cart-item-actions">
        <div class="cart-item-qty-control">
          <button type="button" class="cart-qty-btn" onclick="changeCartQty(${product.id}, -1)">-</button>
          <span class="cart-qty-num">${item.qty}</span>
          <button type="button" class="cart-qty-btn" onclick="changeCartQty(${product.id}, 1)">+</button>
        </div>
        <div class="cart-item-subtotal">${formatRupiah(itemSubtotal)}</div>
        <button type="button" class="cart-remove-btn" onclick="removeCartItem(${product.id})">Hapus</button>
      </div>`;
    itemsContainer.appendChild(row);
  });

  if (cartCountEl) cartCountEl.textContent = totalQty;
  if (subtotalEl) subtotalEl.textContent = formatRupiah(totalAmount);
  if (totalPriceEl) totalPriceEl.textContent = formatRupiah(totalAmount);
}

async function changeCartQty(productId, delta) {
  const item = getCart().find(i => i.id === productId);
  if (!item) return;

  const product = PRODUCTS.find(p => p.id === productId);
  const newQty = item.qty + delta;

  if (newQty <= 0) {
    await removeCartItem(productId);
    return;
  }

  const qty = Math.min(newQty, product ? product.stock : 999);
  await fetch('/api/keranjang/' + item.keranjangId, {
    method: 'PUT',
    headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
    body: JSON.stringify({ qty: qty })
  });

  await loadCart();
  renderCart();
}

async function removeCartItem(productId) {
  const item = getCart().find(i => i.id === productId);
  if (item) {
    await fetch('/api/keranjang/' + item.keranjangId, {
      method: 'DELETE',
      headers: { Accept: 'application/json' }
    });
  }
  await loadCart();
  renderCart();
  showToast('Produk dihapus dari keranjang.', 'default');
}

async function clearCart() {
  const cart = getCart();
  if (!cart.length) return;

  if (confirm('Kosongkan semua produk di keranjang?')) {
    for (const item of cart) {
      await fetch('/api/keranjang/' + item.keranjangId, {
        method: 'DELETE',
        headers: { Accept: 'application/json' }
      });
    }
    await loadCart();
    renderCart();
    showToast('Keranjang telah dikosongkan.', 'default');
  }
}

function proceedToCheckout() {
  const cart = getCart();
  if (!cart || !cart.length) {
    showToast('Keranjang belanja Anda masih kosong.', 'error');
    return;
  }
  window.location.href = '/checkout';
}

document.addEventListener('DOMContentLoaded', async () => {
  if (typeof getCurrentUser === 'function' && !getCurrentUser()) {
    window.location.href = '../index.html';
    return;
  }
  if (typeof syncProductsFromDb === 'function') await syncProductsFromDb();
  await loadCart();
  renderCart();

  const checkoutBtn = document.getElementById('checkout-btn');
  if (checkoutBtn) {
    checkoutBtn.addEventListener('click', (e) => {
      e.preventDefault();
      proceedToCheckout();
    });
  }
});