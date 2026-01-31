<?php

namespace App\Http\Controllers\Dashboard\About;

use App\Models\About\create_team_description;
use App\Models\About\picture;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use Image;
use Carbon\Carbon;

class CreateTeamDescriptionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.about-us.about-team.create_team_description');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'=>'required',
            'description'=>'required'
        ]);
        $new_product = create_team_description::create($data);
        if($request->has('images')){
            foreach($request->file('images')as $image){
                $imageName = $data['title'].'-image-'.time().rand(1,1000).'.'.$image->extension();
                $image->move(storage_path().'/app/public/bulk_images/',$imageName);
                // public_path('product_images')
                Picture::create([
                    'create_team_description_id'=>$new_product->id,
                    'images'=>$imageName
                ]);
            }
        }
        return redirect()->route('aboutTeam.index')->withMessage('description added successfully!!');
    }

    public function images($id){
        $createTeamDescription = create_team_description::find($id);
        if(!$createTeamDescription) abort(404);
        $images = $createTeamDescription->images;
        return view('admin.images',compact('createTeamDescription','images'));
    }
    public function removeImage($id){
        $createTeamDescriptionImage = picture::find($id);
        if(!$createTeamDescriptionImage) abort(404);
        unlink(storage_path().'/app/public/bulk_images/'.$createTeamDescriptionImage->images);
        $createTeamDescriptionImage->delete();
        // return view('admin.images',compact('createTeamDescription','images'));
        return back()->with('success','Image deleted');
    }
    public function addImage(Request $request,$id){
        $create_team_description = create_team_description::find($id);
        if(!$create_team_description) abort(404);
        if($request->has('images')){
            foreach($request->file('images')as $image){
                $imageName = $create_team_description['title'].'-image-'.time().rand(1,1000).'.'.$image->extension();
                $image->move(storage_path().'/app/public/bulk_images/',$imageName);
                // public_path('product_images')
                Picture::create([
                    'create_team_description_id'=>$create_team_description->id,
                    'images'=>$imageName
                ]);
            }
        }
        return redirect()->route('aboutTeam.index')->withMessage('Image added successfully!!');
    }

    /**
     * Display the specified resource.
     */
    public function show(create_team_description $create_team_description)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(create_team_description $create_team_description)
    {
        return view('admin.about-us.about-team.edit_team_description',[
            'create_team_description'=>$create_team_description
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, create_team_description $create_team_description)
    {
        try {
            $requestData = [
                'title' => $request->title,
                'description' => $request->description
            ];

            if ($request->hasFile('images')) {
                foreach($request->file('images')as $image){
                    $imageName = $requestData['title'].'-image-'.time().rand(1,1000).'.'.$image->extension();
                    $requestData['member_image']=$image->move(storage_path().'/app/public/bulk_images/',$imageName);
                }
            }

            $create_team_description->update($requestData);

            return redirect()->route('aboutTeam.index')->withMessage('Team description updated successfully');
        } catch (QueryException $e) {
            return redirect()->back()->withInput()->withErrors($e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(create_team_description $create_team_description)
    {
        // delete related
        $create_team_description->images()->delete();
        $create_team_description->delete();
        return redirect()->route('aboutTeam.index');
    }
}
