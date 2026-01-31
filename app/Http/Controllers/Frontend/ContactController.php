<?php

namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\ContactEmail;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        if($request->isMethod('get')) {
            return view('frontend.contact.contact');
        }

        $inputs = $request->validate([
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
        ]);

        ContactEmail::create($inputs);

        return redirect()->back()->with('success', 'Thanks for your message.');
    }
}
