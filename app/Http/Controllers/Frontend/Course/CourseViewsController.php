<?php

namespace App\Http\Controllers\Frontend\Course;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course\CourseCategory;
use App\Models\Course\Course;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\CourseRegistration;
use App\Http\Requests\CourseRegistrationRequest;
use App\Traits\FileUpload;
use Illuminate\Database\QueryException;

use Mail;
use App\Mail\CourseRegistrationMail;
use App\Models\CourseTransactionStatus;
use App\Models\Course\CourseInstructor;
use App\Models\Course\CourseType;
use App\Models\Course\CourseVenue;
use App\Models\CourseRegistrationFile;
use App\Models\CourseTransaction;

class CourseViewsController extends Controller
{
    // ____________frontend_______________
    public function showCourses($id)
    {
        // $categories = CourseCategory::with(['courses', 'courses.courseType'])->get();

        // $categories->each(function ($category) {
        //     $category->courses->each(function ($course) {
        //         // Access the course type for each course
        //         $course->types = $course->courseType;
        //     });

        //     // Limit the courses to 8
        //     $category->courses = $category->courses->take(8);
        // });
        $categories = CourseCategory::with(['courses' => function ($query) use ($id) {
            // Filter courses by the given type ID
            $query->whereHas('courseType', function ($query) use ($id) {
                $query->where('id', $id);
            })->take(8);
        }, 'courses.courseType'])->get();
        $type = CourseType::findOrFail($id)->title;
        // dd($categories);
        return view('frontend.course.courses', compact('categories','type'));
    }

    public function showCoursebyCategory($id)
    {
        $title = CourseCategory::findOrFail($id)->title;
        $categoryWise = CourseCategory::findOrFail($id)->courses;
        $type = $categoryWise[0]->courseType->title;
        // dd($type);
        return view('frontend.course.course-by-category', compact('title', 'categoryWise','type'));
    }

    public function showCourse($id)
    {
        $course = Course::findOrFail($id);
        $venue = CourseVenue::findOrFail($course->venue_id);
        $venue = $venue->address;
        $instructor = CourseInstructor::findOrFail($course->instructor_id);
        return view('frontend.course.course-details', compact('course', 'venue', 'instructor'));
    }

    public function courseRegistrationPdfGen($id)
    {
        $data = CourseRegistration::find($id);
        $price=Course::findOrFail($data->course_id)->value('price');
        $discount_price=Course::findOrFail($data->course_id)->value('discount_price');
        $data->course_id = $data->course()->value('title');
        
        
        $spinnerTechImg = base64_encode(file_get_contents(public_path('frontend/assets/images/spinner-tech.png')));

        $applicantImg = base64_encode(file_get_contents(CourseRegistrationFile::where('course_registration_id',$data->id)->value('path')));
        $imageType = pathinfo(CourseRegistrationFile::where('course_registration_id',$data->id)->value('path'), PATHINFO_EXTENSION);
        $mime = 'image/' . $imageType;

        $transactionStatus = CourseTransactionStatus::where('course_registration_id', $data->id)->first();
        
        if($transactionStatus->on_office==1){
            $payment = 'Due '.$price-$discount_price.'Tk.';
        }else{
            $payment = $price-$discount_price.'Tk | '. 'Confirmation Pending';
        }

        $pdf = Pdf::loadView('frontend.course.new_registration-pdf', compact('data','payment','applicantImg','spinnerTechImg','mime'));
        return $pdf->stream('Student-Info.pdf');
    }

    use FileUpload;
    public function courseRegistrationForm($id)
    {
        $course = Course::findOrFail($id);
        $transactions = CourseTransaction::all();
        return view('frontend.course.registration', compact('course', 'transactions'));
    }

    public function courseRegistration(CourseRegistrationRequest $request)
    {
        //validate request
        //Add Applicant
        $validatedData = $request->validated();
        $courseRegistration = CourseRegistration::create($validatedData);

        // set available course seat +1
        $course = Course::findOrFail($request->course_id);
        $registrationsCount = CourseRegistration::where('course_id', $request->course_id)->count();
        $course->available_seat = $course->total_seat - $registrationsCount;
        $course->save();
        
        //applicant Img for FORM
        $applicantImg=null;
        //save picture to uploads/registration pth
        if ($request->hasFile('photo')) {
            $path = $this->uploadFile($request->file('photo'), 'app/public/course/registration');
            $applicantImg=$path;
            $courseRegistration->files()->create([
                'path' => 'storage/course/registration/'.$path
            ]);
        }

        // Fetch by Email &
        // Add Transaction Status
        $email = $request['email'];
        $data = CourseRegistration::where('email', $email)->first();
        $payment = 'Due ' . ($data->price - $data->discount_price) .'Tk';

        if ($request->hasFile('transaction_screenshot')) {
            $payment = 'Confirmation Pending';
            $path = $this->uploadFile($request->file('transaction_screenshot'), 'uploads/transaction');
            // '/app/public/service/'
            try {
                CourseTransactionStatus::create([
                    'on_office' => '0',
                    'course_registration_id' => $data->id,
                    'to_number' => $request->to_number,
                    'from_number' => $request->from_number,
                    'transaction_method' => $request->transaction_method,
                    'transaction_code' => $request->transaction_code,
                    'transaction_screenshot' => $path,
                ]);

                // return redirect()->route('course-transaction.index')->with('message', 'Transaction Information created successfully');
                // return view('frontend.course.registration-success', compact('data'));
            } catch (QueryException $e) {
                // return redirect()->route('course.index')->withInput()->withErrors($e->getMessage());
                // return redirect()->route('course-transaction.index')->with('message', $e->getMessage());
            }
        } else {
            CourseTransactionStatus::create([
                'course_registration_id' => $data->id,
                'on_office' => $request->on_office,
            ]);
        }

        // $imageType = pathinfo($applicantImg, PATHINFO_EXTENSION);
        // $mime = 'image/jpg';
        // $applicantImg = asset($courseRegistration->image()->path);
        // $spinnerTechImg=asset('frontend/assets/images/spinner-tech.png');
        // $pdf = Pdf::loadView('frontend.course.new_registration-pdf', compact('data','spinnerTechImg','applicantImg','payment'));
        
        // Mail::to('am.hasibulhasan@gmail.com')->send(new CourseRegistrationMail($pdf));

        // return view('frontend.course.registration-success', compact('data','mime'));
        return view('frontend.course.registration-success',compact('data'));
    }

    

    
}
