<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run()
    {
        // إنشاء 5 فئات
        // $categories = Category::factory(5)->create();

        // // لكل فئة، إنشاء 10 منتجات مرتبطة بها
        // $categories->each(function($category) {
        //     Product::factory(10)->create([
        //         'category_id' => $category->id, // ربط كل منتج بالفئة
        //     ]);
        // });
        User::create([
            'first_name' => 'admin',
            'last_name' => 'admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('123456789'),
            'is_admin' => 1
        ]);
    }
}
