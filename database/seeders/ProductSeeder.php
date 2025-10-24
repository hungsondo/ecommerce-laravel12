<?php

namespace Database\Seeders;

use App\Models\Category;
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
        $categories = Category::pluck('id')->toArray();

        Product::insert([
            [
                'name' => 'Dell XPS 13',
                'price' => 25000000,
                'quantity' => 15,
                'category_id' => $categories[1] ?? null, // Laptops
            ],
            [
                'name' => 'iPhone 14',
                'price' => 22000000,
                'stock' => 30,
                'category_id' => $categories[2] ?? null, // Smartphones
            ],
            [
                'name' => 'Wireless Mouse',
                'price' => 500000,
                'stock' => 50,
                'category_id' => $categories[3] ?? null, // Accessories
            ],
            [
                'name' => 'Smart TV LG',
                'price' => 12000000,
                'stock' => 10,
                'category_id' => $categories[0] ?? null, // Electronics
            ],
        ]);
    }
}
