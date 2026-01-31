<?php

namespace App\Http\Controllers\Dashboard\Service;
use App\Http\Controllers\Controller;
use App\Models\SubService;
use Illuminate\Http\Request;

class SubServiceController extends Controller
{
    public function index()
    {
        $subServices = SubService::all();

        return view('admin.service.sub-services', compact('subServices'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:300',
            'image_path' => 'nullable|image',
        ]);
        
        if($request->hasFile('image_path')) {
            $data['image_path'] = upload_file($request->file('image_path'), 'services', 300, 300);
        }

        SubService::create($data);
        
        return redirect()->back()->with('success', 'Sub-service added');
    }

    public function update(Request $request, SubService $service)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:300',
            'image_path' => 'nullable|image',
        ]);

        if ($request->hasFile('image_path')) {
            delete_file($service->image_path);
            $service->image_path = upload_file($request->file('image_path'), 'services', 300, 300);
        }

        $service->title = $request->title;
        $service->description = $request->description;
        $service->save();


        return redirect()->back()->with('success', 'Updated successfully');
    }

    public function delete(SubService $service)
    {
        $service->delete();

        return redirect()->back()->with('success', 'Deleted successfully');
    }
}
