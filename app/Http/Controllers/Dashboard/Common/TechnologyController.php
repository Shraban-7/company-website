<?php

namespace App\Http\Controllers\Dashboard\Common;

use App\Http\Controllers\Controller;
use App\Models\TechnologyImage;
use App\Models\Technology;
use Illuminate\Http\Request;
use App\Traits\FileUpload;

class TechnologyController extends Controller
{
    public function index()
    {
        $technologies = Technology::all();
        return view('admin.common.technology.index', compact('technologies'));
    }


    use FileUpload;
    public function store(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048' // Validation for multiple images
            ]);

            $technology = Technology::create([
                'title' => $request->title,
            ]);
            
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $technology->images()->create(['image_path' => upload_file($image, '/common/technology', 200, 200)]);
                }
            }

            return redirect()->back()->with('success', 'Technology created successfully');
        } 
        catch (\Throwable $th) {
            // Log the exception or handle it appropriately
            \Log::error($th);

            // Redirect back with a flash message displaying the error
            return redirect()->back()->with('error', 'An error occurred: ' . $th->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {

            $technology = Technology::findOrFail($id);

            $technology->title = $request->title;
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $this->uploadFile($image, '/app/public/common/technology', 200, 200);
                    $technology->images()->create(['image_path' => $path]);
                }
            }
            $technology->save();

            return redirect()->back();
        } catch (\Throwable $th) {
            // Log the exception or handle it appropriately
            \Log::error($th);

            // Redirect back with a flash message displaying the error
            return redirect()->back()->with('error', 'An error occurred: ' . $th->getMessage());
        }
    }

    public function destroy(Technology $technology)
    {
        try {
            $technology->delete();
            return redirect()->route('technology.index');
        } catch (\Throwable $th) {
            return redirect()->route('technology.index')
                ->withErrors($th->getMessage());
        }
    }

    public function destroyImage($imageId)
    {
        try {
            $technologyImage = TechnologyImage::findOrFail($imageId);
            $technologyImage->delete();
            return redirect()->route('technology.index');
        } catch (\Throwable $th) {
            return redirect()->route('technology.index')
                ->withErrors($th->getMessage());
        }
    }
}
