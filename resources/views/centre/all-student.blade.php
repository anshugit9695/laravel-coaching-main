@extends('centre.master')
@section('content')
    <div class="row">
        <div class="col-xl-12">

            <!-- SEARCH -->
            <form method="GET">

                <div class="mb-3">

                    <label class="fw-bold">
                        Search Here
                    </label>

                    <div class="d-flex gap-2">

                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                            placeholder="Search Name / Phone / Roll No">

                        <button class="btn btn-success">
                            Search
                        </button>

                    </div>

                </div>

            </form>

            <!-- TITLE + EXPORT -->
            <div class="d-flex justify-content-between align-items-center mb-2">

                <h3 class="fw-bold">
                    Students
                </h3>

                <a href="{{ route('admin.students.export') }}" class="btn btn-warning text-white">

                    <i class="fas fa-file-excel"></i>
                    Excel Report

                </a>

            </div>

            <!-- TABLE -->
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">

                        <table class="table align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>S.No.</th>
                                    <th>Roll</th>
                                    <th>Reg.</th>
                                    <th>Code</th>
                                    <th>Name</th>
                                    <th>Course</th>
                                    <th>Mobile</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($students as $key => $student)
                                    <tr>

                                        <!-- Serial Number -->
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

                                        <!-- Status -->
                                        <td>

                                            <div class="form-check form-switch">

                                                <input class="form-check-input" type="checkbox"
                                                    onchange="changeStatus({{ $student->stu_id }})"
                                                    id="status{{ $student->stu_id }}"
                                                    {{ $student->status == 1 ? 'checked' : '' }}>

                                            </div>

                                            <small class="{{ $student->status == 1 ? 'text-success' : 'text-danger' }}"
                                                id="statusText{{ $student->stu_id }}">
                                                {{ $student->status == 1 ? 'Active' : 'Inactive' }}
                                            </small>

                                        </td>

                                        <!-- Actions -->
                                        <td>

                                            <div class="d-flex flex-wrap gap-1">

                                                <a href="{{ route('centre.students.admit-cards', $student->stu_id) }}" class="btn btn-info btn-sm text-white">
                                                    Admit Card
                                                </a>

                                                <a href="{{ route('centre.students.edit', $student->stu_id) }}" class="btn btn-warning btn-sm text-white">
                                                    Edit
                                                </a>

                                                <a href="{{ route('centre.students.details', $student->stu_id) }}" class="btn btn-primary btn-sm">
                                                    Details
                                                </a>

                                                <a href="{{ route('centre.students.delete', $student->stu_id) }}"
                                                    class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">
                                                    Delete
                                                </a>
                                                
                                                <a href="{{ route('centre.students.certificate-request', $student->stu_id) }}" class="btn btn-success btn-sm">
                                                    Send Request
                                                </a>
                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="9" class="text-center text-danger py-4">
                                            No Students Found
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>

                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end">

                    {{ $students->links() }}

                </div>

            </div>

        </div>
    </div>
@endsection

<script>
    function changeStatus(id) {
        $.ajax({

            url: "{{ route('centre.students.status') }}",

            type: "POST",

            data: {
                stu_id: id,
                _token: "{{ csrf_token() }}"
            },

            success: function(response) {
                if (response == 'Active') {
                    $('#statusText' + id)
                        .removeClass('text-danger')
                        .addClass('text-success')
                        .text('Active');
                } else {
                    $('#statusText' + id)
                        .removeClass('text-success')
                        .addClass('text-danger')
                        .text('Inactive');
                }
            }

        });
    }
</script>
