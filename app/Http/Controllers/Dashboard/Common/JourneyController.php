<?php

namespace App\Http\Controllers\Dashboard\Common;

use App\Http\Controllers\Controller;
use App\Models\Journey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Traits\FileUpload;

class JourneyController extends Controller
{
    public function index()
    {
        $journeys = Journey::latest()->get();
        return view('admin.common.journey.index', compact('journeys'));
    }

    use FileUpload;
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string',
            'total_completed' => 'required|string',
            'icon' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withInput()
                ->withErrors($validator)
                ->with('error', 'Validation failed');
        }

        Journey::create([
            'title' => $request->title,
            'total_completed' => $request->total_completed,
            'icon' => $this->uploadFile($request->icon, '/app/public/common/journey', 200, 200),
        ]);
        return redirect()->route('journey.index')->with('Created successfully');
    }

    public function destroy($id)
    {
        $journey = Journey::findOrFail($id);
        $journey->delete();
        session()->flash('success', 'Deleted');
        return redirect()->route('journey.index');
    }
}
