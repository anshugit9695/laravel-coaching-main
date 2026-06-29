@extends('admin.master')

@section('content')
    <div class="row">
        <div class="col-xl-12">

            <!-- TITLE -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3>Students</h3>

                <a href="{{ route('admin.students.export') }}" class="btn btn-warning text-white">
                    <i class="fas fa-download"></i> Export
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

                                        <!-- S.No -->
                                        <td>{{ $key + 1 }}</td>

                                        <!-- Roll -->
                                        <td>
                                            SKIITM00{{ $student->stu_id }}
                                        </td>

                                        <!-- Registration -->
                                        <td>
                                            REG2025{{ $student->stu_id }}
                                        </td>

                                        <!-- Name -->
                                        <td>

                                            <div class="d-flex align-items-center gap-2">

                                                <img src="{{ asset($student->image) }}" alt="student" width="45"
                                                    height="45" class="rounded-circle border">

                                                <div>
                                                    {{ $student->name }}
                                                </div>

                                            </div>

                                        </td>

                                        <!-- Course -->
                                        <td>
                                            {{ $student->courseData->course_name ?? 'N/A' }}
                                        </td>

                                        <!-- Mobile -->
                                        <td>
                                            {{ $student->mobile }}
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

                                        <!-- Action -->
                                        <td>

                                            <a href="{{ route('admin.students.delete', $student->stu_id) }}"
                                                class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">
                                                Delete
                                            </a>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="8" class="text-center text-danger py-4">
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
@endsection


{{-- @section('script') --}}
    <script>
        function changeStatus(id) {
            $.ajax({

                url: "{{ route('admin.students.status') }}",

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
{{-- @endsection --}}
