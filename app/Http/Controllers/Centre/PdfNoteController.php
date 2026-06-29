<?php

namespace App\Http\Controllers\Centre;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\CenterCourse;
use App\Models\Course;
use App\Models\Student;
use App\Models\CategoryStudent;
use Illuminate\Support\Facades\Auth;

class PdfNoteController extends Controller
{
    public function index($course_id = null)
    {
        $centerId = Auth::guard('centre')->id();

        $courses = CenterCourse::with('course')
            ->where('center_id', $centerId)
            ->get();

        $query = Category::query();

        if ($course_id) {
            $query->where('courseid', $course_id)
                  ->where(function($q) use ($centerId) {
                      $q->where('center_id', $centerId)
                        ->orWhereRaw("FIND_IN_SET(?, admin_ids)", [$centerId]);
                  });
        } else {
            $query->where(function($q) use ($centerId) {
                $q->where('center_id', $centerId)
                  ->orWhereRaw("FIND_IN_SET(?, admin_ids)", [$centerId]);
            });
        }

        $notes = $query->latest('id')->get();

        $students = Student::where('uid', $centerId)
            ->orderBy('name')
            ->get();

        return view('centre.pdf-notes.index', compact(
            'courses',
            'notes',
            'students',
            'course_id'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'courseid' => 'required',
            'type'     => 'required|string|max:255',
            'element'  => 'required|file|mimes:pdf|max:20480', // Support up to 20MB
        ]);

        $filePath = null;

        if ($request->hasFile('element')) {
            $file = $request->file('element');
            $filename = mt_rand(1000, 99999) . '_' . $file->getClientOriginalName();
            $file->move(public_path('upload'), $filename);
            $filePath = 'upload/' . $filename;
        }

        Category::create([
            'courseid'  => $request->courseid,
            'text'      => $request->type,
            'file'      => $filePath,
            'admin_ids' => '',
            'center_id' => Auth::guard('centre')->id()
        ]);

        return back()->with('success', 'PDF Note uploaded successfully.');
    }

    public function update(Request $request, $id)
    {
        $note = Category::where('id', $id)
            ->where('center_id', Auth::guard('centre')->id())
            ->firstOrFail();

        $request->validate([
            'text'     => 'required|string|max:255',
            'courseid' => 'required',
            'file'     => 'nullable|file|mimes:pdf|max:20480',
        ]);

        $filePath = $note->file;

        if ($request->hasFile('file')) {
            // Delete old file if exists
            if ($note->file && file_exists(public_path($note->file))) {
                \Illuminate\Support\Facades\File::delete(public_path($note->file));
            } elseif ($note->file && file_exists(storage_path('app/public/' . $note->file))) {
                \Illuminate\Support\Facades\File::delete(storage_path('app/public/' . $note->file));
            }

            $file = $request->file('file');
            $filename = mt_rand(1000, 99999) . '_' . $file->getClientOriginalName();
            $file->move(public_path('upload'), $filename);
            $filePath = 'upload/' . $filename;
        }

        $note->update([
            'text'     => $request->text,
            'courseid' => $request->courseid,
            'file'     => $filePath,
        ]);

        return back()->with('success', 'PDF Note updated successfully.');
    }

    public function destroy($id)
    {
        $note = Category::where('id', $id)
            ->where('center_id', Auth::guard('centre')->id())
            ->firstOrFail();

        // Delete associated file
        if ($note->file && file_exists(public_path($note->file))) {
            \Illuminate\Support\Facades\File::delete(public_path($note->file));
        } elseif ($note->file && file_exists(storage_path('app/public/' . $note->file))) {
            \Illuminate\Support\Facades\File::delete(storage_path('app/public/' . $note->file));
        }

        $note->delete();

        return back()->with('success', 'PDF Note deleted successfully.');
    }

    public function assignStudents(Request $request)
    {
        $studentIds = implode(',', $request->arr_student_ids ?? []);

        CategoryStudent::updateOrCreate(
            [
                'admin_id' => Auth::guard('centre')->id(),
                'category2_id' => $request->id,
            ],
            [
                'student_ids' => $studentIds
            ]
        );

        return back()->with('success', 'Students assigned successfully.');
    }
}
