<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Category;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;

class CategoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories =  Category::get();
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
        try {
            $request->validated();
            if ($request->hasFile('image')) {
                $image_path = $request->file('image')->store('categories', 'public');
            }
            $category = new Category();
            $category->name = ['ar' => $request->name_ar, 'en' => $request->name_en];
            $category->slug = $request->slug;
            $category->description = ['ar' => $request->description_ar, 'en' => $request->description_en];
            $category->image = $image_path;
            $category->is_showing = $request->is_showing;
            $category->is_popular = $request->is_popular;
            $category->meta_title = ['ar' => $request->meta_title_ar, 'en' => $request->meta_title_en];
            $category->meta_description = ['ar' => $request->meta_description_ar, 'en' => $request->meta_description_en];
            $category->save();
            flash()->success(__('messages.category created successfully'));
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
        $category = Category::findORFail($id);
        return view('admin.categories.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, string $id)
    {
        $category = Category::findOrFail($id);
        try {
            $request->validated();
            $old_path = $category->image;
            if ($request->hasFile('image')) {
                if ($old_path && Storage::disk('public')->exists($old_path)) {
                    Storage::disk('public')->delete($old_path);
                }
                $image_path = $request->file('image')->store('categories', 'public');
            }else{
                $image_path = $old_path;
            }
            $category->update([
                'name' => ['ar' => $request->name_ar, 'en' => $request->name_en],
                'slug' => $request->slug,
                'description' => ['ar' => $request->description_ar, 'en' => $request->description_en],
                'is_showing' => $request->is_showing,
                'is_popular' => $request->is_popular,
                'meta_title' => ['ar' => $request->meta_title_ar, 'en' => $request->meta_title_en],
                'meta_description' => ['ar' => $request->meta_description_ar, 'en' => $request->meta_description_en],
                'image' => $image_path,
            ]);
            flash()->success(__('messages.category updated successfully'));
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
        Category::destroy($id);
        // Storage::delete($category->image);
        flash()->success(__('messages.category deleted successfully'));
        return redirect()->back();
    }
}
