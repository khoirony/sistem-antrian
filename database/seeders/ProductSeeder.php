<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'The Archive 001 - Onyx Black',
            'slug' => 'sneaker-001',
            'stock' => 10, // Kita coba dengan stok sedikit untuk tes overselling
            'price' => 2500000,
        ]);
    }
}
