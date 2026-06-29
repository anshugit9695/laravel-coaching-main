<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;
use App\Models\Centre;
use App\Models\Course;
use App\Models\Transaction;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::guard('admin')->attempt($request->only('email', 'password'))) {
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Invalid credentials');
    }

    public function dashboard()
    {
        $totalStudents = Student::count();

        $passedStudents = Student::where('status', 1)->count();

        $totalCentres = Centre::count();

        $totalCourses = Course::count();

        $transactionAmount = Transaction::sum('amount');

        return view('admin.dashboard', compact(
            'totalStudents',
            'passedStudents',
            'totalCentres',
            'totalCourses',
            'transactionAmount',
        ));
    }

    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }
}
