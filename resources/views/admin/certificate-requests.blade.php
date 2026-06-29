@extends('admin.master')

@section('content')

<div class="container mt-3">

    <!-- HEADER -->
    <div class="bg-body-secondary p-3 mb-3 rounded shadow-sm d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <span class="me-2 text-danger fs-5">
                <i class="bx bx-file"></i>
            </span>
            <h5 class="mb-0 text-danger fw-semibold">Certificate Requests</h5>
        </div>
    </div>

    <!-- TITLE -->
    <h4 class="mb-3 text-dark-emphasis">Students</h4>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- TABLE -->
    <div class="card shadow-sm">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table align-middle mb-0">

                    <thead>
                        <tr class="bg-body-secondary">
                            <th>S.No.</th>
                            <th>Roll</th>
                            <th>Reg.</th>
                            <th>Status</th>
                            <th>Name</th>
                            <th>Educational Proof</th>
                            <th>Id Proof</th>
                            <th>Mobile</th>
                            <th>Center</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($students as $student)
                            <tr>
                                <td>{{ ($students->currentPage() - 1) * $students->perPage() + $loop->iteration }}</td>
                                <td>{{ $prifix . $student->stu_id }}</td>
                                <td>{{ $regPrefix . $student->stu_id }}</td>

                                <!-- STATUS -->
                                <td>
                                    @if($student->status == 1)
                                        <span class="text-success fs-5"><i class="bx bx-check-circle"></i></span>
                                    @else
                                        <span class="text-danger fs-5"><i class="bx bx-x-circle"></i></span>
                                    @endif
                                </td>

                                <!-- NAME + IMAGE -->
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @if($student->image && file_exists(public_path($student->image)))
                                            <img src="{{ asset($student->image) }}" width="40" height="40" class="rounded border object-cover">
                                        @else
                                            <div class="bg-secondary text-white rounded border d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="bx bx-user fs-5"></i>
                                            </div>
                                        @endif
                                        <span>{{ $student->name }}</span>
                                    </div>
                                </td>

                                <!-- EDUCATIONAL PROOF -->
                                <td>
                                    @if($student->eduproof && file_exists(public_path($student->eduproof)))
                                        <a href="{{ asset($student->eduproof) }}" target="_blank">
                                            <img src="{{ asset($student->eduproof) }}" width="50" height="50" class="border rounded object-cover">
                                        </a>
                                    @else
                                        <span class="text-muted small">No File</span>
                                    @endif
                                </td>

                                <!-- ID PROOF -->
                                <td>
                                    @if($student->id_pic && file_exists(public_path($student->id_pic)))
                                        <a href="{{ asset($student->id_pic) }}" target="_blank">
                                            <img src="{{ asset($student->id_pic) }}" width="50" height="50" class="border rounded object-cover">
                                        </a>
                                    @else
                                        <span class="text-muted small">No File</span>
                                    @endif
                                </td>

                                <td>{{ $student->mobile }}</td>

                                <!-- CENTER -->
                                <td>
                                    <span class="text-secondary">
                                        {{ $student->centreData->name ?? 'N/A' }}
                                    </span>
                                </td>

                                <!-- ACTION -->
                                <td>
                                    <a href="{{ route('admin.students.edit', $student->stu_id) }}" class="btn btn-warning btn-sm text-white shadow-sm">
                                        Edit/View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-4 text-muted">
                                    No certificate requests found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <!-- PAGINATION -->
            <div class="p-3">
                {{ $students->links() }}
            </div>

        </div>
    </div>

</div>

@endsection