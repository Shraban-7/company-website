<?php

namespace App\Http\Controllers\Dashboard\Common;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Traits\FileUpload;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::latest()->get();
        return view('admin.common.review.index', compact('reviews'));
    }

    use FileUpload;
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'rating' => 'required|string',
            'review' => 'required|string',
            'icon' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withInput()
                ->withErrors($validator)
                ->with('error', 'Validation failed');
        }

        Review::create([
            'name' => $request->name,
            'rating' => $request->rating,
            'review' => $request->review,
            'icon' => $this->uploadFile($request->icon, '/app/public/common/review', 200, 200),
        ]);
        return redirect()->route('review.index')->with('Created successfully');
    }

    public function destroy($id)
    {
        $review = Review::findOrFail($id);
        $review->delete();
        session()->flash('success', 'Deleted');
        return redirect()->route('review.index');
    }
}
