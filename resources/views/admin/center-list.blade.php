@extends('admin.master')

@section('content')
    <div class="row">

        <div class="col-xl-12">

            <div class="card">

                <!-- HEADER -->
                <div class="d-flex card-header justify-content-between align-items-center">

                    <div>
                        <h4 class="card-title">
                            All Centers
                        </h4>
                    </div>

                    <div>
                        <a href="#!" class="badge bg-success text-dark px-2 py-1 fs-13 text-decoration-none">
                            Add Center
                        </a>
                    </div>

                    <div class="dropdown">

                        <a href="#" class="dropdown-toggle btn btn-sm btn-outline-light rounded"
                            data-bs-toggle="dropdown" aria-expanded="false">

                            This Month

                        </a>

                        <div class="dropdown-menu dropdown-menu-end">

                            <a href="#!" class="dropdown-item">
                                Download
                            </a>

                            <a href="#!" class="dropdown-item">
                                Export
                            </a>

                            <a href="#!" class="dropdown-item">
                                Import
                            </a>

                        </div>

                    </div>

                </div>

                <!-- BODY -->
                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table align-middle mb-0 table-hover table-centered">

                            <thead class="bg-light-subtle">

                                <tr>
                                    <th>So. No.</th>
                                    <th>Status</th>
                                    <th>Center Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Action</th>
                                </tr>

                            </thead>

                            <tbody>

                                @forelse($centres as $key => $centre)
                                    <tr>

                                        <!-- Serial -->
                                        <td>
                                            {{ $centres->firstItem() + $key }}
                                        </td>

                                        <!-- Status -->
                                        <td>

                                            @if ($centre->status == 1)
                                                <span class="badge bg-success text-dark px-2 py-1 fs-13">
                                                    Active
                                                </span>
                                            @else
                                                <span class="badge bg-danger text-dark px-2 py-1 fs-13">
                                                    Inactive
                                                </span>
                                            @endif

                                        </td>

                                        <!-- Name -->
                                        <td>
                                            {{ $centre->name ?? 'N/A' }}
                                        </td>

                                        <!-- Email -->
                                        <td>
                                            {{ $centre->email ?? 'N/A' }}
                                        </td>

                                        <!-- Phone -->
                                        <td>
                                            {{ $centre->phone ?? 'N/A' }}
                                        </td>

                                        <!-- Action -->
                                        <td>

                                            <div class="d-flex gap-2 flex-wrap">

                                                <a href="{{ route('admin.centre.students', $centre->id) }}">

                                                    <span class="badge bg-success text-dark px-2 py-1 fs-13">
                                                        Student
                                                    </span>

                                                </a>

                                                <a href="{{ route('admin.center.certificate', $centre->id) }}"
                                                    target="_blank" class="text-decoration-none">

                                                    <span class="badge bg-success text-dark px-2 py-1 fs-13">
                                                        Certificate
                                                    </span>

                                                </a>

                                                <a href="{{ route('admin.student.fee.report', $centre->id) }}"
                                                    target="_blank" class="text-decoration-none">

                                                    <span class="badge bg-success text-dark px-2 py-1 fs-13">
                                                        Fee
                                                    </span>

                                                </a>

                                                <a href="#!">

                                                    <span class="badge bg-warning text-dark px-2 py-1 fs-13">
                                                        Edit
                                                    </span>

                                                </a>

                                                <a href="{{ route('admin.centre.login', $centre->id) }}">

                                                    <span class="badge bg-primary text-dark px-2 py-1 fs-13">
                                                        Login
                                                    </span>

                                                </a>

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="6" class="text-center text-danger py-4">

                                            No Centers Found

                                        </td>

                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

                <!-- FOOTER -->
                <div class="card-footer border-top">

                    <div class="d-flex justify-content-end">

                        {{ $centres->links() }}

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
