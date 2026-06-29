<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Test;

class TestController extends Controller
{
    public function index(Request $request)
    {
        $query = Test::query();

        // Search by test name
        if ($request->filled('search')) {
            $query->where('test_name', 'like', '%' . $request->search . '%');
        }

        // Date filter
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }

        // Order + Pagination
        $tests = $query->orderBy('date', 'desc')->paginate(10);

        return view('admin.test', compact('tests'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'test_name'  => 'required',
            'paper_code' => 'required',
            'date'       => 'required',
        ]);

        Test::create([
            'test_name'  => $request->test_name,
            'paper_code' => $request->paper_code,
            'minus'      => $request->minus,
            'date'       => $request->date,
            'time' => $request->date && $request->time
                ? $request->date . ' ' . $request->time . ':00'
                : null,
            'exam_hrs'   => $request->exam_hrs,
            'semester'   => $request->semester,
            'question_ids' => '',
            'batch_ids'    => '',
            'center_id'    => 0
        ]);

        return redirect()->back()->with('success', 'Test added successfully');
    }

    // 👉 Delete
    public function destroy($id)
    {
        Test::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Test deleted successfully');
    }

    // 👉 View
    public function show($id)
    {

    
        $test = Test::findOrFail($id);
        return view('tests.show', compact('test'));
    }

    // 👉 Edit Page
    public function edit($id)
    {
        $test = Test::findOrFail($id);
        return view('tests.edit', compact('test'));
    }

    // 👉 Update
    public function update(Request $request, $id)
    {
        $test = Test::findOrFail($id);

        $test->update([
            'test_name' => $request->test_name,
            'paper_code' => $request->paper_code,
            'minus' => $request->minus,
            'date' => $request->date,
            'time' => $request->time,
            'semester' => $request->semester,
            'exam_hrs' => $request->exam_hrs,
        ]);

        return redirect()->route('admin.tests')->with('success', 'Updated successfully');
    }
}
