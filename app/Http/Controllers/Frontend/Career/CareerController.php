<?php

namespace App\Http\Controllers\Frontend\Career;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobInformation;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Validator;

class CareerController extends Controller
{
    public function index()
    {
        $jobs = JobInformation::where('status', 1)->get();

        return view('frontend.careers.index', compact('jobs'));
    }

    public function show($slug)
    {
        $jobinformation = JobInformation::where('slug', $slug)->first();

        if(!$jobinformation) {
            return redirect('/');
        }

        $extractData = function ($html) {
            $dom = new \DOMDocument();
            @$dom->loadHTML($html);

            $items = [];
            foreach ($dom->getElementsByTagName('li') as $li) {
                $items[] = $li->nodeValue;
            }
            return $items;
        };

        $responsibilities = $extractData($jobinformation->responsibilities);
        $requirements = $extractData($jobinformation->requirements);
        $facilities = $extractData($jobinformation->facilities);

        $jobinformation->responsibilities = $responsibilities;
        $jobinformation->requirements = $requirements;
        $jobinformation->facilities = $facilities;


        return view('frontend.careers.show', compact('jobinformation'));
    }

    public function apply($id, Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:job_applications,email',
            'phone' => 'required|string|max:20',
            'resume' => 'required|file|max:10240|mimes:pdf', // Max 10MB, PDF, DOC, or DOCX files
            'address' => 'required|string',
        ], [
            'email.unique' => 'This email address has already been used.',
            'resume.max' => 'The resume file size must not exceed 10MB.',
            'resume.mimes' => 'The resume must be in PDF format.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withInput()
                ->withErrors($validator)
                ->with('error', 'Validation failed');
        }

        $resume = $request->file('resume');
        $filename = $resume->getClientOriginalName();
        $resume->storeAs('public/jobapplication', $filename);
        $save_url = 'jobapplication/' . $filename;

        JobApplication::create([
            'job_information_id' => $id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'resume' => $save_url,
            'address' => $request->address,
        ]);

        return redirect()->back()->with('success', 'Applied successfully');
    }
}
