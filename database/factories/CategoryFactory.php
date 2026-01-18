<?php

namespace Database\Factories;

use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    protected $model = \App\Models\Category::class;

    public function definition()
    {
        $images = collect(Storage::files('uplods'))->filter(function($file) {
            return preg_match('/\.(jpg|jpeg|png|gif)$/i', $file);
        })->values();
        return [
            'name' => [
                'en' => $this->faker->name(),
                'ar' => $this->faker->word() . ' بالعربي',
            ],
            'slug' => $this->faker->slug(),
            'description' => [
                'en' => $this->faker->sentence(),
                'ar' => 'وصف بالعربي',
            ],
            'image' => $images->isNotEmpty() ? $images->random() : 'default.png', // أو $this->faker->imageUrl(640, 480, 'cats', true)
            'is_showing' => $this->faker->boolean(80), // 80% يظهر
            'is_popular' => $this->faker->boolean(30), // 30% شعبي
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
