<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Address extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        // 'full_name',
        'email',
        'mobile',
        'address_line_1',
        'address_line_2',
        'city',
        'state',
        'country',
        'zip',
        'address_type',
        'is_default',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_default' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = [
        'created_at',
        'updated_at',
    ];

    /**
     * Boot function for model events
     */
    protected static function boot()
    {
        parent::boot();

        // Auto-set full_name when first_name and last_name are set
        // static::saving(function ($model) {
        //     if ($model->first_name || $model->last_name) {
        //         $model->full_name = trim($model->first_name . ' ' . $model->last_name);
        //     }
        // });

        // If this address is set as default, remove default from other addresses of the same user
        static::saving(function ($model) {
            if ($model->is_default) {
                static::where('user_id', $model->user_id)
                    ->where('id', '!=', $model->id)
                    ->update(['is_default' => false]);
            }
        });
    }

    /**
     * Get the user that owns the address.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the full address as a formatted string.
     */
    public function getFullAddressAttribute(): string
    {
        $address = $this->address_line_1;

        if (!empty($this->address_line_2)) {
            $address .= ', ' . $this->address_line_2;
        }

        $address .= ', ' . $this->city;

        if (!empty($this->state)) {
            $address .= ', ' . $this->state;
        }

        $address .= ', ' . $this->zip;
        $address .= ', ' . $this->country;

        return $address;
    }

    /**
     * Get the address in a single line format.
     */
    public function getSingleLineAddressAttribute(): string
    {
        $parts = [
            $this->address_line_1,
            $this->address_line_2,
            $this->city,
            $this->state,
            $this->zip,
            $this->country
        ];

        return implode(', ', array_filter($parts));
    }

    /**
     * Get the address for HTML display.
     */
    public function getHtmlFormattedAddressAttribute(): string
    {
        $html = '<strong>' . e($this->full_name) . '</strong><br>';
        $html .= e($this->address_line_1) . '<br>';

        if (!empty($this->address_line_2)) {
            $html .= e($this->address_line_2) . '<br>';
        }

        $html .= e($this->city) . ', ' . e($this->state) . ' - ' . e($this->zip) . '<br>';
        $html .= e($this->country) . '<br>';
        $html .= 'Mobile: ' . e($this->mobile);

        return $html;
    }

    /**
     * Scope a query to only include active addresses.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include default addresses.
     */
    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    /**
     * Scope a query to only include addresses of a specific type.
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('address_type', $type);
    }

    /**
     * Scope a query to order by default first.
     */
    public function scopeOrderByDefault($query)
    {
        return $query->orderBy('is_default', 'desc')
            ->orderBy('created_at', 'desc');
    }

    /**
     * Set the address as default.
     */
    public function setAsDefault(): bool
    {
        return $this->update(['is_default' => true]);
    }

    /**
     * Check if this is the default address.
     */
    public function isDefault(): bool
    {
        return (bool) $this->is_default;
    }

    /**
     * Check if this address is active.
     */
    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }

    /**
     * Activate the address.
     */
    public function activate(): bool
    {
        return $this->update(['is_active' => true]);
    }

    /**
     * Deactivate the address.
     */
    public function deactivate(): bool
    {
        return $this->update(['is_active' => false]);
    }

    /**
     * Get the concatenated first and last name.
     */
    public function getFullNameAttribute(): string
    {
        // if ($this->attributes['full_name'] ?? null) {
        //     return $this->attributes['full_name'];
        // }

        return trim($this->first_name . ' ' . $this->last_name);
    }

    /**
     * Find the default address for a user.
     */
    public static function findDefaultForUser(int $userId): ?self
    {
        return static::where('user_id', $userId)
            ->where('is_default', true)
            ->active()
            ->first();
    }

    /**
     * Get all active addresses for a user.
     */
    public static function getActiveForUser(int $userId)
    {
        return static::where('user_id', $userId)
            ->active()
            ->orderByDefault()
            ->get();
    }
}
