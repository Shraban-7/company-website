<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CourseRegistration;
use App\Models\ProjectRequest;

class AdminDashboardController extends Controller
{
    public function adminDashboard()
    {
        return view('admin.dashboard.dashboard');
    }

    public function courseRegistrationView()
    {
        $registrations = CourseRegistration::select('course_registrations.*', 'course_transaction_status.on_office')
            ->leftJoin('course_transaction_status', 'course_registrations.id', '=', 'course_transaction_status.course_registration_id')
            ->where('course_transaction_status.status', 0) // Filter where status equals 0
            ->latest('course_registrations.created_at')
            ->get();

        // dd($registrations);

        return view('admin.dashboard.pages.tables.course-registration', compact('registrations'));
    }

    public function courseRegistrationViewApproaved()
    {
        $registrations = CourseRegistration::all();
        return view('admin.dashboard.pages.tables.course-registration-approaved', compact('registrations'));
    }
}
