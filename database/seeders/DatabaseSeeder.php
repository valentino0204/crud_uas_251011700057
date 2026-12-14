<?php

namespace Database\Seeders;

use App\Models\ProdukKerajinan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Jonathan',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
        ]);

        $produkList = [
            [
                'nama_produk' => 'Vas Bunga Anyaman Rotan',
                'kategori' => 'Anyaman',
                'harga' => 175000,
                'stok' => 12,
                'pengrajin' => 'Kelompok Kriya Cirebon',
                'deskripsi' => 'Vas dekorasi ruang tamu berbahan rotan alami pilihan dengan anyaman tangan halus dan finishing vernis natural.',
                'gambar' => 'images/produk/pengerajintangan1.jpeg',
            ],
            [
                'nama_produk' => 'Topeng Ukir Kayu Jati',
                'kategori' => 'Ukiran Kayu',
                'harga' => 320000,
                'stok' => 7,
                'pengrajin' => 'Sanggar Ukir Jepara',
                'deskripsi' => 'Topeng tradisional pahatan tangan dari kayu jati solid dengan detail ukiran klasik dan pewarnaan alami.',
                'gambar' => 'images/produk/pengerajintangan2.jpeg',
            ],
            [
                'nama_produk' => 'Tas Selempang Eceng Gondok',
                'kategori' => 'Anyaman',
                'harga' => 210000,
                'stok' => 15,
                'pengrajin' => 'Kriya Ambarawa',
                'deskripsi' => 'Tas kasual ramah lingkungan dari serat eceng gondok kering yang dianyam rapat dengan lapisan kain katun di bagian dalam.',
                'gambar' => 'images/produk/pengerajintangan3.jpeg',
            ],
            [
                'nama_produk' => 'Guci Keramik Gerabah Kasongan',
                'kategori' => 'Gerabah & Keramik',
                'harga' => 285000,
                'stok' => 9,
                'pengrajin' => 'Sentra Gerabah Kasongan',
                'deskripsi' => 'Guci hias tanah liat bakar dengan motif ukir timbul khas Kasongan Yogyakarta yang tahan lama dan elegan.',
                'gambar' => 'images/produk/pengerajintangan4.jpeg',
            ],
        ];

        foreach ($produkList as $produk) {
            ProdukKerajinan::create($produk);
        }
    }
}