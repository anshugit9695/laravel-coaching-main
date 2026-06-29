{{-- resources/views/active_courses.blade.php --}}

@extends('centre.master')

@section('content')
    <div class="container-fluid">

        <!-- Page Header -->
        <div class="row mb-3">
            <div class="col-md-12">
                <h4 class="text-danger">
                    <i class="fa fa-file"></i> List All Courses
                </h4>
            </div>
        </div>

        <!-- Card Start -->
        <div class="card shadow">

            <div class="card-header d-flex justify-content-between align-items-center">

                <h5 class="mb-0">Active Courses</h5>

                <a href="{{ route('centre.course.fee') }}" class="btn btn-warning btn-sm" target="_blank">
                    <i class="fa fa-plus"></i> Add Course
                </a>

            </div>

            <div class="card-body">

                {{-- Success Message --}}
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="table-responsive">

                    <table class="table table-bordered table-striped">

                        <thead class="table-dark">

                            <tr>
                                <th>S.No.</th>
                                <th>Status</th>
                                <th>Course Name</th>
                                <th>Center Course Fees</th>
                                <th width="250">Action</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($courses as $key => $course)
                                <tr>

                                    {{-- Serial Number --}}
                                    <td>{{ $key + 1 }}</td>

                                    {{-- Status --}}
                                    <td>

                                        @if ($course->status == 1)
                                            <span class="text-success">
                                                <i class="fa fa-check-circle fa-lg"></i>
                                            </span>
                                        @else
                                            <span class="text-danger">
                                                <i class="fa fa-times-circle fa-lg"></i>
                                            </span>
                                        @endif

                                    </td>

                                    {{-- Course Name --}}
                                    <td>
                                        {{ $course->course->course_name ?? 'N/A' }}
                                    </td>

                                    {{-- Fees --}}
                                    <td>
                                        ₹ {{ $course->new_fees }}
                                    </td>

                                    {{-- Action Buttons --}}
                                    <td>

                                        <a href="{{ route('centre.pdf-notes.category2', $course->course_id) }}"
                                            class="btn btn-success btn-sm" target="_blank">

                                            PDF Notes
                                        </a>

                                        <a href="{{ route('center.course.edit' , $course->id) }}"
                                            class="btn btn-warning btn-sm" target="_blank">

                                            Edit
                                        </a>

                                        <a href="{{ route('centre.active.course.delete', $course->id) }}"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Are you sure you want to delete this course?')">

                                            Delete
                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="5" class="text-center text-danger">
                                        No Courses Found
                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>
        <!-- Card End -->

    </div>
@endsection
