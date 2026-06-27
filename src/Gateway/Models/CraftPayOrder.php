<?php

declare(strict_types=1);

namespace CraftPay\Sdk\Gateway\Models;

use Illuminate\Database\Eloquent\Model;

class CraftPayOrder extends Model
{
    protected $table = 'craftpay_orders';

    protected $fillable = [
        'order_id',
        'payment_id',
        'amount',
        'currency',
        'status',
        'notify_url',
        'return_url',
        'description',
        'driver',
        'meta',
        'paid_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'meta'    => 'array',
    ];

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }
}
