@extends('centre.master')

@section('content')
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background: #f4f6f9;
        }

        .id-card-wrapper {
            width: 230px;
            height: 380px;
            float: left;
            position: relative;
            margin: 0px 4px 4px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
            background: #fff;
            border-radius: 4px;
            overflow: hidden;
        }

        .id-bg {
            width: 230px;
            height: 380px;
            display: block;
            object-fit: cover;
        }

        .identicard {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            padding: 5px 10px 0px 10px;
            box-sizing: border-box;
        }

        .id-card-table {
            width: 100%;
            font-size: 11px;
            margin-top: 15px;
            border-collapse: collapse;
        }

        .id-card-table td {
            vertical-align: top !important;
            padding: 2px 0;
            color: #000;
        }

        .id-card-table td:first-child {
            white-space: nowrap;
            font-weight: bold;
        }

        .id-card-table td.text-left {
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .clearfix {
            clear: both;
        }

        .print-btn-section {
            margin-top: 30px;
            padding: 20px 0;
        }

        .btn-print {
            padding: 10px 22px;
            background: #0d6efd;
            color: #fff;
            border: none;
            cursor: pointer;
            border-radius: 4px;
            font-size: 14px;
            font-weight: bold;
        }

        .btn-back {
            padding: 10px 22px;
            background: #6c757d;
            color: #fff;
            border: none;
            cursor: pointer;
            border-radius: 4px;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
            margin-left: 10px;
            display: inline-block;
        }

        @media print {

            body {
                margin: 0;
                padding: 0;
                background: #fff !important;
            }

            .print-btn-section {
                display: none !important;
            }

            .id-card-wrapper {
                width: 230px !important;
                height: 380px !important;
                float: left;
                margin: 5px !important;
                box-shadow: none !important;
                page-break-inside: avoid;
                break-inside: avoid;
            }

            .identicard {
                position: absolute;
                inset: 0;
            }

            .id-bg {
                width: 230px !important;
                height: 380px !important;
                object-fit: cover;
            }

            #printableArea {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
            }

        }
    </style>


    <div id="printableArea">
        @php
            $prefix = $element->prifix ?? 'SKIITM00';
        @endphp

        @foreach($students as $student)
            <div class="id-card-wrapper">
                {{-- Background Image --}}
                @if(!empty($element->{'id-bg'}) && file_exists(public_path($element->{'id-bg'})))
                    <img src="{{ asset($element->{'id-bg'}) }}" class="id-bg">
                @else
                    <img src="{{ asset('uploads/id-card-bg.png') }}" class="id-bg">
                @endif

                <div class="identicard">
                    {{-- Header with logo and center name --}}
                    <table style="width:100%;">
                        <tr>
                            <td colspan="2" style="text-align: center;">
                                <div style="display: flex; flex-direction: column; align-items: center;">
                                    @if(!empty($centre->company_logo) && file_exists(public_path($centre->company_logo)))
                                        <img src="{{ asset($centre->company_logo) }}"
                                            style="width: 60px; height: auto; margin-bottom: 5px;">
                                    @elseif(!empty($centre->image) && file_exists(public_path('head_office/' . $centre->image)))
                                        <img src="{{ asset('head_office/' . $centre->image) }}"
                                            style="width: 60px; height: auto; margin-bottom: 5px;">
                                    @else
                                        <div style="height: 40px;"></div>
                                    @endif
                                    <span
                                        style="font-weight: bold; font-size: 12px; color: red !important; margin-bottom: 5px; text-transform: uppercase;">
                                        {{ $centre->center }}
                                    </span>
                                </div>
                            </td>
                        </tr>

                        {{-- QR Code and Student Image --}}
                        <tr>
                            <td>
                                <div id="qrcode-{{ $student->stu_id }}" style="width: 90px; height: 90px;"></div>
                            </td>
                            <td align="right" valign="bottom">
                                @php
                                    $studentImg = (!empty($student->image) && file_exists(public_path($student->image)))
                                        ? asset($student->image)
                                        : 'https://dreamvilla.life/wp-content/uploads/2017/07/dummy-profile-pic.png';
                                @endphp
                                <img src="{{ $studentImg }}"
                                    style="width: 67px; height: 82px; border: 1px solid #ddd; object-fit: cover;" />
                            </td>
                        </tr>
                    </table>

                    {{-- Student Details --}}
                    <table class="id-card-table">
                        <tr>
                            <td width="50">Name:</td>
                            <td class="text-left">{{ ucfirst($student->name) }}</td>
                        </tr>
                        <tr>
                            <td>Roll. No.:</td>
                            <td class="text-left">{{ $prefix . $student->stu_id }}</td>
                        </tr>
                        <tr>
                            <td>D.O.J:</td>
                            <td class="text-left">{{ $student->joining_date }}</td>
                        </tr>
                        <tr>
                            <td>Phone:</td>
                            <td class="text-left">{{ $student->mobile }}</td>
                        </tr>
                    </table>

                    {{-- Course Name --}}
                    <div style="text-align: center; margin-top: 5px;">
                        <span style="font-size: 12px; font-weight: bold; color: #000;">
                            {{ $student->courseData->course_name ?? '' }}
                        </span>
                    </div>

                    {{-- Address and Website at fixed bottom --}}
                    <p
                        style="position: absolute; bottom: 35px; left: 10px; right: 10px; font-size: 9px; color: #000 !important; font-weight: bold; text-align: center; margin: 0; line-height: 1.2;">
                        {{ $centre->address }}
                    </p>
                    <p
                        style="position: absolute; bottom: 15px; left: 10px; right: 10px; font-size: 11px; color: #000 !important; font-weight: bold; text-align: center; margin: 0;">
                        www.skiitminstitute.com
                    </p>
                </div>
            </div>
        @endforeach
    </div>

    <div class="clearfix"></div>

    <div class="print-btn-section">
        <button type="button" class="btn-print" onclick="printDiv()">
            <i class="fa fa-print"></i> Print ID Cards
        </button>
        <a href="{{ route('centre.idcard.index') }}" class="btn-back">
            <i class="fa fa-arrow-left"></i> Back
        </a>
    </div>

    {{-- QR Code Library --}}
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @foreach($students as $student)
                var qrText = @json(
                    "https://skiitminstitute.in/certificate/login.php?roll=" . ($student->roll ?? '') . "&dob=" . ($student->dob ?? '')
                );
                new QRCode(document.getElementById("qrcode-{{ $student->stu_id }}"), {
                    text: qrText,
                    width: 90,
                    height: 90
                });
            @endforeach
                                    });

        function printDiv() {
            window.print();
        }
    </script>
@endsection