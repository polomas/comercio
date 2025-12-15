<?php

namespace Database\Seeders;

use App\Models\Banner;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class BannersTableSeeder extends Seeder
{
    public function run()
    {
        // Ruta donde se almacenarán las imágenes
        $publicPath = public_path('front/images/banners/');
        
        // Crear directorio si no existe
        if (!File::exists($publicPath)) {
            File::makeDirectory($publicPath, 0755, true);
        }

        // Array de banners con nombres reales de imágenes
       $banners = [
            [
                'image' => 'carousel-1.jpg',
                'type' => 'Slider', // Cambiado a mayúscula para coincidir
                'link' => 'summer-collection',
                'title' => 'Summer Collection',
                'alt' => 'Summer Collection Banner',
                'sort' => 1,
                'status' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'image' => 'carousel-2.jpg',
                'type' => 'Slider', // Cambiado a mayúscula
                'link' => 'winter-sale',
                'title' => 'Winter Sale',
                'alt' => 'Winter Sale Banner',
                'sort' => 2,
                'status' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'image' => 'carousel-3.jpg', // Ejemplo para banner Fix
                'type' => 'Slider', // Añadido tipo Fix
                'link' => 'new-arrivals',
                'title' => 'New Arrivals',
                'alt' => 'New Arrivals Banner',
                'sort' => 1,
                'status' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
    ];
        foreach ($banners as $bannerData) {
            // Verificar si la imagen existe antes de crear el registro
            $imagePath = $publicPath . $bannerData['image'];
            
            if (File::exists($imagePath)) {
                Banner::create($bannerData);
            } else {
                $this->command->error("Imagen no encontrada: " . $bannerData['image']);
            }
        }
    }
}