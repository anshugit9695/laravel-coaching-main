<?php

namespace App\Http\Controllers\Centre;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;

class BatchController extends Controller
{
    // SHOW PAGE + LIST
    public function index()
    {
        $batches = DB::table('batch')
            ->where('uid', Auth::id())
            ->orderBy('batch_name', 'asc')
            ->get();

        return view('centre.batch', compact('batches'));
    }

    // STORE BATCH
    public function store(Request $request)
    {
        $request->validate([
            'batch_name' => 'required'
        ]);

        DB::table('batch')->insert([
            'batch_name' => $request->batch_name,
            'uid' => Auth::id(),
            'status' => 1,
        ]);

        return redirect()->back()->with('success', 'Batch added successfully');
    }

    // DELETE BATCH
    public function destroy($id)
    {
        DB::table('batch')
            ->where('batch_id', $id)
            ->where('uid', Auth::id())
            ->delete();

        return redirect()->back()->with('success', 'Batch deleted successfully');
    }

    public function batchStudents($id)
    {
        $students = Student::with('courseData')
            ->where('uid', Auth::id())
            ->where('batch_id', $id)
            ->orderBy('stu_id', 'DESC')
            ->get();

        return view('centre.batch_students', compact('students'));
    }

    
}

