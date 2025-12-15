<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\OrderStatus;

class OrderStatusesSeeder extends Seeder
{
    public function run()
    {
        $statuses = [
            ['name' => 'Pending', 'color' => '#ffc107', 'sort_order' => 1],
            ['name' => 'Confirmed', 'color' => '#17a2b8', 'sort_order' => 2],
            ['name' => 'Processing', 'color' => '#007bff', 'sort_order' => 3],
            ['name' => 'Shipped', 'color' => '#6c757d', 'sort_order' => 4],
            ['name' => 'Delivered', 'color' => '#28a745', 'sort_order' => 5],
            ['name' => 'Cancelled', 'color' => '#dc3545', 'sort_order' => 6],
            ['name' => 'Refunded', 'color' => '#6f42c1', 'sort_order' => 7],
        ];

        foreach ($statuses as $status) {
            OrderStatus::create($status);
        }
    }
}
