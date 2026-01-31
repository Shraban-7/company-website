<?php

namespace App\Http\Controllers\Dashboard\Course;

use App\Http\Controllers\Controller;
use App\Models\CourseInstructor;
use Illuminate\Http\Request;

class CourseInstructorController extends Controller
{
    public function index()
    {
        $courseInstructors = CourseInstructor::all();
        return view('admin.course.instructor.index', compact('courseInstructors'));
    }

    public function create()
    {
        return view('admin.course.instructor.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'image' => 'required',
            'designation' => 'required|string',
            'phone' => 'required|string',
            'address' => 'required|string',
        ]);

        CourseInstructor::create([
            'name' => $request->name,
            'image' => $this->uploadImage(request()->file('image')),
            'designation' => $request->designation,
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        return redirect()->route('course-instructor.index')
            ->with('success', 'Course venue created successfully');
    }

    public function show(CourseInstructor $courseInstructor)
    {
        return view('admin.course.instructor.show', compact('courseInstructor'));
    }

    public function edit(CourseInstructor $courseInstructor)
    {
        return view('admin.course.instructor.edit', compact('courseInstructor'));
    }

    public function update(Request $request, CourseInstructor $courseInstructor)
    {
        $requestData = [
            'name' => $request->name,
            'designation' => $request->designation,
            'phone' => $request->phone,
            'address' => $request->address,
        ];

        if ($request->hasFile('image')) {
            $requestData['image'] = $this->uploadImage(request()->file('image'));
        }


        $courseInstructor->update($requestData);

        return redirect()->route('course-instructor.index')
            ->with('success', 'Course Instructor updated successfully');
    }

    public function destroy(CourseInstructor $courseInstructor)
    {
        $courseInstructor->delete();

        return redirect()->route('course-instructor.index')
            ->with('success', 'Course Instructor deleted successfully');
    }

    public function uploadImage($file)
    {
        $fileName = time() . '.' . $file->getClientOriginalExtension();
        'Image'::make($file)->resize(200, 200)->save(storage_path() . '/app/public/course/instructor/' . $fileName);
        return $fileName;
    }
}
