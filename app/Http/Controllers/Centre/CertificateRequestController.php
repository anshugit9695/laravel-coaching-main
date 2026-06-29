<?php

namespace App\Http\Controllers\Centre;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;

class CertificateRequestController extends Controller
{
    public function index()
    {
        $students = Student::with(['courseData', 'batch'])
            ->where('certificate', 1)
            ->where('uid', Auth::guard('centre')->id())
            ->orderBy('stu_id', 'desc')
            ->get();

        return view('centre.marksheet_request', compact('students'));
    }
    public function certificateRequest()
    {
        $students = Student::with(['courseData', 'batch'])
            ->where('uid', Auth::guard('centre')->id())
            ->where('direct', 1)
            ->orderBy('stu_id', 'desc')
            ->get();

        return view('centre.certificate_request', compact('students'));
    }
}
