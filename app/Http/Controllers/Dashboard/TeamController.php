<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\TeamCategory;
use App\Models\TeamDescription;
use App\Models\TeamMember;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        $categories = TeamCategory::get();
        $members = TeamMember::get();
        $descriptions = TeamDescription::get();

        return view('admin.teams', compact('categories', 'members', 'descriptions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category' => 'required|string',
            'name' => 'required|string',
            'image' => 'required|image',
        ]);

        $member['category_name'] = $request->category;
        $member['name'] = $request->name;
        $member['member_image'] = upload_file($request->file('image'), 'teams');

        TeamMember::create($member);

        return redirect()->back()->with('success', 'Team member added successfully');
    }

    public function update(Request $request, TeamMember $team)
    {
        $request->validate([
            'category' => 'required|string',
            'name' => 'required|string',
            'image' => 'nullable|image',
        ]);

        if($request->hasFile('image')) {
            delete_file($team->member_image);
            $team->member_image = upload_file($request->file('image'), 'teams');
        }

        $team->name = $request->name;
        $team->category_name = $request->category;
        $team->save();

        return redirect()->back()->with('success', 'Team member updated successfully');
    }

    public function delete(TeamMember $team)
    {
        delete_file($team->member_image);
        
        $team->delete();

        return redirect()->back()->with('success', 'Team member deleted successfully');
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'category_name' => 'required|string'
        ]);

        TeamCategory::create(['category_name' => $request->category_name]);

        return redirect()->back()->with('success', 'Category added successfully');
    }

    public function updateCategory(Request $request, TeamCategory $category)
    {
        $request->validate([
            'name' => 'required|string'
        ]);

        $category->update(['category_name' => $request->name]);

        return redirect()->back()->with('success', 'Category updated successfully');
    }

    public function deleteCategory(TeamCategory $category)
    {
        $category->delete();

        return redirect()->back()->with('success', 'Category deleted successfully');
    }
}
