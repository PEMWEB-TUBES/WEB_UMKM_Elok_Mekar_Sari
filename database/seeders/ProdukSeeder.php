<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        Produk::query()->delete();

        $daftar = [
            [
                'nama' => 'Bakso Jamur',
                'kategori' => 'jamur',
                'harga' => 15000,
                'stok' => 50,
                'gambar' => '/images/Bakso_Jamur.jpg',
                'deskripsi' => 'Bakso jamur tiram segar yang lezat dan bergizi. Dibuat dari jamur tiram pilihan dengan bumbu rempah khas. Cocok untuk santapan keluarga sehari-hari.',
            ],
            [
                'nama' => 'Sate Jamur Tiram',
                'kategori' => 'jamur',
                'harga' => 18000,
                'stok' => 35,
                'gambar' => '/images/Sate_Jamur_Tiram.jpg',
                'deskripsi' => 'Sate jamur tiram dengan bumbu kacang khas yang gurih. Alternatif sehat pengganti daging yang tidak kalah lezat.',
            ],
            [
                'nama' => 'Sate Jamur',
                'kategori' => 'jamur',
                'harga' => 15000,
                'stok' => 40,
                'gambar' => '/images/Sate_Jamur.jpeg',
                'deskripsi' => 'Sate jamur pilihan dengan cita rasa autentik. Dibakar sempurna dengan bumbu kecap dan rempah tradisional.',
            ],
            [
                'nama' => 'Sempol Jamur',
                'kategori' => 'jamur',
                'harga' => 10000,
                'stok' => 60,
                'gambar' => '/images/Sempol_Jamur.jpeg',
                'deskripsi' => 'Sempol jamur yang renyah dan gurih, cocok sebagai camilan sehat. Dibuat dari jamur tiram segar pilihan.',
            ],
            [
                'nama' => 'Abon Lele',
                'kategori' => 'lele',
                'harga' => 22000,
                'stok' => 45,
                'gambar' => '/images/Abon_Lele.jpeg',
                'deskripsi' => 'Abon lele renyah dengan cita rasa gurih manis. Cocok sebagai lauk praktis atau topping nasi. Kaya protein ikan lele pilihan.',
            ],
            [
                'nama' => 'Nugget Lele',
                'kategori' => 'lele',
                'harga' => 20000,
                'stok' => 30,
                'gambar' => '/images/nugget_lele.jpeg',
                'deskripsi' => 'Nugget lele crispy yang disukai anak-anak dan orang dewasa. Kandungan protein tinggi, bebas pengawet, dan lezat.',
            ],
            [
                'nama' => 'Jangkrik Crispy',
                'kategori' => 'lainnya',
                'harga' => 30000,
                'stok' => 25,
                'gambar' => '/images/Jangkrik_Crispi.jpeg',
                'deskripsi' => 'Camilan inovatif jangkrik crispy. Sumber protein alternatif yang kaya nutrisi, renyah dan gurih dengan berbagai pilihan rasa.',
            ],
            [
                'nama' => 'Tahu Walik',
                'kategori' => 'lainnya',
                'harga' => 12000,
                'stok' => 55,
                'gambar' => '/images/tahu_walik.jpeg',
                'deskripsi' => 'Tahu walik isi ayam berbumbu rempah yang gurih dan renyah. Camilan tradisional Jawa yang lezat untuk keluarga.',
            ],
            [
                'nama' => 'Sinom',
                'kategori' => 'minuman',
                'harga' => 8000,
                'stok' => 80,
                'gambar' => '/images/Sinom.jpeg',
                'deskripsi' => 'Minuman tradisional sinom (jamu asam muda) yang menyegarkan. Terbuat dari bahan-bahan alami yang baik untuk kesehatan pencernaan.',
            ],
        ];

        foreach ($daftar as $item) {
            Produk::create($item);
        }
    }
}
