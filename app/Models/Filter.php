<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Filter extends Model
{
    protected $fillable = ['filter_name', 'filter_column', 'sort', 'status'];

    // Valores del filtro
    public function values()
    {
        return $this->hasMany(FilterValue::class);
    }

    // Categorías relacionadas mediante tabla pivote
    public function categories()
    {
        return $this->belongsToMany(
            Category::class,
            'category__filter',  // nombre de la tabla pivote
            'filter_id',         // columna que apunta a Filter
            'category_id'        // columna que apunta a Category
        )->withPivot('status')->withTimestamps();
    }
}
