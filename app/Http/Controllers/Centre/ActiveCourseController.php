<?php

namespace App\Http\Controllers\Centre;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CenterCourse;
use Illuminate\Support\Facades\Auth;

class ActiveCourseController extends Controller
{
    public function index()
    {
        $courses = CenterCourse::with('course')
            ->where('center_id', Auth::id())
            ->select('course_id', 'id', 'status', 'new_fees')
            ->distinct()
            ->get();

        return view('centre.active_courses', compact('courses'));
    }

    public function destroy($id)
    {
        CenterCourse::where('id', $id)->delete();

        return redirect()
            ->route('centre.active.courses')
            ->with('success', 'Course Deleted Successfully');
    }
}
