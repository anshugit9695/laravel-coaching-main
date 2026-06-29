@extends('admin.master')

@section('content')
    <div class="row">

        <div class="col-xl-12 col-lg-12">

            <div class="card">

                <div class="card-header">
                    <h4 class="card-title">
                        Student Registration
                    </h4>
                </div>

                <div class="card-body">

                    <!-- FORM -->
                    <form action="{{ route('admin.students.store') }}" method="POST" enctype="multipart/form-data">

                        @csrf

                        <div class="row">

                            <!-- LEFT SIDE -->
                            <div class="col-lg-9">

                                <div class="row">

                                    <!-- Name -->
                                    <div class="col-lg-12 mb-3">

                                        <label>Name</label>

                                        <input type="text" name="name" class="form-control">

                                    </div>

                                    <!-- ID Proof -->
                                    <div class="col-lg-4 mb-3">

                                        <label>Id Proof</label>

                                        <select name="id_proof" class="form-control">

                                            <option value="Aadhar Card">
                                                Aadhar Card
                                            </option>

                                            <option value="PAN Card">
                                                PAN Card
                                            </option>

                                        </select>

                                    </div>

                                    <!-- Aadhaar -->
                                    <div class="col-lg-4 mb-3">

                                        <label>Aadhaar No.</label>

                                        <input type="text" name="aadhar_no" class="form-control">

                                    </div>

                                    <!-- DOB -->
                                    <div class="col-lg-4 mb-3">

                                        <label>Date of Birth</label>

                                        <input type="date" name="dob" class="form-control">

                                    </div>

                                    <!-- Guardian -->
                                    <div class="col-lg-4 mb-3">

                                        <label>Guardian Type</label>

                                        <select name="guardian_type" class="form-control">

                                            <option value="Father">
                                                Father
                                            </option>

                                            <option value="Mother">
                                                Mother
                                            </option>

                                        </select>

                                    </div>

                                    <!-- Guardian Name -->
                                    <div class="col-lg-8 mb-3">

                                        <label>Guardian's Name</label>

                                        <input type="text" name="guardian_name" class="form-control">

                                    </div>

                                    <!-- Mother Name -->
                                    <div class="col-lg-9 mb-3">

                                        <label>Mother's Name</label>

                                        <input type="text" name="mother_name" class="form-control">

                                    </div>

                                    <!-- Gender -->
                                    <div class="col-lg-3 mb-3">

                                        <label>Gender</label>

                                        <select name="gender" class="form-control">

                                            <option value="Male">
                                                Male
                                            </option>

                                            <option value="Female">
                                                Female
                                            </option>

                                        </select>

                                    </div>

                                    <!-- Communication -->
                                    <div class="col-lg-12 mt-2">

                                        <h6 class="text-danger">
                                            Communication Details
                                        </h6>

                                    </div>

                                    <!-- Address -->
                                    <div class="col-lg-8 mb-3">

                                        <label>Address</label>

                                        <input type="text" name="address" class="form-control">

                                    </div>

                                    <!-- Mobile -->
                                    <div class="col-lg-4 mb-3">

                                        <label>Mobile No.</label>

                                        <input type="text" name="mobile" class="form-control">

                                    </div>

                                    <!-- Guardian Mobile -->
                                    <div class="col-lg-6 mb-3">

                                        <label>Guardian Mobile No.</label>

                                        <input type="text" name="guardian_mobile" class="form-control">

                                    </div>

                                    <!-- Education -->
                                    <div class="col-lg-12 mt-2">

                                        <h6 class="text-danger">
                                            Education Details
                                        </h6>

                                    </div>

                                    <!-- Qualification -->
                                    <div class="col-lg-8 mb-3">

                                        <label>Qualification</label>

                                        <input type="text" name="qualification" class="form-control">

                                    </div>

                                    <!-- Session -->
                                    <div class="col-lg-4 mb-3">

                                        <label>Session</label>

                                        <input type="text" name="session" class="form-control">

                                    </div>

                                    <!-- Registration -->
                                    <div class="col-lg-12 mt-2">

                                        <h6 class="text-danger">
                                            Registration Details
                                        </h6>

                                    </div>

                                    <!-- Course -->
                                    <div class="col-lg-4 mb-3">

                                        <label>Course Name</label>

                                        <select name="course" class="form-control">

                                            <option value="">
                                                Select Course
                                            </option>

                                            @foreach ($courses as $course)
                                                <option value="{{ $course->id }}">

                                                    {{ $course->course_name }}

                                                </option>
                                            @endforeach

                                        </select>

                                    </div>

                                    <!-- Center -->
                                    <div class="col-lg-4 mb-3">

                                        <label>Center</label>

                                        <select name="centre_id" class="form-control">

                                            <option value="">
                                                Select Center
                                            </option>

                                            @foreach ($centres as $centre)
                                                <option value="{{ $centre->id }}">

                                                    {{ $centre->name }}

                                                </option>
                                            @endforeach

                                        </select>

                                    </div>

                                    <!-- Joining Date -->
                                    <div class="col-lg-4 mb-3">

                                        <label>Joining Date</label>

                                        <input type="date" name="joining_date" class="form-control">

                                    </div>

                                    <!-- Username -->
                                    <div class="col-lg-6 mb-3">

                                        <label>Username/Email</label>

                                        <input type="text" name="email" class="form-control">

                                    </div>

                                    <!-- Password -->
                                    <div class="col-lg-6 mb-3">

                                        <label>Password</label>

                                        <input type="password" name="password" class="form-control">

                                    </div>

                                    <!-- Upload ID -->
                                    <div class="col-lg-6 mb-3">

                                        <label>Upload Id</label>

                                        <input type="file" name="upload_id" class="form-control">

                                    </div>

                                    <!-- Educational Proof -->
                                    <div class="col-lg-6 mb-3">

                                        <label>Educational Proof</label>

                                        <input type="file" name="educational_proof" class="form-control">

                                    </div>

                                    <!-- Remark -->
                                    <div class="col-lg-12 mb-3">

                                        <label>Remark</label>

                                        <textarea name="remark" class="form-control" rows="3"></textarea>

                                    </div>

                                </div>

                            </div>

                            <!-- RIGHT SIDE IMAGE -->
                            <div class="col-lg-3">

                                <label>Your Image</label>

                                <div class="border p-3 text-center mb-2" style="height:200px;">

                                    Preview

                                </div>

                                <input type="file" name="image" class="form-control">

                            </div>

                        </div>

                        <!-- Submit -->
                        <div class="mt-3 text-end">

                            <button type="submit" class="btn btn-primary">

                                Submit

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

    <!-- STUDENTS TABLE -->
    <div class="row">

        <div class="col-xl-12">

            <!-- SEARCH -->
            <div class="d-flex justify-content-between align-items-center mb-3">

                <div style="width:300px;">

                    <label class="fw-bold">
                        Search Here !!
                    </label>

                    <input type="text" class="form-control" placeholder="Search Student Name">

                </div>

                <button class="btn btn-success mt-4">
                    Search
                </button>

            </div>

            <!-- TITLE -->
            <div class="d-flex justify-content-between align-items-center mb-2">

                <h3>
                    Students
                </h3>

                <a href="{{ route('admin.students.export') }}" class="btn btn-warning text-white">

                    <i class="fas fa-download"></i>
                    Export

                </a>

            </div>

            <!-- TABLE -->
            <div class="card">

                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table align-middle table-hover mb-0">

                            <thead class="bg-light">

                                <tr>

                                    <th>S.No.</th>
                                    <th>Roll</th>
                                    <th>Reg.</th>
                                    <th>Name</th>
                                    <th>Course</th>
                                    <th>Mobile</th>
                                    <th>Status</th>
                                    <th>Action</th>

                                </tr>

                            </thead>

                            <tbody>

                                @forelse($students as $key => $student)
                                    <tr>

                                        <!-- S.NO -->
                                        <td>
                                            {{ $students->firstItem() + $key }}
                                        </td>

                                        <!-- ROLL -->
                                        <td>

                                            SKIITM00{{ str_pad($student->stu_id, 3, '0', STR_PAD_LEFT) }}

                                        </td>

                                        <!-- REG -->
                                        <td>

                                            REG202500{{ str_pad($student->stu_id, 3, '0', STR_PAD_LEFT) }}

                                        </td>

                                        <!-- NAME -->
                                        <td>

                                            <div class="d-flex align-items-center gap-2">

                                                <img src="{{ $student->image ? asset($student->image) : 'https://via.placeholder.com/40' }}"
                                                    class="rounded" width="40" height="40">

                                                <span>
                                                    {{ $student->name }}
                                                </span>

                                            </div>

                                        </td>

                                        <!-- COURSE -->
                                        <td>

                                            {{ $student->courseData->course_name ?? 'N/A' }}

                                        </td>

                                        <!-- MOBILE -->
                                        <td>
                                            {{ $student->mobile ?? 'N/A' }}
                                        </td>

                                        <!-- STATUS -->
                                        <td>

                                            @if ($student->status == 1)
                                                <span class="badge bg-success">
                                                    Active
                                                </span>
                                            @else
                                                <span class="badge bg-danger">
                                                    Inactive
                                                </span>
                                            @endif

                                        </td>

                                        <!-- ACTION -->
                                        <td>

                                            <div class="d-flex gap-2">

                                                <a href="#!" class="btn btn-soft-primary btn-sm">

                                                    <iconify-icon icon="solar:pen-2-broken" class="align-middle fs-18">
                                                    </iconify-icon>

                                                </a>

                                                <a href="{{ route('admin.students.delete', $student->stu_id) }}"
                                                    class="btn btn-soft-danger btn-sm"
                                                    onclick="return confirm('Are you sure want to delete this student?')">

                                                    <iconify-icon icon="solar:trash-bin-minimalistic-2-broken"
                                                        class="align-middle fs-18">

                                                    </iconify-icon>

                                                </a>

                                            </div>

                                            <button class="btn btn-sm btn-warning mt-1 text-white">

                                                Create Admitcard

                                            </button>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="8" class="text-center text-danger py-4">

                                            No Students Found

                                        </td>

                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

            <!-- PAGINATION -->
            <div class="d-flex justify-content-end mt-3">

                {{ $students->links() }}

            </div>

        </div>

    </div>
@endsection
