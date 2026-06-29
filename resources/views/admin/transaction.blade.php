@extends('admin.master')

@section('content')
    <div class="row">

        <div class="col-xl-12">

            <!-- PAGE TITLE -->
            <div class="mb-3 p-2 bg-light border">

                <h5 class="mb-0">
                    <i class="fas fa-file text-danger"></i>
                    Transactions History
                </h5>

            </div>

            <!-- CARD -->
            <div class="card">

                <div class="card-body">

                    <!-- FILTER -->
                    <form method="GET">

                        <div class="row align-items-end">

                            <!-- FROM DATE -->
                            <div class="col-md-3 mb-3">

                                <label class="fw-bold">
                                    From Date
                                </label>

                                <input type="date" name="from_date" value="{{ request('from_date') }}"
                                    class="form-control">

                            </div>

                            <!-- TO DATE -->
                            <div class="col-md-3 mb-3">

                                <label class="fw-bold">
                                    To Date
                                </label>

                                <input type="date" name="to_date" value="{{ request('to_date') }}" class="form-control">

                            </div>

                            <!-- FILTER BUTTON -->
                            <div class="col-md-3 mb-3">

                                <button class="btn btn-primary">

                                    <i class="fas fa-search"></i>
                                    Filter

                                </button>

                                <a href="{{ route('admin.transactions') }}" class="btn btn-light">

                                    Reset

                                </a>

                            </div>

                        </div>

                    </form>

                    <!-- TITLE -->
                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <h2 class="fw-bold">
                            Transactions Details
                        </h2>

                        <h5 class="text-success fw-bold">

                            Total :
                            ₹ {{ number_format($totalAmount, 2) }}

                        </h5>

                    </div>

                    <!-- TABLE -->
                    <div class="table-responsive">

                        <table class="table align-middle table-bordered table-hover">

                            <thead class="bg-light">

                                <tr>

                                    <th>S.No.</th>
                                    <th>Student</th>
                                    <th>Course</th>
                                    <th>Amount</th>
                                    <th>Type</th>
                                    <th>Date</th>
                                    <th>Center</th>

                                </tr>

                            </thead>

                            <tbody>

                                @forelse($transactions as $key => $transaction)
                                    <tr>

                                        <!-- SERIAL -->
                                        <td>
                                            {{ $transactions->firstItem() + $key }}
                                        </td>

                                        <!-- STUDENT -->
                                        <td>
                                            {{ $transaction->studentData->name ?? 'N/A' }}
                                        </td>

                                        <!-- COURSE -->
                                        <td>
                                            {{ $transaction->courseData->course_name ?? 'N/A' }}
                                        </td>

                                        <!-- AMOUNT -->
                                        <td>

                                            <span class="fw-bold text-success">

                                                ₹ {{ $transaction->amount ?? 0 }}

                                            </span>

                                        </td>

                                        <!-- TYPE -->
                                        <td>

                                            @if ($transaction->type == 'Credit')
                                                <span class="badge bg-success">
                                                    Credit
                                                </span>
                                            @else
                                                <span class="badge bg-danger">
                                                    Debit
                                                </span>
                                            @endif

                                        </td>

                                        <!-- DATE -->
                                        <td>

                                            {{ date('Y-m-d', strtotime($transaction->date)) }}

                                            <br>

                                            <small class="text-muted">

                                                {{ date('h:i:s A', strtotime($transaction->date)) }}

                                            </small>

                                        </td>

                                        <!-- CENTER -->
                                        <td>
                                            {{ $transaction->centreData->center ?? 'N/A' }}
                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="7" class="text-center text-danger py-4">

                                            No Transactions Found

                                        </td>

                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <!-- PAGINATION -->
                    <div class="d-flex justify-content-end mt-3">

                        {{ $transactions->links() }}

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
