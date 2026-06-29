@extends('centre.master')

@section('content')

    <div class="container-fluid">

        <div class="row mb-3">
            <div class="col-12">
                <h4 class="page-title">Wallet</h4>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row">

            {{-- Bank Details --}}
            <div class="col-lg-6 col-md-6">
                <div class="card">
                    <div class="card-body text-center">

                        {!! $bankDetails->description ?? '' !!}

                        <p>
                            {!! $bankDetails->description2 ?? '' !!}
                        </p>

                    </div>
                </div>
            </div>

            {{-- QR Image --}}
            <div class="col-lg-6 col-md-6">
                <div class="card">
                    <div class="card-body text-center">

                        @if (!empty($bankDetails->file))
                            <img src="{{ asset($bankDetails->file) }}" class="img-fluid"
                                style="max-height:300px;">
                        @endif

                    </div>
                </div>
            </div>

            {{-- Wallet Balance --}}
            <div class="col-lg-6 col-md-6">
                <div class="card">
                    <div class="card-body text-center">

                        <h3>Wallet Details</h3>

                        <h4 class="text-success">
                            ₹ {{ number_format($walletBalance, 2) }}
                        </h4>

                        <a href="{{ route('centre.wallet.history') }}" class="btn btn-info btn-sm">
                            Wallet History
                        </a>

                    </div>
                </div>
            </div>

        </div>

        {{-- Add Wallet Request --}}
        <div class="card mt-3">

            <div class="card-header">
                <h4>Add Wallet Request</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('centre.wallet.store') }}" method="POST" enctype="multipart/form-data">

                    @csrf

                    <input type="hidden" name="payment_type" value="1">

                    <div class="row">

                        <div class="col-md-3 mb-3">
                            <label class="form-label">
                                Transaction ID
                            </label>

                            <input type="text" name="transection" class="form-control" value="{{ old('transection') }}"
                                required>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label">
                                Amount
                            </label>

                            <input type="number" name="amount" class="form-control" value="{{ old('amount') }}" required>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label">
                                Payment Mode
                            </label>

                            <select name="payment_mode" class="form-select" required>

                                <option value="">Select</option>

                                <option value="1">
                                    Cash
                                </option>

                                <option value="2">
                                    Cheque
                                </option>

                                <option value="3">
                                    Online Payment
                                </option>

                            </select>
                        </div>

                        <div class="col-md-3 mb-3">

                            <label class="form-label">
                                Upload Receipt
                            </label>

                            <input type="file" name="image" class="form-control">

                            <small class="text-danger">
                                Image should be jpeg/png and less than 1 MB.
                            </small>

                        </div>

                    </div>

                    <button type="submit" class="btn btn-success">
                        Submit Request
                    </button>

                </form>

            </div>
        </div>

        {{-- Wallet Listing --}}
        <div class="card mt-3">

            <div class="card-header">
                <h4>Wallet Details</h4>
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
                                <th>Type</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Action</th>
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
                                            <img src="{{ asset('storage/' . $wallet->image) }}" width="70"
                                                height="70" style="object-fit:cover;">
                                        @endif

                                    </td>

                                    <td>
                                        {{ $wallet->transection }}
                                    </td>

                                    <td>
                                        ₹ {{ $wallet->amount }}
                                    </td>

                                    <td>

                                        @if ($wallet->payment_mode == 1)
                                            Cash
                                        @elseif($wallet->payment_mode == 2)
                                            Cheque
                                        @elseif($wallet->payment_mode == 3)
                                            Online Payment
                                        @endif

                                    </td>

                                    <td>

                                        @if ($wallet->payment_type == 1)
                                            Credit
                                        @else
                                            Debit
                                        @endif

                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($wallet->date)->format('d M Y h:i A') }}
                                    </td>

                                    <td>

                                        @if ($wallet->status == 1)
                                            <span class="badge bg-success">
                                                Approved
                                            </span>
                                        @elseif($wallet->status == 2)
                                            <span class="badge bg-danger">
                                                Rejected
                                            </span>
                                        @else
                                            <span class="badge bg-warning text-dark">
                                                Pending
                                            </span>
                                        @endif

                                    </td>

                                    <td>

                                        <form action="{{ route('centre.wallet.delete', $wallet->id) }}" method="POST">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure?')">

                                                Delete

                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="9" class="text-center">
                                        No Record Found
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
