<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Fee;
use App\Models\Student;
use App\Models\Centre;

class StudentFeeReportController extends Controller
{
    public function index(Request $request, $centerId)
    {

        $center = Centre::findOrFail($centerId);

        $query = Fee::with('student')
            ->where('aid', $centerId)
            ->orderBy('date', 'desc');

        if (
            $request->filled('start_date') &&
            $request->filled('end_date')
        ) {
            $query->whereBetween('date', [
                $request->start_date,
                $request->end_date
            ]);
        }

        $fees = $query->paginate(10);

        $totalFees = Student::where('uid', $centerId)
            ->sum('fees');


        $totalPaid = Fee::where('aid', $centerId)
            ->sum('amount');


        $totalDue = $totalFees - $totalPaid;

        return view('admin.studentfee-report', compact('fees', 'center', 'totalFees', 'totalPaid', 'totalDue', 'centerId'));
    }
}
