<?php

namespace App\Http\Controllers\Centre;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;
use Illuminate\Support\Facades\App;
use App\Models\Instalment;
use App\Models\Fee;

class InstalmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with('courseData')
            ->where('uid', Auth::guard('centre')->id())
            ->where('status', 1)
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

        return view('centre.instalments', compact('students'));
    }

    public function create($id)
    {
        $student = Student::with('courseData')
            ->where('uid', Auth::guard('centre')->id())
            ->findOrFail($id);

        return view('centre.instalments.add', compact('student'));
    }

    public function show($id)
    {
        $student = Student::with('courseData')
            ->where('uid', Auth::guard('centre')->id())
            ->findOrFail($id);

        $instalments = Instalment::where('stu_id', $id)
            ->where('cid', Auth::guard('centre')->id())
            ->orderBy('date')
            ->get();

        $paidAmount = (float) Fee::where('sid', $id)->sum('amount');

        $courseFee = (float) preg_replace(
            '/[^0-9.]/',
            '',
            $student->fees ?? 0
        );

        $discount = (float) ($student->discount ?? 0);

        $dueAmount = $courseFee - $discount - $paidAmount;

        return view(
            'centre.instalments_show',
            compact(
                'student',
                'instalments',
                'paidAmount',
                'courseFee',
                'discount',
                'dueAmount'
            )
        );
    }
    public function store(Request $request, $id)
    {
        $request->validate([
            'date'   => 'required|date',
            'amount' => 'required|numeric|min:1',
        ]);

        // dd($request->all(), $id);

        $instalments = Instalment::create([
            'stu_id' => $id,
            'cid'    => Auth::guard('centre')->id(),
            'date'   => $request->date,
            'amount' => $request->amount,
            'remark' => null,
        ]);

        // dd($instalments);

        return back()->with('success', 'Instalment Added Successfully');
    }

    public function pay(Request $request, $id)
    {
        $request->validate([
            'inst_id' => 'required|exists:instalment,id',
            'date'    => 'required',
            'amount'  => 'required|numeric',
        ]);

        // Check already paid or not
        $alreadyPaid = Fee::where('inst_id', $request->inst_id)
            ->where('sid', $id)
            ->first();

        if ($alreadyPaid) {
            return back()->with('error', 'This instalment is already paid.');
        }

        Fee::create([
            'inst_id' => $request->inst_id,
            'date'    => $request->date,
            'amount'  => $request->amount,
            'aid'     => Auth::guard('centre')->id(),
            'sid'     => $id,
        ]);

        return back()->with('success', 'Fee Paid Successfully');
    }

    public function dueList(Request $request)
    {
        $query = Instalment::with('student')
            ->where('cid', Auth::guard('centre')->id())
            ->whereDoesntHave('fee');

        // Date Filter
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date', [
                $request->start_date,
                $request->end_date
            ]);
        }

        // Student Name Search
        if ($request->filled('search')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->where('status', 1);
            });
        } else {
            $query->whereHas('student', function ($q) {
                $q->where('status', 1);
            });
        }

        $instalments = $query
            ->orderByDesc('id')
            ->get();

        return view('centre.due_list', compact('instalments'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'date'   => 'required|date',
            'amount' => 'required|numeric|min:1',
            'remark' => 'nullable|string',
        ]);

        $instalment = Instalment::where('id', $id)
            ->where('cid', Auth::guard('centre')->id())
            ->firstOrFail();

        $instalment->update([
            'date'   => $request->date,
            'amount' => $request->amount,
            'remark' => $request->remark,
        ]);

        return back()->with('success', 'Instalment Updated Successfully');
    }

    public function destroy($id)
    {
        $instalment = Instalment::where('id', $id)
            ->where('cid', Auth::guard('centre')->id())
            ->firstOrFail();

        $instalment->delete();

        return back()->with('success', 'Instalment Deleted Successfully');
    }
}
