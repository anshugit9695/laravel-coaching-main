@extends('centre.master')

@section('content')
    <div class="container-fluid mt-3">

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h4 class="text-danger mb-0">
                    <i class="bi bi-speedometer2"></i> Centre Dashboard
                </h4>
            </div>
        </div>

        <div class="row g-4">

            {{-- All Students --}}
            <div class="col-md-3">
                <a href="{{ route('centre.students') }}" class="text-decoration-none">
                    <div class="card bg-success text-white shadow h-100">
                        <div class="card-body text-center">
                            <h2>{{ $totalStudents ?? 0 }}</h2>
                            <h5>All Students</h5>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Student Registration --}}
            <div class="col-md-3">
                <a href="{{ route('centre.students.form') }}" class="text-decoration-none">
                    <div class="card bg-primary text-white shadow h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-person-plus-fill fs-1"></i>
                            <h2>{{ $passedStudents ?? 0 }}</h2>
                            <h5 class="mt-2">Student Registration</h5>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Generate ID Card --}}
            <div class="col-md-3">
                <a href="{{ route('centre.idcard.index') }}" class="text-decoration-none">
                    <div class="card bg-warning text-white shadow h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-credit-card-fill fs-1"></i>
                            <h5 class="mt-2">Generate ID Card</h5>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Online Exam --}}
            <div class="col-md-3">
                <a href="{{ route('centre.tests') }}" class="text-decoration-none">
                    <div class="card bg-info text-white shadow h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-laptop-fill fs-1"></i>
                            <h5 class="mt-2">Online Exam</h5>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Manage Batches --}}
            <div class="col-md-3">
                <a href="{{ route('centre.batches') }}" class="text-decoration-none">
                    <div class="card bg-danger text-white shadow h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-collection-fill fs-1"></i>
                            <h5 class="mt-2">Manage Batches</h5>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Fee Collection --}}
            <div class="col-md-3">
                <a href="{{ route('centre.instalments') }}" class="text-decoration-none">
                    <div class="card bg-success text-white shadow h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-cash-stack fs-1"></i>
                            <h5 class="mt-2">Fee Collection</h5>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Mark Attendance --}}
            <div class="col-md-3">
                <a href="{{ route('centre.attendance.create') }}" class="text-decoration-none">
                    <div class="card bg-secondary text-white shadow h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-check2-square fs-1"></i>
                            <h5 class="mt-2">Mark Attendance</h5>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Attendance Report --}}
            <div class="col-md-3">
                <a href="{{ route('centre.attendance.report') }}" class="text-decoration-none">
                    <div class="card bg-dark text-white shadow h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-bar-chart-fill fs-1"></i>
                            <h5 class="mt-2">Attendance Report</h5>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Seating Plan --}}
            {{-- <div class="col-md-3">
                <a href="{{ route('centre.seating.plan') }}" class="text-decoration-none">
                    <div class="card bg-primary text-white shadow h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-grid-fill fs-1"></i>
                            <h5 class="mt-2">Seating Plan</h5>
                        </div>
                    </div>
                </a>
            </div> --}}

            {{-- Enquiry Data --}}
            {{-- <div class="col-md-3">
                <a href="{{ route('centre.enquiries') }}" class="text-decoration-none">
                    <div class="card bg-danger text-white shadow h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-question-circle-fill fs-1"></i>
                            <h5 class="mt-2">Enquiry Data</h5>
                        </div>
                    </div>
                </a>
            </div> --}}

            {{-- Manage Staff --}}
            <div class="col-md-3">
                <a href="{{ route('centre.employee.index') }}" class="text-decoration-none">
                    <div class="card bg-warning text-dark shadow h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-people-fill fs-1"></i>
                            <h5 class="mt-2">Manage Staff</h5>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Manual Result --}}
            <div class="col-md-3">
                <a href="{{ route('centre.manual.result') }}" class="text-decoration-none">
                    <div class="card bg-success text-white shadow h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-award-fill fs-1"></i>
                            <h5 class="mt-2">Manual Result</h5>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Certificate Request --}}
            <div class="col-md-3">
                <a href="{{ route('centre.certificate.request') }}" class="text-decoration-none">
                    <div class="card bg-info text-white shadow h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-file-earmark-check-fill fs-1"></i>
                            <h5 class="mt-2">Certificate Request</h5>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Marksheet Request --}}
            <div class="col-md-3">
                <a href="{{ route('centre.marksheet.request') }}" class="text-decoration-none">
                    <div class="card bg-secondary text-white shadow h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-file-earmark-text-fill fs-1"></i>
                            <h5 class="mt-2">Marksheet Request</h5>
                        </div>
                    </div>
                </a>
            </div>

        </div>

    </div>
@endsection
