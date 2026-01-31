<?php

namespace App\Http\Controllers\Dashboard\About;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\About\OurEvent;
use App\Models\About\OurEventsImage;
use Illuminate\Database\QueryException;

class AboutOurEventController extends Controller
{
    public function index()
    {
        $ourevents=OurEvent::all();
        $oureventsimages=OurEventsImage::all();
        return view('admin.about-us.our-event.index',compact('ourevents','oureventsimages'));
    }
    public function create()
    {
        return view('admin.about-us.our-event.create_event');
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'=>'required'
        ]);
        $new = OurEvent::create($data);
        if($request->has('images')){
            foreach($request->file('images')as $image){
                $imageName = $data['title'].'-image-'.time().rand(1,1000).'.'.$image->extension();
                $image->move(storage_path().'/app/public/event_images/',$imageName);
                // public_path('product_images')
                OurEventsImage::create([
                    'our_event_id'=>$new->id,
                    'images'=>$imageName
                ]);
            }
        }
        return redirect()->route('aboutourEvent.index')->withMessage('Event Image added successfully!!');
    }
    public function edit(OurEvent $aboutourEvent)
    {
        $aboutourEvent = $aboutourEvent;
        $oureventsimages=OurEventsImage::all();
        return view('admin.about-us.our-event.edit_our_event',compact('aboutourEvent','oureventsimages'));
        // [
        //     'aboutourEvent'=>$aboutourEvent
        // ]
    }
    public function update(Request $request, OurEvent $aboutourEvent)
    {
        // dd($request);
        try {
            $requestData = [
                'title' => $request->title,
            ];

            if ($request->hasFile('images')) {
                foreach($request->file('images')as $image){
                    $imageName = $requestData['title'].'-image-'.time().rand(1,1000).'.'.$image->extension();
                    $requestData['member_image']=$image->move(storage_path().'/app/public/event_images/',$imageName);
                }
            }

            $aboutourEvent->update($requestData);

            return redirect()->route('aboutourEvent.index')->withMessage('Team description updated successfully');
        } catch (QueryException $e) {
            return redirect()->back()->withInput()->withErrors($e->getMessage());
        }
    }
    public function removeImage($id){
        $ourEventImage = OurEventsImage::find($id);
        if(!$ourEventImage) abort(404);
        unlink(storage_path().'/app/public/event_images/'.$ourEventImage->images);
        $ourEventImage->delete();
        // return view('admin.images',compact('createTeamDescription','images'));
        return back()->with('success','Image deleted');
    }
    public function addImage(Request $request,$id){
        $ourEvent = OurEvent::find($id);
        if(!$ourEvent) abort(404);
        if($request->has('images')){
            foreach($request->file('images')as $image){
                $imageName = $ourEvent['title'].'-image-'.time().rand(1,1000).'.'.$image->extension();
                $image->move(storage_path().'/app/public/event_images/',$imageName);
                // public_path('product_images')
                OurEventsImage::create([
                    'our_event_id'=>$ourEvent->id,
                    'images'=>$imageName
                ]);
            }
        }
        return redirect()->route('aboutourEvent.index')->withMessage('Event Image added successfully!!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(OurEvent $aboutourEvent)
    {
        $aboutourEvent->images()->delete();
        $aboutourEvent->delete();
        return redirect()->route('aboutourEvent.index');
    }
}
