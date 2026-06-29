<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Centre;
use App\Models\Student;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    /**
     * Show the form to create a new message.
     */
    public function create()
    {
        $centres = Centre::orderBy('name', 'asc')->get();
        $students = Student::orderBy('name', 'asc')->get();
        
        // Retrieve prefix element
        $prifix = DB::table('element')->where('name', 'prifix')->value('value') ?? '';

        return view('admin.create-message', compact('centres', 'students', 'prifix'));
    }

    /**
     * Store the sent message.
     */
    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'body'    => 'required|string',
            'cid'     => 'nullable|array',
            'sid'     => 'nullable|array',
        ]);

        Message::create([
            'subject'   => $request->subject,
            'body'      => $request->body,
            'sender_id' => '', // Matches legacy sender_id='' for Admin-sent messages
            'cid'       => implode(',', $request->input('cid', [])),
            'sid'       => implode(',', $request->input('sid', [])),
            'seen'      => 0,
        ]);

        return redirect()
            ->route('admin.message.create')
            ->with('success', 'Message Sent Successfully..!');
    }

    /**
     * List all sent messages with optional search and date filters.
     */
    public function sentMessages(Request $request)
    {
        $query = Message::where('sender_id', '');

        // Search in body or subject
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('body', 'like', '%' . $request->search . '%')
                  ->orWhere('subject', 'like', '%' . $request->search . '%');
            });
        }

        // Date Filter
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('time', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }

        // Paginate results
        $messages = $query->orderByDesc('time')->paginate(15)->withQueryString();

        return view('admin.message-student', compact('messages'));
    }

    /**
     * Show detailed view of a sent message.
     */
    public function show($id)
    {
        $message = Message::findOrFail($id);

        // Fetch targeted centers and students for display
        $targetedCentreIds = array_filter(explode(',', $message->cid));
        $targetedStudentIds = array_filter(explode(',', $message->sid));

        $targetedCentres = !empty($targetedCentreIds) 
            ? Centre::whereIn('id', $targetedCentreIds)->get() 
            : collect();

        $targetedStudents = !empty($targetedStudentIds) 
            ? Student::whereIn('stu_id', $targetedStudentIds)->get() 
            : collect();
            
        $prifix = DB::table('element')->where('name', 'prifix')->value('value') ?? '';

        return view('admin.message-detail', compact('message', 'targetedCentres', 'targetedStudents', 'prifix'));
    }

    /**
     * Delete a sent message.
     */
    public function destroy($id)
    {
        $message = Message::findOrFail($id);
        $message->delete();

        return redirect()
            ->route('admin.message.student')
            ->with('success', 'Message Deleted Successfully..!');
    }
}
