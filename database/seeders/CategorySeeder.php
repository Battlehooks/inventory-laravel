<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Electronics',
                'description' => 'Devices and gadgets',
            ],
            [
                'name' => 'Furniture',
                'description' => 'Home and office furniture',
            ],
            [
                'name' => 'Clothing',
                'description' => 'Apparel and accessories',
            ],
            [
                'name' => 'Books',
                'description' => 'Printed and digital books',
            ],
            [
                'name' => 'Groceries',
                'description' => 'Daily essential food items',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
