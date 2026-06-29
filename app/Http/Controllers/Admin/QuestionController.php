<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Question;

class QuestionController extends Controller
{
    public function index(Request $request)
    {
        $query = Question::query();

        // Search
        if ($request->search) {
            $query->where('question', 'LIKE', '%' . $request->search . '%')
                ->orWhere('option1', 'LIKE', '%' . $request->search . '%')
                ->orWhere('option2', 'LIKE', '%' . $request->search . '%')
                ->orWhere('option3', 'LIKE', '%' . $request->search . '%')
                ->orWhere('option4', 'LIKE', '%' . $request->search . '%');
        }

        // Date Filter
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('date', [
                $request->start_date,
                $request->end_date
            ]);
        }

        $questions = $query->orderBy('question_id', 'desc')->get();

        return view('admin.question', compact('questions'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'question' => 'required',
            'option1' => 'required',
            'option2' => 'required',
            'option3' => 'required',
            'option4' => 'required',
            'correct' => 'required',
            'mark' => 'required',
            'questioncategory' => 'required',
        ]);

        Question::create([
            'question' => $request->question,
            'option1' => $request->option1,
            'option2' => $request->option2,
            'option3' => $request->option3,
            'option4' => $request->option4,
            'correct' => $request->correct,
            'mark' => $request->mark,
            'questioncategory' => $request->questioncategory,
            'date' => now()->format('Y-m-d'),
            'time' => now()->format('H:i:s'),
        ]);

        return redirect()->back()->with('success', 'Question added successfully');
    }

    public function destroy($id)
    {
        Question::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Question deleted successfully');
    }

    public function importForm()
    {
        return view('admin.import-question');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt'
        ]);

        $file = $request->file('file');

        $path = $file->getRealPath();

        $csvData = array_map('str_getcsv', file($path));

        foreach ($csvData as $key => $row) {

            // Skip empty row
            if (empty($row[1])) {
                continue;
            }

            Question::create([

                'question'          => $row[1] ?? '',
                'questioncategory'  => $row[2] ?? '',
                'mark'              => $row[3] ?? 0,
                'option1'           => $row[4] ?? '',
                'option2'           => $row[5] ?? '',
                'option3'           => $row[6] ?? '',
                'option4'           => $row[7] ?? '',
                'correct'           => $row[8] ?? '',
                'date'              => $row[9] ?? now()->format('Y-m-d'),
                'time'              => $row[10] ?? now()->format('H:i:s'),
                'status'            => $row[11] ?? 1,

            ]);
        }

        return redirect()->back()
            ->with('success', 'Questions Imported Successfully');
    }
}
