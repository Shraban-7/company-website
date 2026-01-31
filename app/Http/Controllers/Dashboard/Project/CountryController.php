<?php

namespace App\Http\Controllers\Dashboard\Project;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProjectCountry;

class CountryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $countries = ProjectCountry::latest()->get();
        return view('admin.dashboard.pages.project-form.country.index',compact('countries'));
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
            'country'=>'required',
        ]);
        $country = ProjectCountry::create([
            'country' => $request->country,
        ]);
        session()->flash('success', 'Project Country Created');
        return redirect()->route('project-country.index');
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
        $country = ProjectCountry::findOrFail($id);
        return view('admin.dashboard.pages.project-form.country.edit-country', compact('country'));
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
        $country = ProjectCountry::findOrFail($id);
        $request->validate([
            'country'=>'required',
        ]);
        $country->update([
            'country' => $request->country,
        ]);
        session()->flash('success', 'Project Country Updated');
        return redirect()->route('project-country.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $country = ProjectCountry::findOrFail($id);
        $country->delete();
        session()->flash('success', 'Project Country Deleted');
        return redirect()->route('project-country.index');
    }
}
