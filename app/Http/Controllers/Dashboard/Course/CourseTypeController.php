<?php

namespace App\Http\Controllers\Dashboard\Course;

use App\Http\Controllers\Controller;
use App\Models\CourseType;
use Illuminate\Http\Request;
use PhpParser\Node\Stmt\TryCatch;

class CourseTypeController extends Controller
{
    public function index()
    {
        $courseTypes = CourseType::all();
        return view('admin.course.type.index', compact('courseTypes'));
    }
    /**
     * Type Add Update and Delete
     */
    public function storeOrUpdate(Request $request)
    {
        try {
            $id = $request->input('id');
            $title = $request->input('title');

            if ($id) {
                $courseType = CourseType::find($id);
                if ($courseType) {
                    $courseType->update(['title' => $title]);
                }
            } else {
                CourseType::create(['title' => $title]);
            }

            return redirect()->route('course-type.index')->with('message', 'Operation Successful');
        } catch (\Throwable $th) {
            return redirect()->route('course-type.index')->withInput()->withErrors($th->getMessage());
        }
    }

    public function delete($id)
    {
        $courseType = CourseType::find($id);
        if ($courseType) {
            $courseType->delete();
        }

        return redirect()->route('course-type.index');
    }
}

