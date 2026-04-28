<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Users
        \App\Models\User::create([
            'name' => 'Owner Toko',
            'email' => 'owner@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'owner',
        ]);

        \App\Models\User::create([
            'name' => 'Kasir 1',
            'email' => 'kasir@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'cashier',
        ]);

        $categories = [
            'Minuman' => [
                ['name' => 'Espresso Hot', 'price' => 15000, 'buy' => 8000, 'img' => 'https://images.unsplash.com/photo-1510591509098-f4fdc6d0ff04?w=400'],
                ['name' => 'Caffe Latte Iced', 'price' => 28000, 'buy' => 12000, 'img' => 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?w=400'],
                ['name' => 'Matcha Latte', 'price' => 30000, 'buy' => 15000, 'img' => 'https://images.unsplash.com/photo-1515823064-d6e0c04616a7?w=400'],
                ['name' => 'Caramel Macchiato', 'price' => 35000, 'buy' => 18000, 'img' => 'https://images.unsplash.com/photo-1485808191679-5f86510681a2?w=400'],
            ],
            'Makanan' => [
                ['name' => 'Nasi Goreng Spesial', 'price' => 35000, 'buy' => 15000, 'img' => 'https://images.unsplash.com/photo-1512058560366-cd242d5f30ee?w=400'],
                ['name' => 'Spaghetti Bolognese', 'price' => 40000, 'buy' => 20000, 'img' => 'https://images.unsplash.com/photo-1546549032-9571cd6b27df?w=400'],
            ],
            'Cemilan' => [
                ['name' => 'Butter Croissant', 'price' => 22000, 'buy' => 10000, 'img' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=400'],
                ['name' => 'Chocolate Brownies', 'price' => 18000, 'buy' => 8000, 'img' => 'https://images.unsplash.com/photo-1564921922310-fe49a7ec6048?w=400'],
                ['name' => 'French Fries', 'price' => 20000, 'buy' => 9000, 'img' => 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?w=400'],
            ],
            'Paketan' => [
                ['name' => 'Paket Kopi + Croissant', 'price' => 45000, 'buy' => 22000, 'img' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=400'],
                ['name' => 'Paket Hemat Makan Siang', 'price' => 60000, 'buy' => 30000, 'img' => 'https://images.unsplash.com/photo-1543339308-43e59d6b73a6?w=400'],
            ],
            'Diskon' => [
                ['name' => 'Es Kopi Susu Gula Aren (Promo)', 'price' => 15000, 'buy' => 7000, 'img' => 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?w=400'],
            ]
        ];

        foreach ($categories as $categoryName => $products) {
            $cat = \App\Models\Category::create(['name' => $categoryName]);
            foreach ($products as $p) {
                \App\Models\Product::create([
                    'sku' => 'POS-' . strtoupper(substr($categoryName, 0, 3)) . '-' . rand(100, 999),
                    'name' => $p['name'],
                    'buy_price' => $p['buy'],
                    'sell_price' => $p['price'],
                    'stock' => rand(20, 50),
                    'category_id' => $cat->id,
                    'image' => $p['img'],
                ]);
            }
        }
    }
}
