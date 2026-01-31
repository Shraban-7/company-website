<?php

namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectRequest;
use Illuminate\Http\Request;
use App\Models\ProjectBudget;
use App\Models\ProjectType;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::all();

        return view('frontend.products.products', compact('projects'));
    }

    public function projectDetails()
    {
        return view('frontend.products.product-details');
    }

    public function projectRequestForm()
    {
        $budgets = ProjectBudget::latest()->get();
        $project_type = ProjectType::latest()->get();

        return view('frontend.products.project-request', compact(['budgets', 'project_type']));
    }

    public function saveProjectRequest(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:100'],
            'phone' => ['required', 'string', 'max:16'],
            'company_name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:300'],
            'budget_range' => ['required', 'string'],
            'start_within' => ['required', 'string'],
            'project_type' => ['required', 'string'],
            'country' => ['required', 'string'],
            'needed_within' => ['required', 'string'],
            'tags' => ['required', 'string', 'max:500'],
            'has_hosting' => ['required', 'string', 'in:0,1'],
            'has_domain' => ['required', 'string', 'in:0,1'],
            'has_content' => ['required', 'string', 'in:0,1'],
            'has_logo' => ['required', 'string', 'in:0,1'],
            'details' => ['required', 'string', 'max:1000'],
            'project_files' => ['mimes:doc,docx,pdf', 'max:5000']
        ]);

        $projectRequest = ProjectRequest::create($data);

        if ($request->hasFile('project_file')) {

            $projectRequest->files()->create([
                'path' => upload_file($request->file('project_file'), 'uploads/projects')
            ]);
        }

        return redirect()->back()->with('success', 'Submitted successfully');
    }
}
