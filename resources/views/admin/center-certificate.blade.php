@extends('admin.master')

@section('content')
    <section class="content">

        <div class="container-fluid">

            <div class="row clearfix mb-5">

                <div id="printableArea" style="width:900px; margin:0 auto; position:relative; min-height:1300px;">


                    <div class="col-12 p-0 text-center">

                        <!-- CERTIFICATE BG -->

                        <img src="{{ asset($element2['center_cert'] ?? '') }}" style="width:900px;height:1270px;">

                        <div class="body table-responsive result" style="padding-top:50px;
                                            margin-top:-1250px;
                                            position:relative;
                                            z-index:10;">

                            <!-- TOP TABLE -->

                            <table width="700" style="margin:0 auto;
                                                  max-width:100%;
                                                  font-weight:bold;
                                                  font-family:calibri;
                                                  font-size:15px;
                                                  margin-top:81px;">

                                <tbody>

                                   <tr>
    <td width="435" style="text-align:left;">
        <span style="color:#984806;font-size:20px;">
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            {{ $center->code }}
        </span>
    </td>

    <td width="120"></td>

    <td>
        <span style="color:#984806;font-size:20px;">
            {{ \Carbon\Carbon::parse($center->issue)->format('d/m/Y') }}
        </span>
    </td>
</tr>

                                    <tr>

                                        <td colspan="3" align="center" style="font-size:19px;
                                                           font-weight:bolder;
                                                           color:#984806;">

                                            {{ $element['iso'] ?? '' }}

                                        </td>

                                    </tr>

                                    <tr>

                                        <td colspan="3">

                                            <p align="center" style="font-size:30px;
                                                              margin-top:60px;
                                                              font-family:'Sansita Swashed', cursive;
                                                              text-decoration:underline;">

                                                Certificate Of Registration

                                            </p>

                                        </td>

                                    </tr>

                                    <tr>

                                        <td colspan="3" align="center" style="font-size:14px;
                                                           line-height:25px;
                                                           font-weight:bold;">

                                            This is to Certify that the Management System of the

                                            <h4 style="color:#c00000;">

                                                '{{ $center->center }}'

                                            </h4>

                                            {{ $center->address }},
                                            {{ $center->city }},
                                            {{ $center->state }} -
                                            {{ $center->pin }}

                                            <br>

                                            <span style="color:#c00000;">

                                                {{ $center->person_name }}

                                            </span>

                                            has Been Assessed and found to comply
                                            with the Requirement to Open Branch

                                            <br><br>

                                            The Quality Management System is Applicable to
                                            Providing Quality Education to the Students
                                            in the field of Computer Education

                                            <h4 style="color:#c00000;">

                                                "{{ $center->description ?? '' }}"

                                            </h4>

                                            <h4>

                                                CERTIFICATE NO.
                                                {{ $center->cer_no }}

                                            </h4>

                                        </td>

                                    </tr>

                                </tbody>

                            </table>

                            <!-- DATE TABLE -->

                            <table width="650" style="margin:0 auto;
                                                  font-weight:bold;
                                                  font-family:calibri;
                                                  font-size:15px;">

                                <tbody>

                                    <tr>

                                        <td>

                                            <h4 align="center">

                                                Issue Date:
                                                {{ \Carbon\Carbon::parse($center->issue)->format('d/m/Y') }}

                                            </h4>

                                            <h4 align="center">

                                                Valid Date:
                                                {{ \Carbon\Carbon::parse($center->valid)->format('d/m/Y') }}

                                            </h4>

                                        </td>

                                        <td>

                                            <h4 align="center">

                                                1st Surveillance:
                                                {{ \Carbon\Carbon::parse($center->serv_first)->format('d/m/Y') }}

                                            </h4>

                                            <h4 align="center">

                                                2nd Surveillance:
                                                {{ \Carbon\Carbon::parse($center->serv_second)->format('d/m/Y') }}

                                            </h4>

                                        </td>

                                    </tr>

                                </tbody>

                            </table>

                            <!-- FOOTER -->

                            <table width="650" style="margin:0 auto;
                                                  font-weight:bold;
                                                  font-family:calibri;
                                                  font-size:15px;">

                                <tbody>

                                    <tr>

                                        <td colspan="3">

                                            <h6 align="center">

                                                *After Successful Completion of Surveillance Audit,
                                                New Certificate shall be issued.

                                            </h6>

                                            <hr>

                                            <div class="d-flex justify-content-center gap-3 flex-wrap">

                                                <img src="{{ asset('images/corporate.png') }}" width="90">

                                                <img src="{{ asset('images/tech.png') }}" width="90">

                                                <img src="{{ asset('images/msme2.png') }}" width="90">

                                                <img src="{{ asset('images/digital1.png') }}" width="90">

                                                <img src="{{ asset('images/iso2.png') }}" width="90">

                                            </div>

                                            <hr>

                                        </td>

                                    </tr>

                                    <tr>

                                        <td width="70%"></td>

                                        <td align="center">

                                            <img src="{{ asset($element2['sign'] ?? '') }}" width="100">

                                            <br><br>

                                            <span style="color:#984806;">

                                                {{ $element['name'] ?? '' }}

                                            </span>

                                            <br>

                                            <span style="font-size:14px;">

                                                Authorized Signatory

                                            </span>

                                        </td>

                                    </tr>

                                </tbody>

                            </table>

                            <!-- QR -->

                            <div class="text-end mt-4 pe-5">

                                <div id="qrcode"></div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- PRINT BUTTON -->

            <div style="clear:both; height:40px;"></div>

            <div class="text-center mt-4">
                <button type="button" onclick="printDiv('printableArea')" class="btn btn-primary">
                    <i class="fa fa-print"></i> Print
                </button>
            </div>

        </div>

    </section>
@endsection


@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {

            new QRCode(document.getElementById("qrcode"), {

                text: "{{ $center->person_name }} is certified center of {{ $center->center }} whose center code is {{ $center->code }} and certificate No. is {{ $center->cer_no }}",

                width: 150,
                height: 150

            });

        });

        function printDiv(divName) {
            var printContents = document.getElementById(divName).innerHTML;

            var originalContents = document.body.innerHTML;

            document.body.innerHTML = printContents;

            window.print();

            document.body.innerHTML = originalContents;

            location.reload();
        }
    </script>
@endsection