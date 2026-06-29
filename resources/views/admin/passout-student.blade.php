@extends('admin.master')

@section('content')
    <div class="row">
        <div class="col-xl-12">

            <!-- TABLE -->
            <div class="container mt-4">

                <!-- SEARCH -->
                <form method="GET">

                    <div class="mb-3 d-flex gap-2">

                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                            placeholder="Search Name/Phone/Roll No">

                        <button class="btn btn-success px-4">
                            Search
                        </button>

                    </div>

                </form>

                <!-- TITLE + EXPORT -->
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h3 class="fw-bold">Passout Students</h3>

                    <button class="btn btn-warning text-white shadow-sm">
                        Excel Report
                    </button>
                </div>

                <!-- TABLE -->
                <div class="card shadow-sm">

                    <div class="card-body p-0">

                        <div class="table-responsive">

                            <table class="table align-middle mb-0">

                                <thead class="bg-light">

                                    <tr>
                                        <th>S.No.</th>
                                        <th>Roll</th>
                                        <th>Reg.</th>
                                        <th>Code</th>
                                        <th>Status</th>
                                        <th>Name</th>
                                        <th>Course</th>
                                        <th>Mobile</th>
                                        <th>Action</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    @forelse($students as $key => $student)
                                        <tr>

                                            <!-- Serial -->
                                            <td>
                                                {{ $students->firstItem() + $key }}
                                            </td>

                                            <!-- Roll -->
                                            <td>
                                                SKIITM00{{ $student->stu_id ?? 'N/A' }}
                                            </td>

                                            <!-- Registration -->
                                            <td>
                                                REG202500{{ $student->stu_id ?? 'N/A' }}
                                            </td>

                                            <!-- Code -->
                                            <td>
                                                {{ $student->student_code ?? 'N/A' }}
                                            </td>

                                            <!-- Status -->
                                            <td>

                                                @if ($student->status == 1)
                                                    <span class="text-success fs-5">
                                                        ✔
                                                    </span>
                                                @else
                                                    <span class="text-danger fs-5">
                                                        ✘
                                                    </span>
                                                @endif

                                            </td>

                                            <!-- Name -->
                                            <td>

                                                <div class="d-flex align-items-center gap-2">

                                                    <img src="{{ $student->image ? asset($student->image) : 'https://via.placeholder.com/40' }}"
                                                        class="rounded" width="40" height="40">

                                                    <span>
                                                        {{ $student->name }}
                                                    </span>

                                                </div>

                                            </td>

                                            <!-- Course -->
                                            <td>
                                                {{ $student->course ?? 'N/A' }}
                                            </td>

                                            <!-- Mobile -->
                                            <td>
                                                {{ $student->mobile ?? 'N/A' }}
                                            </td>

                                            <!-- Action -->
                                            <td>

                                                <button class="btn btn-primary btn-sm">
                                                    Marksheet
                                                </button>

                                                <button class="btn btn-primary btn-sm">
                                                    Certificate
                                                </button>

                                                <button class="btn btn-warning btn-sm text-white">
                                                    Edit
                                                </button>

                                                <button class="btn btn-danger btn-sm">
                                                    Delete
                                                </button>

                                            </td>

                                        </tr>

                                    @empty

                                        <tr>

                                            <td colspan="9" class="text-center text-danger py-4">

                                                No Passed Students Found

                                            </td>

                                        </tr>
                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                    </div>

                    <!-- PAGINATION -->
                    <div class="card-footer d-flex justify-content-end">

                        {{ $students->links() }}

                    </div>

                </div>

            </div>

        </div>
    </div>
@endsection
