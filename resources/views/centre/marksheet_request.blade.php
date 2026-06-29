@extends('centre.master')

@section('content')
    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h4>Marksheet Request</h4>
            </div>

            <div class="card-body">

                <table class="table table-bordered table-striped">

                    <thead>

                        <tr>
                            <th>S.No.</th>
                            <th>Reg.</th>
                            <th>Status</th>
                            <th>Name</th>
                            <th>Course</th>
                            <th>Mobile</th>
                            <th>Batch</th>
                            <th>Action</th>

                            @if (session('cen_type') != 'Franchise')
                                <th>Approval</th>
                            @endif
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($students as $key => $student)
                            <tr>

                                <td>{{ $key + 1 }}</td>

                                <td>
                                    REG{{ $student->stu_id }}
                                </td>

                                <td>
                                    @if ($student->status == 1)
                                        <i class="fa fa-check text-success fs-5"></i>
                                    @else
                                        <i class="fa fa-times text-danger fs-5"></i>
                                    @endif
                                </td>

                                <td>
                                    @if ($student->image)
                                        <img src="{{ asset($student->image) }}" width="45" height="45"
                                            class="rounded mb-1">
                                    @endif

                                    <br>

                                    {{ $student->name }}
                                </td>

                                <td>
                                    {{ $student->courseData->description ?? '-' }}
                                </td>

                                <td>
                                    {{ $student->mobile }}
                                </td>

                                <td>
                                    {{ $student->batch->batch_name ?? '-' }}
                                </td>

                                <td>

                                    <a href="{{ route('centre.students.edit', $student->stu_id) }}"
                                        class="btn btn-warning btn-sm" target="_blank">

                                        Edit/View

                                    </a>

                                </td>

                                @if (session('cen_type') != 'Franchise')
                                    <td>

                                        <a href="{{ route('centre.view.result', $student->stu_id) }}"
                                            class="btn btn-success btn-sm" target="_blank">

                                            Approved Marksheet

                                        </a>

                                    </td>
                                @endif

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="text-center">
                                    No Records Found
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>
@endsection
