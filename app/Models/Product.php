<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'user_id', 'name', 'slug', 'description', 
        'price', 'stock', 'image_url', 'is_featured'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function averageRating()
    {
        return $this->reviews()->avg('rating') ?: 0;
    }

    public function wishlistedBy()
    {
        return $this->belongsToMany(User::class, 'wishlist_items')->withTimestamps();
    }

    public function likedBy()
    {
        return $this->belongsToMany(User::class, 'product_likes')->withTimestamps();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }
}
