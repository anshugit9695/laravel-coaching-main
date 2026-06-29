<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Staff;
use App\Models\Roll;
use App\Models\StaffAttendance;
use Illuminate\Support\Facades\DB;


class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $rolls = Roll::all();

        $query = Staff::where('uid', 0);

        // SEARCH
        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('name', 'like', "%$search%")
                    ->orWhere('father', 'like', "%$search%")
                    ->orWhere('phone', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%")
                    ->orWhere('dob', 'like', "%$search%")
                    ->orWhere('address', 'like', "%$search%");
            });
        }

        $staffs = $query->orderBy('id', 'desc')->paginate(10);

        return view('admin.employee', compact('staffs', 'rolls'));
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'joining_date' => 'required',
            'roll_id' => 'required',
            'name' => 'required',
            'gender' => 'required',
            'mother' => 'required',
            'father' => 'required',
            'email' => 'required|email|unique:staff,email',
            'dob' => 'required',
            'address' => 'required',
            'mobile' => 'required',
            'qualification' => 'required',
            'id_proof' => 'required',
            'id_number' => 'required',
            'post' => 'required',
            'salary' => 'required',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:1024',
        ]);

        // IMAGE UPLOAD
        $imageName = null;

        if ($request->hasFile('image')) {

            $image = $request->file('image');

            $imageName = time() . '.' . $image->getClientOriginalExtension();

            $image->move(public_path('upload'), $imageName);
        }

        Staff::create([

            'image' => 'upload/' . $imageName,
            'roll_id' => $request->roll_id,
            'name' => $request->name,
            'gender' => $request->gender,
            'qualification' => $request->qualification,
            'id_proof' => $request->id_proof,
            'id_number' => $request->id_number,
            'mother' => $request->mother,
            'father' => $request->father,
            'phone' => $request->mobile,
            'email' => $request->email,
            'dob' => $request->dob,
            'address' => $request->address,
            'joining_date' => $request->joining_date,
            'uid' => 0,
            'salary' => $request->salary,
            'post' => $request->post,
        ]);

        return redirect()
            ->route('employee.index')
            ->with('success', 'Employee Added Successfully');
    }

    // DELETE
    public function destroy($id)
    {
        $staff = Staff::findOrFail($id);

        $staff->delete();

        return redirect()
            ->route('employee.index')
            ->with('success', 'Employee Deleted Successfully');
    }

    public function idCard($id)
    {

        // STAFF DATA
        $staff = Staff::findOrFail($id);

        // ELEMENT TABLE DATA
        $elements = DB::table('element')->get();

        $element = [];
        $element2 = [];

        foreach ($elements as $item) {

            if ($item->type == 'file') {

                $element2[$item->name] = $item->value;
            } else {

                $element[$item->name] = $item->value;
            }
        }

        return view('admin.employee-idcard', compact('staff', 'element', 'element2'));
    }

    public function report(Request $request, $id)
    {
        $staff = Staff::findOrFail($id);

        $query = StaffAttendance::whereRaw("FIND_IN_SET(?, present)", [$id]);

        // Date Filter
        if ($request->filled('date') && $request->filled('date2')) {

            $query->whereBetween('date', [
                $request->date,
                $request->date2
            ]);
        }

        $reports = $query->paginate(20);

        return view('admin.staff-report', compact(
            'staff',
            'reports'
        ));
    }

    public function delete($id)
    {
        StaffAttendance::findOrFail($id)->delete();

        return back()->with('success', 'Attendance deleted successfully');
    }
}
