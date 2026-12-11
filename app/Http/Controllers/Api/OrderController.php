<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function history(Request $request)
    {
        $validated = $request->validate([
            'order_numbers' => ['required', 'array', 'max:5'],
            'order_numbers.*' => ['required', 'string', 'max:30'],
        ]);

        $orders = Order::query()
            ->whereIn('order_number', $validated['order_numbers'])->where('status', '!=', 'cancelled')
            ->get([
                'id',
                'order_number',
                'status',
                'total_centavos',
                'created_at',
            ]);

        return response()->json([
            'data' => $orders,
        ]);
    }
}
