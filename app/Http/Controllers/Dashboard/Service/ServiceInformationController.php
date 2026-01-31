<?php

namespace App\Http\Controllers\Dashboard\Service;

use App\Http\Controllers\Controller;
use App\Models\ServiceInformation;
use Illuminate\Http\Request;

class ServiceInformationController extends Controller
{
    
    public function index()
    {
        $serviceInformations = ServiceInformation::latest()->get();

        return view('admin.service.information.index', compact('serviceInformations'));
    }

    public function create()
    {
        return view('admin.service.information.create');
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'head_title' => 'required',
                'main_title' => 'required',
                'main_description' => 'required',
                'industry_title' => 'required',
                'industry_description' => 'required',
            ]);
            $serviceInformation = ServiceInformation::create([
                'head_title' => $request->head_title,
                'main_title' => $request->main_title,
                'main_description' => $request->main_description,
                'industry_title' => $request->industry_title,
                'industry_description' => $request->industry_description,
            ]);
            
            return redirect()->route('services.informations.index')->with('success', 'Service Information Created');
        } 
        catch (\Throwable $th) {

            return back()->with('error', $th->getMessage());
        }
    }

    public function edit($id)
    {
        $serviceInformation = ServiceInformation::findOrFail($id);
        
        return view('admin.service.information.edit', compact('serviceInformation'));
    }
    
    public function update(Request $request,  $id)
    {
        $serviceInformation = ServiceInformation::findOrFail($id);
        $request->validate([
            'head_title' => 'required',
            'main_title' => 'required',
            'main_description' => 'required',
            'industry_title' => 'required',
            'industry_description' => 'required',
        ]);

        $serviceInformation->update([
            'head_title' => $request->head_title,
            'main_title' => $request->main_title,
            'main_description' => $request->main_description,
            'industry_title' => $request->industry_title,
            'industry_description' => $request->industry_description,
        ]);

        session()->flash('success', 'Service Information Updated');

        return redirect()->route('services.informations.index');
    }

    public function delete($id)
    {
        $serviceInformation = ServiceInformation::findOrFail($id);
        $serviceInformation->delete();
        session()->flash('success', 'Service Information Deleted');

        return redirect()->route('services.informations.index');
    }
}
