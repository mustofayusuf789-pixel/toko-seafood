<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Seafood Segar
            ['name' => 'Cumi Sero Segar', 'category' => 'segar', 'price_per_kg' => 65000, 'stock_kg' => 1200],
            ['name' => 'Cumi Bangka Segar', 'category' => 'segar', 'price_per_kg' => 75000, 'stock_kg' => 800],
            ['name' => 'Udang Vaname Segar', 'category' => 'segar', 'price_per_kg' => 70000, 'stock_kg' => 1500],
            ['name' => 'Udang Windu / Pancet', 'category' => 'segar', 'price_per_kg' => 110000, 'stock_kg' => 500],
            ['name' => 'Ikan Tongkol Segar', 'category' => 'segar', 'price_per_kg' => 28000, 'stock_kg' => 2000],
            ['name' => 'Ikan Kembung Banjar', 'category' => 'segar', 'price_per_kg' => 35000, 'stock_kg' => 1500],
            ['name' => 'Ikan Bandeng Segar', 'category' => 'segar', 'price_per_kg' => 32000, 'stock_kg' => 1800],
            ['name' => 'Ikan Kakap Merah', 'category' => 'segar', 'price_per_kg' => 85000, 'stock_kg' => 600],
            ['name' => 'Ikan Bawal Laut', 'category' => 'segar', 'price_per_kg' => 60000, 'stock_kg' => 750],
            ['name' => 'Ikan Nila Merah', 'category' => 'segar', 'price_per_kg' => 30000, 'stock_kg' => 1000],
            ['name' => 'Ikan Gurame Segar', 'category' => 'segar', 'price_per_kg' => 45000, 'stock_kg' => 700],
            ['name' => 'Ikan Lele Segar', 'category' => 'segar', 'price_per_kg' => 24000, 'stock_kg' => 1200],
            ['name' => 'Kerang Hijau / Dara', 'category' => 'segar', 'price_per_kg' => 20000, 'stock_kg' => 900],

            // Ikan Asin & Kering
            ['name' => 'Ikan Asin Jambal Roti', 'category' => 'ikan_asin', 'price_per_kg' => 95000, 'stock_kg' => 500],
            ['name' => 'Ikan Asin Peda Merah', 'category' => 'ikan_asin', 'price_per_kg' => 45000, 'stock_kg' => 800],
            ['name' => 'Ikan Teri Medan', 'category' => 'ikan_asin', 'price_per_kg' => 110000, 'stock_kg' => 400],
            ['name' => 'Ikan Teri Nasi', 'category' => 'ikan_asin', 'price_per_kg' => 85000, 'stock_kg' => 600],
            ['name' => 'Cumi Asin Kering', 'category' => 'ikan_asin', 'price_per_kg' => 90000, 'stock_kg' => 700],
            ['name' => 'Ikan Asin Sepat', 'category' => 'ikan_asin', 'price_per_kg' => 55000, 'stock_kg' => 650],
            ['name' => 'Ikan Asin Gabus', 'category' => 'ikan_asin', 'price_per_kg' => 80000, 'stock_kg' => 450],

            // Frozen / Beku
            ['name' => 'Dori Fillet Frozen', 'category' => 'frozen', 'price_per_kg' => 48000, 'stock_kg' => 1000],
            ['name' => 'Cumi Ring Frozen', 'category' => 'frozen', 'price_per_kg' => 68000, 'stock_kg' => 850],
        ];

        foreach ($products as $item) {
            Product::firstOrCreate(['name' => $item['name']], $item);
        }
    }
}