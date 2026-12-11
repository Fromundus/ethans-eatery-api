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
        // $products = [
        //     [
        //         'id' => 'cloudy-bunny',
        //         'name' => 'Cloudy the Bunny',
        //         'price' => 599,
        //         'image' => 'products/cloudy-bunny.webp',
        //         'description' => 'A cloud-soft little bunny with rosy ears and the gentlest cuddle.',
        //         'categories' => ['bunny'],
        //         'badge' => 'Best Seller',
        //     ],
        //     [
        //         'id' => 'mochi-bear',
        //         'name' => 'Mochi the Bear',
        //         'price' => 699,
        //         'image' => 'products/mochi-bear.webp',
        //         'description' => 'A warm, squishy bear who is always ready for one more hug.',
        //         'categories' => ['teddy'],
        //         'badge' => 'Cuddle Club fave',
        //     ],
        //     [
        //         'id' => 'strawberry-milk-kitty',
        //         'name' => 'Strawberry Milk Kitty',
        //         'price' => 549,
        //         'image' => 'products/strawberry-milk-kitty.webp',
        //         'description' => 'A sweet pink kitten with a tiny strawberry and a lot of charm.',
        //         'categories' => ['animal'],
        //         'badge' => 'Sweet pick',
        //     ],
        //     [
        //         'id' => 'sleepy-panda',
        //         'name' => 'Sleepy Panda',
        //         'price' => 799,
        //         'image' => 'products/sleepy-panda.webp',
        //         'description' => 'A sleepy panda pal in a mint scarf, made for slow cozy days.',
        //         'categories' => ['animal'],
        //         'badge' => 'Almost Gone',
        //     ],
        //     [
        //         'id' => 'daisy-duck',
        //         'name' => 'Daisy the Duck',
        //         'price' => 499,
        //         'image' => 'products/daisy-duck.webp',
        //         'description' => 'A sunny little duck carrying a daisy wherever she waddles.',
        //         'categories' => ['animal', 'mini'],
        //         'badge' => 'New',
        //         'is_new' => true,
        //     ],
        //     [
        //         'id' => 'little-moon-rabbit',
        //         'name' => 'Little Moon Rabbit',
        //         'price' => 649,
        //         'image' => 'products/little-moon-rabbit.webp',
        //         'description' => 'A dreamy lavender bunny with long ears and bedtime-soft fur.',
        //         'categories' => ['bunny', 'mini'],
        //         'badge' => 'New',
        //         'is_new' => true,
        //     ],
        //     [
        //         'id' => 'peachy-hamster',
        //         'name' => 'Peachy Hamster',
        //         'price' => 399,
        //         'image' => 'products/peachy-hamster.webp',
        //         'description' => 'A pocket-sized peach puff with tiny paws and a big smile.',
        //         'categories' => ['animal', 'mini'],
        //         'badge' => 'New',
        //         'is_new' => true,
        //     ],
        //     [
        //         'id' => 'starry-night-teddy',
        //         'name' => 'Starry Night Teddy',
        //         'price' => 899,
        //         'image' => 'products/starry-night-teddy.webp',
        //         'description' => 'A midnight-blue teddy stitched with little golden stars.',
        //         'categories' => ['teddy'],
        //         'badge' => 'New',
        //         'is_new' => true,
        //     ],
        // ];

        $products = [
            [
                'id' => 'ethans-signature-burger',
                'name' => "Ethan's Signature Burger",
                'price' => 189,
                'image' => 'products/ethans-signature-burger.webp',
                'description' => "Our signature juicy burger layered with fresh ingredients and served with delicious flavors in every bite.",
                'categories' => ['burgers-sandwiches'],
                'badge' => 'Best Seller',
            ],
            [
                'id' => 'creamy-chicken-pasta',
                'name' => 'Creamy Chicken Pasta',
                'price' => 229,
                'image' => 'products/creamy-chicken-pasta.webp',
                'description' => 'Tender chicken and pasta tossed in a rich, creamy sauce for the ultimate comfort meal.',
                'categories' => ['pasta-noodles'],
                'badge' => "Customer Favorite",
            ],
            [
                'id' => 'crispy-chicken-rice-meal',
                'name' => 'Crispy Chicken Rice Meal',
                'price' => 159,
                'image' => 'products/crispy-chicken-rice-meal.webp',
                'description' => 'Crispy golden chicken served with a hearty portion of rice.',
                'categories' => ['rice-meals'],
                'badge' => 'Popular',
            ],
            [
                'id' => 'cheesy-fries',
                'name' => 'Cheesy Fries',
                'price' => 99,
                'image' => 'products/cheesy-fries.webp',
                'description' => 'Golden crispy fries generously topped with creamy, savory cheese.',
                'categories' => ['desserts-drinks'],
                'badge' => 'Snack Favorite',
            ],
            [
                'id' => 'strawberry-milkshake',
                'name' => 'Strawberry Milkshake',
                'price' => 129,
                'image' => 'products/strawberry-milkshake.webp',
                'description' => 'A cool and creamy strawberry milkshake made for a sweet little treat.',
                'categories' => ['desserts-drinks'],
                'badge' => 'Sweet Pick',
            ],
            [
                'id' => 'chocolate-lava-cake',
                'name' => 'Chocolate Lava Cake',
                'price' => 149,
                'image' => 'products/chocolate-lava-cake.webp',
                'description' => 'A rich chocolate cake with a warm, gooey chocolate center.',
                'categories' => ['desserts-drinks'],
                'badge' => 'Must Try',
            ],
            [
                'id' => 'creamy-carbonara',
                'name' => 'Creamy Carbonara',
                'price' => 199,
                'image' => 'products/creamy-carbonara.webp',
                'description' => 'Classic pasta coated in a smooth, creamy sauce for a comforting and satisfying meal.',
                'categories' => ['pasta-noodles'],
                'badge' => 'New',
                'is_new' => true,
            ],
            [
                'id' => 'honey-garlic-chicken',
                'name' => 'Honey Garlic Chicken',
                'price' => 179,
                'image' => 'products/honey-garlic-chicken.webp',
                'description' => 'Tender chicken glazed with a delicious sweet and savory honey garlic sauce.',
                'categories' => ['rice-meals'],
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
                    'stock' => 10,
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
