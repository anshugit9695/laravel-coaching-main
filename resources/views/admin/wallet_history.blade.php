@extends('admin.master')

@section('content')
    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h4>Transactions History</h4>
            </div>

            <div class="card-body">

                <form method="GET">

                    <div class="row mb-4">

                        <div class="col-md-3">
                            <label>From Date</label>
                            <input type="date" name="from" value="{{ request('from') }}" class="form-control">
                        </div>

                        <div class="col-md-3">
                            <label>To Date</label>
                            <input type="date" name="to" value="{{ request('to') }}" class="form-control">
                        </div>

                        <div class="col-md-3 mt-4">

                            <button type="submit" class="btn btn-primary">
                                Filter
                            </button>

                            <a href="{{ route('wallet.history') }}" class="btn btn-secondary">
                                Reset
                            </a>

                        </div>

                    </div>

                </form>

                <div class="table-responsive">

                    <table class="table table-bordered table-striped">

                        <thead>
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

                            @forelse($wallets as $wallet)
                                <tr>

                                    <td>
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>

                                        @if ($wallet->image)
                                            <img src="{{ asset($wallet->image) }}" width="70" height="70"
                                                class="mb-2">
                                            <br>
                                        @endif

                                        {{ $wallet->student->name ?? 'N/A' }}

                                    </td>

                                    <td>
                                        {{ $wallet->course->course_name ?? 'N/A' }}
                                    </td>

                                    <td>
                                        {{-- ₹{{ number_format($wallet->amount, 2) }} --}}
                                        ₹{{ number_format((float) $wallet->amount, 2) }}
                                    </td>

                                    <td>
                                        {{ $wallet->payment_type == 1 ? 'Debit' : 'Credit' }}
                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($wallet->date)->format('d M Y h:i A') }}
                                    </td>

                                    <td>
                                        {{ $wallet->center->center ?? 'N/A' }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="text-center">
                                        No Match Found
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="text-end mt-3">

                    <h5 class="text-success">
                        Grand Total:
                        ₹{{ number_format($grandTotal, 2) }}
                    </h5>

                </div>

            </div>

        </div>

    </div>
@endsection
