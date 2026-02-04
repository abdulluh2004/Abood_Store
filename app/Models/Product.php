<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory, Notifiable, HasTranslations;
    protected $fillable = [
        'name',
        'category_id',
        'slug',
        'image',
        'short_description',
        'description',
        'is_showing',
        'is_popular',
        'price',
        'selling_price',
        'qty',
        'tax',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    public array $translatable = ['name', 'short_description', 'description', 'meta_description' , 'meta_title'];

    public function category()
    {
        return $this->belongsTo(category::class , 'category_id' , 'id');
    }

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function wishlists()
    {
        return $this->hasMany(wishlist::class);
    }

    public function order_items()
    {
        return $this->hasMany(Order_item::class);
    }
}
