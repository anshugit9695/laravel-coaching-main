<?php

namespace App\Http\Controllers\Centre;

use App\Http\Controllers\Controller;
use App\Models\VideoContent;
use App\Models\Category3Student;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class VideoContentController extends Controller
{
    /**
     * Display the index page for Video Content.
     */
    public function index()
    {
        $centerId = Auth::guard('centre')->id();

        // Fetch videos where admin_ids contains this center's ID
        $videos = VideoContent::whereRaw("FIND_IN_SET(?, admin_ids)", [$centerId])
            ->orderByDesc('id')
            ->get();

        // Fetch students belonging to this center
        $students = Student::where('uid', $centerId)
            ->where('status', 1)
            ->orderBy('name')
            ->get();

        return view('centre.video_content', compact('videos', 'students'));
    }

    /**
     * Store a newly created Video Content entry.
     */
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string|max:255', // Title
            'file' => 'nullable|string|max:255', // YouTube Link
            'video_file' => 'nullable|file|mimes:mp4,webm,ogg,avi,mov|max:102400', // Local file up to 100MB
        ]);

        if (!$request->file && !$request->hasFile('video_file')) {
            return back()->withErrors(['error' => 'Please provide either a YouTube link or upload a video file.']);
        }

        $filePath = null;

        if ($request->hasFile('video_file')) {
            $file = $request->file('video_file');
            $filename = mt_rand(1000, 99999) . '_' . $file->getClientOriginalName();
            $file->move(public_path('upload'), $filename);
            $filePath = 'upload/' . $filename;
        } else {
            $filePath = $this->getYoutubeId($request->file);
        }

        VideoContent::create([
            'text'      => $request->type,
            'file'      => $filePath,
            'admin_ids' => Auth::guard('centre')->id(), // Owned by this center
            'center_id' => Auth::guard('centre')->id(),
        ]);

        return redirect()
            ->route('centre.video.index')
            ->with('success', 'Video added successfully.');
    }

    /**
     * Update a Video Content entry.
     */
    public function update(Request $request, $id)
    {
        $video = VideoContent::findOrFail($id);
        $centerId = Auth::guard('centre')->id();

        // Ensure this video belongs to/was uploaded by this center
        if ($video->admin_ids != $centerId) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'text' => 'required|string|max:255', // Title
            'text2' => 'nullable|string|max:255', // YouTube Link
            'video_file' => 'nullable|file|mimes:mp4,webm,ogg,avi,mov|max:102400',
        ]);

        $filePath = $video->file;

        if ($request->hasFile('video_file')) {
            // Delete old local file if it exists
            if ($video->file && str_starts_with($video->file, 'upload/') && file_exists(public_path($video->file))) {
                File::delete(public_path($video->file));
            }

            $file = $request->file('video_file');
            $filename = mt_rand(1000, 99999) . '_' . $file->getClientOriginalName();
            $file->move(public_path('upload'), $filename);
            $filePath = 'upload/' . $filename;
        } elseif ($request->text2) {
            // Parse YouTube link if provided
            $filePath = $this->getYoutubeId($request->text2);
        }

        $video->update([
            'text' => $request->text,
            'file' => $filePath,
        ]);

        return redirect()
            ->route('centre.video.index')
            ->with('success', 'Video updated successfully.');
    }

    /**
     * Delete a Video Content entry.
     */
    public function destroy($id)
    {
        $video = VideoContent::findOrFail($id);
        $centerId = Auth::guard('centre')->id();

        // Ensure this video belongs to/was uploaded by this center
        if ($video->admin_ids != $centerId) {
            abort(403, 'Unauthorized to delete this video.');
        }

        // Delete associated file if local
        if ($video->file && str_starts_with($video->file, 'upload/') && file_exists(public_path($video->file))) {
            File::delete(public_path($video->file));
        }

        $video->delete();

        return redirect()
            ->route('centre.video.index')
            ->with('success', 'Video deleted successfully.');
    }

    /**
     * Assign students to a Video Content entry.
     */
    public function assignStudents(Request $request)
    {
        $studentIds = implode(',', $request->arr_student_ids ?? []);

        Category3Student::updateOrCreate(
            [
                'admin_id' => Auth::guard('centre')->id(),
                'category3_id' => $request->id,
            ],
            [
                'student_ids' => $studentIds
            ]
        );

        return back()->with('success', 'Students assigned successfully.');
    }

    /**
     * Helper to extract the 11-character YouTube video ID.
     */
    private function getYoutubeId($url)
    {
        $pattern = '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/i';
        if (preg_match($pattern, $url, $matches)) {
            return $matches[1];
        }
        return $url;
    }
}
