<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StudentPanelController extends Controller
{
    public function profile()
    {
        return view('student.profile');
    }

    public function fees()
    {
        $student = Auth::guard('student')->user();
        
        $instalments = DB::table('instalment')
                        ->where('stu_id', $student->stu_id)
                        ->orderBy('date')
                        ->get();
                        
        $paidFees = DB::table('fees')
                        ->where('sid', $student->stu_id)
                        ->sum(DB::raw('CAST(amount AS DECIMAL(10,2))'));
        
        $paidInstalments = DB::table('fees')
                            ->where('sid', $student->stu_id)
                            ->pluck('inst_id')
                            ->toArray();

        return view('student.fees', compact('student', 'instalments', 'paidFees', 'paidInstalments'));
    }

    public function answer()
    {
        return view('student.answer');
    }

    public function attenReport(Request $request)
    {
        $student = Auth::guard('student')->user();
        
        $absentDates = [];
        $recentAttendances = DB::table('attendance')
                            ->orderBy('date', 'desc')
                            ->limit(3)
                            ->get();
                            
        foreach ($recentAttendances as $att) {
            $presentIds = explode(',', $att->present);
            if (!in_array($student->stu_id, $presentIds)) {
                $absentDates[] = $att->date;
            }
        }

        $report = [];
        
        // Only show data if search is performed
        if ($request->has('single_date') || ($request->has('date_first') && $request->has('date_second'))) {
            $query = DB::table('attendance');
            
            if ($request->has('single_date') && $request->single_date) {
                $query->where('date', $request->single_date);
            } elseif ($request->has('date_first') && $request->has('date_second') && $request->date_first && $request->date_second) {
                $query->whereBetween('date', [$request->date_first, $request->date_second]);
            }
            
            $attendanceRecords = $query->orderBy('date', 'desc')->get();
            
            foreach ($attendanceRecords as $att) {
                $status = 'Absent';
                $color = '#f87171';
                $badgeClass = 'bg-danger';

                $presentIds = explode(',', $att->present);
                if (in_array($student->stu_id, $presentIds)) {
                    $status = 'Present';
                    $color = '#4ade80';
                    $badgeClass = 'bg-success';
                }
                
                // If user wants ONLY present data? "only persiant data show hoga"
                // Let's assume they want both Present and Absent, but ONLY for actual class dates.
                
                $report[] = [
                    'date' => $att->date,
                    'status' => $status,
                    'color' => $color,
                    'badgeClass' => $badgeClass
                ];
            }
        }

        return view('student.atten_report', compact('student', 'absentDates', 'report', 'request'));
    }

    public function admitcard()
    {
        $student = Auth::guard('student')->user();
        $admitCards = DB::table('admitcard')->where('stu_id', $student->stu_id)->get();
        return view('student.admitcard-list', compact('student', 'admitCards'));
    }

    public function notice(Request $request)
    {
        $query = DB::table('series')->where('type', 'notice');

        if ($request->has('search') && $request->search) {
            $query->where('body', 'like', '%' . $request->search . '%');
        }

        if ($request->has('start_date') && $request->has('end_date') && $request->start_date && $request->end_date) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }

        $notices = $query->orderBy('date', 'desc')->paginate(20);

        return view('student.notice', compact('notices', 'request'));
    }

    public function noticeDetail($id)
    {
        $notice = DB::table('series')->where('id', $id)->first();
        if (!$notice) {
            abort(404);
        }
        return view('student.notice_detail', compact('notice'));
    }

    public function onlinePracticeTest()
    {
        return view('student.onlinepracticetest');
    }

    public function onlineTest()
    {
        return view('student.onlinetest');
    }

    public function notes()
    {
        $student = Auth::guard('student')->user();
        
        $pdfNotes = DB::table('category2_students')
            ->whereRaw("FIND_IN_SET(?, student_ids)", [$student->stu_id])
            ->join('category2', 'category2.id', '=', 'category2_students.category2_id')
            ->select('category2.*')
            ->orderBy('category2_students.id', 'desc')
            ->get();

        return view('student.notes', compact('pdfNotes'));
    }

    public function videoContent()
    {
        $student = Auth::guard('student')->user();
        
        $videos = DB::table('category3_students')
            ->whereRaw("FIND_IN_SET(?, student_ids)", [$student->stu_id])
            ->join('category3', 'category3.id', '=', 'category3_students.category3_id')
            ->select('category3.*')
            ->orderBy('category3_students.id', 'desc')
            ->get();

        return view('student.video-content', compact('videos'));
    }
}
