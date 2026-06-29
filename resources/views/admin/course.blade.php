@extends('admin.master')

@section('content')
    <div class="row">

        <div class="col-xl-12">

            <!-- PAGE TITLE -->
            <div class="mb-3 p-2 bg-light border">

                <h5 class="mb-0">
                    <i class="fas fa-file text-danger"></i>
                    Add Course
                </h5>

            </div>

            <!-- CARD -->
            <div class="card">

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <!-- FORM TITLE -->
                    <h4 class="mb-4">
                        Add New
                    </h4>

                    <!-- FORM -->
                    <form id="courseForm" action="{{ route('admin.courses.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="id" id="course_id">
                        <div class="row">

                            <!-- Course Name -->
                            <div class="col-md-3 mb-4">

                                <label class="fw-bold">
                                    Course Name
                                </label>

                                <input type="text" name="course_name" id="course_name"
                                    class="form-control border-0 border-bottom rounded-0" placeholder="Course Name">

                            </div>

                            <!-- Course Fees -->
                            <div class="col-md-3 mb-4">

                                <label class="fw-bold">
                                    Course Fees
                                </label>

                                <input type="text" name="course_fees" id="course_fees"
                                    class="form-control border-0 border-bottom rounded-0" placeholder="Course Fees">

                            </div>

                            <!-- Marksheet Fees -->
                            <div class="col-md-3 mb-4">

                                <label class="fw-bold">
                                    Marksheet Fees
                                </label>

                                <input type="text" name="marksheet_fees" id="marksheet_fees"
                                    class="form-control border-0 border-bottom rounded-0" placeholder="Marksheet Fees">

                            </div>

                            <!-- Certificate Fees -->
                            <div class="col-md-3 mb-4">

                                <label class="fw-bold">
                                    Certificate Fees
                                </label>

                                <input type="text" name="certificate_fees" id="certificate_fees"
                                    class="form-control border-0 border-bottom rounded-0" placeholder="Certificate Fees">

                            </div>

                            <!-- Subject -->
                            <div class="col-md-3 mb-4">

                                <label class="fw-bold">
                                    Subject
                                </label>

                                <input type="text" id="subject" name="subject"
                                    class="form-control border-0 border-bottom rounded-0" placeholder="Subject">

                            </div>

                            <!-- ADD BUTTON -->
                            <div class="col-md-3 d-flex align-items-end mb-4">

                                <button type="submit" class="btn btn-primary">

                                    <i class="fas fa-plus"></i>
                                    Add

                                </button>

                            </div>

                        </div>

                    </form>

                    <hr>

                    <!-- TABLE INFO -->
                    <p class="text-muted">

                        Showing
                        {{ $courses->firstItem() ?? 0 }}
                        -
                        {{ $courses->lastItem() ?? 0 }}
                        of
                        {{ $courses->total() }}
                        entries

                    </p>

                    <!-- TABLE -->
                    <div class="table-responsive">

                        <table class="table align-middle">

                            <thead class="bg-light">

                                <tr>
                                    <th>S.No.</th>
                                    <th>Course</th>
                                    <th>Course Fees</th>
                                    <th>Marksheet Fees</th>
                                    <th>Certificate Fees</th>
                                    {{-- <th>Subject</th> --}}
                                    <th>Action</th>
                                </tr>

                            </thead>

                            <tbody>

                                @forelse($courses as $key => $course)
                                    <tr>

                                        <!-- Serial -->
                                        <td>
                                            {{ $courses->firstItem() + $key }}
                                        </td>

                                        <!-- Course -->
                                        <td>
                                            {{ $course->course_name ?? 'N/A' }}
                                        </td>

                                        <!-- Course Fees -->
                                        <td>
                                            {{ $course->course_fees ?? '-' }}
                                        </td>

                                        <!-- Marksheet Fees -->
                                        <td>
                                            {{ $course->marksheet_fees ?? '-' }}
                                        </td>

                                        <!-- Certificate Fees -->
                                        <td>
                                            {{ $course->certificate_fees ?? '-' }}
                                        </td>

                                        <!-- Subject -->
                                        {{-- <td>
                                            {{ $course->subject ?? '-' }}
                                        </td> --}}

                                        <!-- Action -->
                                        <td>

                                            <button type="button" class="btn btn-success btn-sm editBtn"
                                                data-id="{{ $course->id }}">
                                                <i class="fas fa-pen"></i> Edit
                                            </button>
                                            <a href="{{ route('admin.course.delete', $course->id) }}"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure want to delete this course?')">

                                                Delete

                                            </a>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="7" class="text-center text-danger py-4">

                                            No Courses Found

                                        </td>

                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <!-- PAGINATION -->
                    <div class="d-flex justify-content-end mt-3">

                        {{ $courses->links() }}

                    </div>

                </div>

            </div>

        </div>

    </div>
    <script>
        $(document).ready(function () {

            $('.editBtn').click(function () {

                let id = $(this).data('id');

                $.ajax({
                    url: "/admin/courses/edit/" + id,
                    type: "GET",
                    success: function (data) {

                        $('#course_id').val(data.id);
                        $('#course_name').val(data.course_name);
                        $('#course_fees').val(data.course_fees);
                        $('#marksheet_fees').val(data.marksheet_fees);
                        $('#certificate_fees').val(data.certificate_fees);
                        $('#subject').val(data.subject);

                        $('#courseForm').attr('action', '/admin/courses/update/' + data.id);

                        $('.btn-primary').html('<i class="fas fa-save"></i> Update');
                    }
                });

            });

        });
    </script>
@endsection