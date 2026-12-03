<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Services\CheckoutService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function store(
        CheckoutRequest $request,
        CheckoutService $checkoutService
    ){
        $result = $checkoutService->createOrder(
            $request->validated()
        );

        $order = $result['order'];

        $trackingToken = $result['tracking_token'];

        return response()->json([
            'message' => 'Order placed successfully.',

            'data' => [
                'order_number' => $order->order_number,

                'status' => $order->status,

                'payment_status' => $order->payment_status,

                'subtotal_centavos' =>
                    $order->subtotal_centavos,

                'shipping_fee_centavos' =>
                    $order->shipping_fee_centavos,

                'total_centavos' =>
                    $order->total_centavos,

                'items' => $order->items,

                // Return the token only during order creation.
                'tracking_token' => $trackingToken,
            ],
        ], 201);
    }
}
