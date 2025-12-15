<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = [
        'image',
        'type',
        'link',
        'title',
        'alt',
        'sort',
        'status'
    ];

    /**
     * Scope a query to only include active banners.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    /**
     * Scope a query to order by sort value.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort', 'asc');
    }

    /**
     * Get the full image path.
     */
    public function getImagePathAttribute()
    {
        if ($this->image) {
            return asset('front/images/banners/' . $this->image);
        }
        return asset('front/images/placeholder.png');
    }

    /**
     * Get banners by type.
     */
    public static function getByType($type)
    {
        return self::active()->ordered()->where('type', $type)->get();
    }
    public static function boot()
{
    parent::boot();

    static::saving(function($model) {
        // Asegurar valores únicos en sort
        $existing = self::where('sort', $model->sort)
                       ->where('type', $model->type)
                       ->where('id', '!=', $model->id)
                       ->exists();
        
        if ($existing) {
            // Reordenar automáticamente
            self::where('type', $model->type)
               ->where('sort', '>=', $model->sort)
               ->increment('sort');
        }
    });
}
}