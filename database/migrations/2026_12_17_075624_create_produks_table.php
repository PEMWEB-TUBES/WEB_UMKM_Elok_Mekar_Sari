<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('produks', function (Blueprint $table) {
        $table->id();                          // kolom id otomatis
        $table->string('nama');                // nama produk
        $table->integer('harga');              // harga (angka bulat)
        $table->text('deskripsi')->nullable(); // deskripsi (boleh kosong)
        $table->string('gambar')->nullable();  // nama file gambar
        $table->integer('stok')->default(0);   // stok barang
        $table->timestamps();                  // created_at & updated_at
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};
