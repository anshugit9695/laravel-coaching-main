<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Staff;
use App\Models\StaffAttendance;

class StaffAttendanceController extends Controller
{
    public function create()
    {
        $staffs = Staff::where('uid', 0)
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.staff-attendance', compact('staffs'));
    }

    // Save Attendance
    public function store(Request $request)
    {
        // Check Attendance Already Exists
        $check = StaffAttendance::where(
            'date',
            $request->date
        )->count();

        if ($check > 0) {

            return back()->with(
                'error',
                'Attendance of date ' . $request->date . ' is already done!'
            );
        }

        // Present Staff IDs
        $present = implode(',', $request->atd);

        // First Selected Staff ID
        $stf_id = $request->atd[0];

        // Save Attendance
        $attendance = new StaffAttendance();

        $attendance->date = $request->date;

        $attendance->present = $present;

        // Required DB Fields
        $attendance->absent = '';

        $attendance->leaves = '';

        // Single Staff ID
        $attendance->stf_id = $stf_id;

        $attendance->save();

        return redirect()
            ->route('admin.staff.attendance')
            ->with(
                'success',
                'Attendance Added Successfully'
            );
    }
}
