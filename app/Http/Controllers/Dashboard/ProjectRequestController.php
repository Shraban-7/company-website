<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ProjectBudget;
use App\Models\ProjectRequest;
use App\Models\ProjectStartingTime;
use App\Models\ProjectType;
use Illuminate\Http\Request;

class ProjectRequestController extends Controller
{
    public function index()
    {
        $requests = ProjectRequest::latest()->with('files')->get();

        return view('admin.project-requests.index', compact('requests'));
    }

    public function settings()
    {
        $projectBudgets = ProjectBudget::latest()->get();
        $projectTypes = ProjectType::get();
        $projectStartingTimes = ProjectStartingTime ::get();

        return view('admin.project-requests.settings', compact('projectBudgets','projectTypes', 'projectStartingTimes'));
    }

    public function storeBudgetRange( Request $request)
    {
        $input = $request->validate([
            'from' => 'required|numeric',
            'to' => 'required|numeric'
        ]);

        ProjectBudget::create($input);

        return redirect()->back()->with('success', 'Budget Range Added');
    }
    public function updateBudgetRange( Request $request)
    {
        $request->validate([
            'id' => 'required',
            'from' => 'required|numeric',
            'to' => 'required|numeric'
        ]);

        ProjectBudget::find($request->id)->update([
            'from' => $request->from,
            'to' => $request->to
        ]);

        return redirect()->back()->with('success', 'Budget Range Updated');
    }

    public function deleteBudgetRange($budget_id)
    {
        $projectBudget = ProjectBudget::find($budget_id);
        if ($projectBudget) {
            $projectBudget->delete();
        }

        return redirect()->back()->with('success', 'Budget Range Deleted');
    }
    public function storeProjectType( Request $request)
    {
        $input = $request->validate([
            'type' => 'required|string',
        ]);

        ProjectType::create($input);

        return redirect()->back()->with('success', 'Project Type Added');
    }
    public function updateProjectType( Request $request)
    {
        $request->validate([
            'id' => 'required',
            'type' => 'required|string',
        ]);

        ProjectType::find($request->id)->update([
            'type' => $request->type,
        ]);

        return redirect()->back()->with('success', 'Project Type Updated');
    }

    public function deleteProjectType($projectType_id)
    {
        $projectType = ProjectType::find($projectType_id);
        if ($projectType) {
            $projectType->delete();
        }

        return redirect()->back()->with('success', 'Project Type Deleted');
    }

}
