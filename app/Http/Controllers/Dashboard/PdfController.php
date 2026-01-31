<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\CourseRegistration;
use App\Models\CourseTransactionStatus;
use App\Models\Course\Course;
use App\Models\CourseRegistrationFile;

class PdfController extends Controller
{
    // public function courseRegistrationPdfGen($id){
    //     $spinnerTechImg = base64_encode(file_get_contents(public_path('frontend/assets/images/spinner-tech.png')));
    //     $data = CourseRegistration::find($id);
    //     // dd($data);
    //     $pdf = PDF::loadView('admin.pdf.new-course-registration-pdf', compact('data','spinnerTechImg'));
    //     return $pdf->stream('Student-Info.pdf');
    // }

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
}
