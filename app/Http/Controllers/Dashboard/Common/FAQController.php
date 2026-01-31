<?php

namespace App\Http\Controllers\Dashboard\Common;

use App\Http\Controllers\Controller;
use App\Models\FAQ;
use App\Models\FAQTopic;
use Illuminate\Http\Request;

class FAQController extends Controller
{
    public function index()
    {
        $faqs = FAQ::all();

        $topics = FAQTopic::get();

        return view('admin.settings.faq', compact('topics', 'faqs'));
    }

    public function store(Request $request)
    {
        if ($request->isMethod('POST')) {
            
            $data = $request->validate([
                'topic_id' => 'required|exists:faq_topics,id',
                'question' => 'required',
                'answer' => 'required',
            ]);

            FAQ::create($data);

            return redirect()->back()->with('success', 'FAQ Added Successfully');
        }

        if($request->isMethod('PUT')) {
            
            $data = $request->validate([
                'id' => 'required|exists:faqs,id',
                'topic_id' => 'required|exists:faq_topics,id',
                'question' => 'required',
                'answer' => 'required',
            ]);

            FAQ::find($request->id)->update($data);

            return redirect()->back()->with('success', 'FAQ Updated Successfully');
        }
    }

    public function topic(Request $request)
    {
        if ($request->isMethod('POST')) {

            $request->validate([
                'title' => 'required|unique:faq_topics,title',
            ]);

            FAQTopic::create(['title' => $request->title]);

            return redirect()->back()->with('success', 'Topic added successfully');
        }

        if ($request->isMethod('PUT')) {

            $request->validate([
                'id' => 'required|exists:faq_topics,id',
                'title' => 'required|unique:faq_topics,title,'.$request->id,
            ]);

            FAQTopic::find($request->id)->update(['title' => $request->title]);

            return redirect()->back()->with('success', 'Topic updated successfully');
        }

        if($request->isMethod('delete')) {
            
            $request->validate([
                'id' => 'required|exists:faq_topics,id',
            ]);

            FAQTopic::query()->find($request->id)->delete();

            return redirect()->back()->with('success', 'Topic deleted successfully');
        }
    }
}
