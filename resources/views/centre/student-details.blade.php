@extends('centre.master')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow">
                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                    <h4 class="card-title mb-0 text-white"><i class="fa fa-user"></i> Student Profile Details</h4>
                    <a href="{{ route('centre.students') }}" class="btn btn-light btn-sm text-primary fw-bold">
                        <i class="fa fa-arrow-left"></i> Back to List
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Profile Pic -->
                        <div class="col-md-3 text-center mb-4">
                            @if($student->image && file_exists(public_path($student->image)))
                                <img src="{{ asset($student->image) }}" alt="Profile Photo" class="img-fluid rounded border shadow-sm img-thumbnail" style="max-height: 250px; object-fit: cover;">
                            @else
                                <div class="bg-secondary text-white rounded border d-flex align-items-center justify-content-center mx-auto" style="width: 180px; height: 180px;">
                                    <i class="fa fa-user fa-5x"></i>
                                </div>
                            @endif
                            <h5 class="mt-3 fw-bold">{{ $student->name }}</h5>
                            <span class="badge bg-success p-2">Active Student</span>
                        </div>

                        <!-- Basic Information -->
                        <div class="col-md-9">
                            <h5 class="border-bottom pb-2 mb-3 text-danger"><i class="fa fa-info-circle"></i> General Information</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <strong>Roll Number:</strong>
                                    <p class="text-muted">SKIITM00{{ $student->stu_id }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Registration Number:</strong>
                                    <p class="text-muted">REG202500{{ $student->stu_id }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Father's Name:</strong>
                                    <p class="text-muted">{{ $student->father ?? 'N/A' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Mother's Name:</strong>
                                    <p class="text-muted">{{ $student->mother ?? 'N/A' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Date of Birth:</strong>
                                    <p class="text-muted">{{ $student->dob ?? 'N/A' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Gender:</strong>
                                    <p class="text-muted">
                                        @if($student->gender == 1) Male @elseif($student->gender == 2) Female @else Other @endif
                                    </p>
                                </div>
                            </div>

                            <h5 class="border-bottom pb-2 mb-3 mt-4 text-danger"><i class="fa fa-graduation-cap"></i> Academic & Course Information</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <strong>Course Name:</strong>
                                    <p class="text-muted">{{ $student->courseData->course_name ?? 'N/A' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Duration:</strong>
                                    <p class="text-muted">{{ $student->course_duration ?? 'N/A' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Session:</strong>
                                    <p class="text-muted">{{ $student->session ?? 'N/A' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Joining Date:</strong>
                                    <p class="text-muted">{{ $student->joining_date ?? 'N/A' }}</p>
                                </div>
                            </div>

                            <h5 class="border-bottom pb-2 mb-3 mt-4 text-danger"><i class="fa fa-phone"></i> Contact Details</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <strong>Mobile Phone:</strong>
                                    <p class="text-muted">{{ $student->mobile ?? 'N/A' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Email Address:</strong>
                                    <p class="text-muted">{{ $student->email ?? 'N/A' }}</p>
                                </div>
                                <div class="col-md-12">
                                    <strong>Residential Address:</strong>
                                    <p class="text-muted">{{ $student->address ?? 'N/A' }}</p>
                                </div>
                            </div>

                            <h5 class="border-bottom pb-2 mb-3 mt-4 text-danger"><i class="fa fa-file-text"></i> Verification Documents</h5>
                            <div class="row">
                                <div class="col-md-6 text-center">
                                    <label class="d-block fw-bold mb-2">ID Proof Pic</label>
                                    @if($student->id_pic && file_exists(public_path($student->id_pic)))
                                        <a href="{{ asset($student->id_pic) }}" target="_blank">
                                            <img src="{{ asset($student->id_pic) }}" class="img-thumbnail border" style="max-height: 150px;">
                                        </a>
                                    @else
                                        <div class="alert alert-secondary py-3">No ID proof uploaded.</div>
                                    @endif
                                </div>
                                <div class="col-md-6 text-center">
                                    <label class="d-block fw-bold mb-2">Educational Proof Pic</label>
                                    @if($student->eduproof && file_exists(public_path($student->eduproof)))
                                        <a href="{{ asset($student->eduproof) }}" target="_blank">
                                            <img src="{{ asset($student->eduproof) }}" class="img-thumbnail border" style="max-height: 150px;">
                                        </a>
                                    @else
                                        <div class="alert alert-secondary py-3">No educational proof uploaded.</div>
                                    @endif
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
