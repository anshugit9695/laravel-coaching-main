{{-- resources/views/centre/batch_students.blade.php --}}

@extends('centre.master')

@section('content')

<div class="container-fluid">

    <!-- PAGE TITLE -->
    <div class="row mb-3">

        <div class="col-12">

            <div class="card shadow-sm border-0">

                <div class="card-body py-3">

                    <h4 class="text-danger mb-0">
                        <i class="fa fa-users"></i>
                        Batch Students
                    </h4>

                </div>

            </div>

        </div>

    </div>

    <!-- STUDENTS TABLE -->
    <div class="row">

        <div class="col-12">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-white">

                    <h5 class="mb-0">
                        Students List
                    </h5>

                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-bordered table-hover align-middle">

                            <thead class="table-dark text-center">

                                <tr>

                                    <th>S.No.</th>

                                    <th>Roll No.</th>

                                    <th>Registration No.</th>

                                    <th>Status</th>

                                    <th>Student</th>

                                    <th>Course</th>

                                    <th>Mobile</th>

                                </tr>

                            </thead>

                            <tbody>

                                @forelse ($students as $key => $student)

                                    <tr>

                                        <!-- SERIAL -->
                                        <td class="text-center">

                                            {{ $key + 1 }}

                                        </td>

                                        <!-- ROLL -->
                                        <td class="text-center">

                                            STI{{ $student->stu_id }}

                                        </td>

                                        <!-- REG -->
                                        <td class="text-center">

                                            REG{{ $student->stu_id }}

                                        </td>

                                        <!-- STATUS -->
                                        <td class="text-center">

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

                                        <!-- IMAGE + NAME -->
                                        <td>

                                            <div class="d-flex align-items-center gap-2">

                                                @if ($student->image)

                                                    <img
                                                        src="{{ asset('storage/' . $student->image) }}"
                                                        width="50"
                                                        height="50"
                                                        class="rounded border"
                                                    >

                                                @else

                                                    <img
                                                        src="https://via.placeholder.com/50"
                                                        width="50"
                                                        height="50"
                                                        class="rounded border"
                                                    >

                                                @endif

                                                <div>

                                                    <strong>
                                                        {{ $student->name }}
                                                    </strong>

                                                </div>

                                            </div>

                                        </td>

                                        <!-- COURSE -->
                                        <td>

                                            {{ $student->courseData->course_name ?? 'N/A' }}

                                        </td>

                                        <!-- MOBILE -->
                                        <td>

                                            {{ $student->mobile }}

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="7" class="text-center text-danger">

                                            No Students Found

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection