{{-- resources/views/course_fee.blade.php --}}

@extends('centre.master')

@section('content')
    <div class="container-fluid">

        <!-- Header -->
        <div class="row mb-3">

            <div class="col-md-12">

                <h4 class="text-danger">
                    <i class="fa fa-file"></i> Course
                </h4>

            </div>

        </div>

        <!-- Card -->
        <div class="card shadow">

            <div class="card-header">
                <h5 class="mb-0">Add Course Fees</h5>
            </div>

            <div class="card-body">

                {{-- Success Message --}}
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('centre.course.fee.store') }}" method="POST">

                    @csrf

                    <div class="table-responsive">

                        <table class="table table-bordered table-striped">

                            <thead class="table-dark">

                                <tr class="text-center">

                                    <th>S.No.</th>

                                    <th>
                                        Action <br>

                                        Check all?
                                        <input type="checkbox" onclick="toggle(this)">
                                    </th>

                                    <th>Course Name</th>

                                    <th>Course New Fees</th>

                                </tr>

                            </thead>

                            <tbody>

                                @foreach ($courses as $key => $course)
                                    <tr class="text-center">

                                        {{-- Serial Number --}}
                                        <td>{{ $key + 1 }}</td>

                                        {{-- Checkbox --}}
                                        <td>

                                            <input type="checkbox" name="atd[]" value="{{ $course->id }}">

                                        </td>

                                        {{-- Course Name --}}
                                        <td>

                                            {{ $course->course_name }}

                                        </td>

                                        {{-- New Fees --}}
                                        <td>

                                            <input type="text" name="new_fees{{ $course->id }}" class="form-control"
                                                placeholder="Enter New Fees">

                                        </td>

                                    </tr>
                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    <button type="submit" class="btn btn-success w-100 mt-3" name="sub">

                        Save

                    </button>

                </form>

            </div>

        </div>

    </div>

    {{-- Check All Script --}}
    <script>
        function toggle(source) {
            let checkboxes = document.querySelectorAll('input[type="checkbox"]');

            for (let i = 0; i < checkboxes.length; i++) {
                if (checkboxes[i] != source) {
                    checkboxes[i].checked = source.checked;
                }
            }
        }
    </script>
@endsection
