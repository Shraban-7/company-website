<?php

namespace App\Http\Controllers\Dashboard\Course;

use App\Http\Controllers\Controller;
use App\Models\CourseCategory;
use Illuminate\Http\Request;

class CourseCategoryController extends Controller
{
    public function index()
    {
        $courseCategories = CourseCategory::all();
        return view('admin.course.category.index', compact('courseCategories'));
    }
    /**
     * Category Add Update and Delete
     */
    public function storeOrUpdate(Request $request)
    {
        try {
            $id = $request->input('id');
            $title = $request->input('title');

            if ($id) {
                $courseCategory = CourseCategory::find($id);
                if ($courseCategory) {
                    $courseCategory->update(['title' => $title]);
                }
            } else {
                CourseCategory::create(['title' => $title]);
            }

            return redirect()->route('course-category.index')->with('message', 'Operation Successful');
        } catch (\Throwable $th) {
            return redirect()->route('course-category.index')->withInput()->withErrors($th->getMessage());
        }
    }

    public function delete($id)
    {
        $courseCategory = CourseCategory::find($id);
        if ($courseCategory) {
            $courseCategory->delete();
        }

        return redirect()->route('course-category.index');
    }
}
