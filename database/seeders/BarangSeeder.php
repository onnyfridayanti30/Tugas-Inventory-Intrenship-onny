<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barang;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $barang = [
            ['nama_barang' => 'Laptop ASUS', 'kategori_id' => 1, 'harga' => 8500000, 'stok' => 15, 'deskripsi' => 'Laptop gaming ASUS ROG'],
            ['nama_barang' => 'HP Samsung', 'kategori_id' => 1, 'harga' => 4500000, 'stok' => 25, 'deskripsi' => 'Samsung Galaxy A54'],
            ['nama_barang' => 'Kaos Polos', 'kategori_id' => 2, 'harga' => 50000, 'stok' => 100, 'deskripsi' => 'Kaos polos cotton'],
            ['nama_barang' => 'Celana Jeans', 'kategori_id' => 2, 'harga' => 150000, 'stok' => 50, 'deskripsi' => 'Celana jeans premium'],
            ['nama_barang' => 'Snack Ringan', 'kategori_id' => 3, 'harga' => 15000, 'stok' => 200, 'deskripsi' => 'Snack kemasan'],
        ];

        foreach ($barang as $brg) {
            Barang::create($brg);
        }
    }
}