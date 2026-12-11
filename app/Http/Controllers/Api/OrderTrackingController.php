<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderTrackingController extends Controller
{
    // public function show(string $token)
    // {
    //     // Hash the token provided by the customer.
    //     $tokenHash = hash('sha256', $token);

    //     $order = Order::query()
    //         ->where('tracking_token_hash', $tokenHash)
    //         ->with('items')
    //         ->firstOrFail();

    //     return response()->json([
    //         'data' => [
    //             'order_number' => $order->order_number,
    //             'status' => $order->status,
    //             'payment_status' => $order->payment_status,
    //             'customer_name' => $order->customer_name,
    //             'created_at' => $order->created_at,
    //             'total_centavos' => $order->total_centavos,
    //             'items' => $order->items,
    //             'courier' => $order->courier,
    //             'tracking_number' => $order->tracking_number,
    //         ],
    //     ]);
    // }

    public function show(string $orderNumber)
    {
        $order = Order::query()
            ->where('order_number', $orderNumber)
            ->with('items.product')
            ->firstOrFail();

        return response()->json([
            'data' => $order,
        ]);
    }
}
