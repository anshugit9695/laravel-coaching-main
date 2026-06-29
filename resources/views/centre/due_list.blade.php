@extends('centre.master')

@section('content')
    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h3>Due List</h3>
            </div>

            <div class="card-body">

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Date Search --}}
                <form method="GET" action="{{ route('centre.due.list') }}">
                    <div class="row mb-4">

                        <div class="col-md-3">
                            <label>Start Date</label>
                            <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                        </div>

                        <div class="col-md-3">
                            <label>End Date</label>
                            <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                        </div>

                        <div class="col-md-3">
                            <button type="submit" class="btn btn-success mt-4">
                                Search
                            </button>
                        </div>

                    </div>
                </form>

                {{-- Student Search --}}
                <form method="GET" action="{{ route('centre.due.list') }}">

                    <div class="row mb-4">

                        <div class="col-md-4">
                            <label>Search Here</label>

                            <input type="text" name="search" class="form-control" placeholder="Search Student Name"
                                value="{{ request('search') }}">
                        </div>

                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary mt-4">
                                Search
                            </button>
                        </div>

                    </div>

                </form>

                <div class="table-responsive">

                    <table class="table table-bordered table-striped">

                        <thead>

                            <tr class="text-center">
                                <th>S.No.</th>
                                <th>Status</th>
                                <th>Student</th>
                                <th>Amount</th>
                                <th>Date</th>
                                <th>Payment Status</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($instalments as $inst)
                                <tr class="text-center">

                                    <td>
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        @if($inst->student?->status == 1)
                                            <span class="badge bg-success"> </span>
                                        @else
                                            <span class="badge bg-danger"> </span>
                                        @endif
                                    </td>

                                    <td>

                                        @if (!empty($inst->student?->image))
                                            <img src="{{ asset($inst->student->image) }}"
                                                style="height:45px;width:45px;border-radius:50%;">
                                        @endif

                                        <br>

                                        <strong>
                                            {{ $inst->student?->name }}
                                        </strong>

                                    </td>

                                    <td>
                                        ₹ {{ number_format($inst->amount, 2) }}
                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($inst->date)->format('d-m-Y') }}
                                    </td>

                                    <td>
                                        <span class="btn btn-danger btn-sm">
                                            Not Completed
                                        </span>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="text-center">
                                        No Due Fees Found
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>
@endsection