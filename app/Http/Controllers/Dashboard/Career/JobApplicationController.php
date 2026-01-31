<?php

namespace App\Http\Controllers\Dashboard\Career;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;

class JobApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jobApplications = JobApplication::all();
        return view('admin.career.jobapplication.index', compact('jobApplications'));
    }


    /**
     * Display the specified resource.
     */
    public function show(JobApplication $jobapplication)
    {
        return view('admin.career.jobapplication.show', [
            'jobapplication' => $jobapplication
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JobApplication $jobapplication)
    {
        
        $jobapplication->delete();
        return redirect()->route('jobapplication.index');
    }
}
