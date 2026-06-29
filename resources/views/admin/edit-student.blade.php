@extends('admin.master')

@section('content')
<div class="container mt-3">

    <!-- BREADCRUMB -->
    <div class="bg-body-secondary p-2 mb-3 rounded d-flex justify-content-between align-items-center">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-primary">Home</a>
            <span class="mx-2">></span>
            <a href="{{ route('admin.certificate.requests') }}" class="text-decoration-none text-primary">Certificate Requests</a>
            <span class="mx-2">></span>
            <span class="text-primary fw-semibold">Update Student</span>
        </div>
        <div>
            <a href="{{ route('admin.certificate.requests') }}" class="btn btn-secondary btn-sm">
                Back to Requests
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('admin.students.update', $student->stu_id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="card shadow-sm">
            <div class="card-header py-3">
                <h5 class="mb-0 fw-semibold text-danger">Update Student</h5>
            </div>

            <div class="card-body">
                <!-- PERSONAL DETAILS SECTION -->
                <h6 class="text-danger border-bottom pb-2 mb-3">Personal Details</h6>
                
                <div class="row">
                    <div class="col-md-9">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="fw-semibold mb-1">Name</label>
                                <input type="text" name="name" class="form-control" value="{{ $student->name }}" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="fw-semibold mb-1">Id Proof</label>
                                <select name="id_proof" class="form-select">
                                    <option value="1" {{ $student->id_proof == 1 ? 'selected' : '' }}>Aadhar Card</option>
                                    <option value="2" {{ $student->id_proof == 2 ? 'selected' : '' }}>Pan Card</option>
                                    <option value="3" {{ $student->id_proof == 3 ? 'selected' : '' }}>Voter Id</option>
                                    <option value="4" {{ $student->id_proof == 4 ? 'selected' : '' }}>DL</option>
                                    <option value="5" {{ $student->id_proof == 5 ? 'selected' : '' }}>Others</option>
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="fw-semibold mb-1">Aadhaar / ID No</label>
                                <input type="text" name="id_number" class="form-control" value="{{ $student->id_number }}">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="fw-semibold mb-1">Date of Birth</label>
                                <input type="date" name="dob" class="form-control" value="{{ $student->dob }}">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="fw-semibold mb-1">Guardian Type</label>
                                <select name="guardian_type" class="form-select" required>
                                    <option value="1" {{ $student->guardian_type == 1 ? 'selected' : '' }}>Father</option>
                                    <option value="2" {{ $student->guardian_type == 2 ? 'selected' : '' }}>Husband</option>
                                </select>
                            </div>

                            <div class="col-md-8 mb-3">
                                <label class="fw-semibold mb-1">Guardian's Name</label>
                                <input type="text" name="guardian" class="form-control" value="{{ $student->guardian }}" required>
                            </div>

                            <div class="col-md-8 mb-3">
                                <label class="fw-semibold mb-1">Mother's Name</label>
                                <input type="text" name="mother" class="form-control" value="{{ $student->mother }}" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="fw-semibold mb-1">Gender</label>
                                <select name="gender" class="form-select" required>
                                    <option value="1" {{ $student->gender == 1 ? 'selected' : '' }}>Male</option>
                                    <option value="2" {{ $student->gender == 2 ? 'selected' : '' }}>Female</option>
                                    <option value="3" {{ $student->gender == 3 ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3 d-flex flex-column align-items-center">
                        <div class="border rounded bg-body-secondary mb-2 d-flex align-items-center justify-content-center overflow-hidden" style="width: 100%; max-width: 220px; height: 180px;">
                            @if($student->image && file_exists(public_path($student->image)))
                                <img src="{{ asset($student->image) }}" class="img-fluid w-100 h-100 object-cover">
                            @else
                                <span class="text-muted"><i class="bx bx-user fs-1"></i></span>
                            @endif
                        </div>
                        <label class="fw-semibold mb-1">Student Image</label>
                        <input type="file" name="image" class="form-control form-control-sm">
                    </div>
                </div>

                <!-- COMMUNICATION DETAILS SECTION -->
                <h6 class="text-danger border-bottom pb-2 mt-4 mb-3">Communication Details</h6>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-semibold mb-1">Address</label>
                        <input type="text" name="address" class="form-control" value="{{ $student->address }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="fw-semibold mb-1">Mobile No.</label>
                        <input type="text" name="mobile" class="form-control" value="{{ $student->mobile }}" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="fw-semibold mb-1">Guardian Mobile No.</label>
                        <input type="text" name="guardianmobile" class="form-control" value="{{ $student->guardianmobile }}" required>
                    </div>
                </div>

                <!-- EDUCATION DETAILS SECTION -->
                <h6 class="text-danger border-bottom pb-2 mt-4 mb-3">Education Details</h6>
                
                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label class="fw-semibold mb-1">Qualification</label>
                        <input type="text" name="qualification" class="form-control" value="{{ $student->qualification }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="fw-semibold mb-1">Session</label>
                        <input type="text" name="session_year" class="form-control" value="{{ $student->session }}" required>
                    </div>
                </div>

                <!-- REGISTRATION DETAILS SECTION -->
                <h6 class="text-danger border-bottom pb-2 mt-4 mb-3">Registration Details</h6>
                
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="fw-semibold mb-1">Roll No.</label>
                        <input type="text" class="form-control" value="{{ $prifix . $student->stu_id }}" readonly disabled>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="fw-semibold mb-1">Reg. No.</label>
                        <input type="text" class="form-control" value="{{ $regPrefix . $student->stu_id }}" readonly disabled>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="fw-semibold mb-1">Joining Date</label>
                        <input type="date" name="joining_date" class="form-control" value="{{ $student->joining_date }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="fw-semibold mb-1">Issue Date</label>
                        <input type="date" name="issue" class="form-control" value="{{ $student->issue }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="fw-semibold mb-1">Course Fees</label>
                        <input type="text" name="fees" class="form-control" value="{{ $student->fees }}" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="fw-semibold mb-1">Discount</label>
                        <input type="text" name="discount" class="form-control" value="{{ $student->discount }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="fw-semibold mb-1">Course Name</label>
                        <select name="course" class="form-select" required>
                            <option value="" disabled>Select Course</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" {{ $student->course == $course->id ? 'selected' : '' }}>{{ $course->course_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="fw-semibold mb-1">Batch</label>
                        <select name="batch_id" class="form-select">
                            <option value="" disabled>Select Batch</option>
                            @foreach($batches as $batch)
                                <option value="{{ $batch->batch_id }}" {{ $student->batch_id == $batch->batch_id ? 'selected' : '' }}>{{ $batch->batch_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="fw-semibold mb-1">Center</label>
                        <select name="uid" class="form-select" required>
                            <option value="" disabled>Select Center</option>
                            @foreach($centres as $centre)
                                <option value="{{ $centre->id }}" {{ $student->uid == $centre->id ? 'selected' : '' }}>{{ $centre->name }} ({{ $centre->phone }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="fw-semibold mb-1">Marksheet Status</label>
                        <select name="certificate" class="form-select">
                            <option value="0" {{ $student->certificate == 0 ? 'selected' : '' }}>Not Requested</option>
                            <option value="1" {{ $student->certificate == 1 ? 'selected' : '' }}>Requested</option>
                            <option value="2" {{ $student->certificate == 2 ? 'selected' : '' }}>Approved</option>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="fw-semibold mb-1">Certificate Status</label>
                        <select name="direct" class="form-select">
                            <option value="0" {{ $student->direct == 0 ? 'selected' : '' }}>Not Requested</option>
                            <option value="1" {{ $student->direct == 1 ? 'selected' : '' }}>Requested</option>
                            <option value="2" {{ $student->direct == 2 ? 'selected' : '' }}>Approved</option>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="fw-semibold mb-1">Subject</label>
                        <input type="text" name="subject" class="form-control" value="{{ $student->subject }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="fw-semibold mb-1">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ $student->email }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="fw-semibold mb-1">Password</label>
                        <input type="text" name="pass" class="form-control" value="{{ $student->pass }}">
                    </div>

                    <!-- PROOF PIC FILES DISPLAY -->
                    <div class="col-md-3 mb-3">
                        <label class="fw-semibold mb-1 d-block">ID Proof Pic</label>
                        <div class="border rounded bg-body-secondary p-1 mb-1 text-center" style="height: 100px;">
                            @if($student->id_pic && file_exists(public_path($student->id_pic)))
                                <img src="{{ asset($student->id_pic) }}" class="img-fluid h-100 object-cover">
                            @else
                                <span class="text-muted small">No File</span>
                            @endif
                        </div>
                        <input type="file" name="id_pic" class="form-control form-control-sm">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="fw-semibold mb-1 d-block">Educational Proof Pic</label>
                        <div class="border rounded bg-body-secondary p-1 mb-1 text-center" style="height: 100px;">
                            @if($student->eduproof && file_exists(public_path($student->eduproof)))
                                <img src="{{ asset($student->eduproof) }}" class="img-fluid h-100 object-cover">
                            @else
                                <span class="text-muted small">No File</span>
                            @endif
                        </div>
                        <input type="file" name="eduproof" class="form-control form-control-sm">
                    </div>
                </div>

                <!-- EXTRA REMARK / CONFIG -->
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="fw-semibold mb-1">Remark</label>
                        <textarea name="remark" class="form-control" rows="2">{{ $student->remark }}</textarea>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="fw-semibold mb-2 d-block">Certificate Template Design</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="certificate_type" id="cert_old" value="1" {{ $student->certificate_type == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="cert_old">Old Format</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="certificate_type" id="cert_new" value="2" {{ $student->certificate_type == 2 || is_null($student->certificate_type) ? 'checked' : '' }}>
                            <label class="form-check-label" for="cert_new">New Format</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer bg-body-secondary text-end py-3">
                <button type="submit" name="sub" class="btn btn-success px-4">Submit</button>
            </div>
        </div>
    </form>
</div>
@endsection
