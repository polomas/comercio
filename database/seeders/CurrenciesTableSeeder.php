<?php

namespace Database\Seeders;

use App\Models\Currency;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CurrenciesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $currencies = [
            [
                'code' => 'USD',
                'symbol' => '$',
                'name' => 'US Dollar',
                'rate' => 1.00000000,
                'status' => 1,
                'is_base' => true,
                'flag' => 'us.png'
            ],
            [
                'code' => 'EUR',
                'symbol' => '€',
                'name' => 'Euro',
                'rate' => 0.92000000,
                'status' => 1,
                'is_base' => false,
                'flag' => 'eu.png'
            ],
            [
                'code' => 'GBP',
                'symbol' => '£',
                'name' => 'British Pound',
                'rate' => 0.78000000,
                'status' => 1,
                'is_base' => false,
                'flag' => 'gb.png'
            ],
            [
                'code' => 'JPY',
                'symbol' => '¥',
                'name' => 'Japanese Yen',
                'rate' => 148.50000000,
                'status' => 1,
                'is_base' => false,
                'flag' => 'jp.png'
            ],
            [
                'code' => 'CAD',
                'symbol' => 'C$',
                'name' => 'Canadian Dollar',
                'rate' => 1.35000000,
                'status' => 1,
                'is_base' => false,
                'flag' => 'ca.png'
            ],
            [
                'code' => 'AUD',
                'symbol' => 'A$',
                'name' => 'Australian Dollar',
                'rate' => 1.52000000,
                'status' => 1,
                'is_base' => false,
                'flag' => 'au.png'
            ],
            [
                'code' => 'CHF',
                'symbol' => 'CHF',
                'name' => 'Swiss Franc',
                'rate' => 0.88000000,
                'status' => 1,
                'is_base' => false,
                'flag' => 'ch.png'
            ],
            [
                'code' => 'CNY',
                'symbol' => '¥',
                'name' => 'Chinese Yuan',
                'rate' => 7.25000000,
                'status' => 1,
                'is_base' => false,
                'flag' => 'cn.png'
            ],
            [
                'code' => 'INR',
                'symbol' => '₹',
                'name' => 'Indian Rupee',
                'rate' => 83.00000000,
                'status' => 1,
                'is_base' => false,
                'flag' => 'in.png'
            ],
            [
                'code' => 'MXN',
                'symbol' => '$',
                'name' => 'Mexican Peso',
                'rate' => 17.50000000,
                'status' => 1,
                'is_base' => false,
                'flag' => 'mx.png'
            ]
        ];

        foreach ($currencies as $currency) {
            Currency::updateOrCreate(
                ['code' => $currency['code']],
                $currency
            );
        }

        $this->command->info('Currencies seeded successfully!');
        $this->command->info('Base currency: USD');
    }
}
