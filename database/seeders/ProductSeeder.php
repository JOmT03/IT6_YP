<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Pepperoni Pizza',
            'price' => 250,
            'stock' => 1
        ]);

        Product::create([
            'name' => 'Hawaiian Pizza',
            'price' => 300,
            'stock' => 1
        ]);

        Product::create([
            'name' => 'Coke',
            'price' => 50,
            'stock' => 1
        ]);
    }
}