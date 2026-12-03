<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'id' => 'cloudy-bunny',
                'name' => 'Cloudy the Bunny',
                'price' => 599,
                'image' => 'products/cloudy-bunny.webp',
                'description' => 'A cloud-soft little bunny with rosy ears and the gentlest cuddle.',
                'categories' => ['bunny'],
                'badge' => 'Best Seller',
            ],
            [
                'id' => 'mochi-bear',
                'name' => 'Mochi the Bear',
                'price' => 699,
                'image' => 'products/mochi-bear.webp',
                'description' => 'A warm, squishy bear who is always ready for one more hug.',
                'categories' => ['teddy'],
                'badge' => 'Cuddle Club fave',
            ],
            [
                'id' => 'strawberry-milk-kitty',
                'name' => 'Strawberry Milk Kitty',
                'price' => 549,
                'image' => 'products/strawberry-milk-kitty.webp',
                'description' => 'A sweet pink kitten with a tiny strawberry and a lot of charm.',
                'categories' => ['animal'],
                'badge' => 'Sweet pick',
            ],
            [
                'id' => 'sleepy-panda',
                'name' => 'Sleepy Panda',
                'price' => 799,
                'image' => 'products/sleepy-panda.webp',
                'description' => 'A sleepy panda pal in a mint scarf, made for slow cozy days.',
                'categories' => ['animal'],
                'badge' => 'Almost Gone',
            ],
            [
                'id' => 'daisy-duck',
                'name' => 'Daisy the Duck',
                'price' => 499,
                'image' => 'products/daisy-duck.webp',
                'description' => 'A sunny little duck carrying a daisy wherever she waddles.',
                'categories' => ['animal', 'mini'],
                'badge' => 'New',
                'is_new' => true,
            ],
            [
                'id' => 'little-moon-rabbit',
                'name' => 'Little Moon Rabbit',
                'price' => 649,
                'image' => 'products/little-moon-rabbit.webp',
                'description' => 'A dreamy lavender bunny with long ears and bedtime-soft fur.',
                'categories' => ['bunny', 'mini'],
                'badge' => 'New',
                'is_new' => true,
            ],
            [
                'id' => 'peachy-hamster',
                'name' => 'Peachy Hamster',
                'price' => 399,
                'image' => 'products/peachy-hamster.webp',
                'description' => 'A pocket-sized peach puff with tiny paws and a big smile.',
                'categories' => ['animal', 'mini'],
                'badge' => 'New',
                'is_new' => true,
            ],
            [
                'id' => 'starry-night-teddy',
                'name' => 'Starry Night Teddy',
                'price' => 899,
                'image' => 'products/starry-night-teddy.webp',
                'description' => 'A midnight-blue teddy stitched with little golden stars.',
                'categories' => ['teddy'],
                'badge' => 'New',
                'is_new' => true,
            ],
        ];

        foreach ($products as $item) {
            $product = Product::updateOrCreate(
                ['slug' => $item['id']],
                [
                    'name' => $item['name'],

                    // Convert pesos to centavos
                    'price_centavos' => $item['price'] * 100,

                    'image' => $item['image'],

                    'description' => $item['description'],

                    'badge' => $item['badge'] ?? null,

                    'is_new' => $item['is_new'] ?? false,

                    'is_active' => true,

                    // Set initial inventory
                    'stock' => 1,
                ]
            );

            $categoryIds = Category::query()
                ->whereIn('slug', $item['categories'])
                ->pluck('id')
                ->toArray();

            // Attach or update product categories
            $product->categories()->sync($categoryIds);
        }
    }
}
