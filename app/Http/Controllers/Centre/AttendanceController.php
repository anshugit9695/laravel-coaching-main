<?php

namespace App\Http\Controllers\Centre;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;
use Illuminate\Support\Facades\App;
use App\Models\Instalment;
use App\Models\Fee;
use App\Models\Attendance;
use Carbon\Carbon;


class AttendanceController extends Controller
{
    public function create()
    {
        $students = Student::where('uid', Auth::guard('centre')->id())
            ->where('certificate', '!=', 2)
            ->where('direct', '!=', 2)
            ->where('status', 1)
            ->orderByDesc('stu_id')
            ->get();

        return view('centre.attendance_create', compact('students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
        ]);

        $exists = Attendance::where('date', $request->date)
            ->where('aid', Auth::guard('centre')->id())
            ->exists();

        if ($exists) {
            return back()->with('error', 'Attendance already exists for this date');
        }

        Attendance::create([
            'date'    => $request->date,
            'present' => implode(',', $request->atd ?? []),
            'aid'     => Auth::guard('centre')->id(),
        ]);

        return back()->with('success', 'Attendance Saved Successfully');
    }

    public function report(Request $request)
    {
        $centreId = Auth::guard('centre')->id();

        $students = Student::where('uid', $centreId)
            ->where('status', 1)
            ->where('certificate', '!=', 2)
            ->where('direct', '!=', 2)
            ->orderBy('stu_id', 'desc')
            ->get();

        $attendanceData = [];

        // Date Range Report
        if ($request->filled('date_first') && $request->filled('date_second')) {

            $startDate = Carbon::parse($request->date_first);
            $endDate = Carbon::parse($request->date_second);

            $dates = [];

            while ($startDate <= $endDate) {
                $dates[] = $startDate->format('Y-m-d');
                $startDate->addDay();
            }

            foreach ($students as $student) {

                foreach ($dates as $date) {

                    $attendance = Attendance::where('aid', $centreId)
                        ->where('date', $date)
                        ->first();

                    $presentIds = [];

                    if ($attendance && $attendance->present) {
                        $presentIds = explode(',', $attendance->present);
                    }

                    $attendanceData[$student->stu_id][$date] =
                        in_array($student->stu_id, $presentIds);
                }
            }
        }

        // Single Date Search
        $singleAttendance = [];

        if ($request->filled('single_date')) {

            $attendance = Attendance::where('aid', $centreId)
                ->where('date', $request->single_date)
                ->first();

            $presentIds = [];

            if ($attendance && $attendance->present) {
                $presentIds = explode(',', $attendance->present);
            }

            foreach ($students as $student) {

                $singleAttendance[$student->stu_id] =
                    in_array($student->stu_id, $presentIds);
            }
        }

        return view('centre.attendance_report', compact('students', 'attendanceData', 'singleAttendance'));
    }
}
