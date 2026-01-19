<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {

        $categories = [
            'Beverages','Snacks','Electronics','Stationery','Clothing',
            'Household','Cosmetics','Frozen Food','Fruits','Vegetables'
        ];

        foreach ($categories as $name) {
            Category::create([
                'name' => $name,
                'slug' => Str::slug($name),
                'description' => "$name category",
                'file_photo' => null,
                'status' => 'active',
            ]);
        }
    }
}
