<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['Wireless Headphones', 'Clear sound and 30 hours of battery.', 59.99, true],
            ['Smart Watch', 'Track your steps, sleep and messages.', 89.00, true],
            ['Bluetooth Speaker', 'Small size with strong bass.', 34.50, true],
            ['Laptop Backpack', 'Water resistant, fits 15 inch laptops.', 27.00, false],
        ];

        foreach ($items as $i => [$name, $description, $price, $featured]) {
            Product::firstOrCreate(['name' => $name], [
                'description' => $description,
                'price'       => $price,
                'image_url'   => 'https://picsum.photos/seed/shop' . $i . '/600/400',
                'is_featured' => $featured,
            ]);
        }
    }
}