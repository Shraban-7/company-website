<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\ProductCategory;
use App\Models\ProductInformation;

class ProductController extends Controller
{
    public function index()
    {
        $categories = ProductCategory::all();
        $products = Product::all();

        return view('admin.product.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = ProductCategory::all();

        return view('admin.product.create', compact('categories'));
    }

    public function informationIndex()
    {
        $informaitons = ProductInformation::all();

        return view('admin.product.information.index', compact('information'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'link' => 'required|string',
            'category_id' => 'required|string',
            'short_description' => 'required|string',
            'description' => 'required|string',
            'banner' => 'required|image',
        ]);

        $data['banner'] = upload_file($request->file('banner'), 'products');

        Product::create($data);

        return redirect()->route('products.main')->with('success', 'Product added successfully');
    }

    public function edit(Product $product)
    {
        $product->load('objectives', 'modules', 'key_features', 'features', 'information');
        
        $categories = ProductCategory::all();

        return view('admin.product.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'link' => 'required|string',
            'category_id' => 'required|string',
            'short_description' => 'required|string',
            'description' => 'required|string',
            'banner' => 'nullable|image',
        ]);

        if ($request->hasFile('banner')) {
            
            delete_file($product->banner);

            $data['banner'] = upload_file($request->file('banner'), 'products');
        }

        $product->update($data);

        return redirect()->route('products.main')->with('success', 'Product updated successfully');
    }

    public function delete(Product $product)
    {
        delete_file($product->banner);

        $product->delete();

        return redirect()->back()->with('success', 'Product deleted successfully');
    }
}
