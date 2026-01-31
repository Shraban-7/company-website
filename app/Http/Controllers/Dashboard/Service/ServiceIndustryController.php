<?php

namespace App\Http\Controllers\Dashboard\Service;

use App\Http\Controllers\Controller;
use App\Models\ServiceIndustry;
use Illuminate\Http\Request;

class ServiceIndustryController extends Controller
{
    public function index()
    {
        $industries = ServiceIndustry::latest()->get();

        return view('admin.service.industry', compact('industries'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'icon_path' => 'required|image',
        ]);

        ServiceIndustry::create([
            'title' => $request->title,
            'icon_path' => upload_file($request->file('icon_path'), 'services/industry')
        ]);

        return redirect()->back()->with('success', 'Industry added successfully');
    }

    public function update(Request $request, ServiceIndustry $industry)
    {
        $request->validate([
            'title' => 'required',
            'icon_path' => 'nullable|image',
        ]);

        if ($request->hasFile('icon_path')) {
            $industry->icon_path = upload_file($request->file('icon_path'), 'services/industry');
        }

        $industry->title = $request->title;
        $industry->save();

        return redirect()->back()->with('success', 'Industry updated successfully');
    }

    
    public function destroy(ServiceIndustry $industry)
    {
        $industry->delete();

        return redirect()->back()->with('success', 'Industry deleted successfully');
    }
}
