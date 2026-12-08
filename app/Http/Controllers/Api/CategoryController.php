<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\BroadcastEventService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->with([
                'featuredProduct:id,name,slug,image,price_centavos',
            ])
            ->withCount([
                'products' => function ($query) {
                    $query->where('is_active', true);
                },
            ])
            ->whereHas('products', function ($query) {
                $query->where('is_active', true)->where('featured_product_id', '!=', null);
            })
            ->orderBy('name')
            ->get();

        return response()->json($categories);
    }

    public function adminIndex(){
        return response()->json(
            Category::with('featuredProduct:id,name')
                ->withCount('products')
                ->latest()
                ->get()
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:categories,slug'],
            'description' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
            'accent_class' => ['nullable', 'string', 'max:255'],
            'featured_product_id' => [
                'nullable',
                'integer',
                'exists:products,id',
            ],
        ]);

        Category::create($validated);

        BroadcastEventService::signal('categories');

        return response()->json([
            'message' => 'Category created successfully.',
        ], 201);
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')->ignore($category->id),
            ],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('categories', 'slug')->ignore($category->id),
            ],
            'description' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
            'accent_class' => ['nullable', 'string', 'max:255'],
            'featured_product_id' => [
                'nullable',
                'integer',
                'exists:products,id',
            ],
        ]);

        $category->update($validated);

        BroadcastEventService::signal('categories');

        return response()->json([
            'message' => 'Category updated successfully.',
        ]);
    }

    public function destroy(Category $category)
    {
        $category->delete();

        BroadcastEventService::signal('categories');

        return response()->json([
            'message' => 'Category deleted successfully.',
        ]);
    }
}
