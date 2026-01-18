<?php

namespace App\Http\Controllers\website;

use App\Models\Slider;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class WebsiteController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_showing', 1)->select('id', 'meta_title', 'meta_description', 'image', 'slug')->paginate(2);
        $products = Product::where('is_showing', 1)->select('id', 'name', 'meta_description', 'price', 'selling_price', 'image', 'slug', 'category_id')->paginate(2);
        return view('website.home', compact('categories', 'products'));
    }
    // categories
    public function getCategories()
    {
        $categories = Category::where('is_showing', 1)->paginate(2);
        return view('website.sections.categories', compact('categories'));
    }

    public function getTrendCategories()
    {
        $categories = Category::where('is_popular', 1)->where('is_showing', 1)->paginate(2);
        return view('website.sections.trend_categories', compact('categories'));
    }

    public function getCategoriesBySlug(string $category_slug)
    {
        if (Category::where('slug', $category_slug)->exists()) {
            $category = Category::with('products')->where('slug', $category_slug)->where('is_showing', 1)->first();
            return view('website.sections.category', compact('category'));
        }else {
            return redirect()->back()->with('success' , __('messages.this category slug not found'));
        }
    }
    // products
    public function getProducts()
    {
        $products = Product::where('is_showing', 1)->paginate(2);
        return view('website.sections.products', compact('products'));
    }

    public function getTrendProducts()
    {
        $products = Product::where('is_popular', 1)->where('is_showing', 1)->paginate(2);
        return view('website.sections.trend_products', compact('products'));
    }

    public function getProductsBySlug(string $category_slug , string $product_slug)
    {
        if (Category::where('slug' , $category_slug)) {
            if (Product::where('slug' , $product_slug)) {
                $product = Product::with('category')->where('slug' , $product_slug)->where('is_showing' , 1)->first();
                return view('website.sections.product' , compact('product'));
            }else {
                return redirect()->back()->with('success' , __('messages.this prduct slug not found'));
            }
        }else {
            return redirect()->back()->with('success' , __('messages.this category slug not found'));
        }
    }
}
