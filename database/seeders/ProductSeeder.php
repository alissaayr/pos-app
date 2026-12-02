<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::insert([
            ['name' => 'Beras 5 kg', 'sku' => 'BR001', 'category' => 'Sembako', 'price' => 75000, 'stock' => 20, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Minyak Goreng 1 L', 'sku' => 'MG001', 'category' => 'Sembako', 'price' => 18000, 'stock' => 30, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Gula Pasir 1 kg', 'sku' => 'GP001', 'category' => 'Sembako', 'price' => 16000, 'stock' => 25, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Mi Instan', 'sku' => 'MI001', 'category' => 'Makanan', 'price' => 3500, 'stock' => 50, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Air Mineral 600 ml', 'sku' => 'AM001', 'category' => 'Minuman', 'price' => 4000, 'stock' => 40, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
