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
        Product::create([
            'img' => 'http://127.0.0.1:8000/build/assets/pic1-CUWrPPnw.jpg',
            'brand' => 'Adidas',
            'title' => 'Adidas new',
            'rating' => 2.3,
            'reviews' => 66,
            'sellPrice' => 123.77,
            'orders' => '5',
            'mrp' => '200',
            'discount' => '8',
            'category' => 'Men',
        ]);

        Product::create([
            'img' => 'http://127.0.0.1:8000/build/assets/pic1-CUWrPPnw.jpg',
            'brand' => 'Nike',
            'title' => 'Nike new 2026',
            'rating' => 3.3,
            'reviews' => 68,
            'sellPrice' => 59.00,
            'orders' => '8',
            'mrp' => '220',
            'discount' => '10',
            'category' => 'Women',
        ]);
    }
}
