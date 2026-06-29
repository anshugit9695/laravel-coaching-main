<?php

namespace App\Http\Controllers\Centre;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;



class IdCardController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::where('uid', Auth::id())
            ->where('status', '!=', 0)
            ->where('certificate', '!=', 2)
            ->where('direct', '!=', 2);

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('dob', 'like', "%{$search}%")
                    ->orWhere('roll', 'like', "%{$search}%");
            });
        }

        $students = $query
            ->orderBy('stu_id', 'desc')
            ->paginate(50);

        return view('centre.idcard', compact('students'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'atd' => 'required|array|min:1',
        ]);

        // Logged in Centre
        $centre = Auth::guard('centre')->user();

        $students = Student::with([
            'courseData',
            'centreData'
        ])
            ->whereIn('stu_id', $request->atd)
            ->where('uid', $centre->id)
            ->get();

        $element = (object) \DB::table('element')
            ->pluck('value', 'name')
            ->toArray();

        return view('centre.idcard_print', compact(
            'students',
            'centre',
            'element'
        ));
    }
}
