@extends('admin.master')

@section('content')
    <div class="container-fluid">

        <div class="row mb-3">
            <div class="col-md-12">
                <h4>Rejected Wallet Transactions</h4>
            </div>
        </div>

        <div class="card">

            <div class="card-header">
                <h5>Wallet Details</h5>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-striped">

                        <thead>
                            <tr>
                                <th>S.No.</th>
                                <th>Image</th>
                                <th>Transaction</th>
                                <th>Amount</th>
                                <th>Mode</th>
                                <th>Date</th>
                                <th>Center</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($transactions as $transaction)
                                <tr>

                                    <td>{{ $loop->iteration }}</td>

                                    <td>

                                        @if ($transaction->image)
                                            <img src="{{ asset('storage/' . $transaction->image) }}" width="70"
                                                height="70" style="cursor:pointer" data-bs-toggle="modal"
                                                data-bs-target="#imageModal{{ $transaction->id }}">

                                            <!-- Image Modal -->
                                            <div class="modal fade" id="imageModal{{ $transaction->id }}" tabindex="-1">

                                                <div class="modal-dialog modal-lg">

                                                    <div class="modal-content">

                                                        <div class="modal-header">
                                                            <h5 class="modal-title">
                                                                Receipt Image
                                                            </h5>

                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal">
                                                            </button>
                                                        </div>

                                                        <div class="modal-body text-center">

                                                            <img src="{{ asset('storage/' . $transaction->image) }}"
                                                                class="img-fluid">

                                                        </div>

                                                    </div>

                                                </div>

                                            </div>
                                        @endif

                                    </td>

                                    <td>
                                        {{ $transaction->transection }}
                                    </td>

                                    <td>
                                        ₹ {{ number_format($transaction->amount, 2) }}
                                    </td>

                                    <td>

                                        @switch($transaction->payment_mode)
                                            @case(1)
                                                Cash
                                            @break

                                            @case(2)
                                                Cheque
                                            @break

                                            @case(3)
                                                Online Payment
                                            @break
                                        @endswitch

                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($transaction->date)->format('d M Y h:i A') }}
                                    </td>

                                    <td>
                                        {{ $transaction->center->center ?? 'N/A' }}
                                    </td>

                                    <td>
                                        <span class="badge bg-danger">
                                            Rejected
                                        </span>
                                    </td>

                                </tr>

                                @empty

                                    <tr>
                                        <td colspan="8" class="text-center">
                                            No Records Found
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
