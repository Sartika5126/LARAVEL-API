<?php

namespace Database\Seeders;
use App\Models\Produk;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    
    public function run()
    {
        Produk::insert([
        [
            'kodeBarang' => 'BRG001',
            'namaBarang' => 'Beras Pandan Wangi 5kg',
            'harga' => 75000,
            'stok' => 50,
            'kategori' => 'Sembako',
            'rating' => 4.7,
            'created_at' => now(),
            'updated_at' => now()
        ],
        [
            'kodeBarang' => 'BRG002',
            'namaBarang' => 'Laptop Gaming ROG',
            'harga' => 15000000,
            'stok' => 5,
            'kategori' => 'Elektronik',
            'rating' => 5.0,
            'created_at' => now(),
            'updated_at' => now()
        ],
        [
            'kodeBarang' => 'BRG003',
            'namaBarang' => 'Bola Voli Mikasa V300W',
            'harga' => 950000,
            'stok' => 12,
            'kategori' => 'Sport',
            'rating' => 4.0,
            'created_at' => now(),
            'updated_at' => now()
        ],
        [
            'kodeBarang' => 'BRG004',
            'namaBarang' => 'iPhone 15 Pro Max 256GB',
            'harga' => 22000000,
            'stok' => 2,
            'kategori' => 'Handphone',
            'rating' => 4.9,
            'created_at' => now(),
            'updated_at' => now()
        ],
        [
            'kodeBarang' => 'BRG005',
            'namaBarang' => 'Minyak Goreng 2L',
            'harga' => 36000,
            'stok' => 50,
            'kategori' => 'Sembako',
            'rating' => 4.8,
            'created_at' => now(),
            'updated_at' => now()
        ],

        ]);
    }
}
