<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ProductFeature;
use Illuminate\Http\Request;

class ProductFeatureController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'title' => 'required|string',
            'description' => 'required|string',
            'link' => 'required|string',
            'image' => 'required|image|mimes:png,jpg,jpeg',
        ]);

        $data['image'] = upload_file($request->file('image'), 'product');

        ProductFeature::create($data);

        return redirect()->back()->with('success', 'Feature added successfully');
    }

    public function update(Request $request, ProductFeature $feature)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'link' => 'required|string',
            'image' => 'nullable|image|mimes:png,jpg,jpeg',
        ]);

        if($request->hasFile('image')) {

            delete_file($feature->image);

            $data['image'] = upload_file($request->file('image'), 'product');
        }

        $feature->update($data);

        return redirect()->back()->with('success', 'Feature updated successfully');
    }

    public function delete(ProductFeature $feature)
    {
        delete_file($feature->image);

        $feature->delete();

        return redirect()->back()->with('success', 'Feature deleted successfully');
    }
}
