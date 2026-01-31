<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ProductObjective;
use Illuminate\Http\Request;

class ProductObjectiveController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'text' => 'required|string',
            'description' => 'required|string',
            'icon' => 'required|image|mimes:png,jpg,jpeg',
        ]);

        $data['icon'] = upload_file($request->file('icon'), 'products');

        ProductObjective::create($data);

        return redirect()->back()->with('success', 'Objective added successfully.');
    }

    public function update(Request $request, ProductObjective $objective)
    {
        $data = $request->validate([
            'text' => 'required|string',
            'description' => 'required|string',
            'icon' => 'nullable|image|mimes:png,jpg,jpeg',
        ]);

        if ($request->hasFile('icon')) {

            delete_file($objective->icon);

            $data['icon'] = upload_file($request->file('icon'), 'products');
        }

        $objective->update($data);

        return redirect()->back()->with('success', 'Objective updated successfully.');
    }

    public function delete(ProductObjective $objective)
    {
        delete_file($objective->icon);

        $objective->delete();

        return redirect()->back()->with('success', 'Objective deleted successfully.');
    }
}
