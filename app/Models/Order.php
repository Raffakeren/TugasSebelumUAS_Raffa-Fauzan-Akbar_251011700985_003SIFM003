<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'customer_name', 'customer_phone', 'city', 'customer_address',
        'shipping_cost', 'subtotal', 'total', 'items', 'notes', 'status'
    ];

    protected function casts(): array
    {
        return [
            'items' => 'array',
            'shipping_cost' => 'integer',
            'subtotal' => 'integer',
            'total' => 'integer',
        ];
    }
}