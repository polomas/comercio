<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StripeSetting extends Model
{
    protected $table = 'stripe_settings';

    protected $fillable = [
        'publishable_key',
        'secret_key',
        'webhook_secret',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];
}
