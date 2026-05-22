<?php
// app/Models/Product.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'category',
        'is_available',
        'image', 
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_available' => 'boolean',
    ];

    public function isAvailable(): bool
    {
        return $this->is_available;
    }

    public function getImageUrlAttribute(): ?string
    {
        if ($this->image && file_exists(public_path('images/products/' . $this->image))) {
            return asset('images/products/' . $this->image);
        }
        return null;
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
    public function options()
    {
        return $this->hasMany(\App\Models\ProductOption::class);
    }
}