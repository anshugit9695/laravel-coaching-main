@extends('admin.master')

@section('content')

<div class="container mt-4">

    <!-- BREADCRUMB / HEADER -->
    <div class="bg-body-secondary p-3 mb-3 rounded shadow-sm d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <span class="me-2 text-danger fs-5">
                <i class="bx bx-edit"></i>
            </span>
            <h5 class="mb-0 text-danger fw-semibold">Edit Expense</h5>
        </div>
        <div>
            <a href="{{ route('admin.expance') }}" class="btn btn-secondary btn-sm">
                Back to Expenses
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- EDIT EXPENSE CARD -->
    <div class="card p-4 shadow-sm mb-4">
        <h5 class="mb-3 fw-semibold text-dark-emphasis">Update Expense Details</h5>

        <form method="POST" action="{{ route('admin.expance.update', $expance->id) }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">

                <div class="col-md-3">
                    <label class="fw-semibold mb-1">Date</label>
                    <input type="date" name="date" class="form-control" value="{{ $expance->date }}" required>
                </div>

                <div class="col-md-3">
                    <label class="fw-semibold mb-1">Amount (₹)</label>
                    <input type="number" name="amount" step="0.01" class="form-control" value="{{ $expance->amount }}" required>
                </div>

                <div class="col-md-3">
                    <label class="fw-semibold mb-1">Paid To</label>
                    <input type="text" name="paid_to" class="form-control" value="{{ $expance->paid_to }}">
                </div>

                <div class="col-md-3">
                    <label class="fw-semibold mb-1">Source</label>
                    <input type="text" name="source" class="form-control" value="{{ $expance->source }}">
                </div>

                <div class="col-md-3">
                    <label class="fw-semibold mb-1">Payment Mode</label>
                    <input type="text" name="payment_mode" class="form-control" value="{{ $expance->payment_mode }}">
                </div>

                <div class="col-md-3">
                    <label class="fw-semibold mb-1">Category</label>
                    <input type="text" name="category" class="form-control" value="{{ $expance->category }}" required>
                </div>

                <div class="col-md-3">
                    <label class="fw-semibold mb-1">Entry By</label>
                    <input type="text" name="entry_by" class="form-control" value="{{ $expance->description }}">
                </div>

                <div class="col-md-3">
                    <label class="fw-semibold mb-1 d-block">Bill/Invoice/Receipt</label>
                    @if($expance->receipt)
                        <div class="mb-2">
                            <a href="{{ asset($expance->receipt) }}" target="_blank" class="small text-decoration-none">
                                <i class="bx bx-file text-primary"></i> View Current Receipt
                            </a>
                        </div>
                    @endif
                    <input type="file" name="receipt" class="form-control" accept="image/*,application/pdf">
                </div>

                <div class="col-md-12">
                    <label class="fw-semibold mb-1">Remarks/Description</label>
                    <textarea name="remarks" class="form-control" rows="2">{{ $expance->remarks }}</textarea>
                </div>

            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-success btn-sm px-4">
                    <i class="bx bx-save"></i> Save Changes
                </button>
            </div>
        </form>
    </div>

</div>

@endsection
