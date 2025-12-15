<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\App;
use Laravel\Scout\Searchable;

class Product extends Model
{
    use Searchable;

    protected $fillable = [
        'category_id', 'brand_id', 'admin_id', 'admin_role', 'product_name', 'product_url', 'product_code',
        'product_color', 'family_color', 'group_code', 'product_price', 'product_discount', 'product_discount_amount',
        'discount_aplied_on', 'product_gst', 'final_price', 'main_image', 'product_weight', 'product_video',
        'description', 'wash_care', 'search_keywords', 'fabric', 'pattern', 'sleeve', 'fit', 'ocacion',
        'stock', 'stock_alert', 'stock_status', 'sort', 'meta_title', 'meta_description', 'meta_keywords',
        'is_featured', 'status'
    ];
    public function category()
    {
        return $this->belongsTo('App\Models\Category', 'category_id')->with('parentcategory');
    }
    public function product_images()
    {
        return $this->hasMany(ProductsImage::class)->orderBy('sort', 'asc');
    }
      public function images(): HasMany
    {
        return $this->hasMany(ProductsImage::class, 'product_id');
    }
    public function attributes()
    {
        return $this->hasMany('App\Models\ProductsAttribute');
    }

    public function filterValues()
    {
        return $this->belongsToMany(FilterValue::class, 'product_filter_values', 'product_id', 'filter_value_id');
    }

    public function toSearchableArray()
    {
        $categoryName = $this->category->name ?? null;
        return [
            'id' => $this->id,
            'product_name' => $this->product_name,
            'category' => $categoryName,
        ];
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'products_categories', 'product_id', 'category_id');
    }

    public function brand()
    {
        return $this->belongsTo(\App\Models\Brand::class, 'brand_id');
    }
    public function otherCategories()
    {
        return $this->hasMany(ProductsCategory::class, 'product_id');
    }

    public static function getAttributePrice($product_id, $size)
    {
        $attribute = ProductsAttribute::where(['product_id' => $product_id, 'size' => $size, 'status' => 1])->first();
        if (!$attribute) {
            return ['status' => false];
        }
        $basePrice = (float) $attribute->price;
        $product = self::select('id', 'category_id', 'brand_id', 'product_discount')
            ->where('id', $product_id)
            ->first();
        if (!$product) {
            return ['status' => false];
        }
        $productDisc = (float) ($product->product_discount ?? 0);
        $categoryDisc = 0;
        if ($product->category_id) {
            $cat = Category::select('discount')->find($product->category_id);
            $categoryDisc = (float) ($cat->discount ?? 0);
        }
        $brandDisc = 0;
        if ($product->brand_id) {
            $brand = Brand::select('discount')->find($product->brand_id);
            $brandDisc = (float) ($brand->discount ?? 0);
        }
        $applied = 0;
        if ($productDisc > 0) {
            $applied = $productDisc;
        } elseif ($categoryDisc > 0) {
            $applied = $categoryDisc;
        } elseif ($brandDisc > 0) {
            $applied = $brandDisc;
        }
        $final = $applied > 0
            ? round($basePrice - ($basePrice * $applied / 100))
            : round($basePrice);
        $discountAmt = $basePrice - $final;
        return [
            'status' => true,
            'original_price' => (int) $basePrice, // 👈 renombrado
            'final_price' => (int) $final,
            'discount' => $discountAmt,
            'percent' => $applied,
            'product_price_formatted' => formatCurrency($basePrice),
            'final_price_formatted' => formatCurrency($final),
            'product_price_display' => formatCurrency($basePrice),
            'final_price_display' => formatCurrency($final),
        ];
    }

    public static function productStatus($product_id)
    {
        return self::where('id', $product_id)->value('status');
    }

    public function reviews()
    {
        return $this->hasMany(\App\Models\Review::class, 'product_id');
    }

    public function averageRating()
    {
        return (float) $this->reviews()->where('status', 1)->avg('rating') ?? 0;
    }

    // Métodos para control de inventario
    public function isInStock()
    {
        return $this->stock > 0;
    }

    public function isLowStock()
    {
        return $this->stock > 0 && $this->stock <= $this->stock_alert;
    }

    public function updateStockStatus()
    {
        if ($this->stock <= 0) {
            $this->stock_status = 'out_of_stock';
        } elseif ($this->stock <= $this->stock_alert) {
            $this->stock_status = 'low_stock';
        } else {
            $this->stock_status = 'in_stock';
        }
        $this->save();
    }

    public function decreaseStock($quantity)
    {
        $this->stock -= $quantity;
        $this->updateStockStatus();
    }

    public function increaseStock($quantity)
    {
        $this->stock += $quantity;
        $this->updateStockStatus();
    }
}
