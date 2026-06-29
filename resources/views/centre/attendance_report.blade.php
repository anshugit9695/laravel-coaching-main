@extends('centre.master')

@section('content')

    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h3>Attendance Report</h3>
            </div>

            <div class="card-body">

                {{-- Date Range Search --}}

                <form method="GET">

                    <div class="row">

                        <div class="col-md-3">
                            <label>From Date</label>
                            <input type="date" name="date_first" class="form-control" value="{{ request('date_first') }}">
                        </div>

                        <div class="col-md-3">
                            <label>To Date</label>
                            <input type="date" name="date_second" class="form-control"
                                value="{{ request('date_second') }}">
                        </div>

                        <div class="col-md-3">
                            <button class="btn btn-primary mt-4">
                                Search
                            </button>
                        </div>

                    </div>

                </form>

                <hr>

                @if (!empty($attendanceData))
                    @php
                        $dates = array_keys(reset($attendanceData));
                    @endphp

                    <div class="table-responsive">

                        <table class="table table-bordered">

                            <thead>

                                <tr>
                                    <th>Student</th>

                                    @foreach ($dates as $date)
                                        <th>
                                            {{ \Carbon\Carbon::parse($date)->format('d-m-Y') }}
                                        </th>
                                    @endforeach

                                </tr>

                            </thead>

                            <tbody>

                                @foreach ($students as $student)
                                    <tr>

                                        <td>
                                            {{ $student->name }}
                                        </td>

                                        @foreach ($dates as $date)
                                            @php
                                                $present = $attendanceData[$student->stu_id][$date];
                                            @endphp

                                            <td
                                                class="text-center
                                            {{ $present ? 'bg-success text-white' : 'bg-danger text-white' }}">
                                                {{ $present ? 'P' : 'A' }}
                                            </td>
                                        @endforeach

                                    </tr>
                                @endforeach

                            </tbody>

                        </table>

                    </div>
                @endif

                <hr>

                {{-- Single Date Attendance --}}

                <form method="GET">

                    <div class="row">

                        <div class="col-md-3">

                            <label>Select Date</label>

                            <input type="date" name="single_date" class="form-control"
                                value="{{ request('single_date') }}">

                        </div>

                        <div class="col-md-3">

                            <button class="btn btn-success mt-4">

                                Search

                            </button>

                        </div>

                    </div>

                </form>

                @if (!empty($singleAttendance))
                    <div class="table-responsive mt-4">

                        <table class="table table-bordered">

                            <thead>

                                <tr>
                                    <th>Student</th>
                                    <th>Status</th>
                                </tr>

                            </thead>

                            <tbody>

                                @foreach ($students as $student)
                                    <tr>

                                        <td>{{ $student->name }}</td>

                                        <td>

                                            @if ($singleAttendance[$student->stu_id])
                                                <span class="badge bg-success">
                                                    Present
                                                </span>
                                            @else
                                                <span class="badge bg-danger">
                                                    Absent
                                                </span>
                                            @endif

                                        </td>

                                    </tr>
                                @endforeach

                            </tbody>

                        </table>

                    </div>
                @endif

            </div>

        </div>

    </div>

@endsection
