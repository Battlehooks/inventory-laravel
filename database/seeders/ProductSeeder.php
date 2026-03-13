<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Product;
use App\Models\Category;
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
                'name' => 'Electronics',
                'sku' => 'LAP001',
                'price' => 1000,
                'stock' => 10,
                'description' => 'Cutting-edge laptop',
                'category_id' => 1
            ],
            [
                'name' => 'Furniture',
                'sku' => 'FUR001',
                'price' => 500,
                'stock' => 20,
                'description' => 'Comfortable chair',
                'category_id' => 2
            ],
            [
                'name' => 'Clothing',
                'sku' => 'CLO001',
                'price' => 200,
                'stock' => 50,
                'description' => 'Stylish shirt',
                'category_id' => 3
            ],
            [
                'name' => 'Books',
                'sku' => 'BOOK001',
                'price' => 100,
                'stock' => 100,
                'description' => 'Interesting book',
                'category_id' => 4
            ],
            [
                'name' => 'Groceries',
                'sku' => 'GROC001',
                'price' => 50,
                'stock' => 200,
                'description' => 'Daily essential food items',
                'category_id' => 5
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
