@extends('admin.master')

@section('content')
    <div class="container mt-4">

        <!-- HEADER -->
        <div class="bg-light p-2 mb-3 rounded shadow-sm text-danger fw-semibold">
            <i class="fa fa-file"></i> Staff Attendance Report
        </div>

        <!-- SEARCH -->
        <div class="card p-3 shadow-sm mb-4">

            <form method="GET">

                <div class="row">

                    <div class="col-md-3">
                        <label>From Date</label>
                        <input type="date" name="date" class="form-control" value="{{ request('date') }}">
                    </div>

                    <div class="col-md-3">
                        <label>To Date</label>
                        <input type="date" name="date2" class="form-control" value="{{ request('date2') }}">
                    </div>

                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-success">
                            Search
                        </button>
                    </div>

                </div>

            </form>

        </div>

        <!-- TABLE -->
        <div class="card shadow-sm">

            <div class="card-body">

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="table-responsive">

                    <table class="table table-bordered align-middle">

                        <thead class="table-light">

                            <tr class="text-center">
                                <th>S.No.</th>
                                <th>Date</th>
                                <th>Present/Absent</th>
                                <th>Action</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($reports as $key => $report)
                                <tr class="text-center">

                                    <td>
                                        {{ $reports->firstItem() + $key }}
                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($report->date)->format('d-m-Y') }}
                                    </td>

                                    <td>

                                        @php
                                            $presentIds = explode(',', $report->present);
                                        @endphp

                                        @if (in_array($staff->id, $presentIds))
                                            <span class="badge bg-success">
                                                Present
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                Absent
                                            </span>
                                        @endif

                                    </td>

                                    <td>

                                        <a href="#" class="btn btn-warning btn-sm">
                                            View
                                        </a>

                                        <a href="{{ route('admin.staff.report.delete', $report->id) }}"
                                            onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm">

                                            Delete
                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4" class="text-center text-danger">
                                        No Match Found
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

                <!-- PAGINATION -->
                <div class="mt-3">
                    {{ $reports->links() }}
                </div>

            </div>

        </div>

    </div>
@endsection
