<?php

namespace App\Http\Controllers\Dashboard\Product;
use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use Illuminate\Http\Request;

class ProductCategoryController extends Controller
{
    public function index()
    {
        $categories = ProductCategory::withCount('products')->get();

        return view('admin.product.categories', compact('categories'));
    }

    public function store(Request $request)
    {
        $input = $request->validate([
            'name' => 'required|string'
        ]);

        ProductCategory::create($input);

        return redirect()->back()->with('success', 'Category Added');
    }

    public function update(Request $request, ProductCategory $category)
    {
        $request->validate([
            'name' => 'required'
        ]);

        $category->update(['name' => $request->name]);

        return redirect()->back()->with('success', 'Category Updated');
    }

    public function delete(ProductCategory $category)
    {
        $category->delete();

        return redirect()->back()->with('success', 'Category Deleted');
    }
}
