@extends('centre.master')

@section('content')
    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h3>Instalment Report</h3>
            </div>

            <div class="card-body">

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Student Details --}}
                <div class="row">

                    <div class="col-md-6 mb-2">
                        <h5 class="bg-primary text-white p-2">
                            Name : {{ $student->name }}
                        </h5>
                    </div>

                    <div class="col-md-6 mb-2">
                        <h5 class="bg-primary text-white p-2">
                            Father Name : {{ $student->guardian }}
                        </h5>
                    </div>

                    <div class="col-md-6 mb-2">
                        <h5 class="bg-primary text-white p-2">
                            Course :
                            {{ $student->courseData->course_name ?? '-' }}
                        </h5>
                    </div>

                    <div class="col-md-6 mb-2">
                        <h5 class="bg-primary text-white p-2">
                            Joining Date :
                            {{ date('d-m-Y', strtotime($student->joining_date)) }}
                        </h5>
                    </div>

                </div>

                {{-- Fee Summary --}}
                <div class="row mt-3">

                    <div class="col-md-3">
                        <div class="card border-primary">
                            <div class="card-body text-center">
                                <h5>Course Fees</h5>
                                <strong>
                                    ₹ {{ number_format($courseFee, 2) }}
                                </strong>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <h5>Paid Fees</h5>
                                <strong>
                                    ₹ {{ number_format($paidAmount, 2) }}
                                </strong>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card bg-danger text-white">
                            <div class="card-body text-center">
                                <h5>Due Fees</h5>
                                <strong>
                                    ₹ {{ number_format($dueAmount, 2) }}
                                </strong>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body text-center">
                                <h5>Discount</h5>
                                <strong>
                                    ₹ {{ number_format($discount, 2) }}
                                </strong>
                            </div>
                        </div>
                    </div>

                </div>

                <hr>

                {{-- Add Instalment --}}
                <form method="POST" action="{{ route('centre.instalment.store', $student->stu_id) }}">
                    @csrf
                    {{-- <input type="hidden" name="stu_id" value="{{ $student->stu_id }}"> --}}
                    <div class="row">

                        <div class="col-md-3">
                            <label>Date</label>
                            <input type="date" name="date" class="form-control" required>
                        </div>

                        <div class="col-md-3">
                            <label>Amount</label>
                            <input type="number" name="amount" class="form-control" step="0.01" required>
                        </div>

                        <div class="col-md-3">
                            <button type="submit" class="btn btn-success mt-4">
                                Submit
                            </button>
                        </div>

                    </div>
                </form>

                <hr>

                {{-- Instalment List --}}
                <div class="table-responsive">

                    <table class="table table-bordered table-striped">

                        <thead>
                            <tr>
                                <th>S.No.</th>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Remark</th>
                                <th>Status</th>
                                <th width="300">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($instalments as $key => $inst)
                                @php
                                    $feePaid = \App\Models\Fee::where('inst_id', $inst->id)->first();
                                @endphp

                                <tr>

                                    <td>{{ $key + 1 }}</td>

                                    <td>
                                        {{ date('d-m-Y', strtotime($inst->date)) }}
                                    </td>

                                    <td>
                                        ₹ {{ number_format($inst->amount, 2) }}
                                    </td>

                                    <td>
                                        {{ $inst->remark }}
                                    </td>

                                    <td>

                                        @if ($feePaid)
                                            <span class="badge bg-success">
                                                Completed
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                Pending
                                            </span>
                                        @endif

                                    </td>

                                    <td>

                                        @if ($feePaid)
                                            <a href="#" class="btn btn-info btn-sm">
                                                Print Receipt
                                            </a>
                                        @else
                                            <form method="POST"
                                                action="{{ route('centre.instalment.pay', $student->stu_id) }}"
                                                style="display:inline-block;">

                                                @csrf

                                                <input type="hidden" name="inst_id" value="{{ $inst->id }}">

                                                <input type="hidden" name="date" value="{{ $inst->date }}">

                                                <input type="hidden" name="amount" value="{{ $inst->amount }}">

                                                <button type="submit" class="btn btn-warning btn-sm">
                                                    Pay Fees
                                                </button>

                                            </form>
                                        @endif

                                        {{-- Edit Button --}}
                                        {{-- <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#editModal{{ $inst->id }}">
                                            Edit
                                        </button> --}}

                                        {{-- Delete --}}
                                        <form method="POST" action="{{ route('centre.instalment.delete', $inst->id) }}"
                                            style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Delete this instalment?')">
                                                Delete
                                            </button>
                                        </form>

                                    </td>

                                </tr>

                                {{-- Edit Modal --}}
                                <div class="modal fade" id="editModal{{ $inst->id }}" tabindex="-1">

                                    <div class="modal-dialog">
                                        <div class="modal-content">

                                            <form method="POST"
                                                action="{{ route('centre.instalment.update', $inst->id) }}">

                                                @csrf
                                                @method('PUT')

                                                <div class="modal-header">
                                                    <h5 class="modal-title">
                                                        Update Instalment
                                                    </h5>

                                                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                                                    </button>
                                                </div>

                                                <div class="modal-body">

                                                    <div class="mb-3">
                                                        <label>Date</label>
                                                        <input type="date" name="date" class="form-control"
                                                            value="{{ $inst->date }}">
                                                    </div>

                                                    <div class="mb-3">
                                                        <label>Amount</label>
                                                        <input type="number" name="amount" class="form-control"
                                                            value="{{ $inst->amount }}">
                                                    </div>

                                                    <div class="mb-3">
                                                        <label>Remark</label>
                                                        <input type="text" name="remark" class="form-control"
                                                            value="{{ $inst->remark }}">
                                                    </div>

                                                </div>

                                                <div class="modal-footer">

                                                    <button type="submit" class="btn btn-success">
                                                        Save Changes
                                                    </button>

                                                </div>

                                            </form>

                                        </div>
                                    </div>

                                </div>

                            @empty

                                <tr>
                                    <td colspan="6" class="text-center text-danger">
                                        No Instalments Found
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
