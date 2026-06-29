@extends('admin.master')

@section('content')
    <div class="container-fluid">

        <div class="card">
            <div class="card-header">
                <h4>Pending Transaction Details</h4>
            </div>

            <div class="card-body">

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>Image</th>
                            <th>Transaction Id</th>
                            <th>Amount</th>
                            <th>Mode</th>
                            <th>Date</th>
                            <th>Center</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($transactions as $key => $transaction)
                            <tr>

                                <td>{{ $key + 1 }}</td>

                                <td>

                                    <img src="{{ asset('certificate/center/' . $transaction->image) }}" width="70"
                                        data-bs-toggle="modal" data-bs-target="#imageModal{{ $transaction->id }}">

                                    <!-- Modal -->

                                    <div class="modal fade" id="imageModal{{ $transaction->id }}" tabindex="-1">

                                        <div class="modal-dialog modal-lg">

                                            <div class="modal-content">

                                                <div class="modal-header">
                                                    <h5>Image Preview</h5>

                                                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                                                    </button>
                                                </div>

                                                <div class="modal-body">

                                                    <img src="{{ asset('certificate/center/' . $transaction->image) }}"
                                                        class="img-fluid">

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </td>

                                <td>{{ $transaction->transection }}</td>

                                <td>{{ $transaction->amount }}</td>

                                <td>
                                    @if ($transaction->payment_mode == 1)
                                        Cash
                                    @elseif($transaction->payment_mode == 2)
                                        Cheque
                                    @elseif($transaction->payment_mode == 3)
                                        Online Payment
                                    @endif
                                </td>

                                <td>{{ $transaction->date }}</td>

                                <td>
                                    {{ $transaction->center->center ?? '' }}
                                </td>

                                <td>

                                    <form action="{{ route('wallet.updateStatus') }}" method="POST">

                                        @csrf

                                        <input type="hidden" name="id" value="{{ $transaction->id }}">

                                        <select name="status" class="form-control" onchange="this.form.submit()">

                                            <option value="0" {{ $transaction->status == 0 ? 'selected' : '' }}>
                                                Pending
                                            </option>

                                            <option value="1" {{ $transaction->status == 1 ? 'selected' : '' }}>
                                                Accept
                                            </option>

                                            <option value="2" {{ $transaction->status == 2 ? 'selected' : '' }}>
                                                Reject
                                            </option>

                                        </select>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center">
                                    No Record Found
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>
        </div>

    </div>
@endsection
