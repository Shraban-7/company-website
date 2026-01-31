<?php

namespace App\Http\Controllers\Mail;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Mail;
use App\Mail\CourseRegistrationMail;

class CourseRegistrationMailController extends Controller
{
    public function index(){
//         $user = auth()->user(); // Get the authenticated user
// $filePath = '/storage/jobapplication/test.pdf'; // Replace with the actual file path
$user='MAKAWAYE';
$data=[
  'user' => $user,
  'attachment' => public_path('/storage/jobapplication/test.pdf')
//   'attachment' => '/storage/jobapplication/test.pdf'
];
// Mail::to($recipientEmail)->send(new FileUploadedMail($user, $filePath));

        Mail::to('am.hasibulhasan@gmail.com')->send(new CourseRegistrationMail($data));
    }
}
