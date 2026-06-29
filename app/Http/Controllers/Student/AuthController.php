<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('student.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'roll_number' => 'required',
            'dob' => 'required|date'
        ]);

        // Extract numeric ID from roll number (e.g. SKIITM0013 -> 13)
        $numericId = (int) preg_replace('/[^0-9]/', '', $request->roll_number);

        $student = Student::where('stu_id', $numericId)
            ->where('dob', $request->dob)
            ->first();

        if ($student) {
            Auth::guard('student')->login($student);
            return redirect()->route('student.dashboard');
        }

        return back()->with('error', 'Invalid Roll Number or DOB');
    }

    public function dashboard()
    {
        return view('student.dashboard');
    }

    public function logout()
    {
        Auth::guard('student')->logout();
        return redirect()->route('student.login');
    }
}
