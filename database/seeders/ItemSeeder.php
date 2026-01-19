<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();

        for ($i = 1; $i <= 20; $i++) {
            Item::create([
                'category_id' => $categories->random()->id,
                'name' => "Item $i",
                'sku' => 'SKU-' . rand(1000, 9999),
                'description' => "Description for item $i",
                'file_photo' => null,
                'qty' => rand(5, 100),
                'reorder_level' => rand(5, 20),
                'cost' => rand(5, 50),
                'price' => rand(60, 120),
                'status' => 'active',
            ]);
        }
    }
}
