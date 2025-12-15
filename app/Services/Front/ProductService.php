<?php

namespace App\Services\Front;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Filter;
use App\Models\Product;
use App\Models\ProductsAttribute;
use Illuminate\Support\Facades\View;

class ProductService
{
    public function getCategoryListingDataOld($url)
    {
        $categoryInfo = Category::categoryDetails($url);

        $query = Product::with(['product_images'])
            ->whereIn('category_id', $categoryInfo['catIds'])
            ->where('status', 1);

        $query = $this->applyFilters($query);

        $products = $query->paginate(2)->withQueryString();

        // fetch filters with values
        $filters = Filter::with(['values' => function ($q) {
            $q->where('status', 1)->orderBy('sort', 'asc');
        }])->where('status', 1)->orderBy('sort', 'asc')->get();


        return [
            'categoryDetails' => $categoryInfo['categoryDetails'],
            'categoryProducts' => $products,
            'breadcrumbs' => $categoryInfo['breadcrumbs'],
            'selectedSort' => request()->get('sort', 'product_latest'),
            'url' => $url,
            'catIds' => $categoryInfo['catIds'],
            'filters' => $filters,

        ];
    }




    public function getCategoryListingData($url)
    {
        $categoryInfo = Category::categoryDetails($url);
        $catId = $categoryInfo['catIds'];

        $query = Product::with(['product_images'])
            ->where('status', 1)
            ->where(function ($q) use ($catId) {
                $q->whereIn('category_id', $catId)
                    ->orWhereHas('categories', function ($subQ) use ($catId) {
                        $subQ->whereIn('category_id', $catId);
                    });
            });
        $query = $this->applyFilters($query);

        $products = $query->paginate(8)->withQueryString();

        $filters = Filter::with(['values' => function ($q) {
            $q->where('status', 1)->orderBy('sort', 'asc');
        }])->where('status', 1)->orderBy('sort', 'asc')->get();

        return [
            'categoryDetails' => $categoryInfo['categoryDetails'],
            'categoryProducts' => $products,
            'breadcrumbs' => $categoryInfo['breadcrumbs'],
            'selectedSort' => request()->get('sort', 'product_latest'),
            'url' => $url,
            'catIds' => $categoryInfo['catIds'],
            'filters' => $filters,
        ];
    }

    private function applyFilters($query)
    {
        // =========================
        // 1️⃣ FILTRO POR COLOR
        // =========================
        if (request()->filled('color')) {
            $colors = is_array(request()->get('color'))
                ? request()->get('color')
                : explode('~', request()->get('color')); // el JS manda con "~"

            $colors = array_filter($colors); // quita vacíos
            if (!empty($colors)) {
                $query->whereIn('family_color', $colors);
            }
        }

        // =========================
        // 2️⃣ FILTRO POR RANGO DE PRECIOS
        // =========================
        if (request()->filled('price')) {
            $priceRange = request()->get('price'); // puede ser array o string

            // normalizamos a array
            if (!is_array($priceRange)) {
                $priceRange = explode('~', $priceRange);
            }

            foreach ($priceRange as $range) {
                if (strpos($range, '-') !== false) {
                    [$min, $max] = array_map('intval', explode('-', $range));
                    if ($min > 0) {
                        $query->where('final_price', '>=', $min);
                    }
                    if ($max > 0) {
                        $query->where('final_price', '<=', $max);
                    }
                }
            }
        }
        // =========================
        // 3️⃣ FILTRO POR OTROS CAMPOS (ejemplo)
        // =========================
        if (request()->has('size') && !empty(request()->get('size'))) {
            $sizes = explode('~', request()->get('size')); // el JS manda con "~"
            $getProductIds = ProductsAttribute::select('product_id')
                ->whereIn('size', $sizes)
                ->pluck('product_id')
                ->toArray();
            if (!empty($getProductIds)) {
                $query->whereIn('id', $getProductIds);
            }
        }

        // =========================
        // FILTRO POR MARCAS
        // =========================
        if (request()->filled('brand')) {
            $brands = request()->get('brand');
            if (is_string($brands)) {
                $brands = explode('~', $brands);
            }

            $brandIds = Brand::whereIn('name', $brands)
                ->pluck('id')
                ->toArray();

            if (!empty($brandIds)) {
                $query->whereIn('brand_id', $brandIds);
            }
        }

        //Aplly Filter the Category

        if (request()->has('category') && !empty(request()->get('category'))) {
            $categoryRequest = request()->get('category');

            // Soporta array desde checkboxes o string "1~2~3"
            if (is_array($categoryRequest)) {
                $categoryIds = $categoryRequest;
            } else {
                $categoryIds = explode('~', $categoryRequest);
            }

            $parentIds = Category::whereIn('parent_id', $categoryIds)->pluck('id')->toArray();
            $allCatIds = array_merge($parentIds, $categoryIds);

            if (!empty($allCatIds)) {
                $query->whereIn('category_id', $allCatIds);
            }
        }



        // =========================
        // 4️⃣ ORDENAMIENTO
        // =========================
        $sort = request()->get('sort', 'product_latest');

        switch ($sort) {
            case 'lowest_price':
                $query->orderBy('final_price', 'asc');
                break;

            case 'highest_price':
                $query->orderBy('final_price', 'desc');
                break;

            case 'best_selling':
                $query->orderBy('created_at', 'desc');
                break;

            case 'featured_items':
                $query->where('is_featured', 'Yes')
                    ->orderBy('created_at', 'desc');
                break;

            case 'discount_items':
                $query->where('product_discount', '>', 0)
                    ->orderBy('product_discount', 'desc');
                break;

            case 'product_latest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        // =========================
        // 5️⃣ FILTROS DINÁMICOS
        // =========================
        $filterParams = request()->all();

        foreach ($filterParams as $filterKey => $filterValues) {
            if (in_array($filterKey, ['color', 'size', 'brand', 'sort', 'page', 'json', 'price', 'category', 'subcategory'])) {
                continue;
            }

            // Si viene array, lo usamos directamente, si es string, lo separamos
            $selectedValues = is_array($filterValues)
                ? $filterValues
                : array_filter(explode('~', $filterValues));

            if (!empty($selectedValues)) {
                $query->whereHas('filterValues', function ($q) use ($selectedValues) {
                    $q->whereIn('value', $selectedValues);
                });
            }
        }

        return $query;
    }

    public function searchProducts($query, $limit = 6)
    {
        // Normalizamos y limpiamos términos
        $terms = array_filter(explode(' ', str_replace(['-', '_'], ' ', $query)));

        return Product::with([
            'product_images' => function ($q) {
                $q->where('status', 1)->orderBy('sort', 'asc');
            }
        ])
            ->where('status', 1)
            ->where('stock', '>', 0)
            ->where(function ($q) use ($terms) {
                foreach ($terms as $term) {
                    $q->orWhere(function ($sub) use ($term) {
                        $sub->where('product_name', 'like', '%' . $term . '%')
                            ->orWhere('product_code', 'like', '%' . $term . '%')
                            ->orWhere('product_color', 'like', '%' . $term . '%');
                    });
                }
            })
            ->orderBy('id', 'desc')
            ->limit($limit)
            ->get();
    }
public function getProductDetailByUrl(string $url): Product
{
    $product = Product::with([
        'category.parentCategory',
        'attributes' => function ($q) {
            $q->where('status', 1)->orderBy('size', 'asc');
        },
        'brand',
        'product_images'
    ])
        ->where('product_url', $url)
        ->where('status', 1)
        ->first();

    if (!$product) {
        throw new \Illuminate\Database\Eloquent\ModelNotFoundException("Product not found");
    }

    if ($product->group_code) {
        $product->group_products = Product::select('id', 'product_url', 'product_name', 'family_color', 'group_code')
            ->where('group_code', $product->group_code)
            ->where('status', 1)
            ->get();
    } else {
        $product->group_products = collect();
    }
    
    // Fetch similar products
    $categoryId = $product->category_id;
    $similarProducts = Product::with('product_images')
        ->where('status', 1)
        ->where('id', '!=', $product->id)
        ->where(function ($q) use ($product, $categoryId){
            $q->where('category_id', $categoryId);
            if ($product->category && $product->category->parent_id) {
                $q->orWhere('category_id', $product->category->parent_id);
            }
            if ($product->category && $product->category->parentCategory) {
                $q->orWhere('category_id', $product->category->parentCategory->id);
            }
        })
        ->take(10)
        ->get();
    $product->similar_products = $similarProducts;

    return $product;
}


    public function computeInitialPrice(Product $product): array
    {
        $firstAttr = $product->attributes->first();
        $basePrice = $firstAttr ? (float) $firstAttr->price : (float) $product->product_price;

        $productDiscount = (float) ($product->product_discount ?? 0);
        $categoryDiscount = 0.0;
        if ($product->category) {
            $product->category->discount
                ?? $product->category->category_discount ?? 0;
        }
        $brandDiscount = 0.0;

        if ($product->brand) {
            $brandDiscount = (float) ($product->brand->discount ?? 0);
        }

        $applied = 00;
        if ($productDiscount > 0) {
            $applied = $productDiscount;
        } elseif ($categoryDiscount > 0) {
            $applied = $categoryDiscount;
        } elseif ($brandDiscount > 0) {
            $applied = $brandDiscount;
        }
        $final = round($basePrice * (1 - $applied / 100));
        $hasDiscount = $applied > 0 && $final < $basePrice;
        return [
            'base_price'        => (int) $basePrice,
            'final_price'       => (int) $final,
            'applied_discount'  => (int) $applied,
            'has_discount'      => $hasDiscount,
            'discount_percent'  => $applied,
            'preselected_size'  => $firstAttr ? $firstAttr->size : null,
        ];
    }
}
