<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = \App\Models\Product::class;

    public function definition()
    {
         $images = collect(Storage::files('uplods'))->filter(function($file) {
            return preg_match('/\.(jpg|jpeg|png|gif)$/i', $file);
        })->values();
        return [
            'name' => [
                'en' => $this->faker->word(),
                'ar' => $this->faker->word() . ' بالعربي',
            ],
            'category_id' => Category::inRandomOrder()->first()->id ?? Category::factory(),
            'slug' => $this->faker->slug(),
            'image' => $images->isNotEmpty() ? $images->random() : 'default.png', // أو يمكن استخدام faker->image()
            'short_description' => [
                'en' => $this->faker->sentence(6),
                'ar' => 'وصف قصير بالعربي',
            ],
            'description' => [
                'en' => $this->faker->paragraph(),
                'ar' => 'وصف طويل بالعربي',
            ],
            'is_showing' => $this->faker->boolean(80), // 80% يظهر
            'is_popular' => $this->faker->boolean(30), // 30% شعبي
            'price' => $this->faker->randomFloat(2, 50, 500),
            'selling_price' => $this->faker->randomFloat(2, 30, 450),
            'qty' => $this->faker->numberBetween(1, 100),
            'tax' => $this->faker->numberBetween(5, 20),
            'meta_title' => [
                'en' => $this->faker->sentence(),
                'ar' => 'عنوان ميتا بالعربي',
            ],
            'meta_description' => [
                'en' => $this->faker->sentence(),
                'ar' => 'وصف ميتا بالعربي',
            ],
            'meta_keywords' => $this->faker->words(5, true),
        ];
    }
}
