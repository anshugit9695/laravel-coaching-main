@extends('admin.master')

@section('content')
    <div class="container mt-3">

        <!-- TITLE -->
        <div class="bg-light p-3 mb-4 rounded shadow-sm">
            <h5 class="text-danger mb-0 fw-bold">Admin Dashboard</h5>
        </div>

        <!-- CARDS -->
        <div class="row g-4">

            <!-- All Students -->

            <div class="col-md-4">

                <a href="{{ route('admin.students') }}" class="text-decoration-none">

                    <div class="card text-white bg-success position-relative p-4 rounded-4 shadow border-0">

                        <div class="position-absolute top-0 end-0 m-2 badge bg-light text-dark">
                            {{ $totalStudents ?? 0 }}
                        </div>

                        <div class="text-center">
                            <i class="bi bi-people-fill fs-1"></i>
                            <h5 class="mt-3">All Students</h5>
                        </div>

                    </div>

                </a>

            </div>

            <!-- Passed Students -->
            <div class="col-md-4">
                <a href="{{ route('admin.passed.students') }}" class="text-decoration-none">
                    <div class="card text-white bg-danger position-relative p-4 rounded-4 shadow border-0">
                        <div class="position-absolute top-0 end-0 m-2 badge bg-light text-dark">
                            {{ $passedStudents ?? 0 }}
                        </div>

                        <div class="text-center">
                            <i class="bi bi-check-circle-fill fs-1"></i>
                            <h5 class="mt-3">Passed Students</h5>
                        </div>
                    </div>
                </a>
            </div>

            <!-- All Centers -->

            <div class="col-md-4">
                <a href="{{ route('admin.centres') }}" class="text-decoration-none">
                    <div class="card text-white bg-primary position-relative p-4 rounded-4 shadow border-0">
                        <div class="position-absolute top-0 end-0 m-2 badge bg-light text-dark">
                            {{ $totalCentres ?? 0 }}
                        </div>

                        <div class="text-center">
                            <i class="bi bi-building fs-1"></i>
                            <h5 class="mt-3">All Centers</h5>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Courses -->
            <div class="col-md-4">
                <a href="{{ route('admin.course') }}" class="text-decoration-none">
                    <div class="card text-white bg-warning position-relative p-4 rounded-4 shadow border-0">
                        <div class="position-absolute top-0 end-0 m-2 badge bg-light text-dark">
                            {{ $totalCourses ?? 0 }}
                        </div>

                        <div class="text-center">
                            <i class="bi bi-book-fill fs-1"></i>
                            <h5 class="mt-3">Courses</h5>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Exams -->
            <div class="col-md-4">
                <a href="{{ route('admin.tests') }}" class="text-decoration-none">
                    <div class="card text-white bg-success position-relative p-4 rounded-4 shadow border-0">
                        <div class="position-absolute top-0 end-0 m-2 badge bg-light text-dark">
                            {{ $totalExams ?? 0 }}
                        </div>

                        <div class="text-center">
                            <i class="bi bi-laptop fs-1"></i>
                            <h5 class="mt-3">Create Exam</h5>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Pending Transactions -->
            <div class="col-md-4">
                <div class="card text-white bg-danger position-relative p-4 rounded-4 shadow border-0">
                    <div class="position-absolute top-0 end-0 m-2 badge bg-light text-dark">
                        {{ $pendingTransactions ?? 0 }}
                    </div>

                    <div class="text-center">
                        <i class="bi bi-currency-rupee fs-1"></i>
                        <h5 class="mt-3">Pending Transactions</h5>
                    </div>
                </div>
            </div>

            <!-- Transaction History -->
            <div class="col-md-4">
                <a href="{{ route('admin.transactions') }}" class="text-decoration-none">
                    <div class="card text-white bg-info position-relative p-4 rounded-4 shadow border-0">
                        <div class="position-absolute top-0 end-0 m-2 badge bg-light text-dark">
                            ₹ {{ $transactionAmount ?? 0 }}
                        </div>

                        <div class="text-center">
                            <i class="bi bi-cash-stack fs-1"></i>
                            <h5 class="mt-3">Transaction History</h5>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Questions -->
            <div class="col-md-4">
                <div class="card text-white bg-secondary position-relative p-4 rounded-4 shadow border-0">
                    <div class="position-absolute top-0 end-0 m-2 badge bg-light text-dark">
                        {{ $questions ?? 0 }}
                    </div>

                    <div class="text-center">
                        <i class="bi bi-pencil-square fs-1"></i>
                        <h5 class="mt-3">Add Questions</h5>
                    </div>
                </div>
            </div>

            <!-- Certificate Requests -->
            <div class="col-md-4">
                <div class="card text-white bg-success position-relative p-4 rounded-4 shadow border-0">
                    <div class="position-absolute top-0 end-0 m-2 badge bg-light text-dark">
                        {{ $certificateRequests ?? 0 }}
                    </div>

                    <div class="text-center">
                        <i class="bi bi-award-fill fs-1"></i>
                        <h5 class="mt-3">Certificate Requests</h5>
                    </div>
                </div>
            </div>

            <!-- Leads -->

            <div class="col-md-4">
                <a href="{{ route('admin.enquiry.data') }}" class="text-decoration-none">
                    <div class="card text-white bg-danger position-relative p-4 rounded-4 shadow border-0">
                        <div class="position-absolute top-0 end-0 m-2 badge bg-light text-dark">
                            {{ $leads ?? 0 }}
                        </div>

                        <div class="text-center">
                            <i class="bi bi-list-ul fs-1"></i>
                            <h5 class="mt-3">Leads Data</h5>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Job Applications -->
            <div class="col-md-4">
                <a href="{{ route('admin.job.applications') }}" class="text-decoration-none">
                    <div class="card text-white bg-dark position-relative p-4 rounded-4 shadow border-0">
                        <div class="position-absolute top-0 end-0 m-2 badge bg-light text-dark">
                            {{ $jobApplications ?? 0 }}
                        </div>

                        <div class="text-center">
                            <i class="bi bi-mortarboard-fill fs-1"></i>
                            <h5 class="mt-3">Job Applications</h5>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Expenses -->
            <div class="col-md-4">
                <div class="card text-white bg-primary position-relative p-4 rounded-4 shadow border-0">
                    <div class="position-absolute top-0 end-0 m-2 badge bg-light text-dark">
                        ₹ {{ $expenses ?? 0 }}
                    </div>

                    <div class="text-center">
                        <i class="bi bi-wallet2 fs-1"></i>
                        <h5 class="mt-3">Expenses</h5>
                    </div>
                </div>
            </div>

        </div>

    </div>
@endsection
