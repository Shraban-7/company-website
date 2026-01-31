<?php

namespace App\Http\Controllers\Dashboard\Course;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\CourseVenue;

class CourseVenueController extends Controller
{
    public function index()
    {
        $courseVenues = CourseVenue::all();
        return view('admin.course.venue.index', compact('courseVenues'));
    }

    public function create()
    {
        return view('admin.course.venue.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'address' => 'required|string',
            'map_link' => 'nullable|string',
        ]);

        CourseVenue::create($request->all());

        return redirect()->route('course-venue.index')
            ->with('success', 'Course venue created successfully');
    }

    public function show(CourseVenue $courseVenue)
    {
        return view('admin.course.venue.show', compact('courseVenue'));
    }

    public function edit(CourseVenue $courseVenue)
    {
        return view('admin.course.venue.edit', compact('courseVenue'));
    }

    public function update(Request $request, CourseVenue $courseVenue)
    {
        $request->validate([
            'name' => 'required|string',
            'address' => 'required|string',
            'map_link' => 'nullable|string',
        ]);

        $courseVenue->update($request->all());

        return redirect()->route('course-venue.index')
            ->with('success', 'Course venue updated successfully');
    }

    public function destroy(CourseVenue $courseVenue)
    {
        $courseVenue->delete();

        return redirect()->route('course-venue.index')
            ->with('success', 'Course venue deleted successfully');
    }
}