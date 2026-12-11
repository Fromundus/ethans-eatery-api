<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'customer_name',
        'email',
        'phone',
        'address',
        'city',
        'province',
        'municipality',
        'barangay',
        'postal_code',
        'subtotal_centavos',
        'shipping_fee_centavos',
        'total_centavos',
        'payment_method',
        'payment_status',
        'status',
        'tracking_token_hash',
        'courier',
        'tracking_number',
        'notes',

        'remarks',
        'cancelled_at',
        'cancelled_by',
    ];

    protected function casts(): array
    {
        return [
            'subtotal_centavos' => 'integer',
            'shipping_fee_centavos' => 'integer',
            'total_centavos' => 'integer',
        ];
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
