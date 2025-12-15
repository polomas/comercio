<?php

namespace App\Services\Front;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;

class IndexService
{
    public function getHomePageBanners()
    {
        return [
            'homeSliderBanners' => Banner::where('type', 'Slider')
                ->where('status', 1)
                ->orderBy('sort', 'Asc')  // Cambiado a ascendente
                ->orderBy('id', 'Asc')    // Orden secundario por ID
                ->get()
                ->toArray(),

            'homeFixBanners' => Banner::where('type', 'Fix')
                ->where('status', 1)
                ->orderBy('sort', 'Asc')
                ->get()
                ->toArray(),
            'logoBanners' => Banner::where('type', 'Logo')
                ->where('status', 1)
                ->orderBy('sort', 'Desc')
                ->get()
                ->toArray()
        ];
        return compact('homeSliderBanners', 'homeFixBanners', 'logoBanners');
    }

    public function featuredProducts()
    {
        $featuredProducts = Product::select(
            'id',
            'category_id',
            'product_name',
            'discount_aplied_on',
            'product_price',
            'product_discount',
            'final_price',
            'group_code',
            'main_image'
        )
            ->with(['product_images'])
            ->where('is_featured', 'Yes')  // Corregido
            ->where('status', 1)           // Corregido
            ->where('stock', '>', 0)
            ->inRandomOrder()
            ->limit(8)
            ->get()
            ->toArray();

        return compact('featuredProducts');
    }

    public function newArrivalProducts()
    {
        $newArrivalProducts = Product::select(
            'id',
            'category_id',
            'product_name',
            'discount_aplied_on',
            'product_price',
            'product_discount',
            'final_price',
            'group_code',
            'main_image'
        )
            ->with(['product_images'])
            ->where('status', 1)
            ->where('stock', '>', 0)
            ->latest()  // Asegúrate de tener timestamps o usa ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get()
            ->toArray();

        return compact('newArrivalProducts');
    }



    public function homeCategories()
    {
        $categories = Category::select('id', 'name', 'image', 'url')
            ->whereNull('parent_id')
            ->where('status', 1)
            ->where('menu_status', 1)
            ->get()
            ->map(function ($category) {
                $allCategoryIds = $this->getAllCategoryIds($category->id);

                $productCount = Product::whereIn('category_id', $allCategoryIds)
                    ->where('status', 1)
                    ->where('stock', '>', 0)
                    ->count();

                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'image' => $category->image,
                    'url' => $category->url,
                    'product_count' => $productCount
                ];
            });

        return [
            'categories' => $categories->toArray()
        ];
    }

    private function getAllCategoryIds($parentId)
    {
        $categoryIds = [$parentId];
        $childIds = Category::where('parent_id', $parentId)  // Corregido: cambiado select por where
            ->where('status', 1)
            ->pluck('id')
            ->toArray();

        foreach ($childIds as $childId) {
            $categoryIds = array_merge($categoryIds, $this->getAllCategoryIds($childId));
        }

        return $categoryIds;
    }
}
