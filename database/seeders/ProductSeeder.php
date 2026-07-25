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
        $products = [

            [
                'name' => 'Apple iPhone 16',
                'description' => 'Latest Apple smartphone with A18 chip and OLED display.',
                'price' => 999.00,
                'stock' => 25,
                'image' => 'products/iphone16.jpg',
                'status' => true,
            ],

            [
                'name' => 'Samsung Galaxy S25',
                'description' => 'Flagship Android smartphone with AI-powered camera.',
                'price' => 899.00,
                'stock' => 30,
                'image' => 'products/galaxy-s25.jpg',
                'status' => true,
            ],

            [
                'name' => 'MacBook Air M4',
                'description' => '13-inch Apple MacBook Air powered by the M4 chip.',
                'price' => 1299.00,
                'stock' => 15,
                'image' => 'products/macbook-air-m4.jpg',
                'status' => true,
            ],

            [
                'name' => 'Dell XPS 15',
                'description' => 'Premium Windows laptop with Intel Core Ultra processor.',
                'price' => 1599.00,
                'stock' => 12,
                'image' => 'products/dell-xps-15.jpg',
                'status' => true,
            ],

            [
                'name' => 'Sony WH-1000XM5',
                'description' => 'Wireless noise-cancelling headphones.',
                'price' => 349.00,
                'stock' => 40,
                'image' => 'products/sony-xm5.jpg',
                'status' => true,
            ],

            [
                'name' => 'Apple Watch Series 10',
                'description' => 'Smartwatch with fitness and health tracking.',
                'price' => 449.00,
                'stock' => 20,
                'image' => 'products/apple-watch-10.jpg',
                'status' => true,
            ],

            [
                'name' => 'Logitech MX Master 3S',
                'description' => 'Professional wireless mouse.',
                'price' => 99.00,
                'stock' => 50,
                'image' => 'products/mx-master-3s.jpg',
                'status' => true,
            ],

            [
                'name' => 'Samsung 27-inch 4K Monitor',
                'description' => 'Ultra HD IPS monitor.',
                'price' => 329.00,
                'stock' => 18,
                'image' => 'products/samsung-monitor.jpg',
                'status' => true,
            ],

            [
                'name' => 'JBL Flip 7',
                'description' => 'Portable waterproof Bluetooth speaker.',
                'price' => 149.00,
                'stock' => 35,
                'image' => 'products/jbl-flip-7.jpg',
                'status' => true,
            ],

            [
                'name' => 'Sony PlayStation 5 Slim',
                'description' => 'Next-generation gaming console.',
                'price' => 499.00,
                'stock' => 10,
                'image' => 'products/ps5-slim.jpg',
                'status' => true,
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
