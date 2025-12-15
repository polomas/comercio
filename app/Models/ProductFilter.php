<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class ProductFilter extends Model
{
    public static function getColors($catIds)
    {
        $getProductIds = Product::select('id')
            ->whereIn('category_id', $catIds)
            ->pluck('id')
            ->toArray();

        // Si no hay productos en esas categorías, devolver vacío
        if (empty($getProductIds)) {
            return [];
        }

        // Obtener los colores únicos
        $getProductColors = Product::select('family_color')
            ->whereIn('id', $getProductIds)
            ->whereNotNull('family_color')
            ->groupBy('family_color')
            ->pluck('family_color')
            ->toArray();

        return $getProductColors ?? [];
    }
    public static function getSizes($catIds)
    {
        $getProductIds = Product::select('id')
            ->whereIn('category_id', $catIds)
            ->pluck('id')
            ->toArray();
        if (empty($getProductIds)) {
            return [];
        }
        $getProductZises = ProductsAttribute::select('size')
            ->whereIn('product_id', $getProductIds)
            ->groupBy('size')
            ->pluck('size')
            ->toArray();
        return $getProductZises ?? [];
    }
    public static function getBrands()
    {
        $getProductIds = Product::select('id')
            ->pluck('id')
            ->toArray();
        if (empty($getProductIds)) {
            return [];
        }
        $getProductBrandsIds = Product::select('brand_id')
            ->whereIn('id', $getProductIds)
            ->whereNotNull('brand_id')
            ->groupBy('brand_id')
            ->pluck('brand_id')
            ->toArray();
        $getProductBrands = Brand::select('id', 'name')
            ->where('status', 1)
            ->whereIn('id', $getProductBrandsIds)
            ->orderBy('name', 'ASC')
            ->get()
            ->toArray();
        return $getProductBrands ?? [];
    }
}
