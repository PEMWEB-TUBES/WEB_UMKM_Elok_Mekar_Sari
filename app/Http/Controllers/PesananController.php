<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    public function index()
    {
        $pesanan = Pesanan::with('items')->where('user_id', auth()->id())->latest()->get();

        return response()->json($pesanan->map(fn ($p) => [
            'id' => $p->id,
            'kode' => $p->kode,
            'total' => $p->total,
            'status' => $p->status,
            'metode_pengiriman' => $p->metode_pengiriman,
            'alamat' => $p->alamat,
            'metode_bayar' => $p->metode_bayar,
            'tanggal' => $p->created_at->toISOString(),
            'bukti_bayar' => $p->bukti_bayar ? '/storage/' . $p->bukti_bayar : null,
            'items' => $p->items->map(fn ($i) => [
                'produk_id' => $i->produk_id,
                'nama_produk' => $i->nama_produk,
                'harga' => $i->harga,
                'qty' => $i->qty,
                'subtotal' => $i->subtotal,
            ]),
        ]));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'metode_pengiriman' => ['required', 'in:delivery,pickup'],
            'alamat' => ['nullable', 'string'],
            'metode_bayar' => ['nullable', 'string'],
        ]);

        $keranjang = Keranjang::with('produk')->where('user_id', auth()->id())->get();

        if ($keranjang->isEmpty()) {
            return response()->json(['message' => 'Keranjang kosong.'], 422);
        }

        $pesanan = DB::transaction(function () use ($keranjang, $data) {
            $total = $keranjang->sum(fn ($k) => ($k->produk?->harga ?? 0) * $k->qty);

            $pesanan = Pesanan::create([
                'user_id' => auth()->id(),
                'kode' => 'EMS-' . now()->format('YmdHis') . '-' . auth()->id(),
                'total' => $total,
                'status' => 'menunggu',
                'metode_pengiriman' => $data['metode_pengiriman'],
                'alamat' => $data['alamat'] ?? null,
                'metode_bayar' => $data['metode_bayar'] ?? null,
            ]);

            foreach ($keranjang as $k) {
                $harga = $k->produk?->harga ?? 0;

                $pesanan->items()->create([
                    'produk_id' => $k->produk_id,
                    'nama_produk' => $k->produk?->nama ?? 'Produk',
                    'harga' => $harga,
                    'qty' => $k->qty,
                    'subtotal' => $harga * $k->qty,
                ]);

                if ($k->produk) {
                    $k->produk->decrement('stok', $k->qty);
                }
            }

            Keranjang::where('user_id', auth()->id())->delete();

            return $pesanan;
        });

        return response()->json([
            'message' => 'Pesanan berhasil dibuat.',
            'kode' => $pesanan->kode,
            'id' => $pesanan->id,
        ]);
    }

    public function adminIndex()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $pesanan = Pesanan::with(['items', 'user'])->latest()->get();

        return response()->json($pesanan->map(fn ($p) => [
            'id' => $p->id,
            'kode' => $p->kode,
            'total' => $p->total,
            'status' => $p->status,
            'metode_pengiriman' => $p->metode_pengiriman,
            'alamat' => $p->alamat,
            'metode_bayar' => $p->metode_bayar,
            'tanggal' => $p->created_at->toISOString(),
            'bukti_bayar' => $p->bukti_bayar ? '/storage/' . $p->bukti_bayar : null,
            'pelanggan' => $p->user?->name,
            'email' => $p->user?->email,
            'items' => $p->items->map(fn ($i) => [
                'produk_id' => $i->produk_id,
                'nama_produk' => $i->nama_produk,
                'harga' => $i->harga,
                'qty' => $i->qty,
                'subtotal' => $i->subtotal,
            ]),
        ]));
    }

    public function updateStatus(Request $request, Pesanan $pesanan)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $data = $request->validate([
            'status' => ['required', 'in:menunggu,diproses,siap diambil,dikirim,selesai,dibatalkan'],
        ]);

        $pesanan->update(['status' => $data['status']]);

        return response()->json([
            'message' => 'Status pesanan diperbarui.',
            'status' => $pesanan->status,
        ]);
    }

    public function uploadBukti(Request $request, Pesanan $pesanan)
    {
        abort_if($pesanan->user_id !== auth()->id(), 403);

        $request->validate([
            'bukti' => ['required', 'image', 'max:2048'],
        ]);

        if ($pesanan->bukti_bayar) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($pesanan->bukti_bayar);
        }

        $path = $request->file('bukti')->store('bukti', 'public');
        $pesanan->update(['bukti_bayar' => $path]);

        return response()->json([
            'message' => 'Bukti pembayaran berhasil diupload.',
            'bukti_bayar' => '/storage/' . $path,
        ]);
    }
}