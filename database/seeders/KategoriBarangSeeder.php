<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KategoriBarang;

class KategoriBarangSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = [
            ['nama_kategori' => 'Elektronik', 'deskripsi' => 'Barang elektronik dan gadget'],
            ['nama_kategori' => 'Pakaian', 'deskripsi' => 'Pakaian pria dan wanita'],
            ['nama_kategori' => 'Makanan', 'deskripsi' => 'Makanan dan minuman'],
            ['nama_kategori' => 'Peralatan Rumah Tangga', 'deskripsi' => 'Berbagai peralatan rumah tangga'],
            ['nama_kategori' => 'Buku', 'deskripsi' => 'Buku dan majalah'],
        ];

        foreach ($kategori as $kat) {
            KategoriBarang::create($kat);
        }
    }
}