@extends('centre.master')

@section('content')

    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h4>Attendance</h4>
            </div>

            <div class="card-body">

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('centre.attendance.store') }}">
                    @csrf

                    <div class="row mb-4">

                        <div class="col-md-3">
                            <label class="form-label">
                                Select Date
                            </label>

                            <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>

                    </div>

                    <div class="table-responsive">

                        <table class="table table-bordered table-striped">

                            <thead>

                                <tr class="text-center">

                                    <th width="80">
                                        S.No.
                                    </th>

                                    <th>
                                        Student Name
                                    </th>

                                    <th width="150">
                                        Attendance
                                        <br>

                                        <label class="mt-2">
                                            Check All
                                            <input type="checkbox" onclick="toggle(this)">
                                        </label>
                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                @forelse($students as $student)
                                    <tr class="text-center">

                                        <td>
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="text-start">

                                            @if (!empty($student->image))
                                                                        <img src="{{ !empty($student->image) && file_exists(public_path($student->image))
                                                ? asset($student->image)
                                                : asset('admin/assets/images/users/avatar-1.jpg') }}" alt="Student"
                                                                            width="40" height="40" class="rounded-circle me-2">
                                            @endif

                                            {{ $student->name }}

                                        </td>

                                        <td>

                                            <input type="checkbox" name="atd[]" value="{{ $student->stu_id }}">

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="3" class="text-center">
                                            No Students Found
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    @if ($students->count() > 0)
                        <button type="submit" class="btn btn-success w-100 mt-3">
                            Save Attendance
                        </button>
                    @endif

                </form>

            </div>

        </div>

    </div>

    <script>
        function toggle(source) {
            let checkboxes = document.querySelectorAll('input[name="atd[]"]');

            checkboxes.forEach(function (checkbox) {
                checkbox.checked = source.checked;
            });
        }
    </script>

@endsection