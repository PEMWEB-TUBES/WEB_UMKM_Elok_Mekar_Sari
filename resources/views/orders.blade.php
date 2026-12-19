<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pesanan Saya - Elok Mekar Sari</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="../css/orders.css">
</head>
<body>

  <nav class="navbar" id="navbar">
    <div class="nav-container">
      <a href="/home" class="nav-brand"><span class="brand-text">Elok Mekar Sari</span></a>
      <div class="nav-links">
        <a href="/home" class="nav-link">Beranda</a>
        <a href="/marketplace" class="nav-link">Produk</a>
        <a href="/orders" class="nav-link active">Pesanan</a>
        <a href="/profile" class="nav-link">Profil</a>
      </div>
      <div class="nav-actions">
        <a href="/cart" class="nav-cart" title="Keranjang">
          <img src="../Icon/keranjang.png" alt="Keranjang" class="nav-icon-img">
          <span class="cart-badge" id="cart-badge">0</span>
        </a>
        <div class="nav-user" onclick="toggleUserMenu()">
          <div class="nav-avatar" id="nav-avatar">U</div>
          <div class="user-dropdown" id="user-dropdown">
            <div class="dropdown-header">
              <div class="dropdown-avatar" id="dropdown-avatar">U</div>
              <div>
                <div class="dropdown-name" id="dropdown-name">Pengguna</div>
                <div class="dropdown-email" id="dropdown-email">user@email.com</div>
              </div>
            </div>
            <div class="dropdown-divider"></div>
            <a href="/profile" class="dropdown-item"><img src="Icon/person.png" alt="" class="dropdown-icon-img"> Profil Saya</a>
            <a href="/orders" class="dropdown-item">📦 Pesanan Saya</a>
            <div class="dropdown-divider"></div>
            <button class="dropdown-item logout-btn" onclick="logout()">Keluar</button>
          </div>
        </div>
      </div>
    </div>
  </nav>

  <div class="page-header">
    <div class="container">
      <h1 class="page-title">📦 Pesanan Saya</h1>
      <p class="page-sub">Pantau status pesanan Anda</p>
    </div>
  </div>

  <div class="container">

    <div class="order-tabs">
      <button class="order-tab active" onclick="filterOrders('all', this)">Semua</button>
      <button class="order-tab" onclick="filterOrders('pending', this)">Menunggu Bayar</button>
      <button class="order-tab" onclick="filterOrders('processing', this)">Diproses</button>
      <button class="order-tab" onclick="filterOrders('shipped', this)">Dikirim</button>
      <button class="order-tab" onclick="filterOrders('ready', this)">Siap Diambil</button>
      <button class="order-tab" onclick="filterOrders('done', this)">Selesai</button>
      <button class="order-tab" onclick="filterOrders('cancelled', this)">Dibatalkan</button>
    </div>

    <div id="orders-list">

    </div>

    <div class="empty-orders hidden" id="empty-orders">
      <div class="empty-icon">📦</div>
      <h3>Belum Ada Pesanan</h3>
      <p>Mulai belanja produk segar dari Elok Mekar Sari</p>
      <a href="/marketplace" class="btn-primary">Mulai Belanja</a>
    </div>
  </div>

  <div class="modal-overlay hidden" id="order-modal" onclick="closeOrderModal(event)">
    <div class="modal-content order-modal-content">
      <button class="modal-close" onclick="closeOrderDetailModal()">✕</button>
      <h3 class="modal-title">Detail Pesanan</h3>
      <div id="order-detail-content"></div>
    </div>
  </div>

  <div class="modal-overlay hidden" id="upload-modal" onclick="closeUploadModal(event)">
    <div class="modal-content upload-modal-content">
      <button class="modal-close" onclick="closeUploadProofModal()">✕</button>
      <h3 class="modal-title">Upload Bukti Pembayaran</h3>
      <p class="upload-modal-note">Pesanan ID: <strong id="upload-order-id"></strong></p>
      <div class="upload-area" id="modal-upload-area" onclick="document.getElementById('modal-proof-file').click()" ondrop="handleModalDrop(event)" ondragover="event.preventDefault()">
        <input type="file" id="modal-proof-file" accept="image/*" onchange="previewModalProof(event)" style="display:none">
        <div id="modal-upload-placeholder">
          <div class="upload-icon"><img src="../Icon/camera.png" alt="Upload Bukti" class="upload-icon-img"></div>
          <p>Klik atau drag foto bukti transfer</p>
          <span>Format: JPG, PNG, JPEG</span>
        </div>
        <img id="modal-proof-preview" class="hidden" alt="Bukti Pembayaran">
      </div>
      <div class="upload-modal-actions">
        <button class="btn-cancel" onclick="closeUploadProofModal()">Batal</button>
        <button class="btn-upload" onclick="submitProof()">Upload Bukti</button>
      </div>
    </div>
  </div>

  <div class="toast" id="toast"></div>
  <script src="../js/app.js"></script>
  <script src="../js/orders.js"></script>
</body>
</html>
