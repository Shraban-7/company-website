<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Illuminate\Http\Request;

class BlogCategoryController extends Controller
{
    public function index()
    {
        $categories = BlogCategory::get();

        return view('admin.blogs.categories', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:blog_categories,name'
        ]);

        BlogCategory::create([
            'name' => $request->name,
            'slug' => str_slug($request->name),
        ]);

        return redirect()->back()->with('success', 'Category added successfully');
    }

    public function update(BlogCategory $category, Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:blog_categories,name,'.$category->id
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => str_slug($request->name),
        ]);

        return redirect()->back()->with('success', 'Category updated successfully');
    }

    public function delete(BlogCategory $category)
    {
        $category->delete();

        return redirect()->back()->with('success', 'Category deleted successfully');
    }
}
