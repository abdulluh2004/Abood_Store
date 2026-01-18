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
        $categories =  Category::all();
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
            // dd($request);
        try {
            // dd($request);
            $request->validated();
            if ($request->hasFile('image')) {
                $image_path = $request->file('image')->store('categories', 'public');
            }
            $category = new Category();
            $category->name = ['ar' => $request->name_ar, 'en' => $request->name_en];
            $category->section = $request->section;
            $category->slug = $request->slug;
            $category->description = ['ar' => $request->description_ar, 'en' => $request->description_en];
            $category->image = $image_path;
            $category->is_showing = $request->is_showing;
            $category->is_popular = $request->is_popular;
            $category->meta_title = ['ar' => $request->meta_title_ar, 'en' => $request->meta_title_en];
            $category->meta_description = ['ar' => $request->meta_description_ar, 'en' => $request->meta_description_en];
            $category->meta_keywords = $request->meta_keywords;
            $category->save();
            return redirect()->back()->with('success', __('messages.category created successfully'));
        } catch (Exception $ex) {
            // dd($request);
            return redirect()->back()->with('error', $ex->getMessage());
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
            $image_path = $category->image;
            if ($request->hasFile('image')) {
                Storage::delete($image_path);
                $image_path = $request->file('image')->store('categories', 'public');
            }
            $category->update([
                'name' => ['ar' => $request->name_ar, 'en' => $request->name_en],
                'section' => $request->section,
                'slug' => $request->slug,
                'description' => ['ar' => $request->description_ar, 'en' => $request->description_en],
                'is_showing' => $request->is_showing,
                'is_popular' => $request->is_popular,
                'meta_title' => ['ar' => $request->meta_title_ar, 'en' =>$request->meta_title_en],
                'meta_description' => ['ar' => $request->meta_description_ar, 'en' => $request->meta_description_en],
                'meta_keywords' => $request->meta_keywords,
                'image' => $image_path,
            ]);
            return redirect()->back()->with('success', __('messages.category updated successfully'));
        } catch (Exception $ex) {
            return redirect()->back()->with('error', $ex->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::destroy($id);
        // Storage::delete($category->image);
        return redirect()->back()->with('success', __('messages.category deleted successfully'));
    }
}
