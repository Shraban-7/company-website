<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Home;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
        $homes = Home::all();
        return view('admin.home.index',compact('homes'));
    }

    public function create(){}

    public function store(){
        
    }

    public function edit(){}

    public function update(){}

    public function distroy(){}
}
