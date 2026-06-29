<?php

namespace App\Http\Controllers\Centre;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Citting;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;

class SeatingPlanController extends Controller
{
    public function index()
    {
        $centerId = Auth::guard('centre')->id();
        $cittings = Citting::where('center_id', $centerId)->get();
        // Fetch active students belonging to this center to populate PC dropdowns
        $students = Student::where('uid', $centerId)->where('status', 1)->orderBy('name')->get();

        return view('centre.seating_plan', compact('cittings', 'students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'time' => 'required|string',
        ]);

        $data = $request->except('_token');
        $data['center_id'] = Auth::guard('centre')->id();

        Citting::create($data);

        return redirect()->route('centre.seating-plan.index')->with('success', 'Seating plan added successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'time' => 'required|string',
        ]);

        $citting = Citting::findOrFail($id);
        
        if ($citting->center_id != Auth::guard('centre')->id()) {
            abort(403, 'Unauthorized action.');
        }

        $data = $request->except(['_token', '_method']);
        $citting->update($data);

        return redirect()->route('centre.seating-plan.index')->with('success', 'Seating plan updated successfully.');
    }

    public function destroy($id)
    {
        $citting = Citting::findOrFail($id);

        if ($citting->center_id != Auth::guard('centre')->id()) {
            abort(403, 'Unauthorized action.');
        }

        $citting->delete();

        return redirect()->route('centre.seating-plan.index')->with('success', 'Seating plan deleted successfully.');
    }
}
