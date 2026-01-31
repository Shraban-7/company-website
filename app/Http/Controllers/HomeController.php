<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Client;
use App\Models\CompletionCount;
use App\Models\Course;
use App\Models\Journey;
use App\Models\Partner;
use App\Models\Review;
use App\Models\Product;
use App\Models\Service;
use App\Models\Setting;
use App\Models\JobInformation;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $clients = Client::limit(11)->get();
        $partners = Partner::limit(11)->get();
        $setting = Setting::first();
        $reviews = Review::all();
        $completionCounts = CompletionCount::get();
        $products = Product::take(6)->get();
        $services = Service::take(4)->get();
        $blog = Blog::latest()->first();
        $course = Course::latest()->first();
        $career = JobInformation::latest()->first();

        return view('frontend.home', compact('clients', 'partners', 'setting', 'completionCounts', 'reviews', 'services', 'blog', 'course', 'career', 'products'));
    }

    public function allClients()
    {
        $clients = Client::all();

        return view('frontend.clients.all-clients', compact('clients'));
    }

    public function allPartners()
    {
        $partners = Partner::all();

        return view('frontend.partners.all-partners', compact('partners'));
    }
}
