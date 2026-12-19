<?php

namespace App\Http\Controllers;

use App\Models\PesananItem;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukAdminController extends Controller
{
    private const LABELS = [
        'makanan' => 'Makanan',
        'jamur' => 'Olahan Jamur',
        'lele' => 'Olahan Lele',
        'snack' => 'Snack',
        'minuman' => 'Minuman',
        'lainnya' => 'Lainnya',
    ];

    private function imageUrl(?string $gambar): string
    {
        if (! $gambar) {
            return '/images/Nugget_Lele.jpeg';
        }
        if (preg_match('#^(https?://|/)#', $gambar)) {
            return $gambar;
        }

        return '/storage/' . $gambar;
    }

    public function index()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $terjual = PesananItem::join('pesanans', 'pesanans.id', '=', 'pesanan_items.pesanan_id')
            ->where('pesanans.status', '!=', 'dibatalkan')
            ->whereNotNull('pesanan_items.produk_id')
            ->selectRaw('pesanan_items.produk_id, SUM(pesanan_items.qty) as total')
            ->groupBy('pesanan_items.produk_id')
            ->pluck('total', 'produk_id');

        return response()->json(Produk::latest()->get()->map(fn ($p) => [
            'id' => $p->id,
            'name' => $p->nama,
            'category' => $p->kategori ?? 'lainnya',
            'categoryLabel' => self::LABELS[$p->kategori] ?? 'Lainnya',
            'price' => $p->harga,
            'harga_modal' => $p->harga_modal,
            'stock' => $p->stok,
            'description' => $p->deskripsi,
            'image' => $this->imageUrl($p->gambar),
            'soldCount' => (int) ($terjual[$p->id] ?? 0),
            'active' => true,
        ]));
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $data = $this->validated($request);

        Produk::create($data);

        return response()->json(['message' => 'Produk berhasil ditambahkan.']);
    }

    public function update(Request $request, Produk $produk)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $data = $this->validated($request, $produk);

        $produk->update($data);

        return response()->json(['message' => 'Produk berhasil diperbarui.']);
    }

    public function destroy(Produk $produk)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        if ($produk->gambar && ! preg_match('#^(https?://|/)#', $produk->gambar)) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $produk->delete();

        return response()->json(['message' => 'Produk berhasil dihapus.']);
    }

    private function validated(Request $request, ?Produk $produk = null): array
    {
        $input = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'kategori' => ['nullable', 'string', 'max:30'],
            'harga' => ['required', 'integer', 'min:0'],
            'harga_modal' => ['nullable', 'integer', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
            'gambar' => ['nullable', 'image', 'max:2048'],
            'katalog' => ['nullable', 'string'],
            'gambar_url' => ['nullable', 'string', 'max:255'],
        ]);

        $gambar = $produk?->gambar;

        if ($request->hasFile('gambar')) {
            if ($gambar && ! preg_match('#^(https?://|/)#', $gambar)) {
                Storage::disk('public')->delete($gambar);
            }
            $gambar = $request->file('gambar')->store('produk', 'public');
        } elseif ($request->filled('katalog') && file_exists(public_path('images/' . $request->katalog))) {
            $gambar = 'produk/' . $request->katalog;
            Storage::disk('public')->put($gambar, file_get_contents(public_path('images/' . $request->katalog)));
        } elseif ($request->filled('gambar_url')) {
            $gambar = $request->gambar_url;
        }

        return [
            'nama' => $input['nama'],
            'kategori' => $input['kategori'] ?? null,
            'harga' => $input['harga'],
            'harga_modal' => $input['harga_modal'] ?? null,
            'stok' => $input['stok'],
            'deskripsi' => $input['deskripsi'] ?? null,
            'gambar' => $gambar,
        ];
    }
}
