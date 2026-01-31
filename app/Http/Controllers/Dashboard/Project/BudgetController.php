<?php

namespace App\Http\Controllers\Dashboard\Project;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProjectBudget;

class BudgetController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $budgets = ProjectBudget::latest()->get();
        return view('admin.dashboard.pages.project-form.budget.index', compact('budgets'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'budget_start'=>'required',
            'budget_end'=>'required',
        ]);
        $budget = ProjectBudget::create([
            'budget_start' => $request->budget_start,
            'budget_end' => $request->budget_end,
        ]);
        session()->flash('success', 'Project Budget Created');
        return redirect()->route('project-budget.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $budget = ProjectBudget::findOrFail($id);
        return view('admin.dashboard.pages.project-form.budget.edit-budget', compact('budget'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,  $id)
    {
        $budget = ProjectBudget::findOrFail($id);
        $request->validate([
            'budget_start'=>'required',
            'budget_end'=>'required',
        ]);
        $budget->update([
            'budget_start' => $request->budget_start,
            'budget_end' => $request->budget_end,
        ]);
        session()->flash('success', 'Project Budget Updated');
        return redirect()->route('project-budget.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $budget = ProjectBudget::findOrFail($id);
        $budget->delete();
        session()->flash('success', 'Project Budget Deleted');
        return redirect()->route('project-budget.index');
    }
}
