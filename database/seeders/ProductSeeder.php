<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create(['name' => 'Sabun Mandi', 'price' => 5000, 'stock' => 50]);
        Product::create(['name' => 'Shampoo', 'price' => 12000, 'stock' => 40]);
        Product::create(['name' => 'Pasta Gigi', 'price' => 10000, 'stock' => 60]);
        Product::create(['name' => 'Minuman Botol', 'price' => 8000, 'stock' => 30]);
    }
}
