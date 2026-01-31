<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductCategory;

class ProductController extends Controller
{
    public function index()
    {
        $productCategories = ProductCategory::all();

        return view('frontend.products.index', compact('productCategories'));
    }

    public function show(Product $product)
    {
        $product->load('objectives', 'modules', 'key_features', 'features', 'information');
        
        return view('frontend.products.show', compact('product'));
    }

    public function productByCategory($id)
    {
        $products = Product::where('category_id', $id)->get();

        if(request()->ajax()) {
            return response($products);
        }

        //return view('frontend.products.show', compact('productByCategory'));
    }
}
