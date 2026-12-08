<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()
            ->where('is_active', true)
            ->with('categories:id,name,slug');

        $products = $query
            ->orderBy('name')->get();

        return response()->json($products);
    }

    public function adminIndex(Request $request)
    {
        $products = Product::query()
            ->when($request->category_id, function ($query, $categoryId) {
                $query->whereHas('categories', function ($query) use ($categoryId) {
                    $query->where('categories.id', $categoryId);
                });
            })
            ->select('id', 'name')
            ->get();

        return response()->json($products);
    }

    // public function show(string $slug)
    // {
    //     $product = Product::query()
    //         ->where('slug', $slug)
    //         ->where('is_active', true)
    //         ->with('category:id,name,slug')
    //         ->firstOrFail();

    //     return response()->json([
    //         'data' => $product,
    //     ]);
    // }
}
