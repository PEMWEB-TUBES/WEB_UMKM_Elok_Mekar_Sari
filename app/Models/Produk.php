<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $fillable = ['nama', 'harga', 'deskripsi', 'gambar', 'stok', 'kategori', 'harga_modal'];
}