@extends('admin.master')

@section('content')
    <div class="container-fluid">

        <div class="row">

            <div class="col-md-12">

                <div class="card">

                    <div class="card-body">

                        <h3 class="mb-4">
                            <i class="fa fa-id-card"></i> Employee ID Card
                        </h3>

                        {{-- PRINT AREA --}}
                        <div id="printableArea" style="position:relative;width:350px;">

                            {{-- BACKGROUND IMAGE --}}
                            <img src="{{ asset($element2['emp_idcard'] ?? '') }}" style="width:350px;height:451px;">

                            {{-- CARD CONTENT --}}
                            <div
                                style="position:absolute;
                                    top:0;
                                    left:0;
                                    width:100%;
                                    height:100%;">

                                {{-- TOP --}}
                                <div class="text-center pt-3">

                                    <div
                                        style="font-size:11px;
                                            font-weight:bold;
                                            color:#0000eb;">

                                        {{ $element['name'] ?? '' }}

                                    </div>

                                    <img src="{{ asset($element2['logos'] ?? '') }}"
                                        style="margin-top:10px;
                                            border-radius:100%;
                                            width:70px;
                                            height:70px;">

                                </div>

                                {{-- EMPLOYEE IMAGE --}}
                                <div class="text-center mt-3">

                                    <img src="{{ asset($staff->image) }}"
                                        style="border-radius:10px;
                                            width:70px;
                                            height:70px;">

                                </div>

                                {{-- DETAILS --}}
                                <div style="padding:15px 35px;">

                                    <table class="table table-borderless table-sm" style="font-size:13px;">

                                        <tr>
                                            <td><b>ID NO.</b></td>

                                            <td>
                                                {{ ($element['prifix'] ?? '') . $staff->id }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td><b>Name</b></td>

                                            <td>
                                                {{ ucfirst($staff->name) }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td><b>Father</b></td>

                                            <td>
                                                {{ ucfirst($staff->father) }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td><b>D.O.B</b></td>

                                            <td>
                                                {{ \Carbon\Carbon::parse($staff->dob)->format('d-m-Y') }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td><b>Qualification</b></td>

                                            <td>
                                                {{ $staff->qualification }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td><b>Designation</b></td>

                                            <td>
                                                {{ $staff->post }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td><b>Phone</b></td>

                                            <td>
                                                {{ $staff->phone }}
                                            </td>
                                        </tr>

                                    </table>

                                    {{-- SIGNATURE --}}
                                    <div class="text-end mt-3">

                                        <img src="{{ asset($element2['sign'] ?? '') }}" style="width:100px;height:50px;">

                                    </div>

                                </div>

                            </div>

                        </div>

                        {{-- PRINT BUTTON --}}
                        <div class="mt-4">

                            <button type="button" onclick="printDiv('printableArea')" class="btn btn-primary">

                                <i class="fa fa-print"></i> Print
                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection


@section('script')
    <script>
        function printDiv(divName) {
            var printContents =
                document.getElementById(divName).innerHTML;

            var originalContents =
                document.body.innerHTML;

            document.body.innerHTML = printContents;

            window.print();

            document.body.innerHTML = originalContents;
        }
    </script>
@endsection
