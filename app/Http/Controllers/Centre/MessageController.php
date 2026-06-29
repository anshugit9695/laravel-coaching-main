<?php

namespace App\Http\Controllers\Centre;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Message;
use App\Models\Student;

class MessageController extends Controller
{

    public function index(Request $request)
    {
        $centreId = Auth::guard('centre')->id();

        $messages = Message::query();

        $messages->whereRaw("FIND_IN_SET(?, cid)", [$centreId]);

        // Message Search
        if ($request->filled('search')) {
            $messages->where('body', 'like', '%' . $request->search . '%');
        }

        // Date Filter
        if ($request->filled('start_date') && $request->filled('end_date')) {

            $messages->whereBetween('time', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }

        $messages = $messages
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('centre.messages_index', compact('messages'));
    }
    public function create()
    {
        $students = Student::where('uid', Auth::guard('centre')->id())
            ->orderByDesc('stu_id')
            ->get();

        return view('centre.create_message', compact('students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required',
            'body'    => 'required',
            'sid'     => 'required|array',
        ]);

        Message::create([
            'subject'   => $request->subject,
            'body'      => $request->body,
            'sender_id' => Auth::guard('centre')->id(),
            'cid'       => 0,
            'sid'       => implode(',', $request->sid),
            'seen'      => 0,
        ]);

        return redirect()
            ->route('centre.message.create')
            ->with('success', 'Message Sent Successfully');
    }

    public function sentMessages(Request $request)
    {
        $messages = Message::where('sender_id', Auth::guard('centre')->id());

        // Search Message Body
        if ($request->filled('search')) {
            $messages->where('body', 'like', '%' . $request->search . '%');
        }

        // Date Filter
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $messages->whereBetween('time', [
                $request->start_date,
                $request->end_date
            ]);
        }

        $messages = $messages
            ->orderBy('id', 'desc')
            ->paginate(20);

        return view('centre.sent_messages', compact('messages'));
    }
    public function show($id)
    {
        $message = Message::findOrFail($id);

        // Mark as seen
        if ($message->seen == 0) {
            $message->seen = 1;
            $message->save();
        }

        return view('centre.message_detail', compact('message'));
    }
}
