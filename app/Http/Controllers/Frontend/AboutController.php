<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function aboutus()
    {
        return view('frontend.about.about-us');
    }

    public function aboutteam()
    {
        return view('frontend.about.about-team');
    }

    public function designphase()
    {
        return view('frontend.about.designphase');
    }
}
