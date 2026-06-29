<?php

namespace App\Http\Controllers\Centre;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Batch;
use App\Models\Staff;
use App\Models\Enquiry;
use App\Models\Expense;
use App\Models\Result;
use App\Models\Fee;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $centreId = Auth::guard('centre')->id();

        $totalStudents = Student::where('uid', $centreId)
            ->where('status', 1)
            ->count();

        $passedStudents = Student::where('uid', $centreId)
            ->where('certificate', 2)
            ->count();

        $batchCount = Batch::where('uid', $centreId)->count();

        $staffCount = Staff::where('uid', $centreId)->count();

        $enquiryCount = Enquiry::count();

        $manualResultCount = Result::where('cid', $centreId)
            ->distinct('sid')
            ->count('sid');

        $expenseAmount = Expense::where('uid', $centreId)
            ->sum('amount');

        $feeCollection = Fee::where('aid', $centreId)
            ->sum('amount');

        // dd($totalStudents, $passedStudents, $batchCount, $staffCount, $enquiryCount, $manualResultCount, $expenseAmount, $feeCollection);

        return view('centre.dashboard', compact(
            'totalStudents',
            'passedStudents',
            'batchCount',
            'staffCount',
            'enquiryCount',
            'manualResultCount',
            'expenseAmount',
            'feeCollection'
        ));
    }
}
