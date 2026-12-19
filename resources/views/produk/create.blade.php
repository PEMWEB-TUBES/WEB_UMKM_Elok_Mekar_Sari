<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Produk</title>
</head>
<body style="font-family: sans-serif; max-width: 600px; margin: 32px auto; padding: 0 16px;">

  <h1>Tambah Produk</h1>

  @if ($errors->any())
    <ul style="color:#b3261e; background:#fdecea; padding:12px 24px; border-radius:8px;">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  @endif

  <form method="POST" action="{{ route('produk.store') }}" enctype="multipart/form-data">
    @csrf

    <p>
      <label>Nama Produk</label><br>
      <input type="text" name="nama" value="{{ old('nama') }}" required style="width:100%; padding:8px;">
    </p>

    <p>
      <label>Harga (Rp)</label><br>
      <input type="number" name="harga" value="{{ old('harga') }}" min="0" required style="width:100%; padding:8px;">
    </p>

    <p>
      <label>Stok</label><br>
      <input type="number" name="stok" value="{{ old('stok', 0) }}" min="0" required style="width:100%; padding:8px;">
    </p>

    <p>
      <label>Gambar Produk (dari file laptop)</label><br>
      <input type="file" name="gambar" accept="image/*" onchange="previewGambar(event)">
      <br>
      <img id="preview" alt="Pratinjau" style="max-width:200px; margin-top:8px; display:none; border-radius:8px;">
    </p>

    <p>
      <label>Deskripsi</label><br>
      <textarea name="deskripsi" rows="3" style="width:100%; padding:8px;">{{ old('deskripsi') }}</textarea>
    </p>

    <button type="submit" style="padding:10px 16px; background:#2e7d32; color:white; border:none; border-radius:6px;">
      Simpan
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