<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Produk</title>
</head>
<body style="font-family: sans-serif; max-width: 600px; margin: 32px auto; padding: 0 16px;">

  <h1>Edit Produk</h1>

  @if ($errors->any())
    <ul style="color:#b3261e; background:#fdecea; padding:12px 24px; border-radius:8px;">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  @endif

  <form method="POST" action="{{ route('produk.update', $produk) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <p>
      <label>Nama Produk</label><br>
      <input type="text" name="nama" value="{{ old('nama', $produk->nama) }}" required style="width:100%; padding:8px;">
    </p>

    <p>
      <label>Harga (Rp)</label><br>
      <input type="number" name="harga" value="{{ old('harga', $produk->harga) }}" min="0" required style="width:100%; padding:8px;">
    </p>

    <p>
      <label>Stok</label><br>
      <input type="number" name="stok" value="{{ old('stok', $produk->stok) }}" min="0" required style="width:100%; padding:8px;">
    </p>

    <p>
      <label>Gambar Produk</label><br>
      @if ($produk->gambar)
        <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama }}" style="max-width:200px; border-radius:8px; margin-bottom:8px;">
      @else
        <p style="color:#888;">Belum ada gambar.</p>
      @endif
      <input type="file" name="gambar" accept="image/*" onchange="previewGambar(event)">
      <br>
      <img id="preview" alt="Pratinjau" style="max-width:200px; margin-top:8px; display:none; border-radius:8px;">
      <small>Kosongkan jika tidak ingin mengganti gambar.</small>
    </p>

    <p>
      <label>Deskripsi</label><br>
      <textarea name="deskripsi" rows="3" style="width:100%; padding:8px;">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
    </p>

    <button type="submit" style="padding:10px 16px; background:#2e7d32; color:white; border:none; border-radius:6px;">
      Perbarui
    </button>
    <a href="{{ route('produk.index') }}">Batal</a>
  </form>

  <script>
    function previewGambar(e) {
      const img = document.getElementById('preview');
      const file = e.target.files[0];
      if (!file) { img.style.display = 'none'; return; }
      img.src = URL.createObjectURL(file);
      img.style.display = 'block';
    }
  </script>

</body>
</html>