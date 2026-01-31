<?php

namespace App\Http\Controllers\Dashboard\About;

use App\Models\About\AboutOurDevelopmentProcess;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Carbon\Carbon;
use DOMDocument;

class AboutOurDevelopmentProcessController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ourdevelopmentprocess=AboutOurDevelopmentProcess::all();
        return view('admin.about-us.our-development-process.index',compact('ourdevelopmentprocess'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.about-us.our-development-process.create_development_process');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try{
            $request->validate([
                'title'=>['required'],
                'description'=>['required']
                
            ]);
    //     $dom = new DOMDocument();
    //     // $dom->loadHTML($request->description);
    //     $dom->loadHtml($request->description, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

    //     // Find all 'li' elements and add a class to each
    //     $liElements = $dom->getElementsByTagName('li');
    //     foreach ($liElements as $li) {
    //     // Add your desired class to each 'li' element
    //     $existingText = $li->textContent;

    //     // Create a new <i> element with a class
    //     $iconElement = $dom->createElement('i');
    //     $iconElement->setAttribute('class', 'fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0'); // Replace 'your-class-name' with your desired class

    //     // Append the <i> element before the existing text in the <li>
    //     $li->insertBefore($iconElement, $li->firstChild);

    //     $li->setAttribute('class', 'flex items-center mb-1 gap-3'); // Replace 'your-class-name' with your desired class
    // }

    //     // Get the modified HTML content and update $blog->content
    //     $values = $dom->saveHTML();
        AboutOurDevelopmentProcess::create([
                'title'=>$request->title,
                'description'=>$request->description,
                'created_at'=>Carbon::now()
            ]);
        return redirect()->route('ourDevelopmentProcess.index')->withMessage('process added successfully!!');
        }catch(QueryException $e){
            dd($e->getMessage());
               return redirect()->back()->withInput()->withErrors($e->getMessage());
            }
    }

    /**
     * Display the specified resource.
     */
    public function show(AboutOurDevelopmentProcess $aboutOurDevelopmentProcess)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AboutOurDevelopmentProcess $ourDevelopmentProcess)
    {
        // dd($ourDevelopmentProcess);
        return view('admin.about-us.our-development-process.edit_our_development_process',compact('ourDevelopmentProcess'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AboutOurDevelopmentProcess $ourDevelopmentProcess)
    {
        try {
            $requestData = [
                'title' => $request->title,
                'description' => $request->description,
            ];

            $ourDevelopmentProcess->update($requestData);

            return redirect()->route('ourDevelopmentProcess.index')->withMessage('task updated successfully');
        } catch (QueryException $e) {
            return redirect()->back()->withInput()->withErrors($e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AboutOurDevelopmentProcess $ourDevelopmentProcess)
    {
        $ourDevelopmentProcess->delete();
        return redirect()->route('ourDevelopmentProcess.index');
    }
}
