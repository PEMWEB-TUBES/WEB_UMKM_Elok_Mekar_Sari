<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Produk</title>
</head>
<body style="font-family: sans-serif; max-width: 900px; margin: 32px auto; padding: 0 16px;">

  <h1>Kelola Produk</h1>

  @if (session('sukses'))
    <p style="background:#e8f5e9; color:#1b5e20; padding:10px; border-radius:8px;">
      {{ session('sukses') }}
    </p>
  @endif

  <a href="{{ route('produk.create') }}"
     style="display:inline-block; margin-bottom:16px; padding:8px 14px; background:#2e7d32; color:white; text-decoration:none; border-radius:6px;">
    + Tambah Produk
  </a>

  <table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse:collapse;">
    <thead style="background:#f1f1f1;">
      <tr>
        <th>No</th>
        <th>Gambar</th>
        <th>Nama</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($produk as $i => $p)
        <tr>
          <td>{{ $i + 1 }}</td>
          <td>
            @if ($p->gambar)
              <img src="{{ asset('storage/' . $p->gambar) }}" alt="{{ $p->nama }}" width="60" style="border-radius:6px;">
            @else
              -
            @endif
          </td>
          <td>{{ $p->nama }}</td>
          <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
          <td>{{ $p->stok }}</td>
          <td>
            <a href="{{ route('produk.edit', $p) }}">Edit</a>
            |
            <form method="POST" action="{{ route('produk.destroy', $p) }}"
                  onsubmit="return confirm('Hapus produk ini?')" style="display:inline;">
              @csrf
              @method('DELETE')
              <button type="submit" style="background:none; border:none; color:red; cursor:pointer;">Hapus</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="6">Belum ada produk.</td></tr>
      @endforelse
    </tbody>
  </table>

</body>
</html>