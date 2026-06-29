@extends('admin.master')

@section('content')
    <div class="container mt-4">

        <!-- HEADER -->
        <div class="bg-light p-3 mb-3 rounded shadow-sm d-flex align-items-center">

            <span class="me-2 text-danger fs-5">
                <i class="bi bi-file-earmark-text"></i>
            </span>

            <h5 class="mb-0 text-danger fw-semibold">
                Attendance
            </h5>

        </div>

        <!-- CARD -->
        <div class="card shadow-sm">

            <form method="POST" action="{{ route('admin.staff.attendance.store') }}">

                @csrf

                <div class="card-body">

                    <!-- SUCCESS MESSAGE -->
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- ERROR MESSAGE -->
                    @if (session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- VALIDATION ERROR -->
                    @error('date')
                        <div class="alert alert-danger">
                            {{ $message }}
                        </div>
                    @enderror

                    <!-- TITLE -->
                    <h5 class="fw-bold text-primary mb-3">
                        Staff Attendance
                    </h5>

                    <!-- DATE -->
                    <div class="mb-4" style="max-width:300px;">

                        <label class="fw-semibold mb-1">
                            Select Date
                        </label>

                        <input type="date" name="date" class="form-control" value="{{ old('date') }}" required>

                    </div>

                    <input type="hidden" name="stf_id" value="{{ request()->id }}">

                    <!-- TABLE -->
                    <div class="table-responsive">

                        <table class="table table-bordered align-middle">

                            <thead class="table-light">

                                <tr>

                                    <th width="80">
                                        S.No.
                                    </th>

                                    <th>
                                        Staff
                                    </th>

                                    <th width="180">

                                        Action <br>

                                        <small>

                                            Check All ?

                                            <input type="checkbox" onclick="toggle(this)">

                                        </small>

                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                @forelse($staffs as $key => $staff)
                                    <tr>

                                        <td>
                                            {{ $key + 1 }}
                                        </td>

                                        <td>
                                            {{ $staff->name }}
                                        </td>

                                        <td>

                                            

                                            <input type="checkbox" name="atd[]" value="{{ $staff->id }}">

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="3" class="text-center text-danger">

                                            No Staff Found

                                        </td>

                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

                <!-- FOOTER -->
                <div class="card-footer">

                    <button type="submit" class="btn btn-success w-100">

                        Save Attendance

                    </button>

                </div>

            </form>

        </div>

    </div>

    <!-- CHECK ALL SCRIPT -->
    <script>
        function toggle(source) {
            let checkboxes =
                document.querySelectorAll('input[name="atd[]"]');

            for (let i = 0; i < checkboxes.length; i++) {

                checkboxes[i].checked = source.checked;
            }
        }
    </script>
@endsection
