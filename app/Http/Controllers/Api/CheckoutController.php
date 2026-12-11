<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Services\BroadcastEventService;
use App\Services\OrderService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function store(
        CheckoutRequest $request,
        OrderService $orderService
    ){
        $result = $orderService->createOrder(
            $request->validated()
        );

        $order = $result['order'];

        $trackingToken = $result['tracking_token'];

        BroadcastEventService::signal('orders');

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
                // 'tracking_token' => $trackingToken,
            ],
        ], 201);
    }

    public function cancel(
        Request $request,
        string $orderNumber,
        OrderService $orderService
    ) {
        $validated = $request->validate([
            'reason' => [
                'required',
                'string',
                'max:128',
            ],
        ]);

        $order = $orderService->cancelOrder(
            $orderNumber,
            $validated['reason']
        );

        BroadcastEventService::signal('orders');

        return response()->json([
            'message' => 'Order cancelled successfully.',
            'data' => [
                'order_number' => $order->order_number,
                'status' => $order->status,
            ],
        ]);
    }
}
