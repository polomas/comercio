<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Coupon::insert([
            [
                'coupon_option' => 'Manual',
                'coupon_code' => 'Welcome10',
                'categories' => null,
                'brands' => null,
                'users' => null,
                'coupon_type' => 'multiple',
                'amount_type' => 'Percentage',
                'amount' => 10.00,
                'min_qty' => null,
                'max_qty' => null,
                'min_cart_value' => 0,
                'max_cart_value' => 50000.00, // ✅ Aumentado de 10000 a 50000
                'total_usage_limit' => 0,
                'usage_limit_per_user' => 0,
                'used_count' => 0,
                'max_discount' => null,
                'expiry_date' => Carbon::now()->addMonths(1)->toDateString(),
                'status' => 1,
                'visible' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'coupon_option' => 'Automatic',
                'coupon_code' => 'FLAT500',
                'categories' => json_encode([1, 2]),
                'brands' => null,
                'users' => json_encode(['text@example.com']),
                'coupon_type' => 'single',
                'amount_type' => 'Fixed',
                'amount' => 500.00,
                'min_qty' => 1,
                'max_qty' => 100,
                'min_cart_value' => 2000.00,
                'max_cart_value' => 50000.00, // ✅ Cambiado de 2000.00 a 50000.00
                'total_usage_limit' => 1,
                'usage_limit_per_user' => 100,
                'used_count' => 0,
                'max_discount' => null,
                'expiry_date' => Carbon::now()->addWeeks(2)->toDateString(),
                'status' => 1,
                'visible' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'coupon_option' => 'Manual',
                'coupon_code' => 'SUMMER15',
                'categories' => json_encode([3, 4]),
                'brands' => json_encode([1]),
                'users' => null,
                'coupon_type' => 'multiple',
                'amount_type' => 'Percentage',
                'amount' => 15.00,
                'min_qty' => null,
                'max_qty' => null,
                'min_cart_value' => 100.00,
                'max_cart_value' => 10000.00,
                'total_usage_limit' => 500,
                'usage_limit_per_user' => 3,
                'used_count' => 0,
                'max_discount' => 150.00,
                'expiry_date' => Carbon::now()->addMonths(2)->toDateString(),
                'status' => 1,
                'visible' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'coupon_option' => 'Automatic',
                'coupon_code' => 'NEWYEAR2025',
                'categories' => null,
                'brands' => null,
                'users' => json_encode(['vip@example.com', 'gold@example.com']),
                'coupon_type' => 'single',
                'amount_type' => 'Fixed',
                'amount' => 1000.00,
                'min_qty' => 2,
                'max_qty' => 10,
                'min_cart_value' => 5000.00,
                'max_cart_value' => 20000.00,
                'total_usage_limit' => 100,
                'usage_limit_per_user' => 1,
                'used_count' => 0,
                'max_discount' => null,
                'expiry_date' => Carbon::now()->addDays(30)->toDateString(),
                'status' => 1,
                'visible' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'coupon_option' => 'Manual',
                'coupon_code' => 'FREESHIP',
                'categories' => null,
                'brands' => null,
                'users' => null,
                'coupon_type' => 'multiple',
                'amount_type' => 'Fixed',
                'amount' => 0.00,
                'min_qty' => null,
                'max_qty' => null,
                'min_cart_value' => 50.00,
                'max_cart_value' => 1000.00,
                'total_usage_limit' => 0,
                'usage_limit_per_user' => 0,
                'used_count' => 0,
                'max_discount' => null,
                'expiry_date' => Carbon::now()->addMonths(6)->toDateString(),
                'status' => 1,
                'visible' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}
