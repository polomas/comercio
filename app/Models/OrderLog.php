<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'admin_id',
        'previous_status',
        'new_status',
        'tracking_number',    // Nuevo campo
        'shipping_partner',
        'tracking_link',
        'notes'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
    public function getShippingPartnerFormattedAttribute()
    {
        return $this->shipping_partner ?: 'Not specified';
    }

    // Accesor para mostrar el tracking number formateado
    public function getTrackingNumberFormattedAttribute()
    {
        return $this->tracking_number ?: 'Not provided';
    }

    /**
     * Accessor: tracking_link
     * Returns explicit `tracking_link` if present, otherwise builds one from partner+number.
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
}
