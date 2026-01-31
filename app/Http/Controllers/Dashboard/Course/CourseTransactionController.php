<?php

namespace App\Http\Controllers\Dashboard\Course;

use App\Http\Controllers\Controller;
use App\Models\CourseRegistration;
use App\Models\CourseTransaction;
use App\Models\CourseTransactionStatus;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class CourseTransactionController extends Controller
{
    public function index()
    {
        //
        $courseTransactions = CourseTransaction::all();
        return view('admin.course.transaction.index', compact('courseTransactions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.course.transaction.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        try {
            CourseTransaction::create([
                'transaction_method' => $request->transaction_method,
                'to_number' => $request->to_number,
                'transaction_image' => $this->uploadImage(request()->file('transaction_image')),
                'email' => $request->email,
            ]);

            return redirect()->route('course-transaction.index')->with('message', 'Transaction Information created successfully');
        } catch (QueryException $e) {
            // return redirect()->route('course.index')->withInput()->withErrors($e->getMessage());
            return redirect()->route('course-transaction.index')->with('message', $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(CourseTransaction $courseTransaction)
    {
        // return view('admin.course.transaction.show', [
        //     'course' => $course
        // ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CourseTransaction $courseTransaction)
    {
        return view('admin.course.transaction.edit', compact('course', 'courseCategories', 'courseTypes', 'courseVenues', 'courseInstructors'));
    }

    // /**
    //  * Update the specified resource in storage.
    //  */
    public function update(Request $request, CourseTransaction $course)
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
    public function destroy(CourseTransaction $courseTransaction)
    {
        $courseTransaction->delete();
        return redirect()->route('course.index');
    }

    // public function CourseInactive($id)
    // {
    //     Course::findOrFail($id)->update(['status' => 0]);
    //     return redirect()->route('course.index');
    // }

    // public function CourseActive($id)
    // {
    //     Course::findOrFail($id)->update(['status' => 1]);
    //     return redirect()->route('course.index');
    // }

    public function uploadImage($file)
    {
        $fileName = time() . '.' . $file->getClientOriginalExtension();
        'Image'::make($file)->resize(200, 200)->save(storage_path() . '/app/public/course/transaction/' . $fileName);
        return $fileName;
    }

    //course Transaction Status
    public function courseTransactionStatusIndex()
    {
        $courses = CourseTransactionStatus::all();
        return view('admin.course.transaction.transactions', compact('courses'));
    }
    public function courseTransactionStatusStore(array $requestData)
    {
        try {
            CourseTransactionStatus::create([
                'on_office' => $requestData['on_office'],
                'to_number' => $requestData['to_number'],
                'from_number' => $requestData['from_number'],
                'transaction_method' => $requestData['transaction_method'],
                'transaction_code' => $requestData['transaction_code'],
                'transaction_screenshot' => $requestData['transaction_screenshot'],
            ]);

            return redirect()->route('course-transaction.index')->with('message', 'Transaction Information created successfully');
        } catch (QueryException $e) {
            // return redirect()->route('course.index')->withInput()->withErrors($e->getMessage());
            return redirect()->route('course-transaction.index')->with('message', $e->getMessage());
        }
    }

    public function courseTransactionStatusUpdate(Request $request, $id)
{
    $transactionStatus = CourseTransactionStatus::findOrFail($id);
    $transactionStatus->status = $request->input('status');
    $transactionStatus->save();

    return redirect()->route('admin.course-registration')->with('message', 'Candidate Accepted');
}



    public function courseTransactionStatusDelete()
    {
    }
}
