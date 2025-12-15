<?php

namespace Database\Seeders;

use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder; 

class CategoryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['parent_id' => null, 'name' => 'Clothing', 'url' => 'clothing', 'category_level' => 1],
            ['parent_id' => null, 'name' => 'Electronics', 'url' => 'electronics', 'category_level' => 1],
            ['parent_id' => null, 'name' => 'Appliances', 'url' => 'appliances', 'category_level' => 1],
            ['parent_id' => 1, 'name' => 'Men', 'url' => 'men', 'category_level' => 2],
            ['parent_id' => 1, 'name' => 'Women', 'url' => 'women', 'category_level' => 2],
            ['parent_id' => 1, 'name' => 'Kids', 'url' => 'kids', 'category_level' => 2],
            ['parent_id' => 4, 'name' => 'MenTShirts', 'url' => 'mentshirts', 'category_level' => 3]
        ];

        foreach ($categories as $data) {
            Category::create([
                'parent_id' => $data['parent_id'],
                'category_level' => $data['category_level'], // Nuevo campo
                'name' => $data['name'],
                'url' => $data['url'],
                'image' => '',
                'size_chart' => '',
                'discount' => 0,
                'description' => '',
                'meta_title' => '',
                'meta_description' => '',
                'meta_keywords' => '',
                'status' => 1,
                'menu_status' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
    }
}