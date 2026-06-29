<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VideoContent;
use App\Models\Centre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class VideoContentController extends Controller
{
    /**
     * Display the index page for Video Content.
     */
    public function index()
    {
        $centres = Centre::orderBy('name', 'asc')->get();
        $videos = VideoContent::orderByDesc('id')->get();

        return view('admin.video-content', compact('centres', 'videos'));
    }

    /**
     * Store a newly created Video Content entry.
     */
    public function store(Request $request)
    {
        $request->validate([
            'type'       => 'required|string|max:255', // Title
            'file'       => 'nullable|string|max:255', // YouTube Link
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
            'admin_ids' => '', // Starts empty
        ]);

        return redirect()
            ->route('admin.video.index')
            ->with('success', 'Video added successfully.');
    }

    /**
     * Update/Assign centers to a Video Content entry.
     */
    public function update(Request $request, $id)
    {
        $video = VideoContent::findOrFail($id);

        $request->validate([
            'text'       => 'required|string|max:255', // Title
            'text2'      => 'nullable|string|max:255', // YouTube Link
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

        $adminIds = implode(',', $request->input('arr_admin_ids', []));

        $video->update([
            'text'      => $request->text,
            'file'      => $filePath,
            'admin_ids' => $adminIds,
        ]);

        return redirect()
            ->route('admin.video.index')
            ->with('success', 'Video updated successfully.');
    }

    /**
     * Delete a Video Content entry.
     */
    public function destroy($id)
    {
        $video = VideoContent::findOrFail($id);

        // Delete associated file if local
        if ($video->file && str_starts_with($video->file, 'upload/') && file_exists(public_path($video->file))) {
            File::delete(public_path($video->file));
        }

        $video->delete();

        return redirect()
            ->route('admin.video.index')
            ->with('success', 'Video deleted successfully.');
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
