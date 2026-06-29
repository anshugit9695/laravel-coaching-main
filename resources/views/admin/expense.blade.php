@extends('admin.master')

@section('content')

<div class="container mt-4">

    <!-- HEADER / BREADCRUMB -->
    <div class="bg-body-secondary p-3 mb-3 rounded shadow-sm d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <span class="me-2 text-danger fs-5">
                <i class="bx bx-money"></i>
            </span>
            <h5 class="mb-0 text-danger fw-semibold">Expenses</h5>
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

    <!-- ADD EXPENSE FORM -->
    <div class="card p-4 shadow-sm mb-4">
        <h5 class="mb-3 fw-semibold text-dark-emphasis">Add New Expense</h5>

        <form method="POST" action="{{ route('admin.expance.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">

                <div class="col-md-3">
                    <label class="fw-semibold mb-1">Date</label>
                    <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>

                <div class="col-md-3">
                    <label class="fw-semibold mb-1">Amount (₹)</label>
                    <input type="number" name="amount" step="0.01" class="form-control" placeholder="Enter Amount" required>
                </div>

                <div class="col-md-3">
                    <label class="fw-semibold mb-1">Paid To</label>
                    <input type="text" name="paid_to" class="form-control" placeholder="Recipient Name">
                </div>

                <div class="col-md-3">
                    <label class="fw-semibold mb-1">Source</label>
                    <input type="text" name="source" class="form-control" placeholder="Funding Source">
                </div>

                <div class="col-md-3">
                    <label class="fw-semibold mb-1">Payment Mode</label>
                    <input type="text" name="payment_mode" class="form-control" placeholder="Cash, Online, Card, etc.">
                </div>

                <div class="col-md-3">
                    <label class="fw-semibold mb-1">Category</label>
                    <input type="text" name="category" class="form-control" placeholder="Category Name" required>
                </div>

                <div class="col-md-3">
                    <label class="fw-semibold mb-1">Entry By</label>
                    <input type="text" name="entry_by" class="form-control" placeholder="Staff Name">
                </div>

                <div class="col-md-3">
                    <label class="fw-semibold mb-1">Bill/Invoice/Receipt</label>
                    <input type="file" name="receipt" class="form-control" accept="image/*,application/pdf">
                </div>

                <div class="col-md-12">
                    <label class="fw-semibold mb-1">Remarks/Description</label>
                    <textarea name="remarks" class="form-control" rows="2" placeholder="Description/Remarks"></textarea>
                </div>

            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary btn-sm px-4">
                    <i class="bx bx-plus"></i> Add
                </button>
            </div>
        </form>
    </div>

    <!-- FILTER DATE SEARCH -->
    <div class="card p-3 shadow-sm mb-4">
        <form method="GET" action="{{ route('admin.expance') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="fw-semibold mb-1">From Date</label>
                <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
            </div>
            <div class="col-md-4">
                <label class="fw-semibold mb-1">To Date</label>
                <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary btn-sm px-3 me-2">Search</button>
                <a href="{{ route('admin.expance') }}" class="btn btn-light btn-sm border px-3">Reset</a>
            </div>
        </form>
    </div>

    <!-- TABLE -->
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr class="bg-body-secondary">
                        <th>S.No</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Paid To</th>
                        <th>Source</th>
                        <th>Mode</th>
                        <th>Category</th>
                        <th>Entry By</th>
                        <th>Receipt</th>
                        <th>Remarks</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($expances as $row)
                        <tr>
                            <td>{{ ($expances->currentPage() - 1) * $expances->perPage() + $loop->iteration }}</td>
                            <td>{{ $row->date }}</td>
                            <td>₹{{ number_format($row->amount, 2) }}</td>
                            <td>{{ $row->paid_to }}</td>
                            <td>{{ $row->source }}</td>
                            <td>{{ $row->payment_mode }}</td>
                            <td>{{ $row->category }}</td>
                            <td>{{ $row->description }}</td>
                            <td>
                                @if($row->receipt)
                                    <a href="{{ asset($row->receipt) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                        <i class="bx bx-file"></i> View
                                    </a>
                                @else
                                    <span class="text-muted small">No File</span>
                                @endif
                            </td>
                            <td>{{ $row->remarks }}</td>
                            <td>
                                <a href="{{ route('admin.expance.edit', $row->id) }}" class="btn btn-success btn-sm me-1">
                                    <i class="bx bx-pencil"></i> Edit
                                </a>
                                <a href="{{ route('admin.expance.delete', $row->id) }}" class="btn btn-danger btn-sm" onclick="return confirm('Delete this expense?')">
                                    <i class="bx bx-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center py-4 text-muted">
                                No records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                @if($total_amount > 0)
                    <tfoot>
                        <tr class="bg-body-secondary fw-bold">
                            <td colspan="2" class="text-end">Total Amount:</td>
                            <td>₹{{ number_format($total_amount, 2) }}</td>
                            <td colspan="8"></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>

        @if($expances->hasPages())
            <div class="card-footer bg-transparent py-3">
                {{ $expances->links() }}
            </div>
        @endif
    </div>

</div>

@endsection