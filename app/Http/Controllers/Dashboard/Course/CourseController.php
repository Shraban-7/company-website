<?php

namespace App\Http\Controllers\Dashboard\Course;

use App\Http\Controllers\Controller;
use App\Models\Course\Course;
use App\Models\Course\CourseVenue;
use App\Models\Course\CourseType;
use App\Models\Course\CourseCategory;
use App\Models\Course\CourseInstructor;
use Illuminate\Http\Request;
// use Illuminate\Support\Carbon;
use Carbon\Carbon;

use Illuminate\Database\QueryException;
use Image;

class CourseController extends Controller
{
    // ____________admin____________________
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $courses = Course::all();
        return view('admin.course.index', compact('courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $courseCategories = CourseCategory::latest()->get();
        $courseTypes = CourseType::latest()->get();
        $courseVenues = CourseVenue::latest()->get();
        $courseInstructors = CourseInstructor::latest()->get();
        return view('admin.course.create', compact('courseCategories', 'courseTypes', 'courseVenues', 'courseInstructors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $selectedScheduleJSON = $this->convertScheduleToJSON($request->schedule);
        // $selectedCurriculumJSON = $this->convertCurriculumTOJSON($request->curriculum);

        try {
            Course::create([
                'category_id' => $request->category_id,
                'type_id' => $request->type_id,
                'venue_id' => $request->venue_id,
                'instructor_id' => $request->instructor_id,
                'title' => $request->title,
                'prefix' => $request->prefix,
                'short_description' => $request->short_description,
                'long_description' => $request->long_description,
                'banner' => $this->uploadImage(request()->file('banner')),
                'price' => $request->price,
                'discount_price' => $request->discount_price,
                'short_message' => $request->short_message,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'num_of_classes' => $request->num_of_classes,
                'total_hours' => $request->total_hours,
                'last_date_of_registration' => $request->last_date_of_registration,
                'curriculum' => $request->curriculum,
                'schedule' => $selectedScheduleJSON,
                'available_seat' => $request->total_seat,
                'total_seat' => $request->total_seat,
            ]);

            return redirect()->route('course.index')->with('message', 'Course created successfully');
        } catch (QueryException $e) {
            // return redirect()->route('course.index')->withInput()->withErrors($e->getMessage());
            return redirect()->route('course.index')->with('message', $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        return view('admin.course.show', [
            'course' => $course
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        $courseCategories = CourseCategory::latest()->get();
        $courseTypes = CourseType::latest()->get();
        $courseVenues = CourseVenue::latest()->get();
        $courseInstructors = CourseInstructor::latest()->get();
        return view('admin.course.edit', compact('course', 'courseCategories', 'courseTypes', 'courseVenues', 'courseInstructors'));
    }

    // /**
    //  * Update the specified resource in storage.
    //  */
    public function update(Request $request, Course $course)
    {

        try {
            $selectedScheduleJSON = $this->convertScheduleToJSON($request->schedule);
            // $selectedCurriculumJSON = $this->convertCurriculumTOJSON($request->curriculum);

            $requestData = [
                'category_id' => $request->category_id,
                'type_id' => $request->type_id,
                'venue_id' => $request->venue_id,
                'instructor_id' => $request->instructor_id,
                'title' => $request->title,
                'prefix' => $request->prefix,
                'short_description' => $request->short_description,
                'long_description' => $request->long_description,
                // 'banner' => $this->uploadImage(request()->file('banner')),
                'price' => $request->price,
                'discount_price' => $request->discount_price,
                'short_message' => $request->short_message,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'total_hours' => $request->total_hours,
                'last_date_of_registration' => $request->last_date_of_registration,
                'curriculum' => $request->curriculum,
                'schedule' => $selectedScheduleJSON,
                'available_seat' => $request->available_seat,
            ];

            if ($request->hasFile('banner')) {
                $requestData['banner'] = $this->uploadImage(request()->file('banner'));
            }

            $course->update($requestData);

            return redirect()->route('course.index')->withMessage('Product updated successfully');
        } catch (QueryException $e) {
            return redirect()->back()->withInput()->withErrors($e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->route('course.index');
    }

    public function CourseInactive($id)
    {
        Course::findOrFail($id)->update(['status' => 0]);
        return redirect()->route('course.index');
    }

    public function CourseActive($id)
    {
        Course::findOrFail($id)->update(['status' => 1]);
        return redirect()->route('course.index');
    }

    public function uploadImage($file)
    {
        $fileName = time() . '.' . $file->getClientOriginalExtension();
        'Image'::make($file)->resize(200, 200)->save(storage_path() . '/app/public/course/' . $fileName);
        return $fileName;
    }

    public function convertScheduleToJSON($schedule)
    {
        $selectedSchedule = [];
        $daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        foreach ($daysOfWeek as $day) {
            if (isset($schedule[$day]['selected']) && $schedule[$day]['selected'] === '1') {
                $selectedSchedule[$day] = [
                    $schedule[$day]['start_time'],
                    $schedule[$day]['end_time'],
                ];
            }
        }

        return json_encode($selectedSchedule);
    }
}

