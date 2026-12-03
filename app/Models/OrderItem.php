<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'price_centavos',
        'quantity',
        'subtotal_centavos',
    ];

    protected function casts(): array
    {
        return [
            'price_centavos' => 'integer',
            'quantity' => 'integer',
            'subtotal_centavos' => 'integer',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
