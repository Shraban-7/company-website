<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductInformation;
use Illuminate\Http\Request;

class ProductInformationController extends Controller
{
    public function index()
    {
        $informations = ProductInformation::all();
        
        $products = Product::all();

        return view('admin.product.information.index',compact('informations','products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|string',
            'introduction' => 'required|string',
            'objective' => 'required|string',
            'key_features' => 'required|string',
            'features' => 'required|string',
            'modules' => 'required|string',
            'process' => 'required|string',
            'why_choose_us' => 'required|string',
            'packages' => 'required|string',
        ]);

        ProductInformation::create($data);

        return redirect()->back()->with('success', 'Information added successfully');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|string',
            'introduction' => 'required|string',
            'objective' => 'required|string',
            'key_features' => 'required|string',
            'features' => 'required|string',
            'modules' => 'required|string',
            'process' => 'required|string',
            'why_choose_us' => 'required|string',
            'packages' => 'required|string',
        ]);

        ProductInformation::where('product_id', $request->product_id)->update($data);

        return redirect()->back()->with('success', 'Information updated successfully');
    }
}
