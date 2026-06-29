@extends('centre.master')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Sansita+Swashed:wght@300;400;500;600;700&family=Roboto+Slab:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <section class="content">
        <div class="container-fluid">
            <div class="row clearfix">
                <div class="col-xs-12 col-sm-12">
                    <div class="card">
                        <div class="body">

                            @php
                                $prefix = $element->prifix ?? 'SKIITM00';
                                $regPrefix = $element->{'registration-prifix'} ?? 'REG202500';

                                // Totals to get percentage & grade
                                $totalTheory = 0; $totalPractical = 0; $totalMin = 0;
                                $totalFull = 0; $totalGot = 0;
                                foreach($marks as $m) {
                                    $totalTheory += $m->theory;
                                    $totalPractical += $m->practical;
                                    $totalMin += $m->min_marks;
                                    $totalFull += $m->full;
                                    $totalGot += $m->got;
                                }
                                $percentage = $totalFull > 0 ? round(($totalGot / $totalFull) * 100) : 0;
                                if ($percentage >= 85) $grade = 'A+';
                                elseif ($percentage >= 75) $grade = 'A';
                                elseif ($percentage >= 60) $grade = 'B';
                                elseif ($percentage >= 40) $grade = 'C';
                                else $grade = 'F';

                                $resType = $student->res_type ?? 'Certificate';
                            @endphp

                            <div id="printableArea">
                                <div class="cert-print-container">
                                    {{-- TOP ROW: Roll No | Logo | Reg No --}}
                                    <table width="100%" style="margin:0 auto;max-width:100%;font-weight:bold;font-family:calibri;font-size:15px;margin-top:50px;" cellpadding="0" cellspacing="0">
                                        <tbody>
                                            <tr>
                                                <td width="480">
                                                    <span style="color:#002060; margin-left: 12px;">Roll. No.</span><br>
                                                    <span style="color:#984806 !important;font-size:20px;">&nbsp;&nbsp; {{ $prefix . $student->stu_id }}</span>
                                                </td>
                                                <td>
                                                    @if(!empty($center->company_logo) && file_exists(public_path($center->company_logo)))
                                                        <img src="{{ asset($center->company_logo) }}" style="margin-left:-120px;right:20px;width:110px;">
                                                    @endif
                                                </td>
                                                <td align="right" width="120">
                                                    @php
                                                        $image = (!empty($student->image) && file_exists(public_path($student->image)))
                                                            ? asset($student->image)
                                                            : asset('admin/assets/images/users/avatar-1.jpg');
                                                    @endphp
                                                    <img src="{{ $image }}" width="120" height="130" style="position:absolute;max-height:120px;height:130px;border:1px solid #000;margin-top:100px;right:90px;object-fit:cover;">
                                                </td>
                                                <td align="">
                                                    <span style="color:#002060;">Reg. No.</span><br>
                                                    <span style="color:#984806 !important;font-size:20px;">{{ $regPrefix . $student->stu_id }}</span>
                                                </td>
                                            </tr>

                                            {{-- ISO --}}
                                            @if(!empty($element->iso))
                                                <tr>
                                                    <td align="center" width="120" valign="top"></td>
                                                    <td style="text-align:center;font-size:17.5px;font-weight:400;line-height:22px;color:#984806 !important;">
                                                        <b>{{ $element->iso }}</b>
                                                    </td>
                                                    <td align="center" width="150" valign="top"></td>
                                                </tr>
                                            @endif

                                            {{-- HEADER DESCRIPTION --}}
                                            @if(!empty($element->{'header-description'}))
                                                <tr>
                                                    <td colspan="3" style="text-align:center;font-size:16px;font-weight:400;line-height:22px;color:#000;font-family:'Roboto Slab',serif;">
                                                        <p style="margin-top:10px;">{{ $element->{'header-description'} }}</p>
                                                    </td>
                                                </tr>
                                            @endif

                                            {{-- DIPLOMA / CERTIFICATE TITLE --}}
                                            <tr>
                                                <td colspan="3" style="padding-top:20px;">
                                                    <p align="center" style="color:#984806 !important;font-weight:bold;margin-left:80px;font-family:'Sansita Swashed',cursive;font-size:40px;margin-bottom:0;">
                                                        {{ $resType }}
                                                    </p>
                                                    <p align="center" style="color:#EA3323 !important;font-family:'Sansita Swashed',cursive;font-size:25px;margin-left:80px;margin-top:5px;">
                                                        This {{ $resType }} is Awarded to
                                                    </p>
                                                </td>
                                            </tr>

                                            {{-- AWARD DETAIL --}}
                                            <tr>
                                                <td colspan="3" valign="top" style="font-size:17px;text-align:center;padding-top:20px;line-height:28px;">
                                                    <span style="color:#000000 !important;font-size:20px;margin-left:80px;font-weight:bold;">{{ $student->gender == 2 ? 'Miss.' : 'Mr.' }} </span>
                                                    <span style="color:#984806 !important;font-size:20px;font-weight:bold;">{{ $student->name }}</span>

                                                    <span style="color:#EA3323 !important;font-size:20px;font-weight:bold;margin: 0 4px;">
                                                        @if($student->guardian_type == 1)
                                                            {{ $student->gender == 2 ? 'D' : 'S' }}
                                                        @else
                                                            W
                                                        @endif/O
                                                    </span>
                                                    <span style="color:#984806 !important;font-size:20px;font-weight:bold;">{{ $student->guardian ?? $student->father ?? '' }}</span>
                                                    <br>

                                                    <span style="color:#000000 !important;font-size:20px;font-weight:bold;">In Recognition of Successful Completion</span>
                                                    <br>
                                                    <span style="color:#984806 !important;font-size:20px;margin-left:80px;font-weight:bold;">
                                                        {{ $course->course_name ?? '' }}
                                                    </span>
                                                    <span style="color:#000000 !important;font-size:20px;font-weight:bold;">In the Grade</span>
                                                    <span style="color:#984806 !important;font-size:20px;font-weight:bold;">{{ $grade }}</span>
                                                    <br><br>

                                                    <span style="color:#000000 !important;margin-left:80px;font-weight:bold;">At </span>
                                                    <span style="color:#EA3323 !important;font-family:'Sansita Swashed',cursive;font-size:23px;font-weight:bold;">{{ $center->center ?? '' }}</span><br>
                                                    <span style="color:#984806 !important;margin-left:80px;font-weight:bold;">{{ $center->address ?? '' }}</span>
                                                    <br><br>

                                                    <span style="color:#000000 !important;margin-left:80px;font-weight:bold;">Course Duration</span><br>
                                                    <span style="color:#984806 !important;margin-left:90px;font-weight:bold;">{{ $student->course_duration ?? '' }}</span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    {{-- PERFORMANCE TABLE --}}
                                    <table width="80%" style="margin:40px auto 0;max-width:100%;font-weight:bold;font-family:calibri;font-size:15px;padding:0;line-height:18px;font-weight:normal;color:#000;font-size:11px;" cellpadding="0" cellspacing="0" border="0">
                                        <tr style="border:1px solid;color:#FFFFFF !important;background:#000000 !important;">
                                            <td style="padding:5px;color:#FFFFFF !important;background:#000000 !important;">Performance:</td>
                                            <td style="padding:5px;color:#FFFFFF !important;background:#000000 !important;" align="center">Excellent</td>
                                            <td style="padding:5px;color:#FFFFFF !important;background:#000000 !important;" align="center">Very Good</td>
                                            <td style="padding:5px;color:#FFFFFF !important;background:#000000 !important;" align="center">Good</td>
                                            <td style="padding:5px;color:#FFFFFF !important;background:#000000 !important;" align="center">Satisfactory</td>
                                            <td style="padding:5px;color:#FFFFFF !important;background:#000000 !important;" align="center">Failure</td>
                                        </tr>
                                        <tr style="border:1px solid;">
                                            <td style="padding:5px;">Mark Range:</td>
                                            <td style="padding:5px;" align="center">(85% - 100%)</td>
                                            <td style="padding:5px;" align="center">(75% - 84%)</td>
                                            <td style="padding:5px;" align="center">(60% - 74%)</td>
                                            <td style="padding:5px;" align="center">(40% - 59%)</td>
                                            <td style="padding:5px;" align="center">(Below 40%)</td>
                                        </tr>
                                        <tr style="border:1px solid;">
                                            <td style="padding:5px;">Grade:</td>
                                            <td style="padding:5px;" align="center">(A+)</td>
                                            <td style="padding:5px;" align="center">(A)</td>
                                            <td style="padding:5px;" align="center">(B)</td>
                                            <td style="padding:5px;" align="center">(C)</td>
                                            <td style="padding:5px;" align="center">(F)</td>
                                        </tr>
                                    </table>

                                    {{-- SIGNATURES --}}
                                    <table width="93%" style="margin:45px auto 0;max-width:100%;font-weight:bold;font-family:calibri;font-size:15px;padding:0;line-height:18px;font-weight:normal;color:#000;font-size:11px;" cellpadding="0" cellspacing="0" border="0">
                                        <tbody>
                                            <tr>
                                                <td colspan="3">
                                                    <table width="650px" height="60px" style="margin:0 auto;max-width:100%;" cellpadding="0" cellspacing="0">
                                                        <tbody>
                                                            <tr>
                                                                <td align="center" height="60px" valign="middle" width="200px" style="font-family:calibri;font-size:18px;text-align:left;">
                                                                    @if(!empty($element->sign) && file_exists(public_path($element->sign)))
                                                                        <img src="{{ asset($element->sign) }}" width="90px" alt="">
                                                                    @endif
                                                                </td>
                                                                <td align="center" height="60px" valign="middle" width="200px" style="font-family:calibri;font-size:18px;text-align:center;">
                                                                    {{-- Secretary signature --}}
                                                                </td>
                                                                <td align="left" width="250" height="70px" valign="middle" style="font-family:calibri;font-size:20px;text-align:right;">
                                                                    @if(!empty($center->sign) && file_exists(public_path($center->sign)))
                                                                        <img src="{{ asset($center->sign) }}" width="100px" height="65px" style="height:65px;" alt="">
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="3">
                                                    <table width="650" style="margin:0 auto;max-width:100%;" cellpadding="0" cellspacing="0">
                                                        <tbody>
                                                            <tr>
                                                                <td align="center" valign="top" width="200" style="font-family:arial;font-size:20px;color:#000;text-align:left;">
                                                                    <span style="font-size:14px;">Authorized Signatory</span>
                                                                </td>
                                                                <td align="left" valign="top" width="250" style="font-family:arial;font-size:20px;color:#000;text-align:center;"></td>
                                                                <td align="left" valign="top" width="250" style="font-family:arial;font-size:20px;color:#000;text-align:right;">
                                                                    <span style="font-size:14px;">Center Signatory</span>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    {{-- DATE OF ISSUE + LOGOS --}}
                                    <table width="650" style="margin:0 auto;max-width:100%;font-weight:bold;font-family:calibri;font-size:15px;" cellpadding="0" cellspacing="0">
                                        <tbody>
                                            <tr>
                                                <td align="left">
                                                    <p style="display:flex;">
                                                        <span style="color:#000!important;">Date of Issue </span>: &nbsp;
                                                        <span style="color:red !important;">{{ $student->issue ?? '' }}</span>
                                                    </p>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" style="padding-top:10px;">
                                                    @if(file_exists(public_path('head_office/images/corporate.png')))
                                                        <img src="{{ asset('head_office/images/corporate.png') }}" width="100" style="height:69px;width:133px;margin-left:27px;">
                                                    @endif
                                                    @if(file_exists(public_path('head_office/images/tech.png')))
                                                        <img src="{{ asset('head_office/images/tech.png') }}" width="100" style="width:80px;margin-left:27px;">
                                                    @endif
                                                    @if(file_exists(public_path('head_office/images/msme2.png')))
                                                        <img src="{{ asset('head_office/images/msme2.png') }}" width="100" style="height:50px;width:80px;margin-left:27px;">
                                                    @endif
                                                    @if(file_exists(public_path('head_office/images/digital1.png')))
                                                        <img src="{{ asset('head_office/images/digital1.png') }}" width="120" style="height:50px;width:122px;margin-left:27px;">
                                                    @endif
                                                    @if(file_exists(public_path('head_office/images/iso2.png')))
                                                        <img src="{{ asset('head_office/images/iso2.png') }}" width="100" style="height:69px;width:81px;margin-left:27px;">
                                                    @endif
                                                </td>
                                            </tr>

                                            {{-- FOOTER INFO + QR --}}
                                            <tr>
                                                <td colspan="2" align="left" style="font-size:13px;font-family:'Berlin Sans FB' !important;font-weight:400;color:#000;padding-top:20px;">
                                                    <strong style="text-align:left;display:block;font-size:14px;">{{ $element->{'branch-name'} ?? 'Head Office' }}</strong>
                                                    <span style="font-family:'Roboto Slab',serif;">
                                                        {{ $element->name ?? '' }} {{ $element->address ?? '' }}<br>
                                                        For Student Verification please Visit {{ $element->website ?? '' }}<br>
                                                        or Scan the given QR Code.<br>
                                                        <strong style="font-size:12px;">* This Certificate can be verified online by visiting {{ $element->website ?? '' }}</strong>
                                                    </span>
                                                </td>
                                                <td align="right">
                                                    <div id="qrcode" class="qrcode" style="width:150px;margin-top:15px;"></div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>{{-- end printableArea --}}

                            <div class="no-print" style="text-align:left;padding:30px 30px 30px 0px;">
                                <button type="button" onclick="printDiv('printableArea')" class="btn btn-primary">
                                    <i class="fa fa-print" aria-hidden="true"></i> Print
                                </button>
                                <a href="{{ url()->previous() }}" class="btn btn-secondary" style="margin-left:10px;">
                                    <i class="fa fa-arrow-left"></i> Back
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .cert-print-container {
            width: 900px;
            height: 1270px;
            position: relative;
            background-image: url('{{ asset($element->certificate ?? $element->marksheet ?? "") }}');
            background-size: 100% 100%;
            background-repeat: no-repeat;
            margin: 0 auto;
            box-sizing: border-box;
            padding: 50px 70px 30px 70px;
            color: #000;
        }

        @media print {
            body { margin: 0; padding: 0; background: #fff; }
            .btn, .no-print, .card-header, .sidebar, .navbar, header, footer, nav { display: none !important; }
            #printableArea { width: 900px; }
            .cert-print-container {
                margin: 0;
                border: none;
                background-image: url('{{ asset($element->certificate ?? $element->marksheet ?? "") }}') !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            td[style*="background:#034c90"], td[style*="background:#000000"] {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var qrText = @json(
                ($student->name ?? '') . ' is the student of ' . ($center->center ?? '') .
                " Centre who's Roll No. is " . ($element->prifix ?? '') . $student->stu_id .
                ' and Show the Result ' . ($course->course_name ?? '') .
                ' Course In the Grade ' . $grade
            );
            if (document.getElementById('qrcode')) {
                new QRCode(document.getElementById('qrcode'), {
                    text: qrText, width: 150, height: 150
                });
            }
        });

        function printDiv(divName) {
            var printContents = document.getElementById(divName).innerHTML;
            var originalContents = document.body.innerHTML;
            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
        }
    </script>
@endsection
