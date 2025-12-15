<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public function parentcategory()
    {
        return $this->belongsTo(Category::class, 'parent_id', 'id')
            ->select('id', 'name', 'url')
            ->where('status', 1)
            ->orderBy('id', 'ASC');
    }

    public function subcategories()
    {
        return $this->hasMany(Category::class, 'parent_id')
            ->where('status', 1);
    }

    public static function getCategories($type)
    {
        $query = Category::with('subcategories')
            ->whereNull('parent_id')
            ->where('status', 1);

        if ($type == "Front") {
            $query->where('menu_status', 1);
        }

        return $query->get();
    }
    // En app/Models/Category.php
    public function getCategoryLevelNameAttribute()
    {
        $levels = [
            1 => 'Principal',
            2 => 'Subcategoría',
            3 => 'Sub-subcategoría',
            // Agrega más niveles si es necesario
        ];

        return $levels[$this->category_level] ?? 'Nivel ' . $this->category_level;
    }

    public static function categoryDetails($url)
    {
        $category = self::with(['subcategories' => function ($q) {
            $q->with(['subcategories:id,parent_id,name']);
        }])
            ->where('url', $url)
            ->where('status', 1)
            ->firstOrFail();
        if (!$category) return null;



        $catIds = [$category->id];

        foreach ($category->subcategories as $subcat) {
            $catIds[] = $subcat->id;
            // echo "<pre>"; print_r($catIds); die;
            foreach ($subcat->subcategories as $subsubcat) {
                $catIds[] = $subsubcat->id;
                // echo "<pre>"; print_r($catIds); die;
            }
        }

        // Construcción de breadcrumbs
        $breadcrumbs = '<div class="px-2 py-2 mb-1" style="background-color: #f9f9f9;">';
        $breadcrumbs .= '<nav aria-label="breadcrumb">';  // Corregido: aria-level -> aria-label
        $breadcrumbs .= '<ol class="breadcrumb mb-0" style="background-color: #f9f9f9; --bs-breadcrumb-divider: \'>\';">';
        $breadcrumbs .= '<li class="breadcrumb-item"><a href="' . url('/') . '" class="text-dark text-decoration-none">Home</a></li>';

        if ($category->parent_id != 0) {
            $parentCategory = self::select('name', 'url')
                ->where('id', $category->parent_id)
                ->first();

            if ($parentCategory) {
                $breadcrumbs .= '<li class="breadcrumb-item"><a href="' . url($parentCategory->url) . '" class="text-dark text-decoration-none">' . $parentCategory->name . '</a></li>';
            }
        }

        $breadcrumbs .= '<li class="breadcrumb-item active" aria-current="page"><strong>' . $category->name . '</strong></li>';
        $breadcrumbs .= '</ol>';
        $breadcrumbs .= '</nav>';
        $breadcrumbs .= '</div>';

        return [
            'categoryDetails' => $category,
            'catIds' => $catIds,
            'breadcrumbs' => $breadcrumbs  // Añadido al retorno
        ];
    }

    public function filters()
    {
        return $this->belongsToMany(
            Filter::class,
            'category__filter',  // tabla pivote
            'category_id',       // columna que apunta a Category
            'filter_id'          // columna que apunta a Filter
        )->withPivot('status')->withTimestamps();
    }
}
