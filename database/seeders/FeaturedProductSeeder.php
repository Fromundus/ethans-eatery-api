<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FeaturedProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // $featuredProducts = [
        //     'bunny' => 'cloudy-bunny',
        //     'teddy' => 'mochi-bear',
        //     'animal' => 'strawberry-milk-kitty',
        //     'mini' => 'daisy-duck',
        // ];

        $featuredProducts = [
            'rice-meals' => 'crispy-chicken-rice-meal',
            'burgers-sandwiches' => 'ethans-signature-burger',
            'pasta-noodles' => 'creamy-chicken-pasta',
            'desserts-drinks' => 'strawberry-milkshake',
        ];

        foreach ($featuredProducts as $categorySlug => $productSlug) {
            $category = Category::where(
                'slug',
                $categorySlug
            )->firstOrFail();

            $product = Product::where(
                'slug',
                $productSlug
            )->firstOrFail();

            // Make sure the featured product belongs to this category
            if (!$product->categories()->whereKey($category->id)->exists()) {
                throw new \RuntimeException(
                    "Featured product {$productSlug} does not belong to category {$categorySlug}."
                );
            }

            $category->update([
                'featured_product_id' => $product->id,
            ]);
        }
    }
}