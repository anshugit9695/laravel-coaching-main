@extends('admin.master')

@section('content')

<section class="content">

    <div class="container-fluid">

        <!-- PAGE TITLE -->

        <div class="block-header mb-3">

            <ul class="breadcrumb">

                <li class="breadcrumb-item text-danger">

                    <i class="fa fa-file"></i>
                    Student Fee Report

                </li>

            </ul>

        </div>

        <!-- CARD -->

        <div class="card">

            <!-- CARD HEADER -->

            <div class="card-header">

                <div class="d-flex justify-content-between align-items-center flex-wrap">

                    <h4 class="mb-3">

                        Center :
                        {{ $center->center }}

                    </h4>

                </div>

                <!-- SEARCH FORM -->

                <form method="GET"
                      action="{{ route('admin.center.certificate', $centerId) }}">

                    <div class="row">

                        <div class="col-md-3">

                            <label>Start Date</label>

                            <input type="date"
                                   name="start_date"
                                   class="form-control"
                                   value="{{ request('start_date') }}">

                        </div>

                        <div class="col-md-3">

                            <label>End Date</label>

                            <input type="date"
                                   name="end_date"
                                   class="form-control"
                                   value="{{ request('end_date') }}">

                        </div>

                        <div class="col-md-3">

                            <button type="submit"
                                    class="btn btn-success mt-4">

                                Search

                            </button>

                        </div>

                    </div>

                </form>

            </div>

            <!-- CARD BODY -->

            <div class="card-body">

                <div id="printableArea">

                    <div class="table-responsive">

                        <table class="table table-bordered align-middle">

                            <thead class="table-light">

                                <tr class="text-center">

                                    <th>S.No.</th>

                                    <th>Date</th>

                                    <th>Student</th>

                                    <th>Amount</th>

                                </tr>

                            </thead>

                            <tbody>

                                @forelse($fees as $key => $fee)

                                    <tr class="text-center">

                                        <td>

                                            {{ $fees->firstItem() + $key }}

                                        </td>

                                        <td>

                                            {{ \Carbon\Carbon::parse($fee->date)->format('d-m-Y') }}

                                        </td>

                                        <td>

                                            {{ $fee->student->name ?? 'N/A' }}

                                            <br>

                                            <small class="text-muted">

                                                Fees :
                                                ₹{{ $fee->student->fees ?? 0 }}

                                            </small>

                                        </td>

                                        <td>

                                            ₹{{ $fee->amount }}

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="4"
                                            class="text-center text-danger">

                                            No Match Found

                                        </td>

                                    </tr>

                                @endforelse

                                <!-- TOTAL ROW -->

                                <tr class="text-center fw-bold bg-light">

                                    <td></td>

                                    <td>

                                        <h5>

                                            Total Fees

                                        </h5>

                                        ₹{{ $totalFees }}

                                    </td>

                                    <td>

                                        <h5>

                                            Total Paid

                                        </h5>

                                        ₹{{ $totalPaid }}

                                    </td>

                                    <td>

                                        <h5>

                                            Total Due

                                        </h5>

                                        ₹{{ $totalDue }}

                                    </td>

                                </tr>

                            </tbody>

                        </table>

                    </div>

                </div>

                <!-- PAGINATION -->

                <div class="mt-3">

                    {{ $fees->withQueryString()->links() }}

                </div>

                <!-- PRINT BUTTON -->

                <div class="mt-4">

                    <button type="button"
                            onclick="printDiv('printableArea')"
                            class="btn btn-primary">

                        <i class="fa fa-print"></i>
                        Print

                    </button>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection


@section('script')

<script>

function printDiv(divName)
{
    let printContents =
        document.getElementById(divName).innerHTML;

    let originalContents =
        document.body.innerHTML;

    document.body.innerHTML = printContents;

    window.print();

    document.body.innerHTML = originalContents;

    location.reload();
}

</script>

@endsection