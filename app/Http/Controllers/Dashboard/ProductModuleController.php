<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ProductModule;
use Illuminate\Http\Request;

class ProductModuleController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|string',
            'title' => 'required|string',
            'description' => 'required|string',
            'link' => 'required|string',
            'image' => 'required|image|mimes:png,jpg,jpeg',
        ]);

        $data['image'] = upload_file($request->file('image'), 'products');

        ProductModule::create($data);

        return redirect()->back()->with('success', 'Module added successfully');
    }

    public function update(ProductModule $module, Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'link' => 'required|string',
            'image' => 'nullable|image|mimes:png,jpg,jpeg',
        ]);

        if($request->hasFile('image')) {

            delete_file($module->image);
            
            $data['image'] = upload_file($request->file('image'), 'products');
        }

        $module->update($data);
        
        return redirect()->back()->with('success', 'Module updated successfully');
    }

    public function delete(ProductModule $module)
    {
        delete_file($module->image);

        $module->delete();

        return redirect()->back()->with('success', 'Module deleted successfully');
    }
}
