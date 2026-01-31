<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CourseRegistrationRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }
    public function rules()
    {
        return [
            'course_id' => ['required'],
            'student_name' => ['required','string','max:255'],
            'father_name' => ['required','string','max:255'],
            'mother_name' => ['required','string','max:255'],
            'dob' => ['required','string'],
            'email' => ['required','email','max:100','unique:course_registrations'],
            'phone' => ['required','string','max:16'],
            'gender'=> ['required','string'],
            'phy_handi'=> ['required','string', 'in:0,1'],
            'identification_type' => ['required','string'],
            'identification_no' => ['required','string', 'max:30'],
            'home_district' => ['required','string'],
            'upazila' => ['required','string'],
            'address' => ['required','string'],
            'post_office' => ['required','string'],
            'education' => ['required','string'],
            'have_computer' => ['required','string','in:0,1'],
            'photo' => ['required','mimes:png,jpg'],
        ];
    }
}
