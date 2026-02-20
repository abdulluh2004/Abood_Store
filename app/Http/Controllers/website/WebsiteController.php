<?php

namespace App\Http\Controllers\website;

use App\Models\Product;
use App\Models\Category;
use App\Http\Controllers\Controller;

class WebsiteController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_showing', '1')
            ->where('is_popular' , '1')
            ->select('id', 'name', 'meta_description', 'image', 'slug')
            ->limit(4)
            ->withcount('products')
            ->get();
        $products = Product::where('is_showing', '1')
            ->select('id', 'name', 'selling_price', 'image', 'slug', 'category_id')
            ->with('category:id,slug,is_showing')
            ->limit(4)
            ->get();
        return view('website.home', compact('categories', 'products'));
    }
    // categories
    public function getCategories()
    {
        $categories = Category::where('is_showing', '1')
        ->select('name', 'meta_description', 'image', 'slug')
        ->withCount('products')
        ->get();
        return view('website.sections.categories', compact('categories'));
    }

    public function getCategoriesBySlug(string $category_slug)
    {
        if (Category::where('slug', $category_slug)->exists()) {
            $category = Category::with('products')
            ->where('slug', $category_slug)
            ->where('is_showing', '1')
            ->first();
            return view('website.sections.category', compact('category'));
        } else {
            flash()->error(__('messages.this category slug not found'));
            return redirect()->back();
        }
    }
    // products
    public function getProducts()
    {
        $products = Product::where('is_showing', '1')
        ->select('id', 'name', 'selling_price', 'image', 'slug', 'category_id')
        ->with('category')
        ->get();
        return view('website.sections.products', compact('products'));
    }

    public function getTrendProducts()
    {
        $products = Product::where('is_popular', '1')
        ->where('is_showing', '1')
        ->select('id', 'name', 'selling_price', 'image', 'slug', 'category_id')
        ->with('category')
        ->get();
        return view('website.sections.trend_products', compact('products'));
    }

    public function getProductsBySlug(string $category_slug, string $product_slug)
    {
        if (Category::where('slug', $category_slug)) {
            if (Product::where('slug', $product_slug)) {
                $product = Product::with('category')->where('slug', $product_slug)->where('is_showing', '1')->first();
                return view('website.sections.product', compact('product'));
            } else {
                flash()->error(__('messages.this prduct slug not found'));
                return redirect()->back();
            }
        } else {
            flash()->error(__('messages.this category slug not found'));
            return redirect()->back();
        }
    }
}
