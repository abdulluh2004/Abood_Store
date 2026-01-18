<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory, Notifiable, HasTranslations;

    protected $fillable = [
        'name',
        'section',
        'slug',
        'description',
        'image',
        'is_showing',
        'is_popular',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];
    public array $translatable = ['name', 'description', 'meta_title', 'meta_description'];

    public function products()
    {
        return $this->hasMany(product::class);
    }
}
