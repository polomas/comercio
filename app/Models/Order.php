<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'address_id',
        'order_number',
        'subtotal',
        'discount',
        'wallet_discount',
        'shipping',
        'tax_rate',
        'tax_amount',
        'total',
        'payment_method',
        'payment_status',
        'status',
        'proof_of_payment',
        'notes',
        'tracking_number',
        'shipping_partner',
        'tracking_link',
        'order_status_id'
    ];

    /**
     * Accessor: tracking_link
     * Returns the explicit `tracking_link` value if present, otherwise builds one
     * using the `tracking_url` helper from `shipping_partner` and `tracking_number`.
     */
    public function getTrackingLinkAttribute(): ?string
    {
        if (!empty($this->attributes['tracking_link'])) {
            return $this->attributes['tracking_link'];
        }

        if (empty($this->tracking_number)) {
            return null;
        }

        return tracking_url($this->shipping_partner, $this->tracking_number);
    }

    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'wallet_discount' => 'decimal:2',
        'shipping' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    // Relaciones
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
    public function orderStatus()
    {
        return $this->belongsTo(OrderStatus::class);
    }

    public function orderLogs()
    {
        return $this->hasMany(OrderLog::class)->orderBy('created_at', 'desc');
    }

    public function adminUpdater()
    {
        return $this->belongsTo(Admin::class, 'updated_by_admin_id');
    }
}
