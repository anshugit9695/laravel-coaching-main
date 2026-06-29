<?php

namespace App\Http\Controllers\Admin;

use App\Exports\StudentsExport;
use App\Http\Controllers\Controller;
use App\Models\centre;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Facades\Excel;

class StudentController extends Controller
{
    public function students(Request $request)
    {
        $query = Student::query();

        // Search Filter
        if ($request->search) {

            $query->where('name', 'LIKE', '%'.$request->search.'%')
                ->orWhere('mobile', 'LIKE', '%'.$request->search.'%')
                ->orWhere('roll', 'LIKE', '%'.$request->search.'%');
        }

        // No created_at / updated_at used
        $students = $query->orderBy('stu_id', 'DESC')->paginate(10);

        return view('admin.all-student', compact('students'));
    }

    public function passedStudent(Request $request)
    {
        $query = Student::query();

        // Only Passed Students
        $query->where('status', 1);

        // Search Filter
        if ($request->search) {

            $query->where(function ($q) use ($request) {

                $q->where('name', 'LIKE', '%'.$request->search.'%')
                    ->orWhere('mobile', 'LIKE', '%'.$request->search.'%')
                    ->orWhere('roll', 'LIKE', '%'.$request->search.'%');
            });
        }

        // Pagination
        $students = $query->orderBy('stu_id', 'DESC')->paginate(10);

        return view('admin.passout-student', compact('students'));
    }

    public function centreStudents($id)
    {

        // Get Centre
        $centre = centre::findOrFail($id);

        // Get Only This Centre Students
        // $students = Student::where('uid', $id)
        //     ->orderBy('stu_id', 'DESC')
        //     ->paginate(10);

        $students = Student::with('courseData')
            ->where('uid', $id)
            ->orderBy('stu_id', 'DESC')
            ->paginate(10);

        return view('admin.centerwise_stu', compact(
            'students',
            'centre'
        ));
    }

    public function StudentForm()
    {
        // Get All Courses
        $courses = Course::all();

        // Get All Centres
        $centres = centre::all();
        // Get All Students
        $students = Student::with('courseData')
            ->orderBy('stu_id', 'DESC')
            ->paginate(10);

        $batches = DB::table('batch')->get();

        // Send Data on Blade
        return view('admin.student', compact(
            'courses',
            'centres',
            'students',
            'batches'
        ));
    }

    public function storeStudent(Request $request)
    {
        // Validation
        $request->validate([

            'name' => 'required|string|max:255',
            'id_proof' => 'required',
            'aadhar_no' => 'required|unique:students,aadhar_no',
            'dob' => 'required',
            'guardian_type' => 'required',
            'guardian_name' => 'required',
            'mother_name' => 'required',
            'gender' => 'required',
            'address' => 'required',
            'mobile' => 'required|unique:students,mobile',
            'guardian_mobile' => 'required',
            'qualification' => 'required',
            'session' => 'required',
            'course' => 'required',
            'centre_id' => 'required',
            'joining_date' => 'required',
            'email' => 'required|email|unique:students,email',
            'password' => 'required|min:6',
            'remark' => 'nullable',

            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'upload_id' => 'nullable|file',
            'educational_proof' => 'nullable|file',

        ]);

        // IMAGE UPLOAD
        $imagePath = null;

        if ($request->hasFile('image')) {

            $file = $request->file('image');

            $filename = time().'_'.$file->getClientOriginalName();

            $file->move(public_path('upload'), $filename);

            $imagePath = 'upload/'.$filename;
        }

        // ID PROOF UPLOAD
        $uploadIdPath = null;

        if ($request->hasFile('upload_id')) {

            $file = $request->file('upload_id');

            $filename = time().'_id_'.$file->getClientOriginalName();

            $file->move(public_path('upload'), $filename);

            $uploadIdPath = 'upload/'.$filename;
        }

        // EDUCATIONAL PROOF
        $educationProof = null;

        if ($request->hasFile('educational_proof')) {

            $file = $request->file('educational_proof');

            $filename = time().'_edu_'.$file->getClientOriginalName();

            $file->move(public_path('upload'), $filename);

            $educationProof = 'upload/'.$filename;
        }

        // INSERT STUDENT
        Student::create([

            'name' => $request->name,
            'id_proof' => $request->id_proof,
            'aadhar_no' => $request->aadhar_no,
            'dob' => $request->dob,
            'guardian_type' => $request->guardian_type,
            'guardian_name' => $request->guardian_name,
            'mother_name' => $request->mother_name,
            'gender' => $request->gender,
            'address' => $request->address,
            'mobile' => $request->mobile,
            'guardian_mobile' => $request->guardian_mobile,
            'qualification' => $request->qualification,
            'session' => $request->session,
            'course' => $request->course,
            'centre_id' => $request->centre_id,
            'joining_date' => $request->joining_date,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'remark' => $request->remark,
            'image' => $imagePath,
            'upload_id' => $uploadIdPath,
            'educational_proof' => $educationProof,
            'status' => 1,

        ]);

        return redirect()->back()
            ->with('success', 'Student Added Successfully');
    }

    public function deleteStudent($stu_id)
    {
        $student = Student::findOrFail($stu_id);

        // Delete Image
        if ($student->image && file_exists(public_path($student->image))) {

            unlink(public_path($student->image));
        }

        // Delete Student
        $student->delete();

        return redirect()->back()
            ->with('success', 'Student Deleted Successfully');
    }

    public function exportStudents()
    {
        return Excel::download(
            new StudentsExport,
            'students.xlsx'
        );
    }

    public function inactiveStudents()
    {
        $students = Student::with('courseData')
            ->where('status', 0)
            ->orderBy('stu_id', 'DESC')
            ->get();

        return view('admin.in-active-student', compact('students'));
    }

    // public function delete($id)
    // {
    //     Student::where('stu_id', $id)->delete();

    //     return redirect()->route('admin.students.inactive');
    // }

    public function changeStatus(Request $request)
    {
        $student = Student::where('stu_id', $request->stu_id)->first();

        if ($student) {

            $student->status = $student->status == 1 ? 0 : 1;
            $student->save();

            return $student->status == 1 ? 'Active' : 'Inactive';
        }

        return 'Student Not Found';
    }

    public function showStudentDetails($stu_id)
    {
        $student = Student::findOrFail($stu_id);

        return view('admin.student-details', compact('student'));
    }

    public function admitCards($student)
    {
        $student = DB::table('students')
            ->where('stu_id', $student)
            ->first();

        if (! $student) {
            abort(404);
        }

        $exams = Schema::hasTable('exams')
            ? DB::table('exams')->get()
            : collect([(object) ['id' => 1, 'name' => 'Default Exam']]);

        $admitCards = DB::table('admitcard')
            ->where('stu_id', $student->stu_id)
            ->get();

        return view('admin.admit-cards', compact('student', 'exams', 'admitCards'));
    }

    public function storeAdmitCard(Request $request, $student)
    {
        $student = DB::table('students')
            ->where('stu_id', $student)
            ->first();

        if (! $student) {
            abort(404);
        }

        $examIds = $request->input('exam_id', $request->input('exam_ids', []));

        $request->validate([
            'exam_add' => 'required',
            'center_code' => 'required',
            'session' => 'required',
            'date' => 'required|date',
            'time' => 'required',
        ]);

        DB::table('admitcard')->insert([
            'stu_id' => $student->stu_id,
            'exam_id' => ! empty($examIds) ? implode(',', (array) $examIds) : null,
            'exam_add' => $request->exam_add,
            'center_code' => $request->center_code,
            'session' => $request->session,
            'exam_date' => $request->date,
            'exam_time' => $request->time,
        ]);

        return redirect()->route('admin.students.admit-cards', $student->stu_id)
            ->with('success', 'Admit card created successfully.');
    }

    public function printAdmitCard($student, $admitCard)
    {
        $student = DB::table('students')
            ->where('stu_id', $student)
            ->first();

        if (! $student) {
            abort(404);
        }

        $admitCard = DB::table('admitcard')
            ->where('id', $admitCard)
            ->where('stu_id', $student->stu_id)
            ->first();

        if (! $admitCard) {
            abort(404);
        }

        return view('admin.print-admit-card', compact('student', 'admitCard'));
    }

    /**
     * Show the certificate requests list.
     */
    public function certificateRequests(Request $request)
    {
        $students = Student::with(['courseData', 'centreData'])
            ->where('direct', '1')
            ->orderBy('stu_id', 'DESC')
            ->paginate(15);

        $prifix = DB::table('element')->where('name', 'prifix')->value('value') ?? '';
        $regPrefix = DB::table('element')->where('name', 'registration-prifix')->value('value') ?? '';

        return view('admin.certificate-requests', compact('students', 'prifix', 'regPrefix'));
    }

    /**
     * Show edit form for a student.
     */
    public function editStudent($id)
    {
        $student = Student::findOrFail($id);
        $courses = Course::all();
        $batches = DB::table('batch')->orderBy('batch_name', 'asc')->get();
        $centres = Centre::all();
        $prifix = DB::table('element')->where('name', 'prifix')->value('value') ?? '';
        $regPrefix = DB::table('element')->where('name', 'registration-prifix')->value('value') ?? '';

        return view('admin.edit-student', compact('student', 'courses', 'batches', 'centres', 'prifix', 'regPrefix'));
    }

    /**
     * Update student details.
     */
    public function updateStudent(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'required',
            'email' => 'nullable|email',
            'pass' => 'required',
        ]);

        // Student Image Upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_stu_' . $file->getClientOriginalName();
            $file->move(public_path('upload'), $filename);
            $image = 'upload/' . $filename;
        } else {
            $image = $student->image;
        }

        // Upload ID Proof
        if ($request->hasFile('id_pic')) {
            $file = $request->file('id_pic');
            $filename = time() . '_id_' . $file->getClientOriginalName();
            $file->move(public_path('upload'), $filename);
            $idPic = 'upload/' . $filename;
        } else {
            $idPic = $student->id_pic;
        }

        // Educational Proof
        if ($request->hasFile('eduproof')) {
            $file = $request->file('eduproof');
            $filename = time() . '_edu_' . $file->getClientOriginalName();
            $file->move(public_path('upload'), $filename);
            $eduProof = 'upload/' . $filename;
        } else {
            $eduProof = $student->eduproof;
        }

        $student->update([
            'name'           => $request->name,
            'pass'           => $request->pass,
            'mdpass'         => md5($request->pass),
            'fname'          => $request->fname ?? $request->guardian,
            'mother'         => $request->mother,
            'mobile'         => $request->mobile,
            'guardianmobile' => $request->guardianmobile,
            'email'          => $request->email,
            'dob'            => $request->dob,
            'address'        => $request->address,
            'gender'         => $request->gender,
            'guardian_type'  => $request->guardian_type,
            'guardian'       => $request->guardian,
            'qualification'  => $request->qualification,
            'session'        => $request->session_year,
            'id_proof'       => $request->id_proof,
            'id_number'      => $request->id_number,
            'joining_date'   => $request->joining_date,
            'issue'          => $request->issue,
            'fees'           => $request->fees,
            'discount'       => $request->discount,
            'course'         => $request->course,
            'batch_id'       => $request->batch_id,
            'uid'            => $request->uid,
            'certificate'    => $request->certificate, // Marksheet
            'direct'         => $request->direct,      // Certificate
            'subject'        => $request->subject,
            'remark'         => $request->remark,
            'image'          => $image,
            'id_pic'         => $idPic,
            'eduproof'       => $eduProof,
            'certificate_type' => '2',
        ]);

        return redirect()
            ->back()
            ->with('success', 'Student updated successfully');
    }

    /**
     * Show the marksheet requests list.
     */
    public function marksheetRequests(Request $request)
    {
        $students = Student::with(['courseData', 'centreData'])
            ->where('certificate', '1') // Marksheet requested
            ->orderBy('stu_id', 'DESC')
            ->paginate(15);

        $prifix = DB::table('element')->where('name', 'prifix')->value('value') ?? '';
        $regPrefix = DB::table('element')->where('name', 'registration-prifix')->value('value') ?? '';

        return view('admin.marksheet-requests', compact('students', 'prifix', 'regPrefix'));
    }
}
