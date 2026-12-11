<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function createOrder(array $data): array
    {
        // Generate a secure tracking token.
        // Only its SHA-256 hash will be stored.
        $trackingToken = bin2hex(random_bytes(32));

        $trackingTokenHash = hash(
            'sha256',
            $trackingToken
        );

        $order = DB::transaction(function () use (
            $data,
            $trackingTokenHash
        ) {
            $subtotal = 0;
            $orderItems = [];

            foreach ($data['items'] as $item) {
                $product = Product::query()
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->findOrFail($item['product_id']);

                $quantity = (int) $item['quantity'];

                if ($product->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => [
                            "{$product->name} has insufficient stock."
                        ],
                    ]);
                }

                $price = $product->price_centavos;

                $lineTotal = $price * $quantity;

                $subtotal += $lineTotal;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price_centavos' => $price,
                    'quantity' => $quantity,
                    'subtotal_centavos' => $lineTotal,
                ];

                // Deduct inventory safely.
                $product->decrement('stock', $quantity);
            }

            // Temporary fixed shipping fee: ₱100
            // Replace this with your shipping calculation later.
            $shippingFee = 10000;

            $total = $subtotal + $shippingFee;

            $order = Order::create([
                'order_number' => 'EE-' .
                    Str::upper(Str::random(10)),

                'customer_name' => $data['customer_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],

                'address' => $data['address'],
                'city' => $data['city'],
                'province' => $data['province'],
                'municipality' => $data['municipality'],
                'barangay' => $data['barangay'],
                'postal_code' => $data['postal_code'],

                'subtotal_centavos' => $subtotal,
                'shipping_fee_centavos' => $shippingFee,
                'total_centavos' => $total,

                'payment_method' => 'cod',
                'payment_status' => 'unpaid',
                'status' => 'pending',

                'tracking_token_hash' => $trackingTokenHash,

                'notes' => $data['notes'] ?? null,
            ]);

            $order->items()->createMany($orderItems);

            return $order;
        }, 3);

        return [
            'order' => $order->load('items'),
            'tracking_token' => $trackingToken,
        ];
    }

    public function cancelOrder(
        string $orderNumber,
        string $reason
    ): Order {
        return DB::transaction(function () use (
            $orderNumber,
            $reason
        ) {
            $order = Order::query()
                ->where('order_number', $orderNumber)
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->status !== 'pending') {
                throw ValidationException::withMessages([
                    'order' => [
                        'This order can no longer be cancelled.'
                    ],
                ]);
            }

            // Group quantities in case the same product
            // appears more than once in the order.
            $quantities = $order->items
                ->groupBy('product_id')
                ->map(function ($items) {
                    return $items->sum('quantity');
                })
                ->sortKeys();

            foreach ($quantities as $productId => $quantity) {
                $product = Product::query()
                    ->whereKey($productId)
                    ->lockForUpdate()
                    ->first();

                // Product may have been deleted.
                if (!$product) {
                    continue;
                }

                $product->increment(
                    'stock',
                    $quantity
                );
            }

            $order->update([
                'status' => 'cancelled',
                'remarks' => $reason,
                'cancelled_at' => Carbon::now(),
            ]);

            return $order->load('items');
        }, 3);
    }
}
