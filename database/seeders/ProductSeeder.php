<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Laptop Asus Vivobook 14', 'description' => 'Laptop 14 inci, RAM 8 GB, SSD 512 GB.', 'price' => 7499000, 'stock' => 15],
            ['name' => 'Mouse Logitech M331', 'description' => 'Mouse wireless dengan klik senyap.', 'price' => 189000, 'stock' => 60],
            ['name' => 'Keyboard Mechanical Rexus', 'description' => 'Keyboard mechanical layout TKL dengan switch blue.', 'price' => 449000, 'stock' => 25],
            ['name' => 'Monitor LG 24 Inci', 'description' => 'Monitor IPS Full HD 75 Hz.', 'price' => 1699000, 'stock' => 12],
            ['name' => 'Flashdisk Sandisk 64 GB', 'description' => null, 'price' => 89000, 'stock' => 100],
            ['name' => 'Headset Gaming Fantech', 'description' => 'Headset dengan mikrofon dan lampu RGB.', 'price' => 259000, 'stock' => 0],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
