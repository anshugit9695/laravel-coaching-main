<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\Centre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class PdfNoteController extends Controller
{
    /**
     * Display the index page for PDF Notes.
     */
    public function index()
    {
        $courses = Course::orderBy('course_name', 'asc')->get();
        $centres = Centre::orderBy('name', 'asc')->get();
        $notes = Category::orderByDesc('id')->get();

        return view('admin.pdf-notes', compact('courses', 'centres', 'notes'));
    }

    /**
     * Store a newly created PDF Note.
     */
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
            'admin_ids' => '', // Starts unassigned to centers
            'center_id' => 0   // Admin-uploaded notes center_id is 0
        ]);

        return redirect()
            ->route('admin.pdf-notes.index')
            ->with('success', 'PDF Note uploaded successfully.');
    }

    /**
     * Update/Assign centers to a PDF Note.
     */
    public function update(Request $request, $id)
    {
        $note = Category::findOrFail($id);

        $request->validate([
            'text'     => 'required|string|max:255',
            'courseid' => 'required',
            'file'     => 'nullable|file|mimes:pdf|max:20480',
        ]);

        $filePath = $note->file;

        if ($request->hasFile('file')) {
            // Delete old file if exists
            if ($note->file && file_exists(public_path($note->file))) {
                File::delete(public_path($note->file));
            }

            $file = $request->file('file');
            $filename = mt_rand(1000, 99999) . '_' . $file->getClientOriginalName();
            $file->move(public_path('upload'), $filename);
            $filePath = 'upload/' . $filename;
        }

        $adminIds = implode(',', $request->input('arr_admin_ids', []));

        $note->update([
            'text'      => $request->text,
            'courseid'  => $request->courseid,
            'file'      => $filePath,
            'admin_ids' => $adminIds,
        ]);

        return redirect()
            ->route('admin.pdf-notes.index')
            ->with('success', 'PDF Note updated successfully.');
    }

    /**
     * Delete a PDF Note.
     */
    public function destroy($id)
    {
        $note = Category::findOrFail($id);

        // Delete associated file
        if ($note->file && file_exists(public_path($note->file))) {
            File::delete(public_path($note->file));
        }

        $note->delete();

        return redirect()
            ->route('admin.pdf-notes.index')
            ->with('success', 'PDF Note deleted successfully.');
    }
}
