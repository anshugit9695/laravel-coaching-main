<?php

namespace App\Http\Controllers\Centre;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\CenterCourse;
use Illuminate\Support\Facades\Auth;

class CourseFeeController extends Controller
{
    public function index()
    {
        $courses = Course::all();

        return view('centre.course_fee', compact('courses'));
    }

    public function store(Request $request)
    {
        if ($request->has('atd')) {
            foreach ($request->atd as $courseId) {
                $course = Course::find($courseId);

                if ($course) {
                    CenterCourse::create([

                        'course_id'   => $course->id,
                        'course_fees' => $course->course_fees,
                        'status'      => 1,
                        'center_id'   => Auth::id(),
                        'new_fees'    => $request->input('new_fees' . $courseId),

                    ]);
                }
            }
        }

        return redirect()
            ->back()
            ->with('success', 'Courses Added Successfully');
    }

    public function edit($id)
    {
        $course = CenterCourse::where('id', $id)
            ->where('center_id', Auth::id())
            ->firstOrFail();

        return view('centre.edit_center_course', compact('course'));
    }

    // Update Data
    public function update(Request $request, $id)
    {
        $request->validate([

            'status'   => 'required',
            'new_fees' => 'required'

        ]);

        $course = CenterCourse::where('id', $id)
            ->where('center_id', Auth::id())
            ->firstOrFail();

        $course->update([

            'status'   => $request->status,
            'new_fees' => $request->new_fees

        ]);

        return redirect()
            ->back()
            ->with('success', 'Course Updated Successfully');
    }
}
