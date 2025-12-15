<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menTShirtsCategory = Category::where('name','MenTShirts')->first();
        if ($menTShirtsCategory) {
            Product::create([
                'category_id' => $menTShirtsCategory->id,
                'brand_id' => 1, // Assuming brand with ID 1 exists
                'admin_id' => 1, // Assuming admin with ID 1 exists
                'admin_role' => 1, // Assuming admin role with ID 1 exists
                'product_name' => 'Blue T-Shirt',
                'product_url' => Str::slug('Blue T-Shirt') . '-' . uniqid(), // Generate a unique URL
                'product_code' => 'TSHIRT001',
                'product_color' => 'Dark Blue',
                'family_color' => 'Blue',
                'group_code' => 'TSHIRT002',
                'product_price' => 1000,
                'product_discount' => 10, // 10% discount
                'product_discount_amount' => 100, // in grams
                'product_weight' => 200, // in grams
                'discount_aplied_on' => 'product', // Assuming discount is applied
                'product_gst' => 12, // Assuming GST is 18%
                'final_price' => 900, // Price after discount
                'main_image' => '',
                'product_video' => '',
                'description' => '',
                'wash_care' => '',
                'search_keywords' => '',
                'fabric' => '',
                'pattern' => '',
                'sleeve' => '',
                'fit' => '',
                'ocacion' => '',
                'stock' => 10, // Assuming initial stock is 50
                'sort' => 1,
                'meta_title' => '',
                'meta_description' => '',
                'meta_keywords' => '',
                'is_featured' => 'No', // Assuming this product is featured
                'status' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
            Product::create([
                'category_id' => $menTShirtsCategory->id,
                'brand_id' => 1, // Assuming brand with ID 1 exists
                'admin_id' => 1, // Assuming admin with ID 1 exists
                'admin_role' => 'admin', // Assuming admin role with ID 1 exists
                'product_name' => 'Red T-Shirt',
                'product_url' => Str::slug('Red T-Shirt') . '-' . uniqid(), // Generate a unique URL
                'product_code' => 'TSHIRT003',
                'product_color' => 'Red',
                'family_color' => 'Red',
                'group_code' => 'TSHIRT004',
                'product_price' => 1200,
                'product_discount' => 15, // 15% discount
                'product_discount_amount' => 180, // in grams
                'product_weight' => 250, // in grams
                'discount_aplied_on' => 'product', // Assuming discount is applied
                'product_gst' => 18, // Assuming GST is 18%
                'final_price' => 1020, // Price after discount
                'main_image' => '',
                'product_video' => '',
                'description' => 'A stylish red t-shirt made from a blend of cotton and polyester.',
                'wash_care' => '',
                'search_keywords' => '',
                'fabric' => '',
                'pattern' => '',
                'sleeve' => '',
                'fit' => '',
                'ocacion' => '',
                'stock' => 20, // Assuming initial stock is 30
                'sort' => 2,
                'meta_title' => '',
                'meta_description' => '',
                'meta_keywords' => '',
                'is_featured' => 'Yes', // Assuming this product is featured
                'status' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
        }
    }
}
