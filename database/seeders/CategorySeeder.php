<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Bunnies',
                'slug' => 'bunny',
                'description' => 'Adorable bunny and rabbit plushies.',
                'accent_class' => 'bg-soft-lavender'
            ],
            [
                'name' => 'Teddy Bears',
                'slug' => 'teddy',
                'description' => 'Soft and cuddly teddy bears.',
                'accent_class' => 'bg-soft-rose'
            ],
            [
                'name' => 'Plush Animals',
                'slug' => 'animal',
                'description' => 'Cute stuffed animal companions.',
                'accent_class' => 'bg-soft-mint'
            ],
            [
                'name' => 'Mini Plushies',
                'slug' => 'mini',
                'description' => 'Small and pocket-sized plush toys.',
                'accent_class' => 'bg-soft-blue'
            ],
        ];

        foreach ($categories as $item) {
            Category::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}
