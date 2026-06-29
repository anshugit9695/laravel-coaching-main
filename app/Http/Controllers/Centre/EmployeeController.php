<?php

namespace App\Http\Controllers\Centre;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Staff;
use App\Models\Role;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $roles = Role::all();

        $query = Staff::where('uid', Auth::guard('centre')->id());

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('father', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('dob', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        $employees = $query->orderBy('id', 'desc')->paginate(20);

        return view('centre.employee_index', compact('employees', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'roll_id' => 'required',
            'name' => 'required',
            'email' => 'required|email|unique:staff,email',
            'phone' => 'required',
            'image' => 'required|image',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')
                ->store('staff', 'public');
        }

        Staff::create([
            'roll_id' => $request->roll_id,
            'name' => $request->name,
            'gender' => $request->gender,
            'qualification' => $request->qualification,
            'id_proof' => $request->id_proof,
            'id_number' => $request->id_number,
            'mother' => $request->mother,
            'father' => $request->father,
            'phone' => $request->phone,
            'email' => $request->email,
            'dob' => $request->dob,
            'address' => $request->address,
            'joining_date' => $request->joining_date,
            'salary' => $request->salary,
            'post' => $request->post,
            'uid' => Auth::guard('centre')->id(),
            'image' => $imagePath,
            'remark' => '',
            'subject' => '',
            'status' => 1,
        ]);

        return redirect()
            ->route('centre.employee.index')
            ->with('success', 'Employee Added Successfully');
    }

    public function destroy($id)
    {
        Staff::where('uid', Auth::guard('centre')->id())
            ->where('id', $id)
            ->delete();

        return back()->with('success', 'Employee Deleted Successfully');
    }
}
