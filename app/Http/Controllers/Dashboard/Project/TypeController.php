<?php

namespace App\Http\Controllers\Dashboard\Project;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProjectType;

class TypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $project_type = ProjectType::latest()->get();
        return view('admin.dashboard.pages.project-form.type.index', compact('project_type'));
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
            'project_type'=>'required',
        ]);
        $budget = ProjectType::create([
            'project_type' => $request->project_type,
        ]);
        session()->flash('success', 'Project Type Created');
        return redirect()->route('project-type.index');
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
        $project_type = ProjectType::findOrFail($id);
        return view('admin.dashboard.pages.project-form.type.edit-type', compact('project_type'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $project_type = ProjectType::findOrFail($id);
        $request->validate([
            'project_type'=>'required',
        ]);
        $project_type->update([
            'project_type' => $request->project_type,
        ]);
        session()->flash('success', 'Project Type Updated');
        return redirect()->route('project-type.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $budget = ProjectType::findOrFail($id);
        $budget->delete();
        session()->flash('success', 'Project Type Deleted');
        return redirect()->route('project-type.index');
    }
}
