<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ProductPackage;
use Illuminate\Http\Request;

class ProductPackageController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'title' => 'required|string',
            'price' => 'required|string',
            'features' => 'required|string',
            'non_features' => 'nullable|string',
            'link' => 'required|string',            
            'image' => 'required|image|mimes:jpg,jpeg,png',
        ]);

        $data['image'] = upload_file($request->file('image'), 'products');

        ProductPackage::create($data);

        return redirect()->back()->with('success', 'Package added successfully');
    }

    public function update(Request $request, ProductPackage $package)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'price' => 'required|string',
            'features' => 'required|string',
            'non_features' => 'nullable|string',
            'link' => 'required|string',            
            'image' => 'required|image|mimes:jpg,jpeg,png',
        ]);

        if($request->hasFile('image')) {

            delete_file($package->image);

            $data['image'] = upload_file($request->file('image'), 'products');
        }

        $package->update($data);

        return redirect()->back()->with('success', 'Package updated successfully');
    }

    public function delete(ProductPackage $package)
    {
        delete_file($package->image);

        $package->delete();

        return redirect()->back()->with('success', 'Package deleted successfully');
    }
}
