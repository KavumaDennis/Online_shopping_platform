<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $electronics = \App\Models\Category::where('slug', 'electronics')->first();
        $fashion = \App\Models\Category::where('slug', 'fashion')->first();

        $products = [
            [
                'category_id' => $electronics->id,
                'name' => 'Smartphone X1',
                'slug' => 'smartphone-x1',
                'description' => 'A powerful smartphone with a great camera.',
                'price' => 799.99,
                'stock' => 50,
                'is_featured' => true,
            ],
            [
                'category_id' => $electronics->id,
                'name' => 'Wireless Headphones',
                'slug' => 'wireless-headphones',
                'description' => 'High-quality sound with noise cancellation.',
                'price' => 199.99,
                'stock' => 100,
                'is_featured' => true,
            ],
            [
                'category_id' => $fashion->id,
                'name' => 'Classic Denim Jacket',
                'slug' => 'classic-denim-jacket',
                'description' => 'A timeless piece for your wardrobe.',
                'price' => 59.99,
                'stock' => 30,
                'is_featured' => false,
            ],
        ];

        foreach ($products as $product) {
            \App\Models\Product::create($product);
        }
    }
}
