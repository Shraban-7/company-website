<?php

namespace App\Http\Controllers\Dashboard\Common;

use App\Http\Controllers\Controller;
use App\Models\DevCycle;
use Illuminate\Http\Request;

class DevCycleController extends Controller
{
    public function index()
    {
        $steps = DevCycle::all();
        return view('admin.common.devcycle.index',compact('steps'));
    }

    public function store(Request $request)
    {
        try { // Validate request
            $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'required|string|max:300' // Validation for multiple images
            ]);

            // Create person
            $devCycle = DevCycle::create([
                'title' => $request->title,
                'description' => $request->description,
            ]);

            return redirect()->back();
        } catch (\Throwable $th) {
            // Log the exception or handle it appropriately
            \Log::error($th);

            // Redirect back with a flash message displaying the error
            return redirect()->back()->with('error', 'An error occurred: ' . $th->getMessage());
        }
    }

    public function update(Request $request, $dev_cycle)
    {
        try {

            // Create person
            $devCycle = DevCycle::findOrFail($dev_cycle);

            $devCycle->title = $request->title;
            $devCycle->description = $request->description;
            $devCycle->save();

            return redirect()->back();
        } catch (\Throwable $th) {
            // Log the exception or handle it appropriately
            \Log::error($th);

            // Redirect back with a flash message displaying the error
            return redirect()->back()->with('error', 'An error occurred: ' . $th->getMessage());
        }
    }

    public function destroy(Devcycle $dev_cycle)
    {
        try {
            $dev_cycle->delete();
            return redirect()->route('dev-cycle.index');
        } catch (\Throwable $th) {
            return redirect()->route('dev-cycle.index')
                ->withErrors($th->getMessage());
        }
    }
}
