<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProdukAdminController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserAdminController;
use App\Http\Controllers\PesananController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index', [
        'judulToko'     => 'ELOK MEKAR SARI',
        'subJudul'      => 'Marketplace UMKM Kelompok Tani Surabaya',
        'tahunSekarang' => date('Y'),
    ]);
});

Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/keluar', [AuthController::class, 'logout']);

Route::post('/api/forgot-password', [PasswordResetController::class, 'sendOtp']);
Route::post('/api/verify-otp', [PasswordResetController::class, 'verifyOtp']);
Route::post('/api/reset-password', [PasswordResetController::class, 'reset']);

Route::get('/auth/google', [GoogleAuthController::class, 'redirect']);
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback']);

Route::get('/api/me', function () {
    if (! auth()->check()) {
        return response()->json(null);
    }
    return response()->json([
        'name' => auth()->user()->name,
        'email' => auth()->user()->email,
        'phone' => auth()->user()->phone,
        'gender' => auth()->user()->gender,
        'dob' => auth()->user()->dob,
        'role' => auth()->user()->role,
        'address_label' => auth()->user()->address_label,
        'address_detail' => auth()->user()->address_detail,
        'address_city' => auth()->user()->address_city,
        'address_zip' => auth()->user()->address_zip,
    ]);
});

Route::get('/api/produk', function () {
    $labels = [
        'makanan' => 'Makanan',
        'jamur' => 'Olahan Jamur',
        'lele' => 'Olahan Lele',
        'snack' => 'Snack',
        'minuman' => 'Minuman',
        'lainnya' => 'Lainnya',
    ];
    return \App\Models\Produk::all()->map(fn ($p) => [
        'id' => $p->id,
        'name' => $p->nama,
        'category' => $p->kategori ?? 'lainnya',
        'categoryLabel' => $labels[$p->kategori] ?? 'Lainnya',
        'price' => $p->harga,
        'stock' => $p->stok,
        'image' => ! $p->gambar
            ? '/images/Nugget_Lele.jpeg'
            : (preg_match('#^(https?://|/)#', $p->gambar) ? $p->gambar : '/storage/' . $p->gambar),
        'description' => $p->deskripsi ?? '',
        'soldCount' => 0,
    ]);
});

Route::view('/home', 'home');
Route::view('/marketplace', 'marketplace');
Route::view('/cart', 'cart');
Route::view('/checkout', 'checkout');
Route::view('/orders', 'orders');
Route::view('/profile', 'profile');
Route::view('/lupa-password', 'lupa-password');

Route::middleware('auth')->group(function () {
    Route::get('/api/keranjang', [KeranjangController::class, 'index']);
    Route::post('/api/keranjang', [KeranjangController::class, 'store']);
    Route::put('/api/keranjang/{keranjang}', [KeranjangController::class, 'update']);
    Route::delete('/api/keranjang/{keranjang}', [KeranjangController::class, 'destroy']);

    Route::get('/api/pesanan', [PesananController::class, 'index']);
    Route::post('/api/pesanan', [PesananController::class, 'store']);
    Route::get('/api/pesanan-admin', [PesananController::class, 'adminIndex']);
    Route::put('/api/pesanan/{pesanan}/status', [PesananController::class, 'updateStatus']);
    Route::post('/api/pesanan/{pesanan}/bukti', [PesananController::class, 'uploadBukti']);

    Route::get('/api/users-admin', [UserAdminController::class, 'index']);
    Route::put('/api/users-admin/{user}/status', [UserAdminController::class, 'toggleStatus']);
    Route::delete('/api/users-admin/{user}', [UserAdminController::class, 'destroy']);

    Route::put('/api/profile', [ProfileController::class, 'update']);
    Route::put('/api/profile/address', [ProfileController::class, 'updateAddress']);
    Route::put('/api/profile/password', [ProfileController::class, 'updatePassword']);

    Route::get('/api/produk-admin', [ProdukAdminController::class, 'index']);
    Route::post('/api/produk-admin', [ProdukAdminController::class, 'store']);
    Route::put('/api/produk-admin/{produk}', [ProdukAdminController::class, 'update']);
    Route::delete('/api/produk-admin/{produk}', [ProdukAdminController::class, 'destroy']);

    Route::get('/api/katalog-gambar', function () {
        abort_unless(auth()->user()->role === 'admin', 403);
        return response()->json(
            collect(\Illuminate\Support\Facades\File::files(public_path('images')))
                ->map(fn ($f) => $f->getFilename())
                ->filter(fn ($n) => preg_match('/\.(jpe?g|png|webp)$/i', $n))
                ->values()
        );
    });
});

Route::resource('produk', ProdukController::class)->except(['show'])->middleware(['auth', 'admin']);

Route::get('/admin', function () {
    if (! auth()->check() || auth()->user()->role !== 'admin') {
        abort(403, 'Akses ditolak. Silakan masuk sebagai admin.');
    }
    return response()->file(resource_path('views/admin-page.html'));
});