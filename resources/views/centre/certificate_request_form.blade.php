@extends('centre.master')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow">
                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                    <h4 class="card-title mb-0 text-white"><i class="fa fa-file-text"></i> Certificate & Marksheet Request</h4>
                    <a href="{{ route('centre.students') }}" class="btn btn-light btn-sm text-primary fw-bold">
                        <i class="fa fa-arrow-left"></i> Back to List
                    </a>
                </div>
                <div class="card-body">
                    
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Student Summary Banner -->
                    <div class="bg-light p-3 rounded mb-4 border">
                        <div class="row align-items-center">
                            <div class="col-md-2 text-center mb-2 mb-md-0">
                                @if($student->image && file_exists(public_path($student->image)))
                                    <img src="{{ asset($student->image) }}" class="rounded border shadow-sm" style="max-height: 80px; object-fit: cover;">
                                @else
                                    <div class="bg-secondary text-white rounded border d-flex align-items-center justify-content-center mx-auto" style="width: 80px; height: 80px;">
                                        <i class="fa fa-user fa-2x"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-10">
                                <h5 class="fw-bold text-dark mb-1">{{ $student->name }}</h5>
                                <p class="mb-0 text-muted small">
                                    <strong>Roll No:</strong> SKIITM00{{ $student->stu_id }} | 
                                    <strong>Course:</strong> {{ $student->courseData->course_name ?? 'N/A' }} | 
                                    <strong>Center:</strong> {{ $student->centreData->name ?? 'N/A' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    @if(!$resultDeclared)
                        <div class="alert alert-warning border shadow-sm py-4 text-center">
                            <h5 class="alert-heading fw-bold mb-2"><i class="fa fa-exclamation-triangle"></i> Result Not Declared</h5>
                            <p class="mb-0">You cannot send certificate requests for this student because their semester results have not been declared/published yet.</p>
                        </div>
                    @else
                        <form method="POST" action="{{ route('centre.students.certificate-request.store', $student->stu_id) }}">
                            @csrf
                            <input type="hidden" name="types" value="2">
                            
                            <div class="row g-4">
                                <!-- Marksheet Requested -->
                                <div class="col-md-6">
                                    <div class="border rounded p-3 bg-light">
                                        <label class="form-label fw-bold mb-2 d-block">Marksheet Request Status</label>
                                        @if($student->certificate == 2)
                                            <span class="badge bg-success p-2 fs-6 d-inline-block mt-1">Approved</span>
                                            <input type="hidden" name="certificate" value="2">
                                        @else
                                            <select name="certificate" class="form-control" required>
                                                <option value="0" {{ $student->certificate == 0 ? 'selected' : '' }}>Not Requested</option>
                                                <option value="1" {{ $student->certificate == 1 ? 'selected' : '' }}>Requested</option>
                                            </select>
                                        @endif
                                    </div>
                                </div>

                                <!-- Certificate Requested -->
                                <div class="col-md-6">
                                    <div class="border rounded p-3 bg-light">
                                        <label class="form-label fw-bold mb-2 d-block">Certificate Request Status</label>
                                        @if($student->direct == 2)
                                            <span class="badge bg-success p-2 fs-6 d-inline-block mt-1">Approved</span>
                                            <input type="hidden" name="direct" value="2">
                                        @else
                                            <select name="direct" class="form-control" required>
                                                <option value="0" {{ $student->direct == 0 ? 'selected' : '' }}>Not Requested</option>
                                                <option value="1" {{ $student->direct == 1 ? 'selected' : '' }}>Requested</option>
                                            </select>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-12 text-end">
                                    <button type="submit" class="btn btn-success px-4 btn-sm shadow-sm">
                                        <i class="fa fa-save"></i> Submit Request
                                    </button>
                                </div>
                            </div>
                        </form>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
