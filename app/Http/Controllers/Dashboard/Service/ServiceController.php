<?php

namespace App\Http\Controllers\Dashboard\Service;

use App\Http\Controllers\Controller;
use App\Models\FAQTopic;
use App\Models\Service;
use App\Models\ServiceBudget;
use Illuminate\Http\Request;
use App\Models\SubService;
use App\Models\Technology;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::latest()->get();
        $subServices = SubService::all();
        $technologies = Technology::all();
        $faqs = FAQTopic::all();
        $budgets = ServiceBudget::all();

        return view('admin.service.index', compact('services', 'subServices', 'faqs', 'technologies', 'budgets'));
    }

    public function create()
    {
        $subServices = SubService::all();
        $technologies = Technology::all();
        $faqs = FAQTopic::all();
        $budgets = ServiceBudget::all();

        return view('admin.service.create', compact('technologies', 'subServices', 'faqs', 'budgets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'icon' => 'required',
            'banner' => 'required',
            'short_description' => 'required|string|max:255',
            'description' => 'required',
        ]);

        Service::create([
            'title' => $request->title,
            'icon' => upload_file($request->icon, 'services/icons', 200, 200),
            'banner' => upload_file($request->banner, 'services/banners', 200, 200),
            'description' => $request->description,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'faq_id' => $request->faq_id,
            'subServices' => isset($request->subServices) ? json_encode($request->subServices) : null,
            'selectedTechnologies' => isset($request->selectedTechnologies) ? json_encode($request->selectedTechnologies) : null,
            'budgets' => isset($request->budgets) ? json_encode($request->budgets) : null,
        ]);

        return redirect()->route('services.main')->with('success', 'Service Information Created');
    }

    public function edit($id)
    {
        $service = Service::findOrFail($id);
        $subServices = SubService::all();
        $technologies = Technology::all();
        $faqs = FAQTopic::all();
        $budgets = ServiceBudget::all();

        return view('admin.service.edit', compact('service', 'technologies', 'subServices', 'faqs', 'budgets'));
    }

    public function update(Request $request,  $id)
    {
        $service = Service::find($id);

        $service->title = $request->title;
        $service->description = $request->description;
        $service->short_description = $request->short_description;
        $oldIconPath =  $service->icon;
        $oldBannerPath = $service->banner;

        if ($request->hasFile('icon')) {
            $service->icon = upload_file($request->file('icon'), 'services/icons', 200, 200);

            if ($oldIconPath && $oldIconPath !== $service->icon) {
                delete_file($oldIconPath);
            }
        }

        if ($request->hasFile('banner')) {
            $service->banner = upload_file($request->file('banner'), 'services/banners', 800, 400);

            if ($oldBannerPath && $oldBannerPath !== $service->banner) {
                delete_file($oldBannerPath);
            }
        }

        $service->faq_id = $request->faq_id;

        if(isset($request->subServices)) $service->subServices = json_encode($request->subServices);
        if(isset($request->selectedTechnologies)) $service->selectedTechnologies = json_encode($request->selectedTechnologies);
        if(isset($request->budgets)) $service->budgets = json_encode($request->budgets);
        
        $service->save();

        return redirect()->route('services.main')->with('success', 'Service Information Updated');
    }

    public function delete($id)
    {
        $service = Service::findOrFail($id);

        delete_file($service->icon);
        delete_file($service->banner);

        $service->delete();

        return redirect()->back()->with('success', 'Service  Deleted');
    }
}
