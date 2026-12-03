<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    protected $appends = ['category_slugs', 'image_url'];

    protected $fillable = [
        // 'category_id',
        'name',
        'slug',
        'description',
        'price_centavos',
        'stock',
        'image',
        'badge',
        'is_new',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price_centavos' => 'integer',
            'stock' => 'integer',
            'is_new' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class)
            ->withTimestamps();
    }

    public function getCategorySlugsAttribute(){
        return $this->categories->pluck('slug')->values();
    }

    public function getImageUrlAttribute(){
        return $this->image
            ? Storage::disk('public')->url($this->image)
            : null;
    }

    // protected function categorySlugs()
    // {
    //     return Attribute::make(
    //         get: fn () => $this->categories->pluck('slug')->values()
    //     );
    // }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
