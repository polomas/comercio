<?php

namespace Database\Seeders;

use App\Models\Brand;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BrandTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $brands = [
        ['name' => 'Arrow', 'url' => 'arrow'],
        ['name' => 'Gap', 'url' => 'gap'],
        ['name' => 'Nike', 'url' => 'nike'],
        ['name' => 'Adidas', 'url' => 'adidas'],
    ];

    foreach ($brands as $data) {
        Brand::create([
            'name' => $data['name'],
            'url' => $data['url'],
            'image' => '', // Valor por defecto (sin imagen)
            'logo' => '', // Valor por defecto (sin logo)
            'discount' => 0, // Descuento por defecto
            'description' => '', // Descripción vacía
            'meta_title' => '', // Meta título vacío
            'meta_description' => '', // Meta descripción vacía
            'meta_keywords' => '', // Meta keywords vacías
            'status' => 1, // Activado por defecto
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }
}
}
