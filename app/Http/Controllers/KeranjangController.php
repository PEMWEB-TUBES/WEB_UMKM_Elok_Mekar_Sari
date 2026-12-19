<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\Produk;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    public function index()
    {
        $items = Keranjang::with('produk')->where('user_id', auth()->id())->get();

        return response()->json($items->map(fn ($k) => [
            'id' => $k->id,
            'produk_id' => $k->produk_id,
            'nama' => $k->produk?->nama,
            'harga' => $k->produk?->harga,
            'gambar' => $k->produk?->gambar ? '/storage/' . $k->produk->gambar : '/images/Nugget_Lele.jpeg',
            'stok' => $k->produk?->stok,
            'qty' => $k->qty,
            'subtotal' => ($k->produk?->harga ?? 0) * $k->qty,
        ]));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'produk_id' => ['required', 'exists:produks,id'],
            'qty' => ['nullable', 'integer', 'min:1'],
        ]);

        $produk = Produk::findOrFail($data['produk_id']);
        $qty = $data['qty'] ?? 1;

        $item = Keranjang::firstOrNew([
            'user_id' => auth()->id(),
            'produk_id' => $produk->id,
        ]);
        $item->qty = min(($item->qty ?? 0) + $qty, $produk->stok);
        $item->save();

        return response()->json(['message' => 'Ditambahkan ke keranjang.', 'qty' => $item->qty]);
    }

    public function update(Request $request, Keranjang $keranjang)
    {
        abort_if($keranjang->user_id !== auth()->id(), 403);

        $data = $request->validate([
            'qty' => ['required', 'integer', 'min:1'],
        ]);

        $stok = $keranjang->produk?->stok ?? $data['qty'];
        $keranjang->update(['qty' => min($data['qty'], $stok)]);

        return response()->json(['message' => 'Keranjang diperbarui.']);
    }

    public function destroy(Keranjang $keranjang)
    {
        abort_if($keranjang->user_id !== auth()->id(), 403);

        $keranjang->delete();

        return response()->json(['message' => 'Item dihapus dari keranjang.']);
    }
}