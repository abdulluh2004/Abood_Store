<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Product;
use App\Models\Category;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::get();
        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::select('id', 'name')->get();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        try {
            $request->validated();
            if ($request->hasFile('image')) {
                $image_path = $request->file('image')->store('products', 'public');
            }
            $product = new Product();
            $product->name = ['ar' => $request->name_ar, 'en' => $request->name_en];
            $product->slug = $request->slug;
            $product->short_description = ['ar' => $request->short_description_ar, 'en' => $request->short_description_en];
            $product->description = ['ar' => $request->description_ar, 'en' => $request->description_en];
            $product->is_showing = $request->is_showing;
            $product->is_popular = $request->is_popular;
            $product->price = $request->price;
            $product->selling_price = $request->selling_price;
            $product->qty = $request->qty;
            $product->tax = $request->tax;
            $product->meta_title = ['ar' => $request->meta_title_ar, 'en' => $request->meta_title_en];
            $product->meta_description = ['ar' => $request->meta_description_ar, 'en' => $request->meta_description_en];
            $product->image = $image_path;
            $product->category_id = $request->category_id;
            $product->save();
            flash()->success(__('messages.product created successfully'));
            return redirect()->back();
        } catch (Exception $ex) {
            flash()->error($ex->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::findOrFail($id);
        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $categories = Category::select('id', 'name')->get();
        $product = Product::findOrFail($id);
        return view('admin.products.edit', compact('categories', 'product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, string $id)
    {
        $product = Product::findOrFail($id);
        try {
            $request->validated();
            $old_path = $product->image;
            if ($request->hasFile('image')) {
                if ($old_path && Storage::disk('public')->exists($old_path)) {
                    Storage::disk('public')->delete($old_path);
                }
                $image_path = $request->file('image')->store('products', 'public');
            } else {
                $image_path = $old_path;
            }

            $product->update([
                'name' => ['ar' => $request->name_ar, 'en' => $request->name_en],
                'slug' => $request->slug,
                'short_description' => ['ar' => $request->short_description_ar, 'en' => $request->short_description_en],
                'description' => ['ar' => $request->description_ar, 'en' => $request->description_en],
                'is_showing' => $request->is_showing,
                'is_popular' => $request->is_popular,
                'price' => $request->price,
                'selling_price' => $request->selling_price,
                'qty' => $request->qty,
                'tax' => $request->tax,
                'meta_title' => ['ar' => $request->meta_title_ar, 'en' => $request->meta_title_en],
                'meta_description' => ['ar' => $request->meta_description_ar, 'en' => $request->meta_description_en],
                'image' => $image_path,
                'category_id' => $request->category_id,
            ]);
            flash()->success(__('messages.product updated successfully'));
            return redirect()->back();
        } catch (Exception $ex) {
            flash()->error($ex->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Product::destroy($id);
        flash()->success('product deleted successfully');
        return redirect()->back();
    }
}
