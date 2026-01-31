<?php

namespace App\Http\Controllers\Dashboard\Career;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\JobInformation;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class JobInformationController extends Controller
{
    public function index()
    {
        //
        $jobInformations = JobInformation::all();
        return view('admin.career.jobinformation.index', compact('jobInformations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.career.jobinformation.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string',
            'description' => 'required|string',
            'short_description' => 'required|string',
            'employment_status' => 'required|string',
            'work_environment' => 'required|string',
            'facilities' => 'required|string',
            'requirements' => 'required|string',
            'responsibilities' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withInput()
                ->withErrors($validator)
                ->with('error', 'Validation failed');
        }

        try {
            JobInformation::create([
                'title' => $request->title,
                'description' => $request->description,
                'short_description' => $request->short_description,
                'employment_status' => $request->employment_status,
                'work_environment' => $request->work_environment,
                'facilities' => $request->facilities,
                'requirements' => $request->requirements,
                'responsibilities' => $request->responsibilities,
            ]);

            return redirect()->route('jobinformation.index')->with('success', 'Information created successfully');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors($e->getMessage())
                ->with('error', 'An error occurred while creating the job information');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(JobInformation $jobinformation)
    {
        return view('admin.career.jobinformation.show', [
            'jobinformation' => $jobinformation
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(JobInformation $jobinformation)
    {
        return view('admin.career.jobinformation.edit', ['jobinformation' => $jobinformation]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string',
            'description' => 'required|string',
            'short_description' => 'required|string',
            'employment_status' => 'required|string',
            'work_environment' => 'required|string',
            'facilities' => 'required|string',
            'requirements' => 'required|string',
            'responsibilities' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withInput()
                ->withErrors($validator)
                ->with('error', 'Validation failed');
        }

        try {
            $jobInformation = JobInformation::findOrFail($id);

            $jobInformation->title = $request->title;
            $jobInformation->description = $request->description;
            $jobInformation->short_description = $request->short_description;
            $jobInformation->employment_status = $request->employment_status;
            $jobInformation->work_environment = $request->work_environment;
            $jobInformation->facilities = $request->facilities;
            $jobInformation->requirements = $request->requirements;
            $jobInformation->responsibilities = $request->responsibilities;
            $jobInformation->save();

            return redirect()->route('jobinformation.index')->with('success', 'Information updated successfully');
        } catch (\Exception $e) {
            return redirect()->route('jobinformation.index')
                ->withInput()
                ->withErrors($e->getMessage())
                ->with('error', 'An error occurred while updating the job information');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JobInformation $jobinformation)
    {
        try {
            $jobinformation->delete();
            return redirect()->route('jobinformation.index');
        } catch (\Throwable $th) {
            return redirect()->route('jobinformation.index')
                ->withErrors($th->getMessage());
        }
        
    }

    /**
     * Active Inactive
     */
    public function JobInformationInactive($id)
    {
        JobInformation::findOrFail($id)->update(['status' => 0]);
        return redirect()->route('jobinformation.index');
    }

    public function JobInformationActive($id)
    {
        JobInformation::findOrFail($id)->update(['status' => 1]);
        return redirect()->route('jobinformation.index');
    }

}
