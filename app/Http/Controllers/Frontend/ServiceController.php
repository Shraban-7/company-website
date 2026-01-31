<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\DevCycle;
use App\Models\FAQTopic;
use App\Models\Client;
use App\Models\Journey;
use App\Models\Partner;
use App\Models\Review;
use App\Models\Service;
use App\Models\ServiceIndustry;
use App\Models\ServiceInformation;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::get();
        $industries = ServiceIndustry::get();
        $clients = Client::get();
        $partners = Partner::get();

        return view('frontend.service.index', compact('services', 'industries', 'clients', 'partners'));
    }

    public function loadMoreData(Request $request)
    {
        $type = $request->input('type');
        $page = $request->input('page');
        $perPage = $request->input('perPage');
        // $data = [];

        // Fetch more data based on type (school or industry)
        if ($type === 'service') {
            $services = Service::paginate($perPage, ['*'], 'page', $page);
            return View::make('frontend.service.partials.allservices', ['services' => $services])->render();
        } else if ($type === 'industry') {
            $industries = ServiceIndustry::paginate($perPage, ['*'], 'page', $page);
            return View::make('frontend.service.partials.allindustries', ['industries' => $industries])->render();
        }
    }

    public function show(Service $service)
    {
        $reviews = Review::all();
        $journeys = Journey::all();
        $lyfcycle = DevCycle::get();
        $faqTopic = [];
        $setting = Setting::first();

        return view('frontend.service.show', compact('service', 'lyfcycle', 'faqTopic', 'reviews', 'journeys', 'setting'));
    }
}
