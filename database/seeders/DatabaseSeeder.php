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
                'gambar' => 'images/produk/pengerajintangan1.jpeg',
                'nama_produk' => 'Vas Bunga Anyaman Rotan',
                'bahan' => 'Rotan Alami Pilihan',
                'harga' => 175000,
                'pengrajin' => 'Kelompok Kriya Cirebon',
            ],
            [
                'gambar' => 'images/produk/pengerajintangan2.jpeg',
                'nama_produk' => 'Topeng Ukir Kayu Jati',
                'bahan' => 'Kayu Jati Solid',
                'harga' => 320000,
                'pengrajin' => 'Sanggar Ukir Jepara',
            ],
            [
                'gambar' => 'images/produk/pengerajintangan3.jpeg',
                'nama_produk' => 'Tas Selempang Eceng Gondok',
                'bahan' => 'Serat Eceng Gondok & Katun',
                'harga' => 210000,
                'pengrajin' => 'Kriya Ambarawa',
            ],
            [
                'gambar' => 'images/produk/pengerajintangan4.jpeg',
                'nama_produk' => 'Guci Keramik Gerabah Kasongan',
                'bahan' => 'Tanah Liat Bakar',
                'harga' => 285000,
                'pengrajin' => 'Sentra Gerabah Kasongan',
            ],
        ];

        foreach ($produkList as $produk) {
            ProdukKerajinan::create($produk);
        }
    }
}