<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\BroadcastEventService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Throwable;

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
            ->with('categories:id,name,slug')
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->whereHas('categories', function ($query) use ($request) {
                    $query->where('categories.id', $request->category_id);
                });
            })
            ->latest()
            ->get();

        return response()->json($products);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:products,slug'],
            'description' => ['nullable', 'string'],
            'price_centavos' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'badge' => ['nullable', 'string', 'max:255'],
            'is_new' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'category_ids' => ['required', 'array', 'min:1'],
            'category_ids.*' => ['required', 'integer', 'distinct', 'exists:categories,id'],
        ]);

        $imagePath = $request->file('image')?->store('products', 'public');

        try {
            $product = DB::transaction(function () use ($validated, $imagePath) {
                unset($validated['image'], $validated['category_ids']);

                $product = Product::create([
                    ...$validated,
                    'image' => $imagePath,
                ]);

                $product->categories()->sync(request('category_ids'));

                return $product;
            });
        } catch (Throwable $e) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            throw $e;
        }

        BroadcastEventService::signal('products');

        return response()->json([
            'message' => 'Product created successfully.',
            'product' => $product->load('categories:id,name,slug'),
        ], 201);
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products', 'slug')->ignore($product->id),
            ],
            'description' => ['nullable', 'string'],
            'price_centavos' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'badge' => ['nullable', 'string', 'max:255'],
            'is_new' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'category_ids' => ['required', 'array', 'min:1'],
            'category_ids.*' => ['required', 'integer', 'distinct', 'exists:categories,id'],
        ]);

        $oldImage = $product->image;
        $newImagePath = $request->file('image')?->store('products', 'public');

        try {
            DB::transaction(function () use ($product, $validated, $newImagePath) {
                unset($validated['image'], $validated['category_ids']);

                if ($newImagePath) {
                    $validated['image'] = $newImagePath;
                }

                $product->update($validated);
                $product->categories()->sync(request('category_ids'));
            });
        } catch (Throwable $e) {
            if ($newImagePath) {
                Storage::disk('public')->delete($newImagePath);
            }

            throw $e;
        }

        if ($newImagePath && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        BroadcastEventService::signal('products');

        return response()->json([
            'message' => 'Product updated successfully.',
            'product' => $product->fresh()->load('categories:id,name,slug'),
        ]);
    }

    public function destroy(Product $product)
    {
        $imagePath = $product->image;

        DB::transaction(function () use ($product) {
            $product->categories()->detach();
            $product->delete();
        });

        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        BroadcastEventService::signal('products');

        return response()->json([
            'message' => 'Product deleted successfully.',
        ]);
    }
}
