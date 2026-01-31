<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ProductKeyFeature;
use Illuminate\Http\Request;

class ProductKeyFeatureController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'text' => 'required|string',
            'icon' => 'required|image|mimes:png,jpg,jpeg',
        ]);

        $data['icon'] = upload_file($request->file('icon'), 'product');

        ProductKeyFeature::create($data);

        return redirect()->back()->with('success', 'Key feature added successfully');
    }

    public function update(Request $request, ProductKeyFeature $feature)
    {
        $data = $request->validate([
            'text' => 'required|string',
            'icon' => 'nullable|image|mimes:png,jpg,jpeg',
        ]);

        if($request->hasFile('icon')) {

            delete_file($feature->icon);

            $data['icon'] = upload_file($request->file('icon'), 'product');
        }

        $feature->update($data);

        return redirect()->back()->with('success', 'Key feature updated successfully');
    }

    public function delete(ProductKeyFeature $feature)
    {
        delete_file($feature->icon);

        $feature->delete();

        return redirect()->back()->with('success', 'Key feature deleted successfully');
    }
}
